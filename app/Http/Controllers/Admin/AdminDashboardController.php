<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = $startOfMonth->copy()->subDay();

        $revenueQuery = fn ($from, $to) => Order::where('status', '!=', 'Dibatalkan')
            ->whereBetween('order_date', [$from, $to])
            ->sum('total_amount');

        $orderCountQuery = fn ($from, $to) => Order::whereBetween('order_date', [$from, $to])->count();

        $totalIncome = $revenueQuery($startOfMonth, $now);
        $lastMonthIncome = $revenueQuery($startOfLastMonth, $endOfLastMonth);

        $totalOrders = $orderCountQuery($startOfMonth, $now);
        $lastMonthOrders = $orderCountQuery($startOfLastMonth, $endOfLastMonth);

        $stats = [
            'total_income' => 'Rp '.number_format($totalIncome, 0, ',', '.'),
            'income_change' => self::percentageChange($lastMonthIncome, $totalIncome),
            'total_orders' => number_format($totalOrders, 0, ',', '.'),
            'orders_change' => self::percentageChange($lastMonthOrders, $totalOrders),
            'pending_orders' => Order::whereIn('status', ['Menunggu Pembayaran', 'Diproses'])->count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
        ];

        $revenueCharts = [
            'daily' => self::dailyRevenueChart(),
            'weekly' => self::weeklyRevenueChart(),
            'monthly' => self::monthlyRevenueChart(),
            'yearly' => self::yearlyRevenueChart(),
        ];

        return view('admin.dashboard', compact('stats', 'revenueCharts'));
    }

    /**
     * Persentase perubahan, guarded terhadap pembagi nol.
     */
    public static function percentageChange($old, $new): string
    {
        if ((int) $old === 0) {
            return (int) $new > 0 ? '+ baru' : '0%';
        }

        $change = ((int) $new - (int) $old) / (int) $old * 100;

        return ($change >= 0 ? '+' : '').number_format($change, 1).'%';
    }

    /**
     * Data pendapatan 7 hari terakhir.
     */
    protected static function dailyRevenueChart(): array
    {
        $start = now()->copy()->subDays(6)->startOfDay();
        $isSqlite = DB::getDriverName() === 'sqlite';
        $periodExpr = $isSqlite ? "strftime('%Y-%m-%d', order_date)" : "DATE_FORMAT(order_date, '%Y-%m-%d')";

        $rows = Order::where('status', '!=', 'Dibatalkan')
            ->where('order_date', '>=', $start)
            ->selectRaw("{$periodExpr} AS period, SUM(total_amount) AS total")
            ->groupBy('period')
            ->pluck('total', 'period');

        $chart = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $key = $day->format('Y-m-d');
            $chart[] = [
                'label' => $day->translatedFormat('d M'),
                'total' => (int) ($rows[$key] ?? 0),
            ];
        }

        return $chart;
    }

    /**
     * Data pendapatan 8 minggu terakhir.
     */
    protected static function weeklyRevenueChart(): array
    {
        $start = now()->copy()->subWeeks(7)->startOfWeek();
        $orders = Order::where('status', '!=', 'Dibatalkan')
            ->where('order_date', '>=', $start)
            ->get(['order_date', 'total_amount']);

        $buckets = [];
        foreach ($orders as $order) {
            if (! $order->order_date) {
                continue;
            }
            $weekKey = $order->order_date->copy()->startOfWeek()->format('Y-m-d');
            $buckets[$weekKey] = ($buckets[$weekKey] ?? 0) + (int) $order->total_amount;
        }

        $chart = [];
        for ($i = 0; $i < 8; $i++) {
            $weekStart = $start->copy()->addWeeks($i);
            $key = $weekStart->format('Y-m-d');
            $chart[] = [
                'label' => $weekStart->translatedFormat('d M'),
                'total' => (int) ($buckets[$key] ?? 0),
            ];
        }

        return $chart;
    }

    /**
     * Data pendapatan 12 bulan terakhir.
     *
     * @return array<int, array{label: string, total: int}>
     */
    protected static function monthlyRevenueChart(): array
    {
        $start = now()->copy()->subMonths(11)->startOfMonth();

        $periodExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', order_date)"
            : "DATE_FORMAT(order_date, '%Y-%m')";

        $rows = Order::where('status', '!=', 'Dibatalkan')
            ->where('order_date', '>=', $start)
            ->selectRaw("{$periodExpr} AS period, SUM(total_amount) AS total")
            ->groupBy('period')
            ->pluck('total', 'period');

        $chart = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');

            $chart[] = [
                'label' => $month->translatedFormat('M Y'),
                'total' => (int) ($rows[$key] ?? 0),
            ];
        }

        return $chart;
    }

    /**
     * Data pendapatan 5 tahun terakhir.
     */
    protected static function yearlyRevenueChart(): array
    {
        $start = now()->copy()->subYears(4)->startOfYear();
        $periodExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y', order_date)"
            : "DATE_FORMAT(order_date, '%Y')";

        $rows = Order::where('status', '!=', 'Dibatalkan')
            ->where('order_date', '>=', $start)
            ->selectRaw("{$periodExpr} AS period, SUM(total_amount) AS total")
            ->groupBy('period')
            ->pluck('total', 'period');

        $chart = [];
        for ($i = 0; $i < 5; $i++) {
            $year = $start->copy()->addYears($i);
            $key = $year->format('Y');
            $chart[] = [
                'label' => $key,
                'total' => (int) ($rows[$key] ?? 0),
            ];
        }

        return $chart;
    }
}
