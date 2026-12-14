<?php

namespace App\Services\Stok;

use InvalidArgumentException;

interface StrategiPerubahanStokInterface
{
    /**
     * Menghitung stok akhir setelah perubahan dan melempar InvalidArgumentException
     * apabila stok akhir < 0 atau parameter tidak memenuhi aturan domain.
     *
     * @throws InvalidArgumentException
     */
    public function hitungStokSesudah(float $stokSebelum, float $jumlahKg, ?float $stokTarget = null): float;

    /**
     * Menghitung besaran jumlah (kg) yang dicatat pada riwayat stok.
     */
    public function hitungJumlahTercatat(float $stokSebelum, float $stokSesudah, float $jumlahKg): float;
}