<?php

namespace App\Services;

use App\Models\Beras;
use App\Models\MetodePembayaran;
use App\Models\Penjualan;
use App\Models\RiwayatStok;
use App\Models\StatusPenjualan;
use App\Services\Pembayaran\StrategiPembayaranResolver;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanService
{
    public function __construct(
        private readonly StokService $stokService,
        private readonly StrategiPembayaranResolver $strategiPembayaranResolver,
    ) {}

    /**
     * @param  array{
     *     items: list<array{id_beras: int|string, jumlah_kg: int|float|string}>,
     *     metode_pembayaran: string,
     *     jumlah_bayar: int|float|string
     * }  $data
     */
    public function prosesTransaksi(array $data, int $idPengguna): Penjualan
    {
        return DB::transaction(function () use ($data, $idPengguna): Penjualan {
            $statusBerhasil = $this->ambilStatusBerhasil();
            $metodePembayaran = $this->ambilMetodePembayaran($data['metode_pembayaran']);
            $berasTerkunci = $this->kunciBeras($data['items']);
            [$detailItems, $totalHarga] = $this->siapkanDetail($data['items'], $berasTerkunci);
            $jumlahBayar = round((float) $data['jumlah_bayar'], 2);
            $uangKembali = $this->hitungKembalian(
                $metodePembayaran->nama_metode,
                $totalHarga,
                $jumlahBayar,
            );

            $penjualan = $this->buatPenjualan($idPengguna, $statusBerhasil, $totalHarga);
            $this->simpanDetailDanKurangiStok($penjualan, $detailItems, $idPengguna);
            $this->simpanPembayaran($penjualan, $metodePembayaran, $jumlahBayar, $uangKembali);

            return $penjualan;
        });
    }

    private function ambilStatusBerhasil(): StatusPenjualan
    {
        $status = StatusPenjualan::whereRaw('LOWER(nama_status) = ?', ['berhasil'])->first();

        if (! $status) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Data status penjualan Berhasil belum tersedia. Periksa data seeder.',
            ]);
        }

        return $status;
    }

    private function ambilMetodePembayaran(string $namaMetode): MetodePembayaran
    {
        $metode = MetodePembayaran::whereRaw('LOWER(nama_metode) = ?', [strtolower($namaMetode)])->first();

        if (! $metode) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Metode pembayaran belum tersedia di database. Periksa data seeder.',
            ]);
        }

        return $metode;
    }

    /**
     * @param  list<array{id_beras: int|string, jumlah_kg: int|float|string}>  $items
     * @return Collection<int, Beras>
     */
    private function kunciBeras(array $items): Collection
    {
        if ($items === []) {
            throw ValidationException::withMessages([
                'items' => 'Tambahkan minimal satu produk beras.',
            ]);
        }

        $idsBeras = collect($items)->pluck('id_beras')->map(fn ($id) => (int) $id)->sort()->values();
        $berasTerkunci = Beras::whereIn('id_beras', $idsBeras)
            ->orderBy('id_beras')
            ->lockForUpdate()
            ->get()
            ->keyBy('id_beras');

        if ($berasTerkunci->count() !== $idsBeras->count()) {
            throw ValidationException::withMessages([
                'items' => 'Sebagian produk tidak ditemukan.',
            ]);
        }

        return $berasTerkunci;
    }

    /**
     * @param  list<array{id_beras: int|string, jumlah_kg: int|float|string}>  $items
     * @param  Collection<int, Beras>  $berasTerkunci
     * @return array{0: list<array{beras: Beras, jumlah_kg: float, harga_per_kg: float, subtotal: float}>, 1: float}
     */
    private function siapkanDetail(array $items, Collection $berasTerkunci): array
    {
        $detailItems = [];
        $totalHarga = 0.0;

        foreach ($items as $item) {
            $detail = $this->siapkanSatuDetail($item, $berasTerkunci);
            $detailItems[] = $detail;
            $totalHarga = round($totalHarga + $detail['subtotal'], 2);
        }

        return [$detailItems, $totalHarga];
    }

    /**
     * @param  array{id_beras: int|string, jumlah_kg: int|float|string}  $item
     * @param  Collection<int, Beras>  $berasTerkunci
     * @return array{beras: Beras, jumlah_kg: float, harga_per_kg: float, subtotal: float}
     */
    private function siapkanSatuDetail(array $item, Collection $berasTerkunci): array
    {
        $beras = $berasTerkunci->get((int) $item['id_beras']);

        if (! $beras || strtolower(trim($beras->status_beras)) !== 'aktif') {
            throw ValidationException::withMessages([
                'items' => 'Produk ' . ($beras->nama_beras ?? '') . ' tidak aktif atau tidak tersedia.',
            ]);
        }

        $jumlahKg = round((float) $item['jumlah_kg'], 2);
        $stokTersedia = round((float) $beras->stok_kg, 2);

        if ($jumlahKg <= 0 || $jumlahKg > $stokTersedia) {
            throw ValidationException::withMessages([
                'items' => 'Stok ' . $beras->nama_beras . ' tidak mencukupi. Stok tersedia: ' . $stokTersedia . ' Kg.',
            ]);
        }

        $hargaPerKg = round((float) $beras->harga_per_kg, 2);

        return [
            'beras' => $beras,
            'jumlah_kg' => $jumlahKg,
            'harga_per_kg' => $hargaPerKg,
            'subtotal' => round($jumlahKg * $hargaPerKg, 2),
        ];
    }

    private function hitungKembalian(string $namaMetode, float $totalHarga, float $jumlahBayar): float
    {
        return $this->strategiPembayaranResolver
            ->resolve($namaMetode)
            ->validasiDanHitungKembalian($totalHarga, $jumlahBayar);
    }

    private function buatPenjualan(
        int $idPengguna,
        StatusPenjualan $statusBerhasil,
        float $totalHarga,
    ): Penjualan {
        return Penjualan::create([
            'id_pengguna' => $idPengguna,
            'id_status' => $statusBerhasil->id_status,
            'tanggal' => now(),
            'total_harga' => $totalHarga,
        ]);
    }

    /**
     * @param  list<array{beras: Beras, jumlah_kg: float, harga_per_kg: float, subtotal: float}>  $detailItems
     */
    private function simpanDetailDanKurangiStok(
        Penjualan $penjualan,
        array $detailItems,
        int $idPengguna,
    ): void {
        foreach ($detailItems as $item) {
            $penjualan->detailPenjualan()->create([
                'id_beras' => $item['beras']->id_beras,
                'jumlah_kg' => $item['jumlah_kg'],
                'harga_per_kg' => $item['harga_per_kg'],
                'subtotal' => $item['subtotal'],
            ]);

            $this->catatStokKeluar($penjualan, $item, $idPengguna);
        }
    }

    /**
     * @param  array{beras: Beras, jumlah_kg: float, harga_per_kg: float, subtotal: float}  $item
     */
    private function catatStokKeluar(Penjualan $penjualan, array $item, int $idPengguna): RiwayatStok
    {
        return $this->stokService->ubahStok(
            idBeras: (int) $item['beras']->id_beras,
            idPengguna: $idPengguna,
            jenisPerubahan: 'keluar',
            jumlahKg: $item['jumlah_kg'],
            keterangan: 'Penjualan transaksi #' . $penjualan->id_penjualan,
        );
    }

    private function simpanPembayaran(
        Penjualan $penjualan,
        MetodePembayaran $metodePembayaran,
        float $jumlahBayar,
        float $uangKembali,
    ): void {
        $penjualan->pembayaran()->create([
            'id_metode' => $metodePembayaran->id_metode,
            'jumlah_bayar' => $jumlahBayar,
            'uang_kembali' => $uangKembali,
            'status_pembayaran' => 'Lunas',
            'tanggal_bayar' => now(),
        ]);
    }
}
