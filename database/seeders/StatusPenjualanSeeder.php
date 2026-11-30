<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach (['Berhasil', 'Batal'] as $status) {
            DB::table('status_penjualan')->updateOrInsert(
                ['nama_status' => $status],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}