<?php

namespace Tests\Feature;

use Database\Seeders\KategoriBerasSeeder;
use Database\Seeders\MetodePembayaranSeeder;
use Database\Seeders\PenggunaSeeder;
use Database\Seeders\StatusPenjualanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class TaskThreeSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_seeder_hashes_configured_passwords_and_is_repeatable(): void
    {
        config([
            'seeding.admin_password' => 'admin-test-secret',
            'seeding.demo_password' => 'demo-test-secret',
        ]);

        $this->seed(PenggunaSeeder::class);
        $this->seed(PenggunaSeeder::class);

        $admin = DB::table('pengguna')->where('username', 'admin')->first();
        $kasir = DB::table('pengguna')->where('username', 'kasir')->first();

        $this->assertSame(4, DB::table('pengguna')->count());
        $this->assertTrue(Hash::check('admin-test-secret', $admin->password));
        $this->assertTrue(Hash::check('demo-test-secret', $kasir->password));
        $this->assertNotSame('admin-test-secret', $admin->password);
    }

    public function test_pengguna_seeder_requires_password_configuration(): void
    {
        config([
            'seeding.admin_password' => null,
            'seeding.demo_password' => null,
        ]);

        $this->expectException(RuntimeException::class);

        $this->seed(PenggunaSeeder::class);
    }

    public function test_lookup_seeders_can_be_rerun_without_duplicate_rows(): void
    {
        $this->seed([
            KategoriBerasSeeder::class,
            StatusPenjualanSeeder::class,
            MetodePembayaranSeeder::class,
        ]);
        $this->seed([
            KategoriBerasSeeder::class,
            StatusPenjualanSeeder::class,
            MetodePembayaranSeeder::class,
        ]);

        $this->assertSame(3, DB::table('kategori_beras')->count());
        $this->assertSame(2, DB::table('status_penjualan')->count());
        $this->assertSame(3, DB::table('metode_pembayaran')->count());
    }
}
