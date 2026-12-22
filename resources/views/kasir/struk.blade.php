@extends('layouts.app')

@section('title', 'Struk Transaksi')
@section('header_title', 'Struk Transaksi')
@section('header_subtitle', 'Rincian pembayaran dan cetak struk penjualan beras')

@push('styles')
<style>
    .struk-kertas {
        max-width: 440px;
        margin: 0 auto;
        background-color: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 1.5rem;
    }

    .struk-garis {
        border-top: 1px dashed #cbd5e1;
        margin: 0.9rem 0;
    }

    @media print {
        body {
            background-color: #ffffff !important;
        }
        .rice-sidebar,
        .rice-topbar,
        .no-print {
            display: none !important;
        }
        .rice-main-wrapper,
        main {
            padding: 0 !important;
            margin: 0 !important;
        }
        .rice-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .struk-kertas {
            max-width: 100%;
            border: none;
            padding: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    $trx = $transaksi ?? (object) [
        'kode' => 'TRX-88292',
        'tanggal' => now()->format('d/m/Y H:i'),
        'kasir' => Auth::user()->nama ?? 'Kasir Toko',
        'pelanggan' => 'Pelanggan Umum',
        'metode' => 'Tunai (Cash)',
        'total' => 138500,
        'bayar' => 150000,
        'kembalian' => 11500,
        'items' => [
            (object) ['nama' => 'Beras Pandan Wangi', 'berat' => 5, 'harga' => 17000, 'subtotal' => 85000],
            (object) ['nama' => 'Beras Merah Organik', 'berat' => 2, 'harga' => 17500, 'subtotal' => 35000],
            (object) ['nama' => 'Beras Setra Ramos', 'berat' => 1.5, 'harga' => 13000, 'subtotal' => 19500],
        ],
    ];
    $totalHitung = $trx->total ?? collect($trx->items ?? [])->sum('subtotal');
    $bayarHitung = $trx->bayar ?? $totalHitung;
    $kembaliHitung = $trx->kembalian ?? max(0, $bayarHitung - $totalHitung);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route('kasir.transaksi') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Kasir
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('kasir.riwayat') }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
        </a>
        @if (isset($trx->id))
            <form method="POST" action="{{ route('kasir.struk.cetak', $trx->id) }}">
                @csrf
                <button type="submit" class="btn btn-rice btn-sm fw-semibold">
                    <i class="bi bi-printer me-1"></i> Cetak Struk
                </button>
            </form>
        @endif
    </div>
</div>

<div class="rice-card p-3 p-md-4">
    <div class="struk-kertas">
        <!-- Header Toko -->
        <div class="text-center">
            <div class="fw-bold fs-5 text-dark">KASIR BERAS</div>
            <div class="small text-muted">Toko Beras &amp; Inventori</div>
            <div class="small text-muted">Jl. Raya Beras No. 12, Cimahi</div>
        </div>

        <div class="struk-garis"></div>

        <!-- Info Transaksi -->
        <div class="small">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">No. Struk</span>
                <span class="fw-semibold">#{{ $trx->kode ?? 'TRX-00001' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Tanggal</span>
                <span>{{ $trx->tanggal ?? now()->format('d/m/Y H:i') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Kasir</span>
                <span>{{ $trx->kasir ?? (Auth::user()->nama ?? 'Kasir') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Pelanggan</span>
                <span>{{ $trx->pelanggan ?? 'Pelanggan Umum' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Pembayaran</span>
                <span>{{ $trx->metode ?? 'Tunai' }}</span>
            </div>
        </div>

        <div class="struk-garis"></div>

        <!-- Rincian Item Beras -->
        <div class="small">
            @foreach(($trx->items ?? []) as $item)
                @php
                    $namaItem = $item->nama ?? $item->nama_beras ?? 'Beras';
                    $beratItem = $item->berat ?? $item->qty ?? 1;
                    $hargaItem = $item->harga ?? $item->harga_satuan ?? 0;
                    $subItem = $item->subtotal ?? ($beratItem * $hargaItem);
                @endphp
                <div class="mb-2">
                    <div class="fw-semibold">{{ $namaItem }}</div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>{{ number_format($beratItem, 2, ',', '.') }} Kg &times; Rp {{ number_format($hargaItem, 0, ',', '.') }}</span>
                        <span class="text-dark fw-semibold">Rp {{ number_format($subItem, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="struk-garis"></div>

        <!-- Total, Bayar, Kembalian -->
        <div class="small">
            <div class="d-flex justify-content-between fw-bold fs-6 mb-1">
                <span>TOTAL</span>
                <span>Rp {{ number_format($totalHitung, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between text-muted mb-1">
                <span>Bayar</span>
                <span>Rp {{ number_format($bayarHitung, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between fw-semibold text-success">
                <span>Kembalian</span>
                <span>Rp {{ number_format($kembaliHitung, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="struk-garis"></div>

        <!-- Footer Struk -->
        <div class="text-center small text-muted">
            <div>Terima kasih telah berbelanja beras di toko kami.</div>
            <div>Simpan struk ini sebagai bukti pembayaran sah.</div>
        </div>
    </div>
</div>
@endsection

@if (session('cetak_otomatis'))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                window.print();
            });
        </script>
    @endpush
@endif