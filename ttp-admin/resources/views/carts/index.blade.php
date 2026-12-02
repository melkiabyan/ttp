@extends('layouts.master')

@section('title', 'Keranjang Aktif')
@section('page_title', 'Keranjang Belanja Aktif')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="text-muted mb-0 small">
            Daftar produk yang sedang dimasukkan pengunjung ke keranjang belanja, namun belum menyelesaikan checkout.
        </p>
    </div>

    @if ($totalActiveCarts > 0)
        <form action="{{ route('carts.clear') }}" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus semua data keranjang aktif? Tindakan ini tidak bisa dibatalkan.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3">
                <i class="fas fa-trash-can me-1"></i> Bersihkan Semua Keranjang
            </button>
        </form>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Pengunjung Aktif</div>
                    <div class="ttp-stat-value">{{ $totalActiveCarts }}</div>
                    <div class="small text-muted mt-1">Keranjang sedang terisi</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-blue"><i class="fas fa-cart-shopping"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Total Produk di Keranjang</div>
                    <div class="ttp-stat-value">{{ $totalItemsInCarts }} <span class="fs-6 fw-semibold text-muted">unit</span></div>
                    <div class="small text-muted mt-1">Belum masuk pesanan</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-yellow"><i class="fas fa-box-open"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Estimasi Nilai Belanja</div>
                    <div class="ttp-stat-value">Rp {{ number_format($estimatedValue, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">Potensi transaksi berjalan</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-green"><i class="fas fa-coins"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="ttp-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ttp-table">
            <thead>
                <tr>
                    <th>Pengunjung</th>
                    <th>Produk yang Dipilih</th>
                    <th>Jumlah</th>
                    <th>Estimasi Total</th>
                    <th>Terakhir Aktif</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($carts as $cart)
                    @php
                        $cartQty = $cart->items->sum('quantity');
                        $cartTotal = $cart->items->sum(fn ($ci) => ($ci->product?->final_price ?? 0) * $ci->quantity);
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold">Pengunjung #{{ $cart->id }}</div>
                            <div class="text-muted" style="font-size: 12px;">
                                Kode sesi: <code>{{ Str::limit($cart->session_id, 12, '...') }}</code>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($cart->items as $ci)
                                    @php
                                        $prod = $ci->product;
                                        $thumb = isset($prod->images[0]) ? asset('storage/' . $prod->images[0]) : asset('assets/img/logo-fix.png');
                                        $unitPrice = $prod?->final_price ?? 0;
                                    @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $thumb }}" alt="{{ $prod->name ?? 'Produk' }}" class="ttp-thumb" style="width: 36px; height: 36px;">
                                        <div>
                                            <div class="fw-semibold small">{{ $prod->name ?? 'Produk #' . $ci->product_id }}</div>
                                            <div class="text-muted" style="font-size: 12px;">
                                                {{ $ci->quantity }} unit &times; Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $cartQty }} unit</span>
                        </td>
                        <td class="fw-bold" style="color: #0d8ecf;">
                            Rp {{ number_format($cartTotal, 0, ',', '.') }}
                        </td>
                        <td class="small">
                            <div class="fw-medium">{{ $cart->updated_at?->format('d M Y, H:i') }}</div>
                            <div class="text-muted" style="font-size: 12px;">{{ $cart->updated_at?->diffForHumans() }}</div>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('carts.destroy', $cart) }}" method="POST"
                                  onsubmit="return confirm('Hapus keranjang Pengunjung #{{ $cart->id }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border rounded-3 text-danger" title="Hapus keranjang ini">
                                    <i class="fas fa-trash-can me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="mb-2" style="font-size: 34px; color: #cbd5e1;">
                                <i class="fas fa-cart-shopping"></i>
                            </div>
                            <div class="fw-bold mb-1" style="color: #1a2a45;">Belum Ada Keranjang Aktif</div>
                            <p class="text-muted small mb-0">
                                Saat pengunjung menambahkan produk ke keranjang di website customer, datanya akan otomatis muncul di sini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($carts->hasPages())
        <div class="p-3 border-top">{{ $carts->links() }}</div>
    @endif
</div>
@endsection
