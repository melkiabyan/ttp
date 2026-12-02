@extends('layouts.master')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-3 g-md-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Total Pendapatan</div>
                    <div class="ttp-stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">{{ $totalOrders }} total pesanan</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-blue"><i class="fas fa-wallet"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Order Menunggu (Pending)</div>
                    <div class="ttp-stat-value">{{ $pendingOrders }}</div>
                    <div class="small mt-1">
                        <a href="{{ route('orders.index', ['status' => 'Pending']) }}" class="text-decoration-none fw-semibold" style="color: #0d8ecf;">
                            Proses pesanan &rarr;
                        </a>
                    </div>
                </div>
                <span class="ttp-stat-icon ttp-icon-yellow"><i class="fas fa-clock"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Total Produk</div>
                    <div class="ttp-stat-value">{{ $totalProducts }}</div>
                    <div class="small text-muted mt-1">{{ $totalCategories }} kategori terdaftar</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-navy"><i class="fas fa-boxes-stacked"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Diskon Aktif</div>
                    <div class="ttp-stat-value">{{ $activeDiscounts }}</div>
                    <div class="small mt-1">
                        <a href="{{ route('discounts.index') }}" class="text-decoration-none fw-semibold" style="color: #059669;">
                            Kelola promo &rarr;
                        </a>
                    </div>
                </div>
                <span class="ttp-stat-icon ttp-icon-green"><i class="fas fa-tags"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="ttp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0" style="color: #1a2a45;">Tren Pendapatan &amp; Pesanan (6 Bulan Terakhir)</h6>
                    <small class="text-muted">Data langsung dari checkout website customer</small>
                </div>
            </div>
            <div style="height: 290px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="ttp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: #1a2a45;">Peringatan Stok Menipis</h6>
                <a href="{{ route('products.index') }}" class="small text-decoration-none">Semua &rarr;</a>
            </div>
            @forelse ($lowStockProducts as $item)
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <img src="{{ isset($item->images[0]) ? asset('storage/' . $item->images[0]) : asset('assets/img/logo-fix.png') }}"
                             alt="{{ $item->name }}" class="ttp-thumb" style="width: 40px; height: 40px;">
                        <div class="text-truncate">
                            <div class="fw-semibold small text-truncate">{{ $item->name }}</div>
                            <div class="text-muted" style="font-size: 12px;">{{ $item->category->name ?? '-' }}</div>
                        </div>
                    </div>
                    <span class="badge {{ $item->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                        Stok: {{ $item->stock }}
                    </span>
                </div>
            @empty
                <div class="text-center text-muted py-5 small">Semua stok produk aman (&gt; 5 unit).</div>
            @endforelse
        </div>
    </div>
</div>

<div class="ttp-card overflow-hidden">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0" style="color: #1a2a45;">Pesanan Terbaru</h6>
            <small class="text-muted">Klik detail untuk memproses order atau mengirim nomor resi</small>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-ttp-primary">Lihat Semua Orders</a>
    </div>
    <div class="table-responsive">
        <table class="table ttp-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-bold">#{{ $order->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $order->customer_name }}</div>
                            <div class="text-muted small">{{ $order->phone }}</div>
                        </td>
                        <td>{{ $order->items->sum('quantity') }} item</td>
                        <td class="fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="ttp-badge ttp-badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td class="text-muted small">{{ $order->created_at?->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-light border rounded-3">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartRevenues),
                    backgroundColor: 'rgba(13, 142, 207, 0.85)',
                    borderColor: '#0d8ecf',
                    borderRadius: 8,
                    yAxisID: 'y'
                }, {
                    label: 'Jumlah Order',
                    data: @json($chartOrders),
                    type: 'line',
                    borderColor: '#e5c010',
                    backgroundColor: '#e5c010',
                    borderWidth: 3,
                    tension: 0.35,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
                }
            }
        });
    }
</script>
@endpush
