<header class="ttp-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light d-lg-none border" type="button" onclick="toggleSidebar()" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <h1 class="ttp-page-heading">@yield('page_title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3">
        <a href="{{ config('app.customer_url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-3 d-none d-sm-inline-flex align-items-center gap-2">
            <i class="fas fa-external-link-alt"></i>
            <span>Website Customer</span>
        </a>

        <div class="dropdown">
            <button class="btn btn-light border rounded-3 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white"
                      style="width: 28px; height: 28px; background-color: #0d8ecf; font-size: 12px;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
                <span class="d-none d-md-inline fw-semibold" style="font-size: 13px;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-muted" style="font-size: 12px;">{{ auth()->user()->email ?? '' }}</div>
                </li>
                <li>
                    <a class="dropdown-item small py-2" href="{{ config('app.customer_url') }}" target="_blank">
                        <i class="fas fa-globe me-2 text-primary"></i>Buka Toko Customer
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item small py-2 text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
