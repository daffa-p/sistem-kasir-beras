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
            new NavigationItem('Data Beras', '#', 'bi bi-box-seam'),
            new NavigationItem('Manajemen Stok', '#', 'bi bi-arrow-left-right'),
            new NavigationItem('Data Supplier', '#', 'bi bi-truck'),
            new NavigationItem('Manajemen Pengguna', route('admin.pengguna.index'), 'bi bi-people', 'admin.pengguna.*'),
        ];
    }
}
