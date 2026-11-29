<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profil', function () {
        return view('admin.dashboard'); // Sesuaikan dengan view profil Anda nanti
    })->name('profil.index');

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    });

    Route::middleware('role:kasir')->prefix('kasir')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard');
    });

    Route::middleware('role:pemilik,pemilik toko,pemilik_toko')->prefix('pemilik')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'pemilik'])->name('pemilik.dashboard');
    });
});
// Manajemen Data Pengguna (otorisasi Admin melalui PenggunaPolicy)
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pengguna', PenggunaController::class);
        Route::patch('pengguna/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');
    });
    