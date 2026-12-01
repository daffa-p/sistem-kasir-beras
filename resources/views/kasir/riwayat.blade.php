@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('header_title', 'Riwayat Transaksi')
@section('header_subtitle', 'Daftar transaksi penjualan beras dan akses cetak ulang struk')

@section('content')
@php
    $daftarTransaksi = $transaksi ?? [
        (object) [
            'id' => 1,
            'kode' => 'TRX-88292',
            'tanggal' => '01 Des 2026, 14:30 WIB',
            'pelanggan' => 'Pelanggan Umum',
            'rincian' => 'Beras Pandan Wangi (5 Kg), Beras Merah (2 Kg)',
            'total_berat' => 7,
            'total' => 120000,
            'metode' => 'Tunai',
            'status' => 'Selesai',
        ],
        (object) [
            'id' => 2,
            'kode' => 'TRX-88291',
            'tanggal' => '01 Des 2026, 14:15 WIB',
            'pelanggan' => 'Ibu Siti',
            'rincian' => 'Beras Pandan Wangi (5 Kg)',
            'total_berat' => 5,
            'total' => 85000,
            'metode' => 'Tunai',
            'status' => 'Selesai',
        ],
        (object) [
            'id' => 3,
            'kode' => 'TRX-88290',
            'tanggal' => '01 Des 2026, 13:58 WIB',
            'pelanggan' => 'Warung Berkah',
            'rincian' => 'Beras Setra Ramos (50 Kg)',
            'total_berat' => 50,
            'total' => 650000,
            'metode' => 'Transfer / QRIS',
            'status' => 'Selesai',
        ],
    ];
@endphp

<!-- Filter & Pencarian -->
<div class="rice-card p-3 p-md-4 mb-4">
    <div class="row g-2 g-md-3 align-items-end">
        <div class="col-md-5">
            <label for="cariRiwayat" class="form-label small fw-semibold">Cari Transaksi</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="cariRiwayat" class="form-control" placeholder="Cari nomor struk, pelanggan, atau jenis beras...">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label for="filterStatus" class="form-label small fw-semibold">Status</label>
            <select id="filterStatus" class="form-select">
                <option value="">Semua Status</option>
                <option value="Selesai">Selesai</option>
                <option value="Tertunda">Tertunda</option>
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex justify-content-md-end gap-2">
            <button type="button" id="btnResetFilter" class="btn btn-outline-secondary">
                Reset
            </button>
            <a href="{{ Route::has('kasir.transaksi') ? route('kasir.transaksi') : '#' }}" class="btn btn-rice fw-semibold">
                <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Transaksi -->
<div class="rice-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Riwayat Transaksi</h6>
        <span class="badge badge-soft-success px-3 py-2" id="jumlahDataBadge">
            {{ count($daftarTransaksi) }} Transaksi
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="tabelRiwayat">
            <thead class="table-light">
                <tr>
                    <th>No. Struk</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Rincian Produk</th>
                    <th class="text-end">Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarTransaksi as $item)
                    <tr class="baris-transaksi" data-status="{{ $item->status ?? 'Selesai' }}">
                        <td class="fw-bold text-dark">#{{ $item->kode ?? ('TRX-' . $item->id) }}</td>
                        <td class="text-muted">{{ $item->tanggal ?? '-' }}</td>
                        <td>{{ $item->pelanggan ?? 'Pelanggan Umum' }}</td>
                        <td>{{ $item->rincian ?? '-' }}</td>
                        <td class="text-end fw-semibold text-success">
                            Rp {{ number_format($item->total ?? 0, 0, ',', '.') }}
                        </td>
                        <td>{{ $item->metode ?? 'Tunai' }}</td>
                        <td>
                            @if(($item->status ?? 'Selesai') === 'Selesai')
                                <span class="badge badge-soft-success">Selesai</span>
                            @else
                                <span class="badge badge-soft-warning">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ Route::has('kasir.struk') ? route('kasir.struk') : '#' }}"
                               class="btn btn-sm btn-outline-success" title="Lihat & Cetak Struk">
                                <i class="bi bi-printer me-1"></i> Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data riwayat transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cariRiwayat = document.getElementById('cariRiwayat');
    const filterStatus = document.getElementById('filterStatus');
    const btnResetFilter = document.getElementById('btnResetFilter');
    const barisList = document.querySelectorAll('.baris-transaksi');
    const jumlahDataBadge = document.getElementById('jumlahDataBadge');

    function terapkanFilter() {
        const kataKunci = cariRiwayat.value.toLowerCase().trim();
        const statusDipilih = filterStatus.value;
        let tampil = 0;

        barisList.forEach(baris => {
            const teksBaris = baris.textContent.toLowerCase();
            const statusBaris = baris.getAttribute('data-status');

            const cocokCari = kataKunci === '' || teksBaris.includes(kataKunci);
            const cocokStatus = statusDipilih === '' || statusBaris === statusDipilih;

            if (cocokCari && cocokStatus) {
                baris.style.display = '';
                tampil++;
            } else {
                baris.style.display = 'none';
            }
        });

        jumlahDataBadge.textContent = tampil + ' Transaksi';
    }

    cariRiwayat.addEventListener('input', terapkanFilter);
    filterStatus.addEventListener('change', terapkanFilter);

    btnResetFilter.addEventListener('click', function () {
        cariRiwayat.value = '';
        filterStatus.value = '';
        terapkanFilter();
    });
});
</script>
@endpush