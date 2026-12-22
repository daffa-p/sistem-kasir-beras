<?php

namespace App\Navigation;

use App\Contracts\Navigation\NavigationProvider;
use App\Enums\UserRole;

final class PemilikNavigationProvider implements NavigationProvider
{
    public function supports(UserRole $role): bool
    {
        return $role === UserRole::Pemilik;
    }

    public function items(): array
    {
        return [
            new NavigationItem('Dashboard Pemilik', route('pemilik.dashboard'), 'bi bi-speedometer2', 'pemilik.dashboard'),
            new NavigationItem('Laporan Otomatis', '#', 'bi bi-file-earmark-bar-graph'),
        ];
    }
}
