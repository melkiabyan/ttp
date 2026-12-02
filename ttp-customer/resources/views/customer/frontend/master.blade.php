<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="id-ID" lang="id-ID">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'PT. Tri Tunggal Perdana — Heavy Equipment, Spare Parts & Contractor')</title>
    <meta name="author" content="PT. Tri Tunggal Perdana">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="description"
        content="@yield('meta_description', 'PT. Tri Tunggal Perdana — Solusi profesional alat berat, spare part original, perawatan, sewa unit, dan jasa kontraktor untuk konstruksi, pertambangan, agribisnis, dan kehutanan.')">

    <!-- OpenGraph / WhatsApp Link Preview -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="PT. Tri Tunggal Perdana">
    <meta property="og:title" content="@yield('title', 'PT. Tri Tunggal Perdana — Heavy Equipment, Spare Parts & Contractor')">
    <meta property="og:description" content="@yield('meta_description', 'Solusi profesional alat berat, spare part original, rental unit, perbaikan, transportasi, dan jasa kontraktor di Pekanbaru & seluruh Indonesia.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('customer_img/topbar/logo-fix.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'PT. Tri Tunggal Perdana — Heavy Equipment, Spare Parts & Contractor')">
    <meta name="twitter:description" content="@yield('meta_description', 'Solusi profesional alat berat, spare part original, rental unit, perbaikan, dan jasa kontraktor.')">
    <meta name="twitter:image" content="@yield('og_image', asset('customer_img/topbar/logo-fix.png'))">

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('customer_assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('customer_assets/fonts/font-icons.css') }}">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('customer_assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer_assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer_assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customer_assets/css/styles.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customer_assets/css/custom-styles.css') }}?v={{ filemtime(public_path('customer_assets/css/custom-styles.css')) }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('customer_img/topbar/logo-fix.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('customer_img/topbar/logo-fix.png') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <!-- Scroll Top -->
    <button id="goTop" aria-label="Kembali ke atas">
        <span class="border-progress"></span>
        <span class="icon icon-arrow-right"></span>
    </button>

    <!-- Floating WhatsApp Button (Synced with Active Admin WA) -->
    <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menanyakan produk / layanan Anda.') }}"
       target="_blank" rel="noopener noreferrer"
       class="ttp-wa-float" aria-label="Chat WhatsApp PT. Tri Tunggal Perdana">
        <i class="fab fa-whatsapp"></i>
        <span class="ttp-wa-float-text">Chat Sales</span>
    </a>

    <!-- Preload -->
    <div class="preload preload-container">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>

    @if (session('success') || session('error'))
        <div class="ttp-toast-wrap" id="ttpToast">
            <div class="ttp-toast {{ session('error') ? 'ttp-toast-error' : 'ttp-toast-success' }}">
                <i class="fas {{ session('error') ? 'fa-circle-exclamation' : 'fa-circle-check' }}"></i>
                <span>{{ session('success') ?? session('error') }}</span>
                <button type="button" class="ttp-toast-close" onclick="document.getElementById('ttpToast').remove()" aria-label="Tutup">&times;</button>
            </div>
        </div>
    @endif

    <div id="wrapper">
        @include('customer.frontend.layout.header-ex15')

        <main class="main-content">
            <!-- Home -->
            @yield('slider-ex15')
            @yield('description')
            @yield('categories-ex15')
            @yield('description-2')
            @yield('our-works')
            @yield('grid-collection-ex12')

            <!-- About Page -->
            @yield('about')

            <!-- Contact Page -->
            @yield('contact')

            <!-- Product -->
            @yield('running-text')
            @yield('slider-product')
            @yield('main-product2')

            <!-- Product Detail -->
            @yield('product-detail')

            <!-- Checkout -->
            @yield('checkout')

            <!-- Generic Page -->
            @yield('content')
        </main>

        @include('customer.frontend.layout.footer')
    </div>

    <!-- Shopping Cart Offcanvas -->
    @include('customer.frontend.modal.shoppingCart')

    <!-- Mobile Navigation Offcanvas (Android / Mobile Friendly) -->
    <div class="offcanvas offcanvas-start canvas-mb ttp-mobile-drawer" id="mobileMenu" tabindex="-1" aria-labelledby="mobileMenuLabel">
        <div class="ttp-mobile-drawer-header">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2">
                <img src="{{ asset('customer_img/topbar/logo-fix.png') }}" alt="PT. Tri Tunggal Perdana" style="height: 36px; width: auto;">
            </a>
            <button type="button" class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>

        <div class="mb-canvas-content">
            <div class="mb-body">
                <form action="{{ route('product.index') }}" method="GET" class="ttp-mobile-search mb-3">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari spare part atau alat berat..." required>
                    <button type="submit" aria-label="Cari"><i class="icon icon-search"></i></button>
                </form>

                <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                    <li class="nav-mb-item">
                        <a href="{{ route('home') }}" class="mb-menu-link {{ request()->routeIs('home', 'customer.home') ? 'active' : '' }}">
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-mb-item">
                        <a href="#dropdown-menu-layanan" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="false" aria-controls="dropdown-menu-layanan">
                            <span>Layanan &amp; Produk</span>
                            <span class="btn-open-sub"></span>
                        </a>
                        <div id="dropdown-menu-layanan" class="collapse">
                            <ul class="sub-nav-menu">
                                <li><a href="{{ route('product.index') }}" class="sub-nav-link">Beli Produk &amp; Spare Part</a></li>
                                <li><a href="{{ route('layanan.perbaikan') }}" class="sub-nav-link">Perbaikan &amp; Service</a></li>
                                <li><a href="{{ route('layanan.rental') }}" class="sub-nav-link">Rental Alat Berat</a></li>
                                <li><a href="{{ route('layanan.kontraktor') }}" class="sub-nav-link">Jasa Kontraktor</a></li>
                                <li><a href="{{ route('layanan.transportasi') }}" class="sub-nav-link">Transportasi &amp; Logistik</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-mb-item">
                        <a href="{{ route('about') }}" class="mb-menu-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <span>About</span>
                        </a>
                    </li>
                    <li class="nav-mb-item">
                        <a href="{{ route('contact') }}" class="mb-menu-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <span>Contact</span>
                        </a>
                    </li>
                    <li class="nav-mb-item">
                        <a href="{{ route('checkout') }}" class="mb-menu-link {{ request()->routeIs('checkout', 'cart.index') ? 'active' : '' }}">
                            <span>Checkout</span>
                        </a>
                    </li>
                </ul>

                <div class="group-icon mt-4">
                    <a href="#shoppingCart" data-bs-toggle="offcanvas" class="site-nav-icon w-100 justify-content-center">
                        <i class="icon icon-cart"></i>
                        Lihat Keranjang ({{ $cart?->items->sum('quantity') ?? 0 }})
                    </a>
                </div>

                <div class="mb-other-content mt-4">
                    <div class="mb-notice">
                        <a href="{{ route('contact') }}" class="text-need">Butuh Penawaran Proyek?</a>
                    </div>
                    <ul class="mb-info">
                        <li>Alamat: Jl. Flamboyan I, Delima, Kec. Tampan, Kota Pekanbaru, Riau</li>
                        <li>Email: <b>sales@tritunggalperdana.com</b></li>
                        <li>Telepon: <b>{{ $activeWaDisplay }}</b></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript -->
    <script src="{{ asset('customer_assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/carousel.js') }}"></script>
    <script src="{{ asset('customer_assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/lazysize.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/count-down.js') }}"></script>
    <script src="{{ asset('customer_assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/multiple-modal.js') }}"></script>
    <script src="{{ asset('customer_assets/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/shop.js') }}"></script>
    <script src="{{ asset('customer_assets/js/drift.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/photoswipe-lightbox.umd.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/photoswipe.umd.min.js') }}"></script>
    <script src="{{ asset('customer_assets/js/zoom.js') }}"></script>
    <script src="{{ asset('customer_assets/js/main.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('ttpToast');
            if (toast) {
                setTimeout(() => {
                    toast.classList.add('ttp-toast-hide');
                    setTimeout(() => toast.remove(), 350);
                }, 3500);
            }
        });
    </script>
</body>

</html>
