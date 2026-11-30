<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
            SupplierSeeder::class,
            KategoriBerasSeeder::class,
            StatusPenjualanSeeder::class,
            MetodePembayaranSeeder::class,
            BerasSeeder::class,
            TransaksiAwalSeeder::class,
        ]);
    }
}