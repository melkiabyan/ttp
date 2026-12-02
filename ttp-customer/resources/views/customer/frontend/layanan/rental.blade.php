@extends('customer.frontend.master')

@section('title', 'Rental Alat Berat — PT. Tri Tunggal Perdana')

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Rental Alat Berat</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Banner -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.92) 0%, rgba(13,142,207,0.78) 100%), url('{{ asset('customer_img/ex-picture/eska1.png') }}');">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">LAYANAN PENYEWAAN UNIT</span>
                        <h1 class="ttp-hero-title">Rental Alat Berat Andal untuk Setiap Skala Proyek</h1>
                        <p class="ttp-hero-desc">
                            Tersedia skema sewa harian, mingguan, bulanan, hingga kontrak proyek jangka panjang. Seluruh armada dirawat berkala oleh teknisi internal kami untuk meminimalkan downtime di lapangan.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menanyakan ketersediaan & tarif Rental Alat Berat.') }}"
                               target="_blank" rel="noopener noreferrer" class="tf-btn btn-web border-0">
                                <i class="fab fa-whatsapp me-2"></i>Minta Penawaran Sewa
                            </a>
                            <a href="#daftar-unit" class="tf-btn ttp-btn-outline-light">Lihat Unit Tersedia</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skema & Keunggulan -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="row g-3 g-md-4">
                <div class="col-6 col-lg-3">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-calendar-check"></i></div>
                        <h6 class="ttp-feature-title">Sewa Fleksibel</h6>
                        <p class="ttp-feature-text">Pilihan paket harian, mingguan, bulanan, dan kontrak proyek sesuai jadwal lapangan.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-screwdriver-wrench"></i></div>
                        <h6 class="ttp-feature-title">Unit Terawat</h6>
                        <p class="ttp-feature-text">Inspeksi menyeluruh sebelum mobilisasi serta dukungan mekanik on-site.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-hard-hat"></i></div>
                        <h6 class="ttp-feature-title">Operator Berpengalaman</h6>
                        <p class="ttp-feature-text">Tersedia opsi unit dengan operator bersertifikat dan mematuhi standar K3.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="fas fa-truck-fast"></i></div>
                        <h6 class="ttp-feature-title">Mobilisasi Cepat</h6>
                        <p class="ttp-feature-text">Pengiriman langsung ke lokasi konstruksi, tambang, perkebunan, maupun kehutanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Unit Rental (Live dari Database / Admin) -->
    <section id="daftar-unit" class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">ARMADA TERSEDIA</span>
                    <h2 class="ttp-heading">Unit Siap Sewa</h2>
                </div>
                <a href="{{ route('product.index') }}" class="ttp-link-more">Lihat Semua Katalog &rarr;</a>
            </div>

            @if ($rentalUnits->isEmpty())
                <div class="ttp-empty-box">
                    <p class="mb-2 fw-semibold">Daftar unit sewa sedang diperbarui.</p>
                    <p class="text-muted small mb-3">Hubungi tim kami untuk cek ketersediaan armada terbaru hari ini.</p>
                    <a href="{{ route('contact', ['layanan' => 'Rental Alat Berat']) }}" class="tf-btn btn-web border-0">Hubungi Tim Sales</a>
                </div>
            @else
                <div class="row g-3 g-md-4">
                    @foreach ($rentalUnits as $unit)
                        @php
                            $img = isset($unit->images[0]) ? asset('storage/' . $unit->images[0]) : asset('customer_img/ex-picture/eska1.png');
                            $price = $unit->price;
                            $discount = $unit->discount?->percent ?? 0;
                            $finalPrice = $discount ? $price - ($price * $discount / 100) : $price;
                        @endphp
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="ttp-unit-card h-100">
                                <a href="{{ route('product.show', $unit->id) }}" class="ttp-unit-img-wrap">
                                    <img src="{{ $img }}" alt="{{ $unit->name }}">
                                    <span class="ttp-unit-badge">Siap Sewa</span>
                                    @if ($discount)
                                        <span class="ttp-unit-disc">{{ $discount }}% OFF</span>
                                    @endif
                                </a>
                                <div class="ttp-unit-body">
                                    <div class="small text-muted mb-1">{{ $unit->category->name ?? 'Heavy Equipment' }} &bull; Stok: {{ $unit->stock }} unit</div>
                                    <h5 class="ttp-unit-name">
                                        <a href="{{ route('product.show', $unit->id) }}">{{ $unit->name }}</a>
                                    </h5>
                                    <p class="small text-muted mb-3">{{ Str::limit(strip_tags($unit->description), 95) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <div>
                                            <div class="fw-bold" style="color: #0d8ecf; font-size: 16px;">Rp {{ number_format($finalPrice, 0, ',', '.') }}</div>
                                            @if ($discount)
                                                <small class="text-muted text-decoration-line-through">Rp {{ number_format($price, 0, ',', '.') }}</small>
                                            @endif
                                        </div>
                                        <a href="{{ route('product.show', $unit->id) }}" class="btn btn-sm ttp-btn-sm">Detail Unit</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Galeri Armada -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">DOKUMENTASI ARMADA</span>
                    <h2 class="ttp-heading">Kesiapan Unit Lapangan</h2>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-picture/eska1.png') }}" alt="Excavator 1"></div></div>
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-picture/eska2.png') }}" alt="Excavator 2"></div></div>
                <div class="col-6 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex-picture/eska3.png') }}" alt="Excavator 3"></div></div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Butuh Penawaran Sewa Alat Berat?</h3>
                    <p class="mb-0 text-white-50 small">Kirimkan lokasi proyek, jenis unit, dan durasi sewa untuk estimasi harga terbaik.</p>
                </div>
                <a href="{{ route('contact', ['layanan' => 'Rental Alat Berat']) }}" class="tf-btn ttp-btn-yellow border-0">Konsultasi Sekarang</a>
            </div>
        </div>
    </section>
@endsection
