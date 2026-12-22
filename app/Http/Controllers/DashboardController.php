<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard');
    }

    public function kasir()
    {
        return view('kasir.dashboard');
    }

    public function pemilik()
    {
        $hariIni = Carbon::today();
        $awalBulan = Carbon::now()->startOfMonth()->startOfDay();
        $akhirBulan = Carbon::now()->endOfMonth()->endOfDay();

        // 1. Ringkasan Penjualan Hari Ini (Hanya status 'Berhasil')
        $penjualanHariIni = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereDate('penjualan.tanggal', $hariIni)
            ->selectRaw('
                COUNT(penjualan.id_penjualan) as total_transaksi,
                COALESCE(SUM(penjualan.total_harga), 0) as total_pendapatan
            ')
            ->first();

        // 2. Ringkasan Penjualan Bulan Ini (Hanya status 'Berhasil')
        $penjualanBulanIni = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$awalBulan, $akhirBulan])
            ->selectRaw('
                COUNT(penjualan.id_penjualan) as total_transaksi,
                COALESCE(SUM(penjualan.total_harga), 0) as total_pendapatan
            ')
            ->first();

        // 3. Total Beras Terjual Bulan Ini (Kg) & Top 5 Produk Terlaris
        $produkBulanIni = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->join('beras', 'detail_penjualan.id_beras', '=', 'beras.id_beras')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$awalBulan, $akhirBulan])
            ->groupBy('beras.id_beras', 'beras.nama_beras')
            ->selectRaw('
                beras.nama_beras,
                beras.harga_per_kg,
                SUM(detail_penjualan.jumlah_kg) as total_kg,
                SUM(detail_penjualan.subtotal) as total_pendapatan
            ')
            ->orderByDesc('total_kg')
            ->get();

        $totalKgBulanIni = $produkBulanIni->sum('total_kg');
        $topProduk = $produkBulanIni->take(5);

        // 4. Tren Pendapatan 7 Hari Terakhir untuk Grafik
        $tujuhHariLalu = Carbon::today()->subDays(6)->startOfDay();
        $trenHarian = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->whereBetween('penjualan.tanggal', [$tujuhHariLalu, Carbon::now()->endOfDay()])
            ->selectRaw('DATE(penjualan.tanggal) as tgl, COALESCE(SUM(penjualan.total_harga), 0) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $key = $tanggal->toDateString();
            $chartLabels[] = $tanggal->translatedFormat('d M');
            $chartData[] = (float) ($trenHarian[$key] ?? 0);
        }

        // 5. Transaksi Berhasil Terbaru
        $transaksiTerbaru = DB::table('penjualan')
            ->join('status_penjualan', 'penjualan.id_status', '=', 'status_penjualan.id_status')
            ->join('pengguna', 'penjualan.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('status_penjualan.nama_status', 'Berhasil')
            ->select(
                'penjualan.id_penjualan',
                'penjualan.tanggal',
                'pengguna.nama as nama_kasir',
                'penjualan.total_harga'
            )
            ->orderByDesc('penjualan.tanggal')
            ->limit(5)
            ->get();

        return view('pemilik.dashboard', compact(
            'penjualanHariIni',
            'penjualanBulanIni',
            'totalKgBulanIni',
            'topProduk',
            'transaksiTerbaru',
            'chartLabels',
            'chartData'
        ));
    }
}
