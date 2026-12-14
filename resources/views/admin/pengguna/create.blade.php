@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('header_title', 'Tambah Pengguna')
@section('header_subtitle', 'Buat akun pengguna baru dengan role dan status yang sesuai')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tambah Pengguna</h4>
        <div class="text-muted small">Lengkapi data akun dan foto profil pengguna baru.</div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-success">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="rice-card p-3 p-md-4">
    <form action="{{ route('admin.pengguna.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        @include('admin.pengguna._form', ['isEdit' => false])

        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-rice">
                <i class="bi bi-person-plus me-1"></i> Simpan Pengguna
            </button>
        </div>
    </form>
</div>
@endsection
