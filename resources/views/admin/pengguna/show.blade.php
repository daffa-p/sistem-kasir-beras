@extends('layouts.app')

@section('title', 'Detail Pengguna')
@section('header_title', 'Detail Pengguna')
@section('header_subtitle', 'Informasi akun, role, status, dan riwayat aktivitas pengguna')

@section('content')
@php
    $isSelf = (int) Auth::id() === (int) $pengguna->id_pengguna;
    $role = \App\Enums\UserRole::fromNormalized($pengguna->role);
    $status = \App\Enums\AccountStatus::fromNormalized($pengguna->status_akun);
    $isActive = $status === \App\Enums\AccountStatus::Aktif;
@endphp

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Pengguna</h4>
        <div class="text-muted small">Informasi lengkap akun pengguna yang dipilih.</div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-success">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-3 g-lg-4">
    <div class="col-lg-4">
        <div class="rice-card p-4 text-center h-100">
            @if ($fotoProfilUrl)
                <img
                    src="{{ $fotoProfilUrl }}"
                    alt="Foto {{ $pengguna->nama }}"
                    class="rounded-circle object-fit-cover border mb-3"
                    width="112"
                    height="112"
                >
            @else
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center fw-bold fs-2 mb-3"
                     style="width: 112px; height: 112px;">
                    {{ strtoupper(substr($pengguna->nama, 0, 1)) }}
                </div>
            @endif

            <h5 class="fw-bold mb-1">{{ $pengguna->nama }}</h5>
            <code class="text-dark">{{ $pengguna->username }}</code>

            <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">
                <span class="badge badge-soft-success">
                    {{ $role?->label() ?? $pengguna->role }}
                </span>
                @if ($isActive)
                    <span class="badge badge-soft-success">
                        <i class="bi bi-check-circle me-1"></i>Aktif
                    </span>
                @else
                    <span class="badge badge-soft-danger">
                        <i class="bi bi-x-circle me-1"></i>Nonaktif
                    </span>
                @endif
            </div>

            @if ($isSelf)
                <div class="alert alert-warning border-0 mt-4 mb-0 text-start small">
                    <i class="bi bi-shield-lock me-1"></i>
                    Ini adalah akun Admin yang sedang digunakan. Role dan status akun sendiri tidak dapat diubah.
                </div>
            @endif

            <div class="d-grid gap-2 mt-4">
                @can('update', $pengguna)
                    <a href="{{ route('admin.pengguna.edit', $pengguna) }}" class="btn btn-rice">
                        <i class="bi bi-pencil me-1"></i> Edit Pengguna
                    </a>
                @endcan

                @can('toggleStatus', $pengguna)
                    <form action="{{ route('admin.pengguna.toggle-status', $pengguna) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="btn {{ $isActive ? 'btn-outline-danger' : 'btn-outline-success' }} w-100"
                            @disabled($isSelf)
                        >
                            <i class="bi {{ $isActive ? 'bi-person-x' : 'bi-person-check' }} me-1"></i>
                            {{ $isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="rice-card p-3 p-md-4 h-100">
            <h5 class="fw-bold mb-4">Informasi Pengguna</h5>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Nama Lengkap</div>
                        <div class="fw-semibold">{{ $pengguna->nama }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Username</div>
                        <div class="fw-semibold"><code class="text-dark">{{ $pengguna->username }}</code></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Role</div>
                        <div class="fw-semibold">{{ $role?->label() ?? $pengguna->role }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Status Akun</div>
                        <div>
                            @if ($isActive)
                                <span class="badge badge-soft-success">Aktif</span>
                            @else
                                <span class="badge badge-soft-danger">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Nomor Telepon</div>
                        <div class="fw-semibold">{{ $pengguna->no_telp ?: '-' }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="text-muted small mb-1">Riwayat Aktivitas</div>
                        <div class="fw-semibold">
                            @if ($memilikiRiwayat)
                                <span class="text-warning">
                                    <i class="bi bi-clock-history me-1"></i>Memiliki riwayat transaksi atau stok
                                </span>
                            @else
                                <span class="text-muted">
                                    <i class="bi bi-dash-circle me-1"></i>Belum memiliki riwayat
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info border-0 mt-4 mb-0 small">
                <i class="bi bi-info-circle me-1"></i>
                Akun dengan riwayat transaksi atau stok tetap disimpan dan dapat dinonaktifkan.
            </div>
        </div>
    </div>
</div>
@endsection
