<?php

namespace App\Services\Stok;

use InvalidArgumentException;

class PenyesuaianStokStrategy implements StrategiPerubahanStokInterface
{
    public function hitungStokSesudah(float $stokSebelum, float $jumlahKg, ?float $stokTarget = null): float
    {
        if ($stokTarget !== null) {
            if ($stokTarget < 0) {
                throw new InvalidArgumentException('Stok hasil penyesuaian tidak boleh negatif.');
            }

            return round($stokTarget, 2);
        }

        if ($jumlahKg <= 0) {
            throw new InvalidArgumentException('Stok hasil penyesuaian atau jumlah perubahan harus diisi.');
        }

        $stokSesudah = round($stokSebelum + $jumlahKg, 2);

        if ($stokSesudah < 0) {
            throw new InvalidArgumentException('Stok beras tidak mencukupi; stok akhir tidak boleh negatif.');
        }

        return $stokSesudah;
    }

    public function hitungJumlahTercatat(float $stokSebelum, float $stokSesudah, float $jumlahKg): float
    {
        return round(abs($stokSesudah - $stokSebelum), 2);
    }
}