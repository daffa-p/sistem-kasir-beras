<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiAwalSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $kasirId = DB::table('pengguna')->where('username', 'kasir')->value('id_pengguna');
        $adminId = DB::table('pengguna')->where('username', 'admin')->value('id_pengguna');
        $statusBerhasilId = DB::table('status_penjualan')->where('nama_status', 'Berhasil')->value('id_status');
        $metodeTunaiId = DB::table('metode_pembayaran')->where('nama_metode', 'Tunai')->value('id_metode');
        $beras = DB::table('beras')->where('nama_beras', 'Beras Pandan Wangi')->first();

        if (!$kasirId || !$adminId || !$statusBerhasilId || !$metodeTunaiId || !$beras) {
            return;
        }

        // Hindari duplikasi jika seeder dijalankan ulang
        if (DB::table('penjualan')->exists()) {
            return;
        }

        $jumlahKg = 5.00;
        $hargaSatuan = (float) $beras->harga_per_kg;
        $subtotal = round($jumlahKg * $hargaSatuan, 2);
        $jumlahBayar = 100000.00;
        $uangKembali = max(0, round($jumlahBayar - $subtotal, 2));

        DB::transaction(function () use (
            $kasirId,
            $adminId,
            $statusBerhasilId,
            $metodeTunaiId,
            $beras,
            $jumlahKg,
            $hargaSatuan,
            $subtotal,
            $jumlahBayar,
            $uangKembali,
            $now
        ) {
            $penjualanId = DB::table('penjualan')->insertGetId([
                'id_pengguna' => $kasirId,
                'id_status'   => $statusBerhasilId,
                'tanggal'     => $now,
                'total_harga' => $subtotal,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            DB::table('detail_penjualan')->insert([
                'id_penjualan' => $penjualanId,
                'id_beras'     => $beras->id_beras,
                'jumlah_kg'    => $jumlahKg,
                'harga_per_kg' => $hargaSatuan,
                'subtotal'     => $subtotal,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

            DB::table('pembayaran')->insert([
                'id_penjualan'      => $penjualanId,
                'id_metode'         => $metodeTunaiId,
                'jumlah_bayar'      => $jumlahBayar,
                'uang_kembali'      => $uangKembali,
                'status_pembayaran' => 'Lunas',
                'tanggal_bayar'     => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            DB::table('struk')->insert([
                'id_penjualan'  => $penjualanId,
                'tanggal_cetak' => $now,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            $stokSebelum = (float) $beras->stok_kg;
            $stokSesudah = max(0, round($stokSebelum - $jumlahKg, 2));

            DB::table('beras')
                ->where('id_beras', $beras->id_beras)
                ->update([
                    'stok_kg'    => $stokSesudah,
                    'updated_at' => $now,
                ]);

            DB::table('riwayat_stok')->insert([
                'id_beras'        => $beras->id_beras,
                'id_pengguna'     => $adminId,
                'jenis_perubahan' => 'keluar',
                'jumlah_kg'       => $jumlahKg,
                'stok_sebelum'    => $stokSebelum,
                'stok_sesudah'    => $stokSesudah,
                'keterangan'      => 'Seed transaksi awal #' . $penjualanId,
                'tanggal'         => $now,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        });
    }
}