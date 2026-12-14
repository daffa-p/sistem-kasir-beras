@php
    $role = \App\Enums\UserRole::fromNormalized(Auth::user()->role);

    if ($role === null) {
        throw new \UnexpectedValueException('Role pengguna tidak valid untuk navigasi.');
    }

    $navigationItems = app(\App\Navigation\NavigationMenu::class)->forRole($role);
@endphp

<nav class="nav flex-column mt-2">
    <div class="rice-nav-label">Menu {{ $role->label() }}</div>
    @foreach ($navigationItems as $item)
        <a href="{{ $item->url }}"
           class="nav-link {{ $item->activeRoute !== null && request()->routeIs($item->activeRoute) ? 'active' : '' }}">
            <i class="{{ $item->icon }}"></i> {{ $item->label }}
        </a>
    @endforeach

    <div class="rice-nav-label">Akun</div>
    <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
        <i class="bi bi-person-gear"></i> Profil Pengguna
    </a>
</nav>
