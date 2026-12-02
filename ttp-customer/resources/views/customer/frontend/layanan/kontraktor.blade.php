@extends('customer.frontend.master')

@section('title', 'Jasa Kontraktor — PT. Tri Tunggal Perdana')

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Jasa Kontraktor</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.92) 0%, rgba(13,142,207,0.78) 100%), url('{{ asset('customer_img/konst1.jpg') }}');">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">CONTRACTING &amp; FIELD OPERATIONS</span>
                        <h1 class="ttp-hero-title">Jasa Kontraktor Kehutanan, Agribisnis &amp; Infrastruktur</h1>
                        <p class="ttp-hero-desc">
                            Kami mengeksekusi pekerjaan lapangan secara terukur dengan dukungan armada sendiri, tim supervisi berpengalaman, serta komitmen penuh pada keselamatan kerja (QHES) dan ketepatan target.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin berdiskusi terkait kebutuhan Jasa Kontraktor.') }}"
                               target="_blank" rel="noopener noreferrer" class="tf-btn btn-web border-0">
                                <i class="fab fa-whatsapp me-2"></i>Diskusikan Proyek
                            </a>
                            <a href="{{ route('about') }}" class="tf-btn ttp-btn-outline-light">Profil Perusahaan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bidang Kontraktor (Live dari Database / Admin) -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">SPESIALISASI PEKERJAAN</span>
                    <h2 class="ttp-heading">Bidang Jasa Kontraktor</h2>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($kontraktors as $kon)
                    <div class="col-12 col-lg-6">
                        <div class="ttp-contractor-card h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h4 class="fw-bold mb-0" style="color: #1a2a45;">{{ $kon->jenis_kontraktor }}</h4>
                                <span class="ttp-pill-tag">{{ $kon->layanan->jenis_layanan ?? 'Kontraktor' }}</span>
                            </div>
                            <p class="small text-muted mb-3">
                                {{ $kon->description ?: 'Pelaksanaan pekerjaan lapangan profesional dengan manajemen alat berat, produktivitas terpantau, dan standar keselamatan kerja tinggi.' }}
                            </p>

                            @if ($kon->details->isNotEmpty())
                                <div class="small fw-semibold mb-2" style="color: #0d8ecf;">Lingkup Pekerjaan:</div>
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    @foreach ($kon->details as $det)
                                        <span class="ttp-scope-chip"><i class="fas fa-check me-1"></i>{{ $det->detail }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto pt-3 border-top">
                                <a href="{{ route('contact', ['layanan' => 'Jasa Kontraktor - ' . $kon->jenis_kontraktor]) }}" class="ttp-link-more small">
                                    Ajukan penawaran {{ $kon->jenis_kontraktor }} &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="ttp-empty-box">Data bidang kontraktor sedang diperbarui.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Dokumentasi Proyek -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-section-head">
                <div>
                    <span class="ttp-kicker">REKAM JEJAK</span>
                    <h2 class="ttp-heading">Dokumentasi Pekerjaan Lapangan</h2>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex12-grid/grid1.png') }}" alt="Proyek 1"></div></div>
                <div class="col-12 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex12-grid/grid2.png') }}" alt="Proyek 2"></div></div>
                <div class="col-12 col-md-4"><div class="ttp-gallery-tile"><img src="{{ asset('customer_img/ex12-grid/grid3.png') }}" alt="Proyek 3"></div></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="ttp-cta-banner">
                <div>
                    <h3 class="mb-1 text-white fw-bold">Siap Bermitra untuk Proyek Anda?</h3>
                    <p class="mb-0 text-white-50 small">Hubungi tim kami untuk survei lokasi, rencana kerja, dan penawaran kontrak.</p>
                </div>
                <a href="{{ route('contact', ['layanan' => 'Jasa Kontraktor']) }}" class="tf-btn ttp-btn-yellow border-0">Hubungi Tim Proyek</a>
            </div>
        </div>
    </section>
@endsection
