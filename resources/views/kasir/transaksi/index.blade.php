
@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('header_title', 'Transaksi Penjualan')
@section('header_subtitle', 'Pilih produk beras untuk memulai transaksi baru')

@section('content')

<div class="rice-card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Produk Beras</h5>
            <p class="text-muted small mb-0">
                Pilih produk yang tersedia untuk dijual.
            </p>
        </div>

        <span class="badge badge-soft-success">
            {{ $beras->count() }} Produk Tersedia
        </span>
    </div>

    @if($beras->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <h6 class="fw-bold mt-3">Belum Ada Produk</h6>
            <p class="text-muted small">
                Belum ada produk beras aktif dengan stok tersedia.
            </p>
        </div>
    @else

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Beras</th>
                        <th>Harga per Kg</th>
                        <th>Stok Tersedia</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($beras as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="fw-semibold">
                            {{ $item->nama_beras }}
                        </td>

                        <td>
                            Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($item->stok_kg, 2, ',', '.') }} Kg
                        </td>

                        <td>
                            <span class="badge badge-soft-success">
                                Tersedia
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif
</div>

@endsection
