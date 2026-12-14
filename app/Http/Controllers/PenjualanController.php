<?php

namespace App\Http\Controllers;

use App\Models\Beras;
use App\Models\MetodePembayaran;
use App\Models\Penjualan;
use App\Models\StatusPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    /**
     * Menampilkan halaman transaksi kasir.
     */
    public function index()
    {
        $beras = Beras::where('status_beras', 'aktif')
            ->where('stok_kg', '>', 0)
            ->orderBy('nama_beras')
            ->get();

        return view('kasir.transaksi', compact('beras'));
    }

    /**
     * Menyimpan transaksi penjualan dan pembayaran.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],

            'items.*.id_beras' => [
                'required',
                'integer',
                'distinct',
                'exists:beras,id_beras',
            ],

            'items.*.jumlah_kg' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],

            'metode_pembayaran' => [
                'required',
                'string',
                'in:Tunai,Transfer,QRIS',
            ],

            'jumlah_bayar' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'items.required' => 'Keranjang transaksi masih kosong.',
            'items.min' => 'Tambahkan minimal satu produk beras.',
            'items.*.id_beras.required' => 'Produk beras tidak valid.',
            'items.*.id_beras.distinct' => 'Produk yang sama tidak boleh dikirim berulang.',
            'items.*.jumlah_kg.required' => 'Berat pembelian wajib diisi.',
            'items.*.jumlah_kg.gt' => 'Berat pembelian harus lebih dari nol.',
            'items.*.jumlah_kg.decimal' => 'Berat maksimal menggunakan dua angka desimal.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            'jumlah_bayar.required' => 'Nominal pembayaran wajib diisi.',
        ]);

        $penjualan = DB::transaction(function () use ($validated) {

            /*
             * 1. Ambil status penjualan Berhasil.
             */
            $statusBerhasil = StatusPenjualan::whereRaw(
                'LOWER(nama_status) = ?',
                ['berhasil']
            )->first();

            if (!$statusBerhasil) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' =>
                        'Data status penjualan Berhasil belum tersedia. Periksa data seeder.',
                ]);
            }

            /*
             * 2. Ambil metode pembayaran.
             */
            $namaMetode = $validated['metode_pembayaran'];

            $metodePembayaran = MetodePembayaran::whereRaw(
                'LOWER(nama_metode) = ?',
                [strtolower($namaMetode)]
            )->first();

            if (!$metodePembayaran) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' =>
                        'Metode pembayaran belum tersedia di database. Periksa data seeder.',
                ]);
            }

            /*
             * 3. Ambil produk dan kunci baris database.
             * Penguncian mencegah dua kasir menggunakan stok
             * yang sama secara bersamaan.
             */
            $idBeras = collect($validated['items'])
                ->pluck('id_beras')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $daftarBeras = Beras::whereIn('id_beras', $idBeras)
                ->orderBy('id_beras')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_beras');

            if ($daftarBeras->count() !== $idBeras->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Sebagian produk tidak ditemukan.',
                ]);
            }

            /*
             * 4. Validasi stok dan hitung subtotal dari database.
             * Harga yang dikirim browser tidak digunakan.
             */
            $detailItems = [];
            $totalHarga = 0;

            foreach ($validated['items'] as $item) {

                $id = (int) $item['id_beras'];
                $jumlahKg = round((float) $item['jumlah_kg'], 2);

                $beras = $daftarBeras->get($id);

                if (
                    !$beras ||
                    strtolower(trim($beras->status_beras)) !== 'aktif'
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk ' . ($beras->nama_beras ?? '') .
                            ' tidak aktif atau tidak tersedia.',
                    ]);
                }

                $stokSebelum = round((float) $beras->stok_kg, 2);

                if ($jumlahKg > $stokSebelum) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $beras->nama_beras .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $stokSebelum . ' Kg.',
                    ]);
                }

                $hargaPerKg = round((float) $beras->harga_per_kg, 2);

                $subtotal = round(
                    $jumlahKg * $hargaPerKg,
                    2
                );

                $totalHarga = round(
                    $totalHarga + $subtotal,
                    2
                );

                $detailItems[] = [
                    'beras' => $beras,
                    'jumlah_kg' => $jumlahKg,
                    'harga_per_kg' => $hargaPerKg,
                    'subtotal' => $subtotal,
                    'stok_sebelum' => $stokSebelum,
                ];
            }

            /*
             * 5. Validasi pembayaran.
             */
            $jumlahBayar = round(
                (float) $validated['jumlah_bayar'],
                2
            );

            if ($jumlahBayar < $totalHarga) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Uang pembayaran kurang dari total tagihan.',
                ]);
            }

            if (
                $namaMetode !== 'Tunai' &&
                abs($jumlahBayar - $totalHarga) > 0.009
            ) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Untuk pembayaran Transfer atau QRIS, nominal harus sama dengan total tagihan.',
                ]);
            }

            $uangKembali = $namaMetode === 'Tunai'
                ? round($jumlahBayar - $totalHarga, 2)
                : 0;

            /*
             * 6. Simpan transaksi utama.
             */
            $penjualan = Penjualan::create([
                'id_pengguna' => Auth::id(),
                'id_status' => $statusBerhasil->id_status,
                'tanggal' => now(),
                'total_harga' => $totalHarga,
            ]);

            /*
             * 7. Simpan detail transaksi dan kurangi stok.
             */
            foreach ($detailItems as $item) {

                $beras = $item['beras'];

                $stokSebelum = $item['stok_sebelum'];
                $jumlahKg = $item['jumlah_kg'];

                $stokSesudah = round(
                    $stokSebelum - $jumlahKg,
                    2
                );

                $penjualan->detailPenjualan()->create([
                    'id_beras' => $beras->id_beras,
                    'jumlah_kg' => $jumlahKg,
                    'harga_per_kg' => $item['harga_per_kg'],
                    'subtotal' => $item['subtotal'],
                ]);

                $beras->update([
                    'stok_kg' => $stokSesudah,
                ]);

                /*
                 * Catat perubahan stok akibat penjualan.
                 */
                DB::table('riwayat_stok')->insert([
                    'id_beras' => $beras->id_beras,
                    'id_pengguna' => Auth::id(),
                    'jenis_perubahan' => 'keluar',
                    'jumlah_kg' => $jumlahKg,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' =>
                        'Penjualan transaksi #' .
                        $penjualan->id_penjualan,
                    'tanggal' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            /*
             * 8. Simpan pembayaran.
             */
            $penjualan->pembayaran()->create([
                'id_metode' => $metodePembayaran->id_metode,
                'jumlah_bayar' => $jumlahBayar,
                'uang_kembali' => $uangKembali,
                'status_pembayaran' => 'Lunas',
                'tanggal_bayar' => now(),
            ]);

            return $penjualan;
        });

        /*
         * 9. Arahkan ke halaman struk setelah transaksi berhasil.
         */
        return redirect()
            ->route('kasir.struk', $penjualan->id_penjualan)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    /**
     * Menampilkan riwayat transaksi.
     */
    public function riwayat()
    {
        $dataPenjualan = Penjualan::with([
            'pengguna',
            'statusPenjualan',
            'detailPenjualan.beras',
            'pembayaran.metodePembayaran',
        ])
            ->orderByDesc('tanggal')
            ->get();

        $transaksi = $dataPenjualan->map(function ($item) {

            $rincian = $item->detailPenjualan->map(function ($detail) {
                return $detail->beras->nama_beras .
                    ' (' . number_format(
                        (float) $detail->jumlah_kg,
                        2,
                        ',',
                        '.'
                    ) . ' Kg)';
            })->implode(', ');

            $totalBerat = $item->detailPenjualan->sum('jumlah_kg');

            return (object) [
                'id' => $item->id_penjualan,
                'kode' => 'TRX-' . str_pad(
                    $item->id_penjualan,
                    5,
                    '0',
                    STR_PAD_LEFT
                ),
                'tanggal' => $item->tanggal->format('d M Y, H:i') . ' WIB',
                'pelanggan' => 'Pelanggan Umum',
                'rincian' => $rincian,
                'total_berat' => $totalBerat,
                'total' => $item->total_harga,
                'metode' => $item->pembayaran->metodePembayaran->nama_metode ?? '-',
                'status' => $item->statusPenjualan->nama_status ?? '-',
            ];
        });

        return view('kasir.riwayat', compact('transaksi'));
    }

    /**
     * Menampilkan struk transaksi.
     */
    public function struk(Penjualan $penjualan)
    {
        $penjualan->load([
            'pengguna',
            'statusPenjualan',
            'detailPenjualan.beras',
            'pembayaran.metodePembayaran',
        ]);

        if (
            strtolower(
                $penjualan->statusPenjualan->nama_status ?? ''
            ) !== 'berhasil'
        ) {
            abort(404);
        }

        $transaksi = (object) [
            'id' => $penjualan->id_penjualan,

            'kode' => 'TRX-' . str_pad(
                $penjualan->id_penjualan,
                5,
                '0',
                STR_PAD_LEFT
            ),

            'tanggal' => $penjualan->tanggal->format('d/m/Y H:i'),

            'kasir' => $penjualan->pengguna->nama ?? 'Kasir',

            'pelanggan' => 'Pelanggan Umum',

            'metode' => $penjualan->pembayaran->metodePembayaran->nama_metode ?? '-',

            'total' => $penjualan->total_harga,

            'bayar' => $penjualan->pembayaran->jumlah_bayar ?? 0,

            'kembalian' => $penjualan->pembayaran->uang_kembali ?? 0,

            'items' => $penjualan->detailPenjualan->map(function ($detail) {

                return (object) [
                    'nama' => $detail->beras->nama_beras,
                    'berat' => $detail->jumlah_kg,
                    'harga' => $detail->harga_per_kg,
                    'subtotal' => $detail->subtotal,
                ];
            }),
        ];

        return view('kasir.struk', compact('transaksi'));
    }
}
