<?php

namespace App\Services;

use App\Models\Beras;
use App\Models\MetodePembayaran;
use App\Models\Penjualan;
use App\Models\StatusPenjualan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanService
{
    /**
     * Memproses transaksi penjualan dan pembayaran.
     */
    public function simpanTransaksi(
        array $data,
        int $idPengguna
    ): Penjualan {
        return DB::transaction(function () use ($data, $idPengguna) {

            // 1. Pastikan status Berhasil tersedia.
            $statusBerhasil = StatusPenjualan::whereRaw(
                'LOWER(nama_status) = ?',
                ['berhasil']
            )->first();

            if (!$statusBerhasil) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' =>
                        'Status penjualan Berhasil belum tersedia.',
                ]);
            }

            // 2. Ambil metode pembayaran dari database.
            $namaMetode = trim($data['metode_pembayaran']);

            $metodePembayaran = MetodePembayaran::whereRaw(
                'LOWER(nama_metode) = ?',
                [strtolower($namaMetode)]
            )->first();

            if (!$metodePembayaran) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' =>
                        'Metode pembayaran tidak ditemukan.',
                ]);
            }

            // 3. Ambil ID produk dan kunci baris stok.
            $items = collect($data['items']);

            $idBeras = $items
                ->pluck('id_beras')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            if ($idBeras->unique()->count() !== $idBeras->count()) {
                throw ValidationException::withMessages([
                    'items' =>
                        'Produk yang sama tidak boleh dikirim berulang.',
                ]);
            }

            $daftarBeras = Beras::whereIn('id_beras', $idBeras)
                ->orderBy('id_beras')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_beras');

            if ($daftarBeras->count() !== $idBeras->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Sebagian produk tidak ditemukan.',
                ]);
            }

            // 4. Validasi produk, stok, dan hitung harga dari database.
            $detailItems = [];
            $totalHarga = 0;

            foreach ($items as $item) {

                $id = (int) $item['id_beras'];
                $jumlahKg = round((float) $item['jumlah_kg'], 2);

                $beras = $daftarBeras->get($id);

                if (!$beras) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk beras tidak ditemukan.',
                    ]);
                }

                if (strtolower(trim($beras->status_beras)) !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Produk ' . $beras->nama_beras .
                            ' sudah tidak aktif.',
                    ]);
                }

                if ($jumlahKg <= 0) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Jumlah pembelian harus lebih dari nol.',
                    ]);
                }

                $stokSebelum = round((float) $beras->stok_kg, 2);
                $hargaPerKg = round((float) $beras->harga_per_kg, 2);

                if ($hargaPerKg <= 0) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Harga ' . $beras->nama_beras .
                            ' tidak valid.',
                    ]);
                }

                if ($stokSebelum < 0 || $jumlahKg > $stokSebelum) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Stok ' . $beras->nama_beras .
                            ' tidak mencukupi. Stok tersedia: ' .
                            number_format($stokSebelum, 2, ',', '.') .
                            ' Kg.',
                    ]);
                }

                $subtotal = round(
                    $jumlahKg * $hargaPerKg,
                    2
                );

                $totalHarga = round(
                    $totalHarga + $subtotal,
                    2
                );

                $detailItems[] = [
                    'beras' => $beras,
                    'jumlah_kg' => $jumlahKg,
                    'harga_per_kg' => $hargaPerKg,
                    'subtotal' => $subtotal,
                    'stok_sebelum' => $stokSebelum,
                ];
            }

            // 5. Validasi pembayaran.
            $jumlahBayar = round(
                (float) $data['jumlah_bayar'],
                2
            );

            if ($jumlahBayar < $totalHarga) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Uang pembayaran kurang dari total tagihan.',
                ]);
            }

            $isTunai = strtolower($namaMetode) === 'tunai';

            if (
                !$isTunai &&
                abs($jumlahBayar - $totalHarga) > 0.009
            ) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Pembayaran Transfer atau QRIS harus sama dengan total tagihan.',
                ]);
            }

            $uangKembali = $isTunai
                ? round($jumlahBayar - $totalHarga, 2)
                : 0;

            // 6. Simpan transaksi utama.
            $waktuTransaksi = now();

            $penjualan = Penjualan::create([
                'id_pengguna' => $idPengguna,
                'id_status' => $statusBerhasil->id_status,
                'tanggal' => $waktuTransaksi,
                'total_harga' => $totalHarga,
            ]);

            // 7. Simpan detail, kurangi stok, dan catat riwayat stok.
            foreach ($detailItems as $item) {

                $beras = $item['beras'];
                $stokSebelum = $item['stok_sebelum'];
                $jumlahKg = $item['jumlah_kg'];

                $stokSesudah = round(
                    $stokSebelum - $jumlahKg,
                    2
                );

                if ($stokSesudah < 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok akhir tidak boleh negatif.',
                    ]);
                }

                // Simpan harga sebagai snapshot transaksi.
                $penjualan->detailPenjualan()->create([
                    'id_beras' => $beras->id_beras,
                    'jumlah_kg' => $jumlahKg,
                    'harga_per_kg' => $item['harga_per_kg'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Perbarui stok produk.
                $beras->update([
                    'stok_kg' => $stokSesudah,
                ]);

                // Catat perubahan stok akibat penjualan.
                DB::table('riwayat_stok')->insert([
                    'id_beras' => $beras->id_beras,
                    'id_pengguna' => $idPengguna,
                    'jenis_perubahan' => 'keluar',
                    'jumlah_kg' => $jumlahKg,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' =>
                        'Penjualan transaksi #' .
                        $penjualan->id_penjualan,
                    'tanggal' => $waktuTransaksi,
                    'created_at' => $waktuTransaksi,
                    'updated_at' => $waktuTransaksi,
                ]);
            }

            // 8. Simpan pembayaran.
            $penjualan->pembayaran()->create([
                'id_metode' => $metodePembayaran->id_metode,
                'jumlah_bayar' => $jumlahBayar,
                'uang_kembali' => $uangKembali,
                'status_pembayaran' => 'Lunas',
                'tanggal_bayar' => $waktuTransaksi,
            ]);

            return $penjualan;
        });
    }
}
