@extends('customer.frontend.master')

@section('title', 'Transportasi & Logistik — PT. Tri Tunggal Perdana')

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Transportasi &amp; Logistik</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.92) 0%, rgba(13,142,207,0.78) 100%), url('{{ asset('customer_img/ex-home/logistic.png') }}');">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">HEAVY MOBILIZATION &amp; LOGISTICS</span>
                        <h1 class="ttp-hero-title">Transportasi Alat Berat &amp; Distribusi Material</h1>
                        <p class="ttp-hero-desc">
                            Layanan mobilisasi unit alat berat, pengangkutan material proyek, dan pengiriman spare part dengan rute terencana, armada prima, dan prosedur pengamanan muatan yang ketat.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menanyakan layanan Transportasi / Mobilisasi Alat Berat.') }}"
                               target="_blank" rel="noopener noreferrer" class="tf-btn btn-web border-0">
                                <i class="fab fa-whatsapp me-2"></i>Pesan Armada via WA
                            </a>
                            <a href="{{ route('contact', ['layanan' => 'Transportasi']) }}" class="tf-btn ttp-btn-outline-light">Minta Estimasi Rute</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Transportasi -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">SOLUSI PENGANGKUTAN</span>
                    <h2 class="ttp-heading">Layanan Armada Kami</h2>
                </div>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-4">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-truck-ramp-box"></i></div>
                        <h6 class="ttp-feature-title">Mobilisasi Alat Berat</h6>
                        <p class="ttp-feature-text">Pengiriman excavator, bulldozer, loader, dan unit berat lainnya antar site maupun antar provinsi.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-road"></i></div>
                        <h6 class="ttp-feature-title">Hauling &amp; Angkutan Proyek</h6>
                        <p class="ttp-feature-text">Dukungan armada dump truck dan angkutan logistik untuk operasional perkebunan, kehutanan, dan konstruksi.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-shield-halved"></i></div>
                        <h6 class="ttp-feature-title">Pengawalan &amp; Keselamatan</h6>
                        <p class="ttp-feature-text">Pengikatan muatan sesuai SOP, pengemudi berpengalaman di medan berat, dan pelacakan status pengiriman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Armada Logistik -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">ARMADA OPERASIONAL</span>
                    <h2 class="ttp-heading">Galeri Transportasi &amp; Logistik</h2>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/logistic.png') }}" alt="Logistik 1"></div></div>
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/logistic2.png') }}" alt="Logistik 2"></div></div>
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-home/logistic3.png') }}" alt="Logistik 3"></div></div>
                <div class="col-6 col-md-6"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-picture/truck1.png') }}" alt="Armada Truck 1"></div></div>
                <div class="col-12 col-md-6"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-picture/truck2.png') }}" alt="Armada Truck 2"></div></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Butuh Jadwal Mobilisasi Unit?</h3>
                    <p class="mb-0 text-white-50 small">Informasikan titik jemput, tujuan, dan dimensi unit untuk penawaran armada terbaik.</p>
                </div>
                <a href="{{ route('contact', ['layanan' => 'Transportasi']) }}" class="tf-btn ttp-btn-yellow border-0">Hubungi Tim Logistik</a>
            </div>
        </div>
    </section>
@endsection
