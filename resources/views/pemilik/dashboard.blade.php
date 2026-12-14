@extends('layouts.app')

@section('title', 'Dashboard Pemilik Toko')
@section('header_title', 'Dashboard Pemilik Toko')
@section('header_subtitle', 'Pemantauan performa penjualan, volume beras terjual, dan laporan')

@section('content')
<!-- Header Aksi Laporan -->
<div class="rice-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <span class="fw-semibold small text-muted">Periode Ringkasan:</span>
        <span class="badge badge-soft-success ms-1">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('pemilik.laporan') }}" class="btn btn-sm btn-rice">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Buka Laporan Penjualan
        </a>
    </div>
</div>

<!-- Ringkasan Kinerja Penjualan -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold">Pendapatan Bulan Ini</div>
            <div class="fs-4 fw-bold text-success mt-1">
                Rp {{ number_format($penjualanBulanIni->total_pendapatan ?? 0, 0, ',', '.') }}
            </div>
            <span class="badge badge-soft-success mt-2">
                Hari ini: Rp {{ number_format($penjualanHariIni->total_pendapatan ?? 0, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold">Transaksi Berhasil (Bulan Ini)</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($penjualanBulanIni->total_transaksi ?? 0, 0, ',', '.') }}</div>
            <span class="badge badge-soft-success mt-2">
                Hari ini: {{ $penjualanHariIni->total_transaksi ?? 0 }} transaksi
            </span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold">Beras Terjual (Bulan Ini)</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($totalKgBulanIni ?? 0, 2, ',', '.') }} Kg</div>
            <span class="text-muted small d-block mt-2">Total kuantitas transaksi berhasil</span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold">Produk Terlaris</div>
            @if($topProduk->isNotEmpty())
                <div class="fs-5 fw-bold text-success mt-1">{{ $topProduk->first()->nama_beras }}</div>
                <span class="badge badge-soft-success mt-2">
                    Terjual {{ number_format($topProduk->first()->total_kg, 2, ',', '.') }} Kg
                </span>
            @else
                <div class="fs-6 fw-bold text-muted mt-1">Belum ada data</div>
                <span class="text-muted small d-block mt-2">Belum ada transaksi bulan ini</span>
            @endif
        </div>
    </div>
</div>

<!-- Grafik Tren & Daftar Produk Terlaris -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Tren Pendapatan 7 Hari Terakhir</h6>
                <span class="text-muted small">Hanya transaksi berhasil</span>
            </div>
            <canvas id="ownerTrendChart" height="195"></canvas>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="rice-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Top 5 Produk Terlaris</h6>
                <a href="{{ route('pemilik.laporan') }}" class="small text-success text-decoration-none fw-semibold">Detail Laporan</a>
            </div>

            <div class="list-group list-group-flush">
                @forelse($topProduk as $index => $produk)
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold small">{{ $index + 1 }}. {{ $produk->nama_beras }}</div>
                            <small class="text-muted">Rp {{ number_format($produk->harga_per_kg, 0, ',', '.') }} / Kg</small>
                        </div>
                        <span class="badge badge-soft-success">{{ number_format($produk->total_kg, 2, ',', '.') }} Kg</span>
                    </div>
                @empty
                    <div class="text-center text-muted small py-4">
                        Belum ada data penjualan produk bulan ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- 5 Transaksi Berhasil Terbaru -->
<div class="rice-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Transaksi Berhasil Terbaru</h6>
        <a href="{{ route('pemilik.laporan') }}" class="small text-success text-decoration-none fw-semibold">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th class="text-end">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                    <tr>
                        <td class="fw-semibold">#TRX-{{ str_pad($trx->id_penjualan, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->nama_kasir }}</td>
                        <td class="text-end fw-bold text-success">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi berhasil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('ownerTrendChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartData),
                backgroundColor: '#0b5335',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
