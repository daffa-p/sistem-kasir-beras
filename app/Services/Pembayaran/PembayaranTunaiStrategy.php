<?php

namespace App\Services\Pembayaran;

use App\Contracts\Services\StrategiPembayaranInterface;
use Illuminate\Validation\ValidationException;

class PembayaranTunaiStrategy implements StrategiPembayaranInterface
{
    public function validasiDanHitungKembalian(float $totalHarga, float $jumlahBayar): float
    {
        if ($jumlahBayar < $totalHarga) {
            throw ValidationException::withMessages([
                'jumlah_bayar' => 'Uang pembayaran kurang dari total tagihan.',
            ]);
        }

        return round($jumlahBayar - $totalHarga, 2);
    }
}
