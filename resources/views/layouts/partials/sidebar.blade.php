<aside id="riceSidebar" class="rice-sidebar d-flex flex-column justify-content-between">
    <div>
        <div class="rice-brand d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="rice-brand-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.5 4.5C12.1 4.7 7.1 7.1 6.2 12.1c-.5 2.8 1.2 5.1 3.7 5.1 5.6 0 8.5-6.2 8.6-12.7Z" fill="currentColor" opacity=".95"/>
                        <path d="M5 19.5c2.4-4.2 5.5-6.7 9.8-9.3" stroke="#DCEFE4" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <div class="fw-bold lh-1 fs-6">Kasir Beras</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Toko Beras &amp; Inventori</small>
                </div>
            </div>
            <button class="btn btn-sm text-white d-md-none" type="button" data-sidebar-toggle aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        @include('layouts.partials.navigation')
    </div>

    <div class="p-3 border-top border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center fw-bold text-white"
                 style="width: 34px; height: 34px; font-size: 0.85rem;">
                {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="small fw-semibold text-truncate">{{ Auth::user()->nama ?? 'Pengguna' }}</div>
                <div class="text-white-50 text-capitalize" style="font-size: 0.72rem;">
                    {{ Auth::user()->role ?? '-' }}
                </div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-1">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</aside>
