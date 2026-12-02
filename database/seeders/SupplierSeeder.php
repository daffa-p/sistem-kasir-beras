<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $suppliers = [
            [
                'nama_supplier' => 'CV. Tani Sejahtera',
                'alamat'        => 'Jl. Raya Cianjur No. 45, Cianjur',
                'no_telp'       => '081122334401',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_supplier' => 'UD. Beras Makmur',
                'alamat'        => 'Jl. Pahlawan No. 18, Karawang',
                'no_telp'       => '081122334402',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_supplier' => 'PT. Pangan Nusantara',
                'alamat'        => 'Jl. Industri No. 92, Subang',
                'no_telp'       => '081122334403',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        foreach ($suppliers as $supplier) {
            DB::table('supplier')->updateOrInsert(
                ['nama_supplier' => $supplier['nama_supplier']],
                $supplier
            );
        }
    }
}