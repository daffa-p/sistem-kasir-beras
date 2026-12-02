@extends('layouts.app')

@section('title', 'Profil Pengguna')
@section('header_title', 'Profil Pengguna')
@section('header_subtitle', 'Informasi akun, peran akses, dan status sesi kasir')

@section('content')
@php
    $user = $user ?? Auth::user();
    $namaUser = $user->name ?? ($user->nama ?? 'Kasir Beras');
    $emailUser = $user->email ?? 'kasir@tokoberas.local';
    $roleUser = $user->role ?? 'kasir';
    $inisial = strtoupper(substr($namaUser, 0, 2));
@endphp

<div class="row g-3 g-lg-4">
    <!-- Kolom Kiri: Kartu Identitas Singkat -->
    <div class="col-lg-4">
        <div class="rice-card p-4 text-center h-100">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success fw-bold fs-3"
                 style="width: 84px; height: 84px;">
                {{ $inisial }}
            </div>
            <h5 class="fw-bold mb-1">{{ $namaUser }}</h5>
            <div class="text-muted small mb-3">{{ $emailUser }}</div>

            <span class="badge badge-soft-success px-3 py-2 text-uppercase">
                <i class="bi bi-shield-check me-1"></i> {{ $roleUser }}
            </span>

            <hr class="my-4">

            <div class="d-grid gap-2">
                <a href="{{ Route::has('kasir.transaksi') ? route('kasir.transaksi') : '#' }}" class="btn btn-rice fw-semibold">
                    <i class="bi bi-cart-plus me-1"></i> Ke Antarmuka Kasir
                </a>
                <a href="{{ Route::has('kasir.riwayat') ? route('kasir.riwayat') : '#' }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
                </a>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Detail Akun & Informasi Sesi -->
    <div class="col-lg-8">
        <div class="rice-card p-3 p-md-4 mb-3">
            <h6 class="fw-bold mb-3">Detail Informasi Akun</h6>

            <div class="row g-3 small">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted mb-1">Nama Lengkap</div>
                        <div class="fw-semibold text-dark">{{ $namaUser }}</div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted mb-1">Alamat Email</div>
                        <div class="fw-semibold text-dark">{{ $emailUser }}</div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted mb-1">Peran / Role</div>
                        <div class="fw-semibold text-dark text-capitalize">{{ $roleUser }}</div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted mb-1">Status Akun</div>
                        <div><span class="badge badge-soft-success">Aktif</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rice-card p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold mb-1">Sesi Aplikasi</h6>
                    <div class="small text-muted">
                        Login terakhir terpantau pada {{ now()->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                @if(Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar (Logout)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsectiongit