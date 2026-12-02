@extends('customer.frontend.master')

@section('title', 'PT. Tri Tunggal Perdana — Heavy Equipment, Spare Parts & Contractor')

@section('slider-ex15')
    <!-- Executive Hero Slider -->
    <section class="tf-slideshow slider-default flat-spacing-0 section-slider">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div dir="ltr" class="swiper tf-sw-slideshow slider-effect-fade ttp-hero-slider" data-effect="fade" data-preview="1"
                        data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-space-mb="0"
                        data-loop="true" data-auto-play="true">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="slider-wrap">
                                    <div class="image">
                                        <img src="{{ asset('customer_img/ex-slider/1.png') }}"
                                            data-src="{{ asset('customer_img/ex-slider/1.png') }}"
                                            alt="PT. Tri Tunggal Perdana" class="lazyload">
                                    </div>
                                    <div class="box-content">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-11 col-sm-9 col-xl-6">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fw-semibold body-text font-7 text-yellow">
                                                                PT. TRI TUNGGAL PERDANA &bull; EST. 2019
                                                            </div>
                                                            <div class="heading font-7 fade-item fade-item-1 fw-bold display-slider text-white">
                                                                Solusi Alat Berat &amp; Kontraktor Profesional
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3 d-flex flex-wrap gap-2">
                                                            <a href="{{ route('product.index') }}"
                                                                class="tf-btn btn-large fw-semibold animate-btn btn-web border-0">
                                                                Lihat Katalog Produk
                                                            </a>
                                                            <a href="{{ route('layanan.rental') }}"
                                                                class="tf-btn btn-large fw-semibold ttp-btn-outline-light">
                                                                Rental Alat Berat
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="slider-wrap">
                                    <div class="image">
                                        <img src="{{ asset('customer_img/ex-slider/2.png') }}"
                                            data-src="{{ asset('customer_img/ex-slider/2.png') }}"
                                            alt="Heavy Equipment Solutions" class="lazyload">
                                    </div>
                                    <div class="box-content">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-11 col-sm-9 col-xl-6">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fw-semibold body-text font-7 text-yellow">
                                                                MULTI-SECTOR INDUSTRIAL PARTNER
                                                            </div>
                                                            <div class="heading font-7 fade-item fade-item-1 fw-bold display-slider text-white">
                                                                Konstruksi, Pertambangan, Agribisnis &amp; Kehutanan
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3 d-flex flex-wrap gap-2">
                                                            <a href="{{ route('layanan.kontraktor') }}"
                                                                class="tf-btn btn-large fw-semibold animate-btn btn-web border-0">
                                                                Jasa Kontraktor
                                                            </a>
                                                            <a href="{{ route('contact') }}"
                                                                class="tf-btn btn-large fw-semibold ttp-btn-outline-light">
                                                                Hubungi Kami
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="slider-wrap">
                                    <div class="image">
                                        <img src="{{ asset('customer_img/ex-slider/3.png') }}"
                                            data-src="{{ asset('customer_img/ex-slider/3.png') }}"
                                            alt="Committed to Excellence" class="lazyload">
                                    </div>
                                    <div class="box-content">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-11 col-sm-9 col-xl-6">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fw-semibold body-text font-7 text-yellow">
                                                                INTEGRITY &amp; EXCELLENCE
                                                            </div>
                                                            <div class="heading font-7 fade-item fade-item-1 fw-bold display-slider text-white">
                                                                Spare Part Original &amp; Teknisi Berpengalaman
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3 d-flex flex-wrap gap-2">
                                                            <a href="{{ route('layanan.perbaikan') }}"
                                                                class="tf-btn btn-large fw-semibold animate-btn btn-web border-0">
                                                                Perbaikan &amp; Servis
                                                            </a>
                                                            <a href="{{ route('about') }}"
                                                                class="tf-btn btn-large fw-semibold ttp-btn-outline-light">
                                                                Tentang Kami
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap-pagination">
                            <div class="container">
                                <div class="sw-dots style-dark sw-pagination-slider justify-content-center"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Slider -->
@endsection

