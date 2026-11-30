@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Stok Beras</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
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
                    <td>{{ $beras->stok_kg }}</td>
                    <td>Rp{{ number_format($beras->harga_per_kg, 0, ',', '.') }}</td>
                    <td>{{ $beras->status_beras }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data beras.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $berasList->links() }}
</div>
@endsection