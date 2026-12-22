<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok - Kasir Beras</title>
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
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-none d-md-block">
        <div class="mb-4 px-2">
            <div class="fw-bold fs-5">Kasir Beras</div>
            <small class="text-white-50">Toko Beras &amp; Inventori</small>
        </div>
        <div class="text-uppercase small text-white-50 px-2 mb-2">Menu Admin</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard Admin</a>
            <a class="nav-link" href="{{ route('admin.stok.index') }}">Manajemen Stok</a>
            <a class="nav-link active" href="{{ route('admin.riwayat-stok.index') }}">Riwayat Stok</a>
        </nav>
    </aside>

    <div class="flex-grow-1 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h4 class="mb-0 fw-bold">Riwayat Perubahan Stok</h4>
                <small class="text-muted">Catatan setiap perubahan stok masuk, keluar, dan penyesuaian</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard</a>
                <a href="{{ route('admin.stok.index') }}" class="btn btn-success btn-sm">Kembali ke Manajemen Stok</a>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.riwayat-stok.index') }}" class="row g-2">
                    <div class="col-md-3">
                        <select name="id_beras" class="form-select">
                            <option value="">Semua Beras</option>
                            @foreach ($berasList as $b)
                                <option value="{{ $b->id_beras }}" {{ request('id_beras') == $b->id_beras ? 'selected' : '' }}>
                                    {{ $b->nama_beras }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="jenis_perubahan" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="masuk" {{ request('jenis_perubahan') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="keluar" {{ request('jenis_perubahan') === 'keluar' ? 'selected' : '' }}>Keluar</option>
                            <option value="penyesuaian" {{ request('jenis_perubahan') === 'penyesuaian' ? 'selected' : '' }}>Penyesuaian</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="id_pengguna" class="form-select">
                            <option value="">Semua Pengguna</option>
                            @foreach ($penggunaList as $p)
                                <option value="{{ $p->id_pengguna }}" {{ request('id_pengguna') == $p->id_pengguna ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                    </div>
                    <div class="col-md-3 d-flex gap-1">
                        <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                        <button type="submit" class="btn btn-success">Filter</button>
                        <a href="{{ route('admin.riwayat-stok.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Beras</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Stok Sebelum</th>
                            <th>Stok Sesudah</th>
                            <th>Pengguna</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatList as $row)
                            @php
                                $jumlahFmt = number_format((float) $row->jumlah_kg, 2);
                                $prefixJumlah = match ($row->jenis_perubahan) {
                                    'masuk' => '+',
                                    'keluar' => '-',
                                    default => '±',
                                };
                            @endphp
                            <tr>
                                <td>{{ optional($row->tanggal)->format('d/m/Y H:i') }}</td>
                                <td class="fw-semibold">{{ $row->beras->nama_beras ?? '-' }}</td>
                                <td>
                                    @if ($row->jenis_perubahan === 'masuk')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Masuk</span>
                                    @elseif ($row->jenis_perubahan === 'keluar')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Keluar</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Penyesuaian</span>
                                    @endif
                                </td>
                                <td>{{ $prefixJumlah }}{{ $jumlahFmt }} kg</td>
                                <td>{{ number_format((float) $row->stok_sebelum, 2) }} kg</td>
                                <td class="fw-bold">{{ number_format((float) $row->stok_sesudah, 2) }} kg</td>
                                <td>{{ $row->pengguna->nama ?? '-' }}</td>
                                <td>{{ $row->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada catatan riwayat stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($riwayatList->hasPages())
                <div class="card-footer bg-white">
                    {{ $riwayatList->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
</body>
</html>