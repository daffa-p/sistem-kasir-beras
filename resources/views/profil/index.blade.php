@extends('layouts.app')

@section('title', 'Profil Pengguna')
@section('header_title', 'Profil Pengguna')
@section('header_subtitle', 'Kelola informasi akun, foto profil, dan kata sandi milik Anda')

@push('styles')
    <style>
        .avatar-preview {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e9ecef;
        }
    </style>
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali input Anda:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rice-card p-3 p-md-4">
        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="d-flex align-items-center gap-3 mb-4">
                @if (!empty($pengguna->foto_profil))
                    <img src="{{ asset('storage/' . $pengguna->foto_profil) }}" alt="Foto Profil" class="avatar-preview">
                @else
                    <div class="avatar-preview d-flex align-items-center justify-content-center bg-light text-secondary fw-bold fs-4">
                        {{ strtoupper(substr($pengguna->nama ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="fw-semibold">{{ $pengguna->nama }}</div>
                    <small class="text-muted text-uppercase">Role: {{ $pengguna->role ?? '-' }}</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           value="{{ old('nama', $pengguna->nama) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="{{ old('username', $pengguna->username) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="no_telp" class="form-label">No. Telepon</label>
                    <input type="text" id="no_telp" name="no_telp" class="form-control"
                           value="{{ old('no_telp', $pengguna->no_telp) }}">
                </div>

                <div class="col-md-6">
                    <label for="foto_profil" class="form-label">Foto Profil (JPG, PNG, WEBP - maks. 2MB)</label>
                    <input type="file" id="foto_profil" name="foto_profil" class="form-control"
                           accept=".jpg,.jpeg,.png,.webp,image/*">
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password Baru (opsional)</label>
                    <input type="password" id="password" name="password" class="form-control"
                           autocomplete="new-password">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-rice">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>
@endsection