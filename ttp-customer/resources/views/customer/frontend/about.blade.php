@extends('customer.frontend.master')

@section('title', 'Tentang Kami — PT. Tri Tunggal Perdana')

@section('about')
    <!-- Breadcrumb -->
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">About</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Executive Hero Banner -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.93) 0%, rgba(13,142,207,0.78) 100%), url('{{ asset('customer_img/about.jpg') }}');">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">COMPANY PROFILE &bull; EST. 2019</span>
                        <h1 class="ttp-hero-title">PT. TRI TUNGGAL PERDANA</h1>
                        <p class="ttp-hero-desc">
                            Mitra terpercaya dalam penyediaan spare part, penyewaan alat berat, perbaikan, transportasi, dan jasa kontraktor untuk sektor konstruksi, pertambangan, agribisnis, dan kehutanan.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('product.index') }}" class="tf-btn ttp-btn-yellow border-0">Lihat Katalog Produk</a>
                            <a href="{{ route('contact') }}" class="tf-btn ttp-btn-outline-light">Hubungi Tim Kami</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profil Singkat & Sektor -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="position-relative">
                        <div class="ttp-gallery-tile" style="aspect-ratio: 4 / 3;">
                            <img src="{{ asset('customer_img/about2.jpg') }}" alt="Operasional PT. Tri Tunggal Perdana">
                        </div>
                        <div class="position-absolute bottom-0 start-0 m-3 px-3 py-2 rounded-3 shadow"
                             style="background: #1a2a45; color: #fff; border-left: 4px solid #e5c010;">
                            <div class="fw-bold" style="color: #e5c010; font-size: 16px;">Sejak 2019</div>
                            <div style="font-size: 11.5px; opacity: 0.9;">Berbasis di Pekanbaru, Riau</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <span class="ttp-kicker">SIAPA KAMI</span>
                    <h2 class="ttp-heading mb-3">Solusi Terintegrasi untuk Kebutuhan Industri Berat</h2>
                    <p class="text-muted mb-3" style="font-size: 14.5px; line-height: 1.7;">
                        <strong>PT. Tri Tunggal Perdana</strong> didirikan pada tahun 2019 dengan komitmen menghadirkan layanan kontraktor, pengadaan spare part, serta penyewaan dan perawatan alat berat yang mengutamakan kualitas, ketepatan waktu, dan budaya keselamatan kerja (QHES).
                    </p>
                    <p class="text-muted mb-3" style="font-size: 14.5px; line-height: 1.7;">
                        Didukung sumber daya manusia berpengalaman serta armada operasional yang terawat, kami terus berinovasi menjadi mitra jangka panjang yang andal di berbagai proyek lapangan.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="ttp-scope-chip"><i class="fas fa-check me-1"></i>Konstruksi</span>
                        <span class="ttp-scope-chip"><i class="fas fa-check me-1"></i>Pertambangan</span>
                        <span class="ttp-scope-chip"><i class="fas fa-check me-1"></i>Agribisnis</span>
                        <span class="ttp-scope-chip"><i class="fas fa-check me-1"></i>Kehutanan (Forestry)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision, Mission, Strategy & Quality Policy -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">NILAI &amp; KOMITMEN</span>
                    <h2 class="ttp-heading">Visi, Misi, Strategi &amp; Kebijakan Mutu</h2>
                </div>
            </div>

            <div class="row g-3 g-md-4">
                <!-- Vision -->
                <div class="col-md-6">
                    <div class="ttp-feature-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="ttp-feature-icon mb-0"><i class="fas fa-eye"></i></div>
                            <h5 class="fw-bold mb-0" style="color: #1a2a45;">Our Vision</h5>
                        </div>
                        <p class="small text-muted mb-3">
                            Sebagai perusahaan yang bergerak di bidang Contracting, Supplying, dan Heavy Equipment Rental, visi kami adalah:
                        </p>
                        <div class="p-3 rounded-3 mt-auto" style="background: #f4f9fd; border-left: 4px solid #e5c010;">
                            <p class="mb-0 fw-bold fst-italic" style="color: #0d8ecf; font-size: 14px; line-height: 1.55;">
                                &ldquo;TO BECOME A LEADING COMPANY IN CONTRACTING, SUPPLYING, AND HEAVY EQUIPMENT RENTAL.&rdquo;
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mission -->
                <div class="col-md-6">
                    <div class="ttp-feature-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="ttp-feature-icon mb-0"><i class="fas fa-paper-plane"></i></div>
                            <h5 class="fw-bold mb-0" style="color: #1a2a45;">Our Mission</h5>
                        </div>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-muted" style="line-height: 1.6;">
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Mengutamakan budaya keselamatan kerja di seluruh aspek operasional.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Meningkatkan kinerja perusahaan serta standar kualitas hasil pekerjaan secara berkelanjutan.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Konsisten berinovasi menghadirkan produk dan layanan yang tepat guna bagi kebutuhan klien.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Strategy -->
                <div class="col-md-6">
                    <div class="ttp-feature-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="ttp-feature-icon mb-0"><i class="fas fa-lightbulb"></i></div>
                            <h5 class="fw-bold mb-0" style="color: #1a2a45;">Company Strategy</h5>
                        </div>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-muted" style="line-height: 1.6;">
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #e5c010;"></i>
                                <span>Mengoptimalkan SDM untuk memperluas jaringan kerja sama dan memberikan harga yang kompetitif.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #e5c010;"></i>
                                <span>Mengoptimalkan peralatan dan teknologi modern guna menjaga efisiensi operasional.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #e5c010;"></i>
                                <span>Membangun hubungan jangka panjang dengan pelanggan melalui proses kerja dan hasil berkualitas.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Quality Policy -->
                <div class="col-md-6">
                    <div class="ttp-feature-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="ttp-feature-icon mb-0"><i class="fas fa-award"></i></div>
                            <h5 class="fw-bold mb-0" style="color: #1a2a45;">Quality Policy (QHES)</h5>
                        </div>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-muted" style="line-height: 1.6;">
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Mencapai kepuasan pelanggan sesuai persyaratan kontrak, peraturan, dan standar Quality, Health, Environment &amp; Safety (QHES).</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Berkomitmen pada pencegahan pencemaran lingkungan dan target <em>zero accident</em> di lapangan.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fas fa-check-circle mt-1" style="color: #0d8ecf;"></i>
                                <span>Meningkatkan kualitas pekerjaan, profesionalisme, dan kesejahteraan seluruh karyawan secara berkelanjutan.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Ingin Bermitra dengan PT. Tri Tunggal Perdana?</h3>
                    <p class="mb-0 text-white-50 small">Hubungi tim kami untuk penawaran proyek, sewa armada, maupun pengadaan spare part.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin mengetahui lebih lanjut tentang kerja sama perusahaan.') }}"
                       target="_blank" rel="noopener noreferrer" class="tf-btn ttp-btn-yellow border-0">
                        <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                    </a>
                    <a href="{{ route('contact') }}" class="tf-btn ttp-btn-outline-light">Kontak Kami</a>
                </div>
            </div>
        </div>
    </section>
@endsection
