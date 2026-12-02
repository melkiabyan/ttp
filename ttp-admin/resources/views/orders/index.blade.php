@extends('layouts.master')

@section('title', 'Orders & Pengiriman')
@section('page_title', 'Manajemen Orders')

@section('content')
<div class="ttp-card p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('orders.index') }}" class="btn btn-sm rounded-pill {{ empty($status) ? 'btn-ttp-primary' : 'btn-light border' }}">Semua</a>
            @foreach ($statuses as $st)
                <a href="{{ route('orders.index', ['status' => $st]) }}"
                   class="btn btn-sm rounded-pill {{ $status === $st ? 'btn-ttp-primary' : 'btn-light border' }}">
                    {{ $st }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('orders.index') }}" method="GET" class="d-flex gap-2">
            @if (!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm rounded-3" placeholder="Cari nama / HP / email...">
            <button type="submit" class="btn btn-sm btn-light border rounded-3"><i class="fas fa-search"></i></button>
        </form>
    </div>
</div>

<div class="ttp-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ttp-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Alamat</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Resi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-bold">#{{ $order->id }}<div class="text-muted small fw-normal">{{ $order->created_at?->format('d/m/Y H:i') }}</div></td>
                        <td>
                            <div class="fw-semibold">{{ $order->customer_name }}</div>
                            <div class="text-muted small">{{ $order->phone }} &bull; {{ $order->email }}</div>
                        </td>
                        <td class="small" style="max-width: 220px;">{{ Str::limit($order->address, 60) }}</td>
                        <td>{{ $order->items->sum('quantity') }} pcs</td>
                        <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="ttp-badge ttp-badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td class="small">
                            @if ($order->shipment)
                                <div>{{ $order->shipment->provider }}</div>
                                <code class="small">{{ $order->shipment->tracking_number }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @php
                                $waPhone = preg_replace('/[^0-9]/', '', $order->phone);
                                if (str_starts_with($waPhone, '0')) { $waPhone = '62' . substr($waPhone, 1); }
                            @endphp
                            <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="btn btn-sm btn-success rounded-3" title="Chat WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-ttp-primary rounded-3">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Tidak ada order ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="p-3 border-top">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
