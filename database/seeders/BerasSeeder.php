<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BerasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $supplierId = DB::table('supplier')->value('id_supplier');
        $kategoriPremium = DB::table('kategori_beras')->where('nama_kategori', 'Premium')->value('id_kategori');
        $kategoriMedium = DB::table('kategori_beras')->where('nama_kategori', 'Medium')->value('id_kategori');
        $kategoriOrganik = DB::table('kategori_beras')->where('nama_kategori', 'Organik & Khusus')->value('id_kategori');

        if (!$supplierId || !$kategoriPremium) {
            return;
        }

        $products = [
            [
                'id_supplier'  => $supplierId,
                'id_kategori'  => $kategoriPremium,
                'nama_beras'   => 'Beras Pandan Wangi',
                'harga_per_kg' => 17500.00,
                'stok_kg'      => 250.00,
                'foto'         => null,
                'status_beras' => 'aktif',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id_supplier'  => $supplierId,
                'id_kategori'  => $kategoriMedium,
                'nama_beras'   => 'Beras Setra Ramos',
                'harga_per_kg' => 14500.00,
                'stok_kg'      => 400.00,
                'foto'         => null,
                'status_beras' => 'aktif',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id_supplier'  => $supplierId,
                'id_kategori'  => $kategoriOrganik,
                'nama_beras'   => 'Beras Merah Organik',
                'harga_per_kg' => 21000.00,
                'stok_kg'      => 8.00,
                'foto'         => null,
                'status_beras' => 'aktif',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($products as $item) {
            DB::table('beras')->updateOrInsert(
                ['nama_beras' => $item['nama_beras']],
                $item
            );
        }
    }
}