@extends('layouts.master')

@section('title', 'Detail Order #' . $order->id)
@section('page_title', 'Detail Order #' . $order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-light border rounded-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Orders
    </a>

    <form action="{{ route('orders.destroy', $order) }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus Order #{{ $order->id }}? Data order, item pesanan, dan info pengiriman akan dihapus permanen.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
            <i class="fas fa-trash-can me-1"></i> Hapus Order
        </button>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="ttp-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #1a2a45;">Order #{{ $order->id }}</h5>
                    <div class="text-muted small">Dibuat pada {{ $order->created_at?->format('d M Y, H:i') }}</div>
                </div>
                <span class="ttp-badge ttp-badge-{{ $order->status }}">{{ $order->status }}</span>
            </div>

            <div class="row g-3 bg-light p-3 rounded-3 mb-4">
                <div class="col-md-6">
                    <div class="small text-muted">Nama Pelanggan</div>
                    <div class="fw-semibold">{{ $order->customer_name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Kontak</div>
                    <div class="fw-semibold">{{ $order->phone }} &bull; {{ $order->email }}</div>
                </div>
                <div class="col-12">
                    <div class="small text-muted">Alamat Pengiriman</div>
                    <div class="fw-semibold">{{ $order->address }}</div>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Daftar Item</h6>
            <div class="table-responsive">
                <table class="table ttp-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            @php
                                $thumb = isset($item->product->images[0]) ? asset('storage/' . $item->product->images[0]) : asset('assets/img/logo-fix.png');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $thumb }}" class="ttp-thumb" alt="">
                                        <span class="fw-semibold">{{ $item->product->name ?? 'Produk #' . $item->product_id }}</span>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}x</td>
                                <td class="text-end fw-bold">Rp {{ number_format($item->price_at_purchase * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-semibold">Biaya Pengiriman</td>
                            <td class="text-end">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-6">Total Pembayaran</td>
                            <td class="text-end fw-bold fs-5" style="color: #0d8ecf;">
                                Rp {{ number_format($order->total_price + ($order->shipping_cost ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ttp-card p-4">
            <h6 class="fw-bold mb-3" style="color: #1a2a45;">Update Status &amp; Pengiriman</h6>
            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Pesanan*</label>
                    <select name="status" class="form-select">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ongkos Kirim (Rp)</label>
                    <input type="number" name="shipping_cost" value="{{ $order->shipping_cost ?? 0 }}" min="0" class="form-control">
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ekspedisi / Kurir</label>
                    <input type="text" name="provider" value="{{ $order->shipment->provider ?? '' }}" class="form-control" placeholder="Contoh: JNE Cargo / Armada TTP">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Resi</label>
                    <input type="text" name="tracking_number" value="{{ $order->shipment->tracking_number ?? '' }}" class="form-control" placeholder="Masukkan resi">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tgl Kirim</label>
                        <input type="date" name="shipped_date" value="{{ $order->shipment?->shipped_date?->format('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tgl Sampai</label>
                        <input type="date" name="delivered_date" value="{{ $order->shipment?->delivered_date?->format('Y-m-d') }}" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-ttp-primary w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
