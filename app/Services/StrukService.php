<?php

namespace App\Services;

use App\Models\Penjualan;
use App\Models\Struk;

class StrukService
{
    public function catatPermintaanCetak(Penjualan $penjualan): Struk
    {
        return $penjualan->struk()->create([
            'tanggal_cetak' => now(),
        ]);
    }
}
