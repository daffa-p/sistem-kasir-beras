@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('header_title', 'Laporan Penjualan')
@section('header_subtitle', 'Rekapitulasi transaksi berhasil berdasarkan rentang tanggal')

@push('styles')
<style>
    @media print {
        /* Sembunyikan navigasi, sidebar, dan form filter saat dicetak */
        .no-print,
        aside,
        nav,
        .sidebar,
        .navbar {
            display: none !important;
        }
        .rice-main-wrapper {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .rice-card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
        .print-header {
            display: block !important;
        }
    }
    .print-header {
        display: none;
    }
</style>
@endpush

@section('content')
<!-- Kop Laporan Khusus Saat Dicetak -->
<div class="print-header mb-4 border-bottom pb-3">
    <h4 class="fw-bold mb-1">LAPORAN PENJUALAN TOKO BERAS</h4>
    <div class="small text-muted">
        Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
        | Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<!-- Form Filter Periode Tanggal -->
<div class="rice-card p-3 p-md-4 mb-4 no-print">
    <form action="{{ route('pemilik.laporan') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="tanggal_mulai" class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                   class="form-control @error('tanggal_mulai') is-invalid @enderror"
                   value="{{ old('tanggal_mulai', $tanggalMulai) }}" required>
            @error('tanggal_mulai')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="tanggal_akhir" class="form-label small fw-semibold">Tanggal Akhir</label>
            <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                   class="form-control @error('tanggal_akhir') is-invalid @enderror"
                   value="{{ old('tanggal_akhir', $tanggalAkhir) }}" required>
            @error('tanggal_akhir')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-rice flex-grow-1">
                <i class="bi bi-funnel me-1"></i> Tampilkan
            </button>
            <a href="{{ route('pemilik.laporan') }}" class="btn btn-outline-secondary">
                Reset
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-success">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
        </div>
    </form>
</div>

<!-- Ringkasan Penjualan Periode Terpilih -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Total Pendapatan</div>
            <div class="fs-5 fw-bold text-success mt-1">
                Rp {{ number_format($ringkasan->total_pendapatan ?? 0, 0, ',', '.') }}
            </div>
            <small class="text-muted">Periode terpilih (Berhasil)</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Jumlah Transaksi</div>
            <div class="fs-5 fw-bold mt-1">{{ number_format($ringkasan->total_transaksi ?? 0, 0, ',', '.') }}</div>
            <small class="text-muted">Transaksi berhasil</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Total Beras Terjual</div>
            <div class="fs-5 fw-bold mt-1">{{ number_format($totalKgTerjual ?? 0, 2, ',', '.') }} Kg</div>
            <small class="text-muted">Akumulasi kuantitas terjual</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 h-100">
            <div class="text-muted small fw-semibold">Produk Terlaris</div>
            <div class="fs-6 fw-bold text-success mt-1">
                {{ $produkTerlaris->nama_beras ?? '-' }}
            </div>
            <small class="text-muted">
                {{ $produkTerlaris ? number_format($produkTerlaris->total_kg, 2, ',', '.') . ' Kg terjual' : 'Belum ada data' }}
            </small>
        </div>
    </div>
</div>

<!-- Rekap Penjualan Per Produk Beras -->
<div class="rice-card p-3 p-md-4 mb-4">
    <h6 class="fw-bold mb-3">Rekapitulasi Penjualan per Jenis Beras</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Beras</th>
                    <th class="text-end">Total Terjual (Kg)</th>
                    <th class="text-end">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapProduk as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->nama_beras }}</td>
                        <td class="text-end">{{ number_format($item->total_kg, 2, ',', '.') }} Kg</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->total_subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Tidak ada penjualan beras pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Detail Transaksi Berhasil -->
<div class="rice-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Transaksi Berhasil</h6>
        <span class="text-muted small">
            {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal &amp; Waktu</th>
                    <th>Kasir</th>
                    <th>Metode Bayar</th>
                    <th>Rincian Item Beras</th>
                    <th class="text-end">Total Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPenjualan as $index => $trx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">#TRX-{{ str_pad($trx->id_penjualan, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->nama_kasir }}</td>
                        <td>{{ $trx->nama_metode ?? '-' }}</td>
                        <td>
                            <ul class="mb-0 ps-3 small">
                                @foreach($detailItems[$trx->id_penjualan] ?? [] as $detail)
                                    <li>
                                        {{ $detail->nama_beras }} —
                                        {{ number_format($detail->jumlah_kg, 2, ',', '.') }} Kg
                                        (@ Rp {{ number_format($detail->harga_per_kg, 0, ',', '.') }})
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end fw-bold text-success">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada transaksi berhasil pada rentang tanggal yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($daftarPenjualan->isNotEmpty())
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6" class="text-end">Total Pendapatan Periode Ini</th>
                        <th class="text-end text-success fs-6">
                            Rp {{ number_format($ringkasan->total_pendapatan ?? 0, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
