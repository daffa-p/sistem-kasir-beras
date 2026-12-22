<?php

namespace App\Contracts\Services;

interface StrategiPembayaranInterface
{
    /**
     * Validates payment against the transaction total and returns the change.
     */
    public function validasiDanHitungKembalian(float $totalHarga, float $jumlahBayar): float;
}
