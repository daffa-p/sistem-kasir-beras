<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = $this->requiredPassword('admin_password', 'SEED_ADMIN_PASSWORD');
        $demoPassword = $this->requiredPassword('demo_password', 'SEED_DEMO_PASSWORD');
        $now = now();

        $users = [
            [
                'nama'        => 'Administrator Toko',
                'username'    => 'admin',
                'password'    => Hash::make($adminPassword),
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
                'password'    => Hash::make($demoPassword),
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
                'password'    => Hash::make($demoPassword),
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
                'password'    => Hash::make($demoPassword),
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

    private function requiredPassword(string $key, string $variable): string
    {
        $password = config("seeding.{$key}");

        if (!is_string($password) || trim($password) === '') {
            throw new RuntimeException("Konfigurasi {$variable} wajib diisi sebelum menjalankan seeder pengguna.");
        }

        return $password;
    }
}