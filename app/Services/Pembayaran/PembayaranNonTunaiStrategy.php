<?php

namespace App\Services\Pembayaran;

use App\Contracts\Services\StrategiPembayaranInterface;
use Illuminate\Validation\ValidationException;

class PembayaranNonTunaiStrategy implements StrategiPembayaranInterface
{
    public function validasiDanHitungKembalian(float $totalHarga, float $jumlahBayar): float
    {
        if (abs($jumlahBayar - $totalHarga) > 0.009) {
            throw ValidationException::withMessages([
                'jumlah_bayar' => 'Untuk pembayaran Transfer atau QRIS, nominal harus sama dengan total tagihan.',
            ]);
        }

        return 0;
    }
}
