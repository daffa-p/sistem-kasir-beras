<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_profile_share_the_same_admin_sidebar_links(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Navigasi',
            'username' => 'admin-navigasi',
            'password' => Hash::make('password-test'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);
        $this->actingAs($admin);

        $dashboard = $this->get(route('admin.dashboard'))->assertOk();
        $profil = $this->get(route('profil.index'))->assertOk();
        $manajemenStok = $this->get(route('admin.stok.index'))->assertOk();
        $riwayatStok = $this->get(route('admin.riwayat-stok.index'))->assertOk();

        foreach ([
            route('admin.stok.index'),
            route('admin.riwayat-stok.index'),
        ] as $url) {
            $dashboard->assertSee('href="'.$url.'"', false);
            $profil->assertSee('href="'.$url.'"', false);
            $manajemenStok->assertSee('href="'.$url.'"', false);
            $riwayatStok->assertSee('href="'.$url.'"', false);
        }

        $dashboard->assertSee('id="riceSidebar"', false);
        $profil->assertSee('id="riceSidebar"', false);
        $manajemenStok->assertSee('id="riceSidebar"', false);
        $riwayatStok->assertSee('id="riceSidebar"', false);
    }
}
