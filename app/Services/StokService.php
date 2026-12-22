<?php

namespace App\Services;

use App\Models\Beras;
use App\Models\RiwayatStok;
use App\Services\Stok\PenyesuaianStokStrategy;
use App\Services\Stok\StokKeluarStrategy;
use App\Services\Stok\StokMasukStrategy;
use App\Services\Stok\StrategiPerubahanStokInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StokService
{
    /**
     * @var array<string, StrategiPerubahanStokInterface>
     */
    private array $strategi;

    public function __construct(?array $strategi = null)
    {
        $this->strategi = $strategi ?? [
            'masuk' => new StokMasukStrategy(),
            'keluar' => new StokKeluarStrategy(),
            'penyesuaian' => new PenyesuaianStokStrategy(),
        ];
    }

    public function ubahStok(
        int $idBeras,
        int $idPengguna,
        string $jenisPerubahan,
        float|int $jumlahKg,
        string $keterangan,
        ?float $stokTarget = null,
        ?string $tanggal = null
    ): RiwayatStok {
        $keteranganBersih = trim($keterangan);

        if ($keteranganBersih === '') {
            throw new InvalidArgumentException('Keterangan perubahan stok wajib diisi.');
        }

        if (! isset($this->strategi[$jenisPerubahan])) {
            throw new InvalidArgumentException('Jenis perubahan stok tidak valid.');
        }

        $strategi = $this->strategi[$jenisPerubahan];
        $jumlah = (float) $jumlahKg;

        return DB::transaction(function () use (
            $idBeras,
            $idPengguna,
            $jenisPerubahan,
            $strategi,
            $jumlah,
            $keteranganBersih,
            $stokTarget,
            $tanggal
        ) {
            $beras = Beras::where('id_beras', $idBeras)
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = round((float) $beras->stok_kg, 2);
            $stokSesudah = $strategi->hitungStokSesudah($stokSebelum, $jumlah, $stokTarget);
            $jumlahTercatat = $strategi->hitungJumlahTercatat($stokSebelum, $stokSesudah, $jumlah);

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
                'keterangan' => $keteranganBersih,
                'tanggal' => $tanggal ?? now(),
            ]);
        });
    }
}