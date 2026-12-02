<!-- Executive Corporate Header -->
@php
    $cartCount = $cart?->items->sum('quantity') ?? 0;
@endphp
<!-- Slim Utility Bar (Desktop) -->
<div class="ttp-util-bar d-none d-lg-block">
    <div class="container">
        <div class="ttp-util-inner">
            <div class="ttp-util-links">
                <a href="tel:+{{ $activeWaNumber }}"><i class="fas fa-phone-alt"></i> {{ $activeWaDisplay }}</a>
                <span class="ttp-util-sep">|</span>
                <a href="mailto:sales@tritunggalperdana.com"><i class="fas fa-envelope"></i> sales@tritunggalperdana.com</a>
                <span class="ttp-util-sep">|</span>
                <span><i class="fas fa-location-dot"></i> Pekanbaru, Riau</span>
            </div>
            <div class="ttp-util-right">
                <span><i class="far fa-clock"></i> Sen - Sab: 08.00 - 17.00 WIB</span>
                <a href="https://wa.me/{{ $activeWaNumber }}" target="_blank" rel="noopener noreferrer" class="ttp-util-wa">
                    <i class="fab fa-whatsapp"></i> Chat Sales
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Sticky Main Unified Navbar (Always flush at top: 0) -->
<header id="ttpHeader" class="ttp-header">
    <div class="ttp-main-nav">
        <div class="container">
            <div class="ttp-nav-row">
                <!-- Mobile Hamburger -->
                <div class="d-xl-none">
                    <a href="#mobileMenu" class="ttp-mobile-trigger ttp-touch-btn" data-bs-toggle="offcanvas" aria-controls="mobileMenu" aria-label="Buka menu">
                        <i class="fas fa-bars"></i>
                    </a>
                </div>

                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="ttp-nav-brand">
                    <img src="{{ asset('customer_img/topbar/logo-fix.png') }}" alt="PT. Tri Tunggal Perdana" class="ttp-nav-logo">
                </a>

                <!-- Desktop Navigation -->
                <nav class="ttp-desktop-menu d-none d-xl-flex" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}" class="ttp-nav-item {{ request()->routeIs('home', 'customer.home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('product.index') }}" class="ttp-nav-item {{ request()->routeIs('product.*') ? 'active' : '' }}">Produk</a>

                    <div class="ttp-nav-dropdown">
                        <a href="{{ route('layanan.rental') }}" class="ttp-nav-item {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                            Layanan <i class="fas fa-chevron-down ttp-caret"></i>
                        </a>
                        <div class="ttp-dropdown-panel">
                            <a href="{{ route('layanan.rental') }}" class="ttp-dd-link">
                                <i class="fas fa-tractor"></i>
                                <div>
                                    <strong>Rental Alat Berat</strong>
                                    <span>Unit siap sewa harian &amp; bulanan</span>
                                </div>
                            </a>
                            <a href="{{ route('layanan.perbaikan') }}" class="ttp-dd-link">
                                <i class="fas fa-screwdriver-wrench"></i>
                                <div>
                                    <strong>Perbaikan &amp; Servis</strong>
                                    <span>Overhaul &amp; teknisi lapangan</span>
                                </div>
                            </a>
                            <a href="{{ route('layanan.kontraktor') }}" class="ttp-dd-link">
                                <i class="fas fa-helmet-safety"></i>
                                <div>
                                    <strong>Jasa Kontraktor</strong>
                                    <span>Forestry, agro &amp; infrastruktur</span>
                                </div>
                            </a>
                            <a href="{{ route('layanan.transportasi') }}" class="ttp-dd-link">
                                <i class="fas fa-truck-fast"></i>
                                <div>
                                    <strong>Transportasi &amp; Logistik</strong>
                                    <span>Mobilisasi alat &amp; material</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="ttp-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="ttp-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </nav>

                <!-- Search & Cart Actions -->
                <div class="ttp-nav-actions">
                    <form class="ttp-nav-search d-none d-lg-flex" action="{{ route('product.index') }}" method="GET">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari spare part / unit..." aria-label="Cari produk">
                        <button type="submit" aria-label="Cari"><i class="fas fa-search"></i></button>
                    </form>

                    <a href="#shoppingCart" data-bs-toggle="offcanvas" class="ttp-cart-trigger ttp-touch-btn" aria-label="Keranjang belanja">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="d-none d-md-inline">Cart</span>
                        @if ($cartCount > 0)
                            <span class="ttp-cart-pill">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- /Executive Corporate Header -->
