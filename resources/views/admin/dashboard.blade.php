@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Ringkasan operasional dan pemantauan pemasukan toko secara real-time.</p>
        </div>
    </div>

    {{-- 4 Metric Cards Ringkas (1 Baris) --}}
    <div class="metric-cards-grid dashboard-metrics-row">
        <div class="metric-card">
            <div class="metric-meta">
                <div class="metric-label">PENDAPATAN BULAN INI</div>
                <div class="metric-value">{{ $stats['total_income'] }}</div>
                <div class="metric-change {{ str_starts_with($stats['income_change'], '-') ? 'negative' : 'positive' }}">
                    {{ $stats['income_change'] }} <span class="metric-change-desc">dari bulan lalu</span>
                </div>
            </div>
            <div class="metric-icon-circle">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-meta">
                <div class="metric-label">ORDER BULAN INI</div>
                <div class="metric-value">{{ $stats['total_orders'] }}</div>
                <div class="metric-change {{ str_starts_with($stats['orders_change'], '-') ? 'negative' : 'positive' }}">
                    {{ $stats['orders_change'] }} <span class="metric-change-desc">dari bulan lalu</span>
                </div>
            </div>
            <div class="metric-icon-circle">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-meta">
                <div class="metric-label">PESANAN DIPROSES</div>
                <div class="metric-value">{{ $stats['pending_orders'] }}</div>
            </div>
            <div class="metric-icon-circle">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-meta">
                <div class="metric-label">STOK MENIPIS</div>
                <div class="metric-value">{{ $stats['low_stock'] }}</div>
            </div>
            <div class="metric-icon-circle">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    {{-- Diagram Pemasukan (Harian / Mingguan / Bulanan / Tahunan) --}}
    <div class="content-card" style="margin-top: 24px;">
        <div class="content-card-header" style="flex-wrap: wrap; gap: 16px;">
            <div>
                <h2 class="card-title">Diagram Pemasukan</h2>
                <p id="revenue-period-subtitle" style="margin: 4px 0 0; font-size: 13px; color: #64748b;">
                    Total pemasukan 7 hari terakhir: <strong id="revenue-period-total" style="color: #0f172a;">Rp 0</strong>
                </p>
            </div>

            <div class="revenue-filter-tabs" role="tablist" aria-label="Filter Periode Pemasukan">
                <button type="button" class="revenue-tab active" data-period="daily">Harian</button>
                <button type="button" class="revenue-tab" data-period="weekly">Mingguan</button>
                <button type="button" class="revenue-tab" data-period="monthly">Bulanan</button>
                <button type="button" class="revenue-tab" data-period="yearly">Tahunan</button>
            </div>
        </div>

        <div class="revenue-chart-wrap">
            <div id="revenue-line-chart" class="revenue-line-chart"></div>
        </div>
    </div>

    <style>
        .dashboard-metrics-row {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 16px !important;
        }
        .dashboard-metrics-row .metric-card {
            padding: 16px 18px;
            min-width: 0;
        }
        .dashboard-metrics-row .metric-label {
            font-size: 11px;
        }
        .dashboard-metrics-row .metric-value {
            font-size: 20px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dashboard-metrics-row .metric-icon-circle {
            width: 40px;
            height: 40px;
            font-size: 15px;
            flex-shrink: 0;
        }
        @media (max-width: 1100px) {
            .dashboard-metrics-row {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }
        @media (max-width: 600px) {
            .dashboard-metrics-row {
                grid-template-columns: 1fr !important;
            }
        }

        .revenue-filter-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            gap: 4px;
        }
        .revenue-tab {
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .revenue-tab:hover {
            color: #0f172a;
        }
        .revenue-tab.active {
            background: #ffffff;
            color: #f97316;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
        }
        .revenue-chart-wrap {
            padding: 16px 4px 4px;
            overflow-x: auto;
        }
        .revenue-line-chart {
            position: relative;
            min-width: 560px;
        }
        .revenue-line-chart svg {
            width: 100%;
            height: 270px;
            display: block;
            overflow: visible;
        }
        .revenue-point-group {
            cursor: pointer;
        }
        .revenue-point-dot {
            transition: r 0.15s ease;
        }
        .revenue-point-group:hover .revenue-point-dot {
            r: 6.5;
        }
        .revenue-point-tooltip {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s ease;
        }
        .revenue-point-group:hover .revenue-point-tooltip {
            opacity: 1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const charts = @json($revenueCharts);
            const periodLabels = {
                daily: '7 hari terakhir',
                weekly: '8 minggu terakhir',
                monthly: '12 bulan terakhir',
                yearly: '5 tahun terakhir',
            };

            const chartEl = document.getElementById('revenue-line-chart');
            const subtitleEl = document.getElementById('revenue-period-subtitle');
            const tabs = document.querySelectorAll('.revenue-tab');

            const formatRupiah = (amount) => 'Rp ' + Number(amount || 0).toLocaleString('id-ID');

            function renderChart(period) {
                const data = charts[period] || [];
                const sumVal = data.reduce((acc, d) => acc + d.total, 0);
                subtitleEl.innerHTML = `Total pemasukan ${periodLabels[period]}: <strong style="color: #0f172a;">${formatRupiah(sumVal)}</strong>`;

                const width = 820;
                const height = 270;
                const padLeft = 24;
                const padRight = 24;
                const padTop = 36;
                const padBottom = 34;
                const plotW = width - padLeft - padRight;
                const plotH = height - padTop - padBottom;
                const maxVal = Math.max(...data.map((d) => d.total), 1);

                const points = data.map((item, idx) => {
                    const x = data.length > 1
                        ? padLeft + (idx / (data.length - 1)) * plotW
                        : padLeft + plotW / 2;
                    const y = padTop + plotH - (item.total / maxVal) * plotH;
                    return { x, y, ...item };
                });

                const linePoints = points.map((p) => `${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ');
                const areaPoints = points.length
                    ? `${points[0].x.toFixed(1)},${(padTop + plotH).toFixed(1)} ${linePoints} ${points[points.length - 1].x.toFixed(1)},${(padTop + plotH).toFixed(1)}`
                    : '';

                const gridLines = [0, 0.25, 0.5, 0.75, 1].map((ratio) => {
                    const y = (padTop + plotH * ratio).toFixed(1);
                    return `<line x1="${padLeft}" y1="${y}" x2="${width - padRight}" y2="${y}" stroke="#e2e8f0" stroke-dasharray="4 4" stroke-width="1" />`;
                }).join('');

                const pointNodes = points.map((p) => {
                    const labelText = formatRupiah(p.total);
                    const boxW = Math.max(labelText.length * 6.8 + 16, 76);
                    const boxX = Math.min(Math.max(p.x - boxW / 2, 4), width - boxW - 4);
                    const boxY = Math.max(p.y - 34, 2);

                    return `
                        <g class="revenue-point-group">
                            <circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="16" fill="transparent" />
                            <circle class="revenue-point-dot" cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="4.5" fill="#f97316" stroke="#ffffff" stroke-width="2" />
                            <text x="${p.x.toFixed(1)}" y="${height - 10}" text-anchor="middle" fill="#64748b" font-size="11.5" font-weight="500">${p.label}</text>
                            <g class="revenue-point-tooltip">
                                <rect x="${boxX.toFixed(1)}" y="${boxY.toFixed(1)}" width="${boxW.toFixed(1)}" height="24" rx="6" fill="#0f172a" />
                                <text x="${(boxX + boxW / 2).toFixed(1)}" y="${(boxY + 15.5).toFixed(1)}" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="600">${labelText}</text>
                            </g>
                        </g>
                    `;
                }).join('');

                chartEl.innerHTML = `
                    <svg viewBox="0 0 ${width} ${height}" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="revAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f97316" stop-opacity="0.24" />
                                <stop offset="100%" stop-color="#f97316" stop-opacity="0.01" />
                            </linearGradient>
                        </defs>
                        ${gridLines}
                        <polygon points="${areaPoints}" fill="url(#revAreaGrad)" />
                        <polyline points="${linePoints}" fill="none" stroke="#f97316" stroke-width="2.5" stroke-linejoin="miter" stroke-linecap="butt" />
                        ${pointNodes}
                    </svg>
                `;
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    tabs.forEach((t) => t.classList.remove('active'));
                    tab.classList.add('active');
                    renderChart(tab.dataset.period);
                });
            });

            renderChart('daily');
        });
    </script>
@endsection
