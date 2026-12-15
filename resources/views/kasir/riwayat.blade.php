@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('header_title', 'Riwayat Transaksi')
@section('header_subtitle', 'Daftar transaksi penjualan beras dan akses cetak ulang struk')

@section('content')

@php
    $daftarTransaksi = $transaksi ?? collect();
@endphp

<!-- Filter & Pencarian -->
<div class="rice-card p-3 p-md-4 mb-4">
    <div class="row g-2 g-md-3 align-items-end">

        <div class="col-md-5">
            <label for="cariRiwayat" class="form-label small fw-semibold">
                Cari Transaksi
            </label>

            <div class="input-group">
                <span class="input-group-text bg-light">
                    <i class="bi bi-search text-muted"></i>
                </span>

                <input
                    type="text"
                    id="cariRiwayat"
                    class="form-control"
                    placeholder="Cari nomor struk, pelanggan, atau jenis beras..."
                >
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label for="filterStatus" class="form-label small fw-semibold">
                Status
            </label>

            <select id="filterStatus" class="form-select">
                <option value="">Semua Status</option>
                <option value="Selesai">Selesai</option>
                <option value="Dibatalkan">Dibatalkan</option>
            </select>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-md-end gap-2">

            <button
                type="button"
                id="btnResetFilter"
                class="btn btn-outline-secondary"
            >
                Reset
            </button>

            <a
                href="{{ route('kasir.transaksi') }}"
                class="btn btn-rice fw-semibold"
            >
                <i class="bi bi-cart-plus me-1"></i>
                Transaksi Baru
            </a>

        </div>
    </div>
</div>

<!-- Tabel Riwayat Transaksi -->
<div class="rice-card p-3 p-md-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h6 class="fw-bold mb-0">
            Daftar Riwayat Transaksi
        </h6>

        <span
            class="badge badge-soft-success px-3 py-2"
            id="jumlahDataBadge"
        >
            {{ $daftarTransaksi->count() }} Transaksi
        </span>

    </div>

    <div class="table-responsive">

        <table
            class="table table-hover align-middle mb-0 small"
            id="tabelRiwayat"
        >

            <thead class="table-light">
                <tr>
                    <th>No. Struk</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Rincian Produk</th>
                    <th class="text-end">Total Berat</th>
                    <th class="text-end">Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($daftarTransaksi as $item)

                    <tr
                        class="baris-transaksi"
                        data-status="{{ $item->status }}"
                    >

                        <td class="fw-bold text-dark">
                            #{{ $item->kode }}
                        </td>

                        <td class="text-muted">
                            {{ $item->tanggal }}
                        </td>

                        <td>
                            {{ $item->pelanggan }}
                        </td>

                        <td>
                            {{ $item->rincian }}
                        </td>

                        <td class="text-end">
                            {{ number_format((float) $item->total_berat, 2, ',', '.') }} Kg
                        </td>

                        <td class="text-end fw-semibold text-success">
                            Rp {{ number_format((float) $item->total, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->metode }}
                        </td>

                        <td>

                            @if($item->status === 'Selesai')

                                <span class="badge badge-soft-success">
                                    Selesai
                                </span>

                            @elseif($item->status === 'Dibatalkan')

                                <span class="badge badge-soft-warning">
                                    Dibatalkan
                                </span>

                            @else

                                <span class="badge badge-soft-warning">
                                    {{ $item->status }}
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            @if($item->status === 'Selesai')

                                <a
                                    href="{{ route('kasir.struk', ['penjualan' => $item->id]) }}"
                                    class="btn btn-sm btn-outline-success"
                                    title="Lihat dan Cetak Struk"
                                >
                                    <i class="bi bi-printer me-1"></i>
                                    Struk
                                </a>

                            @else

                                <span class="text-muted">
                                    -
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">

                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>

                            Belum ada data riwayat transaksi.

                            <div class="small mt-1">
                                Transaksi yang berhasil disimpan akan muncul di sini.
                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div
            id="pesanTidakDitemukan"
            class="text-center text-muted py-4"
            style="display: none;"
        >
            Data transaksi tidak ditemukan.
        </div>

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
    const pesanTidakDitemukan = document.getElementById('pesanTidakDitemukan');

    function terapkanFilter() {

        const kataKunci = cariRiwayat.value.toLowerCase().trim();
        const statusDipilih = filterStatus.value;

        let tampil = 0;

        barisList.forEach(baris => {

            const teksBaris = baris.textContent.toLowerCase();
            const statusBaris = baris.getAttribute('data-status');

            const cocokCari =
                kataKunci === '' || teksBaris.includes(kataKunci);

            const cocokStatus =
                statusDipilih === '' || statusBaris === statusDipilih;

            if (cocokCari && cocokStatus) {

                baris.style.display = '';
                tampil++;

            } else {

                baris.style.display = 'none';

            }

        });

        jumlahDataBadge.textContent = tampil + ' Transaksi';

        pesanTidakDitemukan.style.display =
            tampil === 0 && barisList.length > 0 ? 'block' : 'none';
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
