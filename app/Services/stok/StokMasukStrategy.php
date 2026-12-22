<?php

namespace App\Services\Stok;

use InvalidArgumentException;

class StokMasukStrategy implements StrategiPerubahanStokInterface
{
    public function hitungStokSesudah(float $stokSebelum, float $jumlahKg, ?float $stokTarget = null): float
    {
        if ($jumlahKg <= 0) {
            throw new InvalidArgumentException('Jumlah stok masuk harus lebih dari 0 kg.');
        }

        return round($stokSebelum + $jumlahKg, 2);
    }

    public function hitungJumlahTercatat(float $stokSebelum, float $stokSesudah, float $jumlahKg): float
    {
        return round($jumlahKg, 2);
    }
}