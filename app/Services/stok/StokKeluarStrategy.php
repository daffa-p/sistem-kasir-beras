<?php

namespace App\Services\Stok;

use InvalidArgumentException;

class StokKeluarStrategy implements StrategiPerubahanStokInterface
{
    public function hitungStokSesudah(float $stokSebelum, float $jumlahKg, ?float $stokTarget = null): float
    {
        if ($jumlahKg <= 0) {
            throw new InvalidArgumentException('Jumlah stok keluar harus lebih dari 0 kg.');
        }

        $stokSesudah = round($stokSebelum - $jumlahKg, 2);

        if ($stokSesudah < 0) {
            throw new InvalidArgumentException('Stok beras tidak mencukupi; stok akhir tidak boleh negatif.');
        }

        return $stokSesudah;
    }

    public function hitungJumlahTercatat(float $stokSebelum, float $stokSesudah, float $jumlahKg): float
    {
        return round($jumlahKg, 2);
    }
}