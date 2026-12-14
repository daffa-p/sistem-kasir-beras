<header class="rice-topbar d-flex align-items-center justify-content-between gap-3 sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-success btn-sm d-md-none" type="button" data-sidebar-toggle aria-label="Buka menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h5 class="mb-0 fw-bold text-dark">@yield('header_title', 'Dashboard')</h5>
            <small class="text-muted">@yield('header_subtitle', now()->translatedFormat('l, d F Y'))</small>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="rice-search-box d-none d-lg-flex align-items-center gap-2">
            <i class="bi bi-search text-muted small"></i>
            <input type="text" placeholder="Cari data beras atau transaksi...">
        </div>

        <span class="badge badge-soft-success px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1">
            <i class="bi bi-calendar3"></i> {{ now()->format('d M Y | H:i') }}
        </span>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle"
               data-bs-toggle="dropdown">
                <span class="fw-semibold small d-none d-sm-inline">{{ Auth::user()->nama ?? 'Akun' }}</span>
                <span class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center fw-bold"
                      style="width: 36px; height: 36px;">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li class="px-3 py-1">
                    <div class="small fw-bold">{{ Auth::user()->nama ?? 'Pengguna' }}</div>
                    <div class="text-muted small text-capitalize">{{ Auth::user()->role ?? '' }}</div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('profil.index') }}">
                        <i class="bi bi-person me-2 text-success"></i>Profil Pengguna
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
