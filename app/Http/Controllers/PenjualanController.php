<?php

namespace App\Http\Controllers;

use App\Models\Beras;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use Illuminate\Http\Request;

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
     * Memvalidasi request dan menyimpan transaksi.
     */
    public function store(
        Request $request,
        PenjualanService $penjualanService
    ) {
        $validated = $request->validate([
            'items' => [
                'required',
                'array',
                'min:1',
            ],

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
                'decimal:0,2',
            ],
        ], [
            'items.required' =>
                'Keranjang transaksi masih kosong.',

            'items.min' =>
                'Tambahkan minimal satu produk beras.',

            'items.*.id_beras.required' =>
                'Produk beras tidak valid.',

            'items.*.id_beras.distinct' =>
                'Produk yang sama tidak boleh dikirim berulang.',

            'items.*.jumlah_kg.required' =>
                'Berat pembelian wajib diisi.',

            'items.*.jumlah_kg.gt' =>
                'Berat pembelian harus lebih dari nol.',

            'items.*.jumlah_kg.decimal' =>
                'Berat maksimal menggunakan dua angka desimal.',

            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',

            'jumlah_bayar.required' =>
                'Nominal pembayaran wajib diisi.',

            'jumlah_bayar.decimal' =>
                'Nominal pembayaran maksimal menggunakan dua angka desimal.',
        ]);

        $penjualan = $penjualanService->simpanTransaksi(
            $validated,
            (int) $request->user()->getAuthIdentifier()
        );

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
                return ($detail->beras?->nama_beras ?? 'Beras') .
                    ' (' . number_format(
                        (float) $detail->jumlah_kg,
                        2,
                        ',',
                        '.'
                    ) . ' Kg)';
            })->implode(', ');

            $totalBerat = $item->detailPenjualan->sum('jumlah_kg');

            $statusDatabase = strtolower(
                trim($item->statusPenjualan?->nama_status ?? '')
            );

            $statusTampilan = match ($statusDatabase) {
                'berhasil' => 'Selesai',
                'batal' => 'Dibatalkan',
                default => $item->statusPenjualan?->nama_status ?? '-',
            };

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

                'metode' => $item->pembayaran?->metodePembayaran?->nama_metode ?? '-',

                'status' => $statusTampilan,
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
                $penjualan->statusPenjualan?->nama_status ?? ''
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

            'kasir' => $penjualan->pengguna?->nama ?? 'Kasir',

            'pelanggan' => 'Pelanggan Umum',

            'metode' =>
                $penjualan->pembayaran?->metodePembayaran?->nama_metode ?? '-',

            'total' => $penjualan->total_harga,

            'bayar' => $penjualan->pembayaran?->jumlah_bayar ?? 0,

            'kembalian' => $penjualan->pembayaran?->uang_kembali ?? 0,

            'items' => $penjualan->detailPenjualan->map(function ($detail) {
                return (object) [
                    'nama' => $detail->beras?->nama_beras ?? 'Beras',
                    'berat' => $detail->jumlah_kg,
                    'harga' => $detail->harga_per_kg,
                    'subtotal' => $detail->subtotal,
                ];
            }),
        ];

        return view('kasir.struk', compact('transaksi'));
    }
}