@section('description')
    <!-- Compact Trust Metrics Bar -->
    <section class="ttp-trust-section ttp-reveal">
        <div class="container">
            <div class="ttp-trust-bar">
                <div class="ttp-trust-item">
                    <span class="ttp-trust-num">2019</span>
                    <span class="ttp-trust-label">Berdiri &amp; Terpercaya</span>
                </div>
                <div class="ttp-trust-item">
                    <span class="ttp-trust-num">4 Sektor</span>
                    <span class="ttp-trust-label">Konstruksi, Tambang, Agro, Forestry</span>
                </div>
                <div class="ttp-trust-item">
                    <span class="ttp-trust-num">{{ $totalProducts ?? 0 }}+</span>
                    <span class="ttp-trust-label">Produk &amp; Unit Siap Kirim</span>
                </div>
                <div class="ttp-trust-item">
                    <span class="ttp-trust-num">{{ $totalCategories ?? 0 }} Kategori</span>
                    <span class="ttp-trust-label">Spare Part &amp; Alat Berat</span>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('categories-ex15')
    <!-- 5 Layanan Utama -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">SOLUSI TERINTEGRASI</span>
                    <h2 class="ttp-heading">Layanan Utama Kami</h2>
                </div>
                <a href="{{ route('contact') }}" class="ttp-link-more">Konsultasi Gratis &rarr;</a>
            </div>

            <div class="kategori-grid">
                <a href="{{ route('product.index') }}" class="kategori-card text-decoration-none">
                    <img src="{{ asset('customer_img/ex12-section/categories1.png') }}" alt="Beli Produk & Spare Part">
                    <div class="kategori-info">
                        <div class="kategori-title">Produk &amp; Spare Part</div>
                        <div class="kategori-desc">Penjualan alat berat &amp; suku cadang original bergaransi</div>
                    </div>
                </a>

                <a href="{{ route('layanan.rental') }}" class="kategori-card text-decoration-none">
                    <img src="{{ asset('customer_img/ex-picture/eska1.png') }}" alt="Rental Alat Berat">
                    <div class="kategori-info">
                        <div class="kategori-title">Rental Alat Berat</div>
                        <div class="kategori-desc">Sewa unit harian, bulanan, hingga kontrak proyek</div>
                    </div>
                </a>

                <a href="{{ route('layanan.perbaikan') }}" class="kategori-card text-decoration-none">
                    <img src="{{ asset('customer_img/ex12-section/categories2.png') }}" alt="Perbaikan & Service">
                    <div class="kategori-info">
                        <div class="kategori-title">Perbaikan &amp; Servis</div>
                        <div class="kategori-desc">Overhaul, maintenance berkala &amp; field service</div>
                    </div>
                </a>

                <a href="{{ route('layanan.kontraktor') }}" class="kategori-card text-decoration-none">
                    <img src="{{ asset('customer_img/ex12-section/categories3.png') }}" alt="Jasa Kontraktor">
                    <div class="kategori-info">
                        <div class="kategori-title">Jasa Kontraktor</div>
                        <div class="kategori-desc">Pekerjaan forestry, agribisnis &amp; infrastruktur</div>
                    </div>
                </a>

                <a href="{{ route('layanan.transportasi') }}" class="kategori-card text-decoration-none">
                    <img src="{{ asset('customer_img/ex-home/logistic.png') }}" alt="Transportasi & Logistik">
                    <div class="kategori-info">
                        <div class="kategori-title">Transportasi</div>
                        <div class="kategori-desc">Mobilisasi alat berat &amp; hauling material proyek</div>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection

@section('description-2')
    <!-- Produk Unggulan (Live Sync dari Admin / DB) -->
    @if (!empty($featuredProducts) && $featuredProducts->isNotEmpty())
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">KATALOG TERBARU</span>
                    <h2 class="ttp-heading">Produk &amp; Spare Part Pilihan</h2>
                </div>
                <a href="{{ route('product.index') }}" class="ttp-link-more">Lihat Semua Produk &rarr;</a>
            </div>

            <div class="row g-3 g-md-4">
                @foreach ($featuredProducts as $dp)
                    @php
                        $imagePath = isset($dp->images[0]) ? asset('storage/' . $dp->images[0]) : asset('customer_img/ex-product/sparepart/1.png');
                        $price = $dp->price;
                        $discount = $dp->discount?->percent ?? 0;
                        $finalPrice = $discount ? $price - ($price * $discount / 100) : $price;
                    @endphp
                    <div class="col-6 col-lg-3">
                        <div class="ttp-unit-card h-100">
                            <a href="{{ route('product.show', $dp->id) }}" class="ttp-unit-img-wrap">
                                <img src="{{ $imagePath }}" alt="{{ $dp->name }}">
                                @if ($dp->category)
                                    <span class="ttp-unit-badge">{{ $dp->category->name }}</span>
                                @endif
                                @if ($discount)
                                    <span class="ttp-unit-disc">{{ $discount }}% OFF</span>
                                @endif
                            </a>
                            <div class="ttp-unit-body">
                                <h6 class="ttp-unit-name mb-1">
                                    <a href="{{ route('product.show', $dp->id) }}">{{ $dp->name }}</a>
                                </h6>
                                <div class="mt-auto pt-2">
                                    <div class="fw-bold" style="color: #0d8ecf; font-size: 15px;">
                                        Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                    </div>
                                    @if ($discount)
                                        <small class="text-muted text-decoration-line-through">
                                            Rp {{ number_format($price, 0, ',', '.') }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@section('our-works')
    <!-- Our Works & Vision Compact -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">DOKUMENTASI OPERASIONAL</span>
                    <h2 class="ttp-heading">Our Works</h2>
                </div>
                <a href="{{ route('about') }}" class="ttp-link-more">Profil Perusahaan &rarr;</a>
            </div>

            <div class="our-works-photo mt-2">
                <img src="{{ asset('customer_img/ex-home/ourworks.png') }}" alt="Our Work Showcase" class="our-works-image rounded-4">
            </div>
        </div>
    </section>
@endsection

@section('grid-collection-ex12')
    <!-- Partner & Brand Strip -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">DUKUNGAN BRAND &amp; SUPPLIER</span>
                    <h2 class="ttp-heading">Mitra &amp; Merek Terpercaya</h2>
                </div>
            </div>
            <div class="ttp-supplier-grid">
                @for ($i = 1; $i <= 7; $i++)
                    <div class="ttp-supplier-item">
                        <img src="{{ asset('customer_img/ex-supplier/' . $i . '.png') }}" alt="Supplier {{ $i }}" loading="lazy">
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Executive CTA Banner -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Siap Mendukung Proyek Anda Hari Ini</h3>
                    <p class="mb-0 text-white-50 small">
                        PT. Tri Tunggal Perdana — Mitra andal untuk konstruksi, pertambangan, agribisnis, dan kehutanan.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin berkonsultasi mengenai layanan & produk.') }}"
                       target="_blank" rel="noopener noreferrer" class="tf-btn ttp-btn-yellow border-0">
                        <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                    </a>
                    <a href="{{ route('contact') }}" class="tf-btn ttp-btn-outline-light">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </section>
@endsection
