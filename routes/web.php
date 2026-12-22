<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StokController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Route Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| Route Pengguna Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    /*
    |--------------------------------------------------------------------------
    | Dashboard & Fitur Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('admin.dashboard');

            Route::get('/stok', [StokController::class, 'index'])
                ->name('admin.stok.index');
            Route::post('/stok/sesuaikan', [StokController::class, 'sesuaikan'])
                ->name('admin.stok.sesuaikan');
            Route::get('/riwayat-stok', [StokController::class, 'riwayat'])
                ->name('admin.riwayat-stok.index');

        });

    /*
    |--------------------------------------------------------------------------
    | Fitur Kasir
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:kasir')
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {

            // Dashboard Kasir
            Route::get('/dashboard', [DashboardController::class, 'kasir'])
                ->name('dashboard');

            // Halaman Transaksi
            Route::get('/transaksi', [PenjualanController::class, 'index'])
                ->name('transaksi');

            // Simpan Transaksi dan Pembayaran
            Route::post('/transaksi', [PenjualanController::class, 'store'])
                ->name('transaksi.store');

            // Riwayat Transaksi
            Route::get('/riwayat', [PenjualanController::class, 'riwayat'])
                ->name('riwayat');

            // Catat aksi cetak dan tampilkan struk
            Route::post('/struk/{penjualan}/cetak', [PenjualanController::class, 'cetakStruk'])
                ->name('struk.cetak');
            Route::get('/struk/{penjualan}', [PenjualanController::class, 'struk'])
                ->name('struk');

        });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Pemilik
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:pemilik,pemilik toko,pemilik_toko')
        ->prefix('pemilik')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'pemilik'])
                ->name('pemilik.dashboard');

            Route::get('/laporan', [LaporanController::class, 'index'])
                ->name('pemilik.laporan');

        });

});

// Manajemen Data Pengguna (otorisasi Admin melalui PenggunaPolicy)
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pengguna', PenggunaController::class)
            ->except(['destroy']);
        Route::patch('pengguna/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');
    });
