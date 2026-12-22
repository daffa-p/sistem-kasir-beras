@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('header_title', 'Edit Pengguna')
@section('header_subtitle', 'Perbarui data akun, role, status, dan foto profil pengguna')

@section('content')
@php
    $isSelf = (int) Auth::id() === (int) $pengguna->id_pengguna;
    $role = \App\Enums\UserRole::fromNormalized($pengguna->role);
    $status = \App\Enums\AccountStatus::fromNormalized($pengguna->status_akun);
@endphp

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Edit Pengguna</h4>
        <div class="text-muted small">Perbarui informasi akun pengguna yang dipilih.</div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-success">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="rice-card p-3 p-md-4 mb-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
        @if ($fotoProfilUrl)
            <img
                src="{{ $fotoProfilUrl }}"
                alt="Foto {{ $pengguna->nama }}"
                class="rounded-circle object-fit-cover border"
                width="72"
                height="72"
            >
        @else
            <span class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center fw-bold fs-4"
                  style="width: 72px; height: 72px;">
                {{ strtoupper(substr($pengguna->nama, 0, 1)) }}
            </span>
        @endif

        <div>
            <h5 class="fw-bold mb-1">{{ $pengguna->nama }}</h5>
            <div class="text-muted small">
                <code class="text-dark">{{ $pengguna->username }}</code>
                <span class="mx-1">•</span>
                {{ $role?->label() ?? $pengguna->role }}
                <span class="mx-1">•</span>
                {{ $status?->label() ?? $pengguna->status_akun }}
            </div>
            @if ($isSelf)
                <span class="badge badge-soft-warning mt-2">
                    <i class="bi bi-shield-lock me-1"></i>Akun sendiri
                </span>
            @endif
        </div>
    </div>
</div>

<div class="rice-card p-3 p-md-4">
    <form action="{{ route('admin.pengguna.update', $pengguna) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.pengguna._form', [
            'isEdit' => true,
            'isSelf' => $isSelf,
        ])

        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-rice">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
