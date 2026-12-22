<?php

namespace App\Services\Pembayaran;

use App\Contracts\Services\StrategiPembayaranInterface;
use Illuminate\Validation\ValidationException;

class StrategiPembayaranResolver
{
    /**
     * @var array<string, StrategiPembayaranInterface>
     */
    private array $strategi;

    /**
     * @param  array<string, StrategiPembayaranInterface>|null  $strategi
     */
    public function __construct(?array $strategi = null)
    {
        $pembayaranNonTunai = new PembayaranNonTunaiStrategy;

        $this->strategi = $strategi ?? [
            'tunai' => new PembayaranTunaiStrategy,
            'transfer' => $pembayaranNonTunai,
            'qris' => $pembayaranNonTunai,
        ];
    }

    public function resolve(string $namaMetode): StrategiPembayaranInterface
    {
        $kunci = strtolower(trim($namaMetode));

        if (! isset($this->strategi[$kunci])) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Metode pembayaran tidak valid.',
            ]);
        }

        return $this->strategi[$kunci];
    }
}
