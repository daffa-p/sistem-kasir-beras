<?php

namespace App\Navigation;

use App\Contracts\Navigation\NavigationProvider;
use App\Enums\UserRole;

final class AdminNavigationProvider implements NavigationProvider
{
    public function supports(UserRole $role): bool
    {
        return $role === UserRole::Admin;
    }

    public function items(): array
    {
        return [
            new NavigationItem('Dashboard Admin', route('admin.dashboard'), 'bi bi-speedometer2', 'admin.dashboard'),
            new NavigationItem('Manajemen Stok', route('admin.stok.index'), 'bi bi-arrow-left-right', 'admin.stok.*'),
            new NavigationItem('Riwayat Stok', route('admin.riwayat-stok.index'), 'bi bi-clock-history', 'admin.riwayat-stok.*'),
            new NavigationItem('Manajemen Pengguna', route('admin.pengguna.index'), 'bi bi-people', 'admin.pengguna.*'),
        ];
    }
}
