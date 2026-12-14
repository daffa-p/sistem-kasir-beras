<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Kasir Beras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-green: #0f6b3e;
            --brand-green-dark: #0a4e2d;
        }
        body {
            background-color: #f4f6f8;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--brand-green) 0%, var(--brand-green-dark) 100%);
            color: #fff;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #fff;
            font-weight: 600;
        }
        .avatar-preview {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e9ecef;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-none d-md-block">
        <div class="mb-4 px-2">
            <div class="fw-bold fs-5">Kasir Beras</div>
            <small class="text-white-50">Toko Beras &amp; Inventori</small>
        </div>
        <nav class="nav flex-column">
            @if ($pengguna->role === 'admin')
                <a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard Admin</a>
                <a class="nav-link" href="{{ route('admin.stok.index') }}">Manajemen Stok</a>
                <a class="nav-link" href="{{ route('admin.riwayat-stok.index') }}">Riwayat Stok</a>
            @elseif ($pengguna->role === 'kasir')
                <a class="nav-link" href="{{ url('/kasir/dashboard') }}">Dashboard Kasir</a>
            @else
                <a class="nav-link" href="{{ url('/pemilik/dashboard') }}">Dashboard Pemilik</a>
            @endif
            <a class="nav-link active" href="{{ route('profil.index') }}">Profil Pengguna</a>
        </nav>
    </aside>

    <div class="flex-grow-1 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h4 class="mb-0 fw-bold">Profil Pengguna</h4>
                <small class="text-muted">Kelola informasi akun, foto profil, dan kata sandi milik Anda</small>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>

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

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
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
                        <button type="submit" class="btn btn-success">Simpan Perubahan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>