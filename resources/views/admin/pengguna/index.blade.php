@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Pengguna')
@section('header_subtitle', 'Kelola akun pengguna, role, status, dan informasi kontak')

@section('content')
@php
    $currentUserId = (int) Auth::id();
@endphp

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Total Pengguna</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($summary['total']) }}</div>
            <span class="text-muted small d-block mt-2">Seluruh akun terdaftar</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Admin Aktif</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($summary['admin_aktif']) }}</div>
            <span class="badge badge-soft-success mt-2">Akun aktif</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Kasir Aktif</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($summary['kasir_aktif']) }}</div>
            <span class="badge badge-soft-success mt-2">Akun aktif</span>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Pemilik Aktif</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($summary['pemilik_aktif']) }}</div>
            <span class="badge badge-soft-success mt-2">Akun aktif</span>
        </div>
    </div>
    <div class="col-sm-12 col-xl">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Akun Nonaktif</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($summary['nonaktif']) }}</div>
            <span class="badge badge-soft-danger mt-2">Tidak dapat login</span>
        </div>
    </div>
</div>

<div class="rice-card p-3 p-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Pengguna</h5>
            <div class="text-muted small">Cari dan filter akun berdasarkan nama, username, nomor telepon, role, atau status.</div>
        </div>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-rice">
            <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </a>
    </div>

    <form action="{{ route('admin.pengguna.index') }}" method="GET" class="row g-3 mb-4">
        <div class="col-lg-5">
            <label for="search" class="form-label small fw-semibold">Cari Pengguna</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input
                    type="search"
                    class="form-control"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] }}"
                    placeholder="Nama, username, atau nomor telepon"
                >
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label for="role" class="form-label small fw-semibold">Role</label>
            <select class="form-select" id="role" name="role">
                <option value="">Semua Role</option>
                @foreach ($roleOptions as $value => $label)
                    <option value="{{ $value }}" @selected($filters['role'] === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-lg-2">
            <label for="status_akun" class="form-label small fw-semibold">Status</label>
            <select class="form-select" id="status_akun" name="status_akun">
                <option value="">Semua Status</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status_akun'] === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 d-flex align-items-end gap-2">
            <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">
            <button type="submit" class="btn btn-rice flex-grow-1">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            @if ($filters['search'] !== '' || $filters['role'] !== '' || $filters['status_akun'] !== '')
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>

    @if ($penggunaList->isEmpty())
        <div class="text-center py-5">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3"
                 style="width: 72px; height: 72px;">
                <i class="bi bi-person-x fs-2"></i>
            </div>
            <h6 class="fw-bold">Pengguna tidak ditemukan</h6>
            <p class="text-muted small mb-3">Ubah kata kunci atau filter untuk menampilkan akun lain.</p>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-success">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pencarian
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Nomor Telepon</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penggunaList as $pengguna)
                        @php
                            $role = \App\Enums\UserRole::fromNormalized($pengguna->role);
                            $status = \App\Enums\AccountStatus::fromNormalized($pengguna->status_akun);
                            $isSelf = (int) $pengguna->id_pengguna === $currentUserId;
                            $hasActivity = (bool) $pengguna->memiliki_riwayat_penjualan
                                || (bool) $pengguna->memiliki_riwayat_stok;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($pengguna->foto_profil)
                                        <img
                                            src="{{ Storage::disk('public')->url($pengguna->foto_profil) }}"
                                            alt="Foto {{ $pengguna->nama }}"
                                            class="rounded-circle object-fit-cover"
                                            width="42"
                                            height="42"
                                        >
                                    @else
                                        <span class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center fw-bold"
                                              style="width: 42px; height: 42px;">
                                            {{ strtoupper(substr($pengguna->nama, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $pengguna->nama }}</div>
                                        @if ($hasActivity)
                                            <span class="text-muted small">
                                                <i class="bi bi-clock-history me-1"></i>Memiliki riwayat
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><code class="text-dark">{{ $pengguna->username }}</code></td>
                            <td>
                                <span class="badge badge-soft-success">
                                    {{ $role?->label() ?? $pengguna->role }}
                                </span>
                            </td>
                            <td>{{ $pengguna->no_telp ?: '-' }}</td>
                            <td>
                                @if ($status === \App\Enums\AccountStatus::Aktif)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    @can('view', $pengguna)
                                        <a href="{{ route('admin.pengguna.show', $pengguna) }}"
                                           class="btn btn-sm btn-outline-success"
                                           title="Lihat detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan

                                    @can('update', $pengguna)
                                        <a href="{{ route('admin.pengguna.edit', $pengguna) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit pengguna">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan

                                    @can('toggleStatus', $pengguna)
                                        <form action="{{ route('admin.pengguna.toggle-status', $pengguna) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="btn btn-sm {{ $status === \App\Enums\AccountStatus::Aktif ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $isSelf ? 'Akun sendiri tidak dapat dinonaktifkan' : ($status === \App\Enums\AccountStatus::Aktif ? 'Nonaktifkan akun' : 'Aktifkan akun') }}"
                                                @disabled($isSelf)
                                            >
                                                <i class="bi {{ $status === \App\Enums\AccountStatus::Aktif ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-4">
            <div class="text-muted small">
                Menampilkan {{ $penggunaList->firstItem() }}–{{ $penggunaList->lastItem() }}
                dari {{ $penggunaList->total() }} pengguna
            </div>
            <div>
                {{ $penggunaList->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection
