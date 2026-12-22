@extends('layouts.app')

@section('title', 'Riwayat Stok')
@section('header_title', 'Riwayat Perubahan Stok')
@section('header_subtitle', 'Catatan setiap perubahan stok masuk, keluar, dan penyesuaian')

@section('content')
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard</a>
        <a href="{{ route('admin.stok.index') }}" class="btn btn-rice btn-sm">Manajemen Stok</a>
    </div>

    <div class="rice-card p-3 p-md-4 mb-3">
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

        <div class="rice-card p-3 p-md-4">
            <div class="table-responsive">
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
                <div class="pt-3">
                    {{ $riwayatList->links() }}
                </div>
            @endif
        </div>
@endsection