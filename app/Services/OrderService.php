<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrderService
{
    public const STATUS_AWAITING_PAYMENT = 'Menunggu Pembayaran';

    public const STATUS_PROCESSING = 'Diproses';

    public const STATUS_SHIPPED = 'Dikirim';

    public const STATUS_COMPLETED = 'Selesai';

    public const STATUS_CANCELLED = 'Dibatalkan';

    public const PAYMENT_STATUS_PENDING = 'pending';

    public const PAYMENT_STATUS_PENDING_VERIFICATION = 'pending_verification';

    public const PAYMENT_STATUS_COD_PENDING = 'cod_pending';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const PAYMENT_METHODS = ['bca', 'mandiri', 'bri', 'qris', 'cod'];

    /**
     * Buat pesanan baru lengkap dengan perhitungan ongkir & total.
     *
     * @param  array<string, mixed>  $data  Data tervalidasi (product_id, items_count, data pemesan, dll)
     */
    public function create(array $data): Order
    {
        $product = Product::find($data['product_id'] ?? null);

        if (! $product) {
            throw new InvalidArgumentException('Produk tidak ditemukan.');
        }

        if (! $product->available || $product->stock <= 0) {
            throw new InvalidArgumentException("Produk '{$product->name}' sedang tidak tersedia.");
        }

        $itemsCount = (int) ($data['items_count'] ?? 1);

        if ($itemsCount < 1) {
            throw new InvalidArgumentException('Jumlah pesanan minimal 1 item.');
        }

        if ($itemsCount > $product->stock) {
            throw new InvalidArgumentException("Stok '{$product->name}' tidak mencukupi (tersisa {$product->stock}).");
        }

        $subtotal = $product->price * $itemsCount;
        // Ongkos kirim & biaya layanan digratiskan.
        $shippingFee = 0;
        $serviceFee = 0;
        $totalAmount = $subtotal + $shippingFee + $serviceFee;

        return DB::transaction(function () use ($data, $product, $itemsCount, $shippingFee, $serviceFee, $totalAmount) {
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'order_notes' => $data['order_notes'] ?? null,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'items_count' => $itemsCount,
                'shipping_fee' => $shippingFee,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => self::STATUS_AWAITING_PAYMENT,
                'payment_status' => self::PAYMENT_STATUS_PENDING,
                'order_date' => now(),
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'quantity' => $itemsCount,
            ]);

            return $order;
        });
    }

    /**
     * Buat satu pesanan dari isi keranjang (banyak menu sekaligus).
     *
     * @param  array<string, mixed>  $data  Data tervalidasi pemesan
     * @param  array<int, array{product: Product, quantity: int}>  $items
     */
    public function createFromCart(array $data, array $items): Order
    {
        if (empty($items)) {
            throw new InvalidArgumentException('Keranjang belanja masih kosong.');
        }

        $subtotal = 0;
        $totalQuantity = 0;

        foreach ($items as $row) {
            /** @var Product $product */
            $product = $row['product'];
            $quantity = (int) $row['quantity'];

            if ($quantity < 1) {
                throw new InvalidArgumentException('Jumlah pesanan minimal 1 item.');
            }

            if (! $product->available || $product->stock <= 0) {
                throw new InvalidArgumentException("Produk '{$product->name}' sedang tidak tersedia.");
            }

            if ($quantity > $product->stock) {
                throw new InvalidArgumentException("Stok '{$product->name}' tidak mencukupi (tersisa {$product->stock}).");
            }

            $subtotal += $product->price * $quantity;
            $totalQuantity += $quantity;
        }

        $firstProduct = $items[0]['product'];
        // Ongkos kirim & biaya layanan digratiskan.
        $shippingFee = 0;
        $serviceFee = 0;

        return DB::transaction(function () use ($data, $items, $subtotal, $totalQuantity, $firstProduct, $shippingFee, $serviceFee) {
            $summary = count($items) > 1
                ? $firstProduct->name.' +'.(count($items) - 1).' lainnya'
                : $firstProduct->name;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'order_notes' => $data['order_notes'] ?? null,
                'product_id' => $firstProduct->id,
                'product_name' => $summary,
                'unit_price' => $firstProduct->price,
                'items_count' => $totalQuantity,
                'shipping_fee' => $shippingFee,
                'service_fee' => $serviceFee,
                'total_amount' => $subtotal + $shippingFee + $serviceFee,
                'status' => self::STATUS_AWAITING_PAYMENT,
                'payment_status' => self::PAYMENT_STATUS_PENDING,
                'order_date' => now(),
            ]);

            foreach ($items as $row) {
                /** @var Product $product */
                $product = $row['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => (int) $row['quantity'],
                ]);
            }

            return $order;
        });
    }

    /**
     * Hitung ulang subtotal/ongkir/total dari rincian item pesanan.
     */
    public function recalculateTotals(Order $order): Order
    {
        $order->load('items');

        if ($order->items->isEmpty()) {
            $subtotal = $order->unit_price * $order->items_count;
            $order->shipping_fee = $this->calculateShippingFee($subtotal);
            $order->total_amount = $subtotal + $order->shipping_fee + $order->service_fee;
            $order->save();

            return $order;
        }

        $subtotal = $order->items->sum(fn (OrderItem $item) => $item->subtotal);
        $firstItem = $order->items->first();

        $order->product_id = $firstItem->product_id;
        $order->product_name = $order->items->count() > 1
            ? $firstItem->product_name.' +'.($order->items->count() - 1).' lainnya'
            : $firstItem->product_name;
        $order->unit_price = $firstItem->unit_price;
        $order->items_count = $order->items->sum('quantity');
        $order->shipping_fee = $this->calculateShippingFee($subtotal);
        $order->total_amount = $subtotal + $order->shipping_fee + $order->service_fee;
        $order->save();

        return $order;
    }

    /**
     * Hitung ongkir. Saat ini ongkos kirim digratiskan.
     */
    public function calculateShippingFee(int $subtotal): int
    {
        return 0;
    }

    /**
     * Kurangi stok produk setelah pesanan dikonfirmasi (idempoten per status).
     */
    public function reduceStock(Order $order): void
    {
        $items = $order->items()->get();

        if ($items->isEmpty()) {
            $product = $order->product;

            if (! $product) {
                return;
            }

            $this->decreaseProductStock($product, $order->items_count);

            return;
        }

        foreach ($items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Product::find($item->product_id);

            if ($product) {
                $this->decreaseProductStock($product, $item->quantity);
            }
        }
    }

    private function decreaseProductStock(Product $product, int $quantity): void
    {
        $remaining = max(0, $product->stock - $quantity);

        $product->update([
            'stock' => $remaining,
            'available' => $remaining > 0 ? $product->available : false,
        ]);

        $product->increment('sold', $quantity);
    }

    /**
     * Kembalikan stok produk saat pesanan dibatalkan.
     */
    public function restoreStock(Order $order): void
    {
        $items = $order->items()->get();

        if ($items->isEmpty()) {
            $product = $order->product;

            if ($product) {
                $this->increaseProductStock($product, $order->items_count);
            }

            return;
        }

        foreach ($items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Product::find($item->product_id);

            if ($product) {
                $this->increaseProductStock($product, $item->quantity);
            }
        }
    }

    private function increaseProductStock(Product $product, int $quantity): void
    {
        $product->update([
            'stock' => $product->stock + $quantity,
            'available' => true,
        ]);

        $product->decrement('sold', min($quantity, $product->sold));
    }

    /**
     * Nomor pesanan unik: ORD-YYYYMMDD-XXXX
     */
    public function generateOrderNumber(): string
    {
        do {
            $candidate = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
