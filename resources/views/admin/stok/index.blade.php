@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Manajemen Stok Beras</h1>
            <p class="text-muted mb-0">Kelola stok masuk, stok keluar, dan penyesuaian stok gudang.</p>
        </div>
        <a href="{{ route('admin.riwayat-stok.index') }}" class="btn btn-outline-secondary">
            Lihat Riwayat Stok
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Perubahan / Penyesuaian Stok --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            Catat Perubahan Stok
        </div>
        <div class="card-body">
            <form action="{{ route('admin.stok.sesuaikan') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_beras" class="form-label">Pilih Beras</label>
                        <select name="id_beras" id="id_beras" class="form-select" required>
                            <option value="">-- Pilih Jenis Beras --</option>
                            @foreach ($berasList as $item)
                                <option value="{{ $item->id_beras }}" {{ old('id_beras') == $item->id_beras ? 'selected' : '' }}>
                                    {{ $item->nama_beras }} (Stok: {{ number_format($item->stok_kg, 2) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="jenis_perubahan" class="form-label">Jenis Perubahan</label>
                        <select name="jenis_perubahan" id="jenis_perubahan" class="form-select" required>
                            <option value="masuk" {{ old('jenis_perubahan') === 'masuk' ? 'selected' : '' }}>Stok Masuk (+)</option>
                            <option value="keluar" {{ old('jenis_perubahan') === 'keluar' ? 'selected' : '' }}>Stok Keluar (-)</option>
                            <option value="penyesuaian" {{ old('jenis_perubahan') === 'penyesuaian' ? 'selected' : '' }}>Penyesuaian / Opname</option>
                        </select>
                    </div>

                    <div class="col-md-2" id="group_jumlah_kg">
                        <label for="jumlah_kg" class="form-label">Jumlah (kg)</label>
                        <input type="number" step="0.01" min="0.01" name="jumlah_kg" id="jumlah_kg"
                               class="form-control" value="{{ old('jumlah_kg') }}" placeholder="Contoh: 25">
                    </div>

                    <div class="col-md-3 d-none" id="group_stok_target">
                        <label for="stok_target" class="form-label">Stok Akhir Hasil Opname (kg)</label>
                        <input type="number" step="0.01" min="0" name="stok_target" id="stok_target"
                               class="form-control" value="{{ old('stok_target') }}" placeholder="Contoh: 150">
                    </div>

                    <div class="col-md-6">
                        <label for="keterangan" class="form-label">Keterangan Wajib</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control"
                               value="{{ old('keterangan') }}" placeholder="Contoh: Restock supplier / Beras rusak / Stok opname" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Simpan Stok</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Daftar Stok --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.stok.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="cari" class="form-label">Cari Nama Beras</label>
                    <input type="text" name="cari" id="cari" class="form-control" value="{{ request('cari') }}" placeholder="Nama beras...">
                </div>
                <div class="col-md-3">
                    <label for="id_kategori" class="form-label">Kategori</label>
                    <select name="id_kategori" id="id_kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="stok_rendah" value="1" id="stok_rendah" {{ request('stok_rendah') ? 'checked' : '' }}>
                        <label class="form-check-label" for="stok_rendah">
                            Stok &le; {{ $ambangStokRendah }} kg
                        </label>
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.stok.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Stok Beras --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Beras</th>
                        <th>Kategori</th>
                        <th>Stok (kg)</th>
                        <th>Harga per kg</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berasList as $beras)
                        <tr>
                            <td>{{ $beras->nama_beras }}</td>
                            <td>{{ $beras->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                {{ number_format($beras->stok_kg, 2) }}
                                @if ($beras->stok_kg <= $ambangStokRendah)
                                    <span class="badge bg-danger ms-1">Stok Rendah</span>
                                @endif
                            </td>
                            <td>Rp{{ number_format($beras->harga_per_kg, 0, ',', '.') }}</td>
                            <td>{{ $beras->status_beras }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada data beras.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $berasList->links() }}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisSelect = document.getElementById('jenis_perubahan');
        const groupJumlah = document.getElementById('group_jumlah_kg');
        const groupTarget = document.getElementById('group_stok_target');

        function toggleInputStok() {
            if (jenisSelect.value === 'penyesuaian') {
                groupJumlah.classList.add('d-none');
                groupTarget.classList.remove('d-none');
            } else {
                groupTarget.classList.add('d-none');
                groupJumlah.classList.remove('d-none');
            }
        }

        jenisSelect.addEventListener('change', toggleInputStok);
        toggleInputStok();
    });
</script>
@endsection