<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $users = [
            [
                'nama'        => 'Administrator Toko',
                'username'    => 'admin',
                'password'    => Hash::make('Admin123!'),
                'role'        => 'admin',
                'status_akun' => 'aktif',
                'no_telp'     => '081234567801',
                'foto_profil' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nama'        => 'Budi Kasir',
                'username'    => 'kasir',
                'password'    => Hash::make('Kasir123!'),
                'role'        => 'kasir',
                'status_akun' => 'aktif',
                'no_telp'     => '081234567802',
                'foto_profil' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nama'        => 'Bapak Pemilik Toko',
                'username'    => 'pemilik',
                'password'    => Hash::make('Pemilik123!'),
                'role'        => 'pemilik',
                'status_akun' => 'aktif',
                'no_telp'     => '081234567803',
                'foto_profil' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nama'        => 'Kasir Nonaktif',
                'username'    => 'kasir_nonaktif',
                'password'    => Hash::make('Kasir123!'),
                'role'        => 'kasir',
                'status_akun' => 'nonaktif',
                'no_telp'     => '081234567804',
                'foto_profil' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($users as $user) {
            DB::table('pengguna')->updateOrInsert(
                ['username' => $user['username']],
                $user
            );
        }
    }
}