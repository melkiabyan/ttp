@extends('customer.frontend.master')

@section('title', 'Syarat & Ketentuan — PT. Tri Tunggal Perdana')

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Syarat &amp; Ketentuan</div>
                </div>
            </div>
        </div>
    </div>

    <section class="flat-spacing-section-20">
        <div class="container">
            <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border">
                <h2 class="web-sub-title text-blue mb-3">Syarat &amp; Ketentuan Layanan</h2>
                <p class="text-muted mb-4">PT. Tri Tunggal Perdana — Contractor, Supplier &amp; Heavy Equipment Rental</p>

                <div class="d-flex flex-column gap-3" style="line-height: 1.7;">
                    <div>
                        <h6 class="fw-semibold mb-1">1. Pemesanan Produk &amp; Spare Part</h6>
                        <p class="mb-0">Harga dan ketersediaan stok yang tertera pada website dapat berubah sewaktu-waktu. Pesanan yang masuk akan dikonfirmasi kembali oleh tim sales kami melalui WhatsApp resmi.</p>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-1">2. Penyewaan Alat Berat &amp; Jasa Kontraktor</h6>
                        <p class="mb-0">Layanan sewa alat berat, perbaikan, transportasi, dan pekerjaan kontraktor memerlukan surat penawaran resmi serta kesepakatan jadwal dan lokasi proyek.</p>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-1">3. Pengiriman &amp; Garansi</h6>
                        <p class="mb-0">Pengiriman spare part ke seluruh Indonesia disesuaikan dengan ekspedisi yang disepakati. Klaim garansi mengikuti ketentuan pabrikan untuk produk original.</p>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('product.index') }}" class="tf-btn btn-web border-0">Kembali ke Produk</a>
                </div>
            </div>
        </div>
    </section>
@endsection
