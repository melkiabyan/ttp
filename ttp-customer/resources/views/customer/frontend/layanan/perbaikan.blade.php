@extends('customer.frontend.master')

@section('title', 'Perbaikan & Service Alat Berat — PT. Tri Tunggal Perdana')

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Perbaikan &amp; Service</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.92) 0%, rgba(13,142,207,0.78) 100%), url('{{ asset('customer_img/ex-home/service.png') }}');">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">WORKSHOP &amp; FIELD SERVICE</span>
                        <h1 class="ttp-hero-title">Perbaikan &amp; Maintenance Alat Berat Profesional</h1>
                        <p class="ttp-hero-desc">
                            Didukung mekanik berpengalaman dan suku cadang berkualitas, kami menangani perawatan berkala, overhaul komponen utama, hingga instalasi sistem pendukung langsung di workshop maupun site proyek Anda.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menjadwalkan layanan Perbaikan / Service Alat Berat.') }}"
                               target="_blank" rel="noopener noreferrer" class="tf-btn btn-web border-0">
                                <i class="fab fa-whatsapp me-2"></i>Booking Teknisi via WA
                            </a>
                            <a href="{{ route('product.index') }}" class="tf-btn ttp-btn-outline-light">Cari Spare Part</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Layanan Service (Live dari Database / Admin) -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">CAKUPAN PEKERJAAN</span>
                    <h2 class="ttp-heading">Layanan Service Tersedia</h2>
                </div>
            </div>

            <div class="row g-3 g-md-4">
                @forelse ($services as $idx => $srv)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="ttp-service-item-card h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="ttp-step-badge">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="small fw-semibold" style="color: #0d8ecf;">{{ $srv->layanan->jenis_layanan ?? 'Service Alat Berat' }}</span>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #1a2a45;">{{ $srv->jenis_service }}</h5>
                            <p class="small text-muted mb-3">
                                {{ $srv->description ?: 'Pengerjaan sesuai standar pabrikan dengan pengecekan presisi, laporan hasil inspeksi, dan dukungan spare part original.' }}
                            </p>
                            <a href="{{ route('contact', ['layanan' => 'Perbaikan - ' . $srv->jenis_service]) }}" class="ttp-link-more small">
                                Konsultasikan layanan ini &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="ttp-empty-box">Daftar layanan service sedang diperbarui. Hubungi kami untuk kebutuhan perbaikan unit Anda.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Alur Kerja + Galeri Workshop -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="ttp-kicker">STANDAR PENGERJAAN</span>
                    <h2 class="ttp-heading mb-3">Proses Servis Terukur &amp; Transparan</h2>
                    <div class="d-flex flex-column gap-3">
                        <div class="ttp-process-row">
                            <span class="ttp-process-num">1</span>
                            <div>
                                <h6 class="fw-bold mb-1">Inspeksi &amp; Diagnosa</h6>
                                <p class="small text-muted mb-0">Pemeriksaan menyeluruh kondisi mesin, hidrolik, elektrikal, dan undercarriage.</p>
                            </div>
                        </div>
                        <div class="ttp-process-row">
                            <span class="ttp-process-num">2</span>
                            <div>
                                <h6 class="fw-bold mb-1">Estimasi Biaya &amp; Spare Part</h6>
                                <p class="small text-muted mb-0">Penawaran transparan mencakup jasa teknisi dan komponen pengganti sebelum pengerjaan.</p>
                            </div>
                        </div>
                        <div class="ttp-process-row">
                            <span class="ttp-process-num">3</span>
                            <div>
                                <h6 class="fw-bold mb-1">Perbaikan &amp; Pengujian</h6>
                                <p class="small text-muted mb-0">Pengerjaan presisi dilanjutkan uji performa agar unit siap beroperasi optimal.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-12"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/service.png') }}" alt="Service Workshop"></div></div>
                        <div class="col-6"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/service1.png') }}" alt="Field Maintenance"></div></div>
                        <div class="col-6"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/service2.png') }}" alt="Component Overhaul"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Unit Mengalami Kendala di Lapangan?</h3>
                    <p class="mb-0 text-white-50 small">Tim mekanik kami siap membantu inspeksi, perbaikan berkala, hingga overhaul komponen.</p>
                </div>
                <a href="{{ route('contact', ['layanan' => 'Perbaikan']) }}" class="tf-btn ttp-btn-yellow border-0">Jadwalkan Service</a>
            </div>
        </div>
    </section>
@endsection
