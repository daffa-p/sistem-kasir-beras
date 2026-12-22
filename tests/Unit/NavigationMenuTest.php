<?php

namespace Tests\Unit;

use App\Contracts\Navigation\NavigationProvider;
use App\Enums\UserRole;
use App\Navigation\NavigationItem;
use App\Navigation\NavigationMenu;
use LogicException;
use Mockery;
use Tests\TestCase;

class NavigationMenuTest extends TestCase
{
    public function test_container_resolves_the_menu_for_each_role(): void
    {
        $menu = app(NavigationMenu::class);

        $this->assertSame('admin.dashboard', $menu->forRole(UserRole::Admin)[0]->activeRoute);
        $this->assertSame('kasir.dashboard', $menu->forRole(UserRole::Kasir)[0]->activeRoute);
        $this->assertSame('pemilik.dashboard', $menu->forRole(UserRole::Pemilik)[0]->activeRoute);
    }

    public function test_admin_stock_navigation_uses_the_registered_routes(): void
    {
        $items = collect(app(NavigationMenu::class)->forRole(UserRole::Admin));

        $this->assertSame(
            route('admin.stok.index'),
            $items->firstWhere('label', 'Manajemen Stok')->url,
        );
        $this->assertSame(
            route('admin.riwayat-stok.index'),
            $items->firstWhere('label', 'Riwayat Stok')->url,
        );
    }

    public function test_missing_provider_throws_an_explicit_exception(): void
    {
        $menu = new NavigationMenu([]);

        $this->expectException(LogicException::class);

        $menu->forRole(UserRole::Admin);
    }

    public function test_ambiguous_providers_throw_an_explicit_exception(): void
    {
        $menu = new NavigationMenu([
            $this->providerSupporting(UserRole::Admin),
            $this->providerSupporting(UserRole::Admin),
        ]);

        $this->expectException(LogicException::class);

        $menu->forRole(UserRole::Admin);
    }

    private function providerSupporting(UserRole $supportedRole): NavigationProvider
    {
        $provider = Mockery::mock(NavigationProvider::class);
        $provider->shouldReceive('supports')->andReturnUsing(
            fn (UserRole $role): bool => $role === $supportedRole,
        );
        $provider->shouldReceive('items')->andReturn([
            new NavigationItem('Test', '/', 'bi bi-house'),
        ]);

        return $provider;
    }
}
