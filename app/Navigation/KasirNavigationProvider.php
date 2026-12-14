<?php

namespace App\Navigation;

use App\Contracts\Navigation\NavigationProvider;
use App\Enums\UserRole;

final class KasirNavigationProvider implements NavigationProvider
{
    public function supports(UserRole $role): bool
    {
        return $role === UserRole::Kasir;
    }

    public function items(): array
    {
        return [
            new NavigationItem('Dashboard Kasir', route('kasir.dashboard'), 'bi bi-speedometer2', 'kasir.dashboard'),
            new NavigationItem('Transaksi Penjualan', route('kasir.transaksi'), 'bi bi-cart-plus', 'kasir.transaksi*'),
            new NavigationItem('Riwayat Transaksi', route('kasir.riwayat'), 'bi bi-clock-history', 'kasir.riwayat'),
        ];
    }
}
