<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beras;

class PenjualanController extends Controller
{
    public function index()
    {
        $beras = Beras::where('status_beras', 'aktif')
            ->where('stok_kg', '>', 0)
            ->orderBy('nama_beras')
            ->get();

        return view('kasir.transaksi', compact('beras'));
    }
}
