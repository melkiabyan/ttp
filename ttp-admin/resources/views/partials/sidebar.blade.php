<aside class="ttp-sidebar" id="ttpSidebar">
    <div class="ttp-sidebar-brand">
        <img src="{{ asset('assets/img/only-logo.png') }}" alt="Logo TTP" class="ttp-brand-logo">
        <div>
            <div class="ttp-brand-title">ADMIN TTP</div>
            <div class="ttp-brand-sub">TRI TUNGGAL PERDANA</div>
        </div>
    </div>

    <nav class="ttp-sidebar-nav">
        <div class="ttp-nav-section">Ringkasan</div>
        <a class="ttp-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <div class="ttp-nav-section">Katalog &amp; Promo</div>
        <a class="ttp-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
            <i class="fas fa-boxes-stacked"></i>
            <span>Produk &amp; Alat Berat</span>
        </a>
        <a class="ttp-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
            <i class="fas fa-tags"></i>
            <span>Kategori</span>
        </a>
        <a class="ttp-nav-link {{ request()->routeIs('discounts.*') ? 'active' : '' }}" href="{{ route('discounts.index') }}">
            <i class="fas fa-percent"></i>
            <span>Diskon &amp; Promo</span>
        </a>

        <div class="ttp-nav-section">Transaksi</div>
        <a class="ttp-nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
            <i class="fas fa-receipt"></i>
            <span>Orders &amp; Pengiriman</span>
            @if (($pendingOrdersCount ?? 0) > 0)
                <span class="badge rounded-pill ms-auto fw-bold"
                      style="background-color: #e5c010; color: #1a2a45; font-size: 11px;">
                    {{ $pendingOrdersCount }}
                </span>
            @endif
        </a>
        <a class="ttp-nav-link {{ request()->routeIs('carts.*') ? 'active' : '' }}" href="{{ route('carts.index') }}">
            <i class="fas fa-cart-shopping"></i>
            <span>Keranjang Aktif</span>
        </a>

        <div class="ttp-nav-section">Operasional</div>
        <a class="ttp-nav-link {{ request()->routeIs('layanans.*') ? 'active' : '' }}" href="{{ route('layanans.index') }}">
            <i class="fas fa-truck-monster"></i>
            <span>Layanan &amp; Kontraktor</span>
        </a>
        <a class="ttp-nav-link {{ request()->routeIs('whatsapp.*') ? 'active' : '' }}" href="{{ route('whatsapp.index') }}">
            <i class="fab fa-whatsapp"></i>
            <span>Nomor WhatsApp</span>
        </a>
        @if (auth()->user()?->role === 'Super Admin')
            <a class="ttp-nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}" href="{{ route('accounts.index') }}">
                <i class="fas fa-users-gear"></i>
                <span>Manajemen Akun</span>
            </a>
        @endif
    </nav>

    <div class="ttp-sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
            <span>Terhubung: <strong>ecomerce_db</strong></span>
        </div>
    </div>
</aside>
