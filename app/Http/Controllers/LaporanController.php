<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal: tanggal_akhir tidak boleh lebih awal dari tanggal_mulai
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal daripada tanggal mulai.',
        ]);

        // Default rentang tanggal: awal bulan ini s/d hari ini
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($validated['tanggal_mulai'])->startOfDay()
            : Carbon::now()->startOfMonth()->startOfDay();

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? Carbon::parse($validated['tanggal_akhir'])->endOfDay()
            : Carbon::now()->endOfDay();

        // 1. Ringkasan Penjualan Periode (Hanya status 'Berhasil')
        $ringkasan = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$tanggalMulai, $tanggalAkhir])
            ->selectRaw('
                COUNT(penjualan.id_penjualan) as total_transaksi,
                COALESCE(SUM(penjualan.total_harga), 0) as total_pendapatan
            ')
            ->first();

        // 2. Total Kg Terjual & Produk Terlaris pada Periode Terpilih
        $rekapProduk = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->join('beras', 'detail_penjualan.id_beras', '=', 'beras.id_beras')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$tanggalMulai, $tanggalAkhir])
            ->groupBy('beras.id_beras', 'beras.nama_beras')
            ->selectRaw('
                beras.nama_beras,
                SUM(detail_penjualan.jumlah_kg) as total_kg,
                SUM(detail_penjualan.subtotal) as total_subtotal
            ')
            ->orderByDesc('total_kg')
            ->get();

        $totalKgTerjual = $rekapProduk->sum('total_kg');
        $produkTerlaris = $rekapProduk->first();

        // 3. Daftar Detail Transaksi Berhasil pada Periode Terpilih
        $daftarPenjualan = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->join('pengguna', 'penjualan.id_pengguna', '=', 'pengguna.id_pengguna')
            ->leftJoin('pembayaran', 'penjualan.id_penjualan', '=', 'pembayaran.id_penjualan')
            ->leftJoin('metode_pembayaran', 'pembayaran.id_metode', '=', 'metode_pembayaran.id_metode')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$tanggalMulai, $tanggalAkhir])
            ->select(
                'penjualan.id_penjualan',
                'penjualan.tanggal',
                'penjualan.total_harga',
                'pengguna.nama as nama_kasir',
                'metode_pembayaran.nama_metode'
            )
            ->orderByDesc('penjualan.tanggal')
            ->get();

        // Ambil rincian item beras untuk setiap transaksi yang tampil
        $penjualanIds = $daftarPenjualan->pluck('id_penjualan');
        $detailItems = DB::table('detail_penjualan')
            ->join('beras', 'detail_penjualan.id_beras', '=', 'beras.id_beras')
            ->whereIn('detail_penjualan.id_penjualan', $penjualanIds)
            ->select(
                'detail_penjualan.id_penjualan',
                'beras.nama_beras',
                'detail_penjualan.jumlah_kg',
                'detail_penjualan.harga_per_kg',
                'detail_penjualan.subtotal'
            )
            ->get()
            ->groupBy('id_penjualan');

        return view('pemilik.laporan', [
            'tanggalMulai'    => $tanggalMulai->toDateString(),
            'tanggalAkhir'    => $tanggalAkhir->toDateString(),
            'ringkasan'       => $ringkasan,
            'totalKgTerjual'  => $totalKgTerjual,
            'produkTerlaris'  => $produkTerlaris,
            'rekapProduk'     => $rekapProduk,
            'daftarPenjualan' => $daftarPenjualan,
            'detailItems'     => $detailItems,
        ]);
    }
}
