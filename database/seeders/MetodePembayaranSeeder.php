<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach (['Tunai', 'Transfer', 'QRIS'] as $metode) {
            DB::table('metode_pembayaran')->updateOrInsert(
                ['nama_metode' => $metode],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}