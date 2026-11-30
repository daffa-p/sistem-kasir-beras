<?php
namespace App\Services;

use App\Models\Beras;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StokService
{
    public function ubahStok(
        int $idBeras,
        int $idPengguna,
        string $jenisPerubahan,
        float|int $jumlahKg,
        string $keterangan,
        ?float $stokTarget = null,
        ?string $tanggal = null
    ): RiwayatStok {
        $jumlah = (float) $jumlahKg;

        if ($jenisPerubahan !== 'penyesuaian' && $jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah perubahan stok harus lebih dari 0 kg.');
        }

        if (trim($keterangan) === '') {
            throw new InvalidArgumentException('Keterangan perubahan stok wajib diisi.');
        }

        return DB::transaction(function () use (
            $idBeras,
            $idPengguna,
            $jenisPerubahan,
            $jumlah,
            $keterangan,
            $stokTarget,
            $tanggal
        ) {
            $beras = Beras::where('id_beras', $idBeras)
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = (float) $beras->stok_kg;

            if ($jenisPerubahan === 'masuk') {
                $stokSesudah = round($stokSebelum + $jumlah, 2);
                $jumlahTercatat = round($jumlah, 2);
            } elseif ($jenisPerubahan === 'keluar') {
                $stokSesudah = round($stokSebelum - $jumlah, 2);
                $jumlahTercatat = round($jumlah, 2);
            } elseif ($jenisPerubahan === 'penyesuaian') {
                if ($stokTarget !== null) {
                    if ($stokTarget < 0) {
                        throw new InvalidArgumentException('Stok hasil penyesuaian tidak boleh negatif.');
                    }
                    $stokSesudah = round($stokTarget, 2);
                    $jumlahTercatat = round(abs($stokSesudah - $stokSebelum), 2);
                } else {
                    if ($jumlah <= 0) {
                        throw new InvalidArgumentException('Jumlah penyesuaian stok harus lebih dari 0 kg.');
                    }
                    $stokSesudah = round($stokSebelum + $jumlah, 2);
                    $jumlahTercatat = round($jumlah, 2);
                }
            } else {
                throw new InvalidArgumentException('Jenis perubahan stok tidak valid.');
            }

            if ($stokSesudah < 0) {
                throw new InvalidArgumentException('Stok beras tidak mencukupi; stok akhir tidak boleh negatif.');
            }

            $beras->update([
                'stok_kg' => $stokSesudah,
            ]);

            return RiwayatStok::create([
                'id_beras' => $beras->id_beras,
                'id_pengguna' => $idPengguna,
                'jenis_perubahan' => $jenisPerubahan,
                'jumlah_kg' => $jumlahTercatat,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $keterangan,
                'tanggal' => $tanggal ?? now(),
            ]);
        });
    }
}