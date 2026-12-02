<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBerasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            [
                'nama_kategori' => 'Premium',
                'deskripsi'     => 'Beras kualitas premium pulen dan bersih',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Medium',
                'deskripsi'     => 'Beras harian kualitas medium ekonomis',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Organik & Khusus',
                'deskripsi'     => 'Beras merah, ketan, dan varian khusus',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('kategori_beras')->updateOrInsert(
                ['nama_kategori' => $category['nama_kategori']],
                $category
            );
        }
    }
}