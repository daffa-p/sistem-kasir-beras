@extends('layouts.app')

@section('title', 'Antarmuka Kasir')
@section('header_title', 'Antarmuka Kasir')
@section('header_subtitle', 'Input penjualan beras, hitung total dan kembalian, lalu proses transaksi')

@push('styles')
<style>
    .keranjang-input {
        max-width: 110px;
        margin: auto;
    }

    .produk-stok {
        font-size: 0.8rem;
        color: #64748b;
    }

    @media (max-width: 576px) {
        .keranjang-input {
            max-width: 85px;
        }
    }
</style>
@endpush

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Transaksi belum berhasil:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form id="formKasir"
      action="{{ route('kasir.transaksi.store') }}"
      method="POST">

    @csrf

    <!-- Tempat menyimpan input produk yang dikirim ke server -->
    <div id="itemsPayload"></div>

    <div class="row g-3 g-lg-4">

        <!-- KOLOM KIRI -->
        <div class="col-lg-8">

            <!-- PILIH PRODUK -->
            <div class="rice-card p-3 p-md-4 mb-3">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Pilih Jenis Beras</h6>
                        <small class="text-muted">
                            Pilih jenis beras dan masukkan berat untuk ditambahkan ke daftar.
                        </small>
                    </div>

                    <span class="badge badge-soft-success px-3 py-2">
                        <i class="bi bi-box-seam me-1"></i>
                        Satuan: Kilogram (Kg)
                    </span>
                </div>

                <div class="row g-2 g-md-3 align-items-end">

                    <div class="col-md-6">
                        <label for="selectBeras"
                               class="form-label small fw-semibold">
                            Jenis Beras
                        </label>

                        <select id="selectBeras" class="form-select">
                            <option value="" selected disabled>
                                -- Pilih jenis beras --
                            </option>

                            @forelse ($beras as $item)
                                <option
                                    value="{{ $item->id_beras }}"
                                    data-nama="{{ $item->nama_beras }}"
                                    data-harga="{{ $item->harga_per_kg }}"
                                    data-stok="{{ $item->stok_kg }}"
                                >
                                    {{ $item->nama_beras }}
                                    — Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}/Kg
                                    (Stok: {{ $item->stok_kg }} Kg)
                                </option>
                            @empty
                                <option value="" disabled>
                                    Belum ada produk beras yang tersedia.
                                </option>
                            @endforelse

                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="inputBerat"
                               class="form-label small fw-semibold">
                            Berat (Kg)
                        </label>

                        <input
                            type="number"
                            id="inputBerat"
                            class="form-control"
                            min="0.01"
                            step="0.01"
                            value="1"
                            placeholder="Masukkan berat"
                        >
                    </div>

                    <div class="col-6 col-md-3 d-grid">
                        <button
                            type="button"
                            id="btnTambahItem"
                            class="btn btn-rice fw-semibold"
                        >
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah
                        </button>
                    </div>

                </div>
            </div>

            <!-- KERANJANG -->
            <div class="rice-card p-3 p-md-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        Daftar Item Transaksi
                    </h6>

                    <button
                        type="button"
                        id="btnKosongkan"
                        class="btn btn-sm btn-outline-danger"
                    >
                        <i class="bi bi-trash3 me-1"></i>
                        Kosongkan
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">

                        <thead class="table-light">
                            <tr>
                                <th>Produk Beras</th>
                                <th class="text-end">Harga/Kg</th>
                                <th class="text-center">Berat (Kg)</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="keranjangBody">
                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Belum ada item beras yang ditambahkan.
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

        <!-- KOLOM KANAN -->
        <div class="col-lg-4">

            <div class="rice-card p-3 p-md-4">

                <h6 class="fw-bold mb-3">
                    Ringkasan Pembayaran
                </h6>

                <!-- METODE PEMBAYARAN -->
                <div class="mb-3">

                    <label for="metodeBayar"
                           class="form-label small fw-semibold">
                        Metode Pembayaran
                    </label>

                    <select
                        id="metodeBayar"
                        name="metode_pembayaran"
                        class="form-select"
                        required
                    >
                        <option value="Tunai" selected>
                            Tunai (Cash)
                        </option>

                        <option value="Transfer">
                            Transfer Bank
                        </option>

                        <option value="QRIS">
                            QRIS
                        </option>
                    </select>

                </div>

                <hr>

                <!-- TOTAL BERAT -->
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span class="text-muted">Total Berat</span>

                    <span class="fw-semibold" id="totalBeratText">
                        0 Kg
                    </span>
                </div>

                <!-- TOTAL TAGIHAN -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <span class="fw-bold">
                        Total Tagihan
                    </span>

                    <span
                        class="fs-4 fw-bold text-success"
                        id="totalTagihanText"
                    >
                        Rp 0
                    </span>

                </div>

                <!-- NOMINAL PEMBAYARAN -->
                <div class="mb-3">

                    <label for="uangBayar"
                           class="form-label small fw-semibold">
                        Nominal Pembayaran (Rp)
                    </label>

                    <input
                        type="number"
                        id="uangBayar"
                        name="jumlah_bayar"
                        class="form-control form-control-lg fw-bold"
                        min="0"
                        step="0.01"
                        placeholder="Masukkan uang pembayaran"
                        required
                    >

                    <small class="text-muted" id="infoPembayaran">
                        Masukkan nominal uang yang diterima.
                    </small>

                </div>

                <!-- KEMBALIAN -->
                <div class="p-3 rounded-3 bg-light border mb-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="small fw-semibold text-muted">
                            Kembalian
                        </span>

                        <span
                            class="fs-5 fw-bold"
                            id="kembalianText"
                        >
                            Rp 0
                        </span>

                    </div>

                    <small
                        class="text-danger d-none"
                        id="peringatanKurang"
                    >
                        Uang bayar masih kurang dari total tagihan.
                    </small>

                </div>

                <!-- TOMBOL -->
                <div class="d-grid gap-2">

                    <button
                        type="submit"
                        id="btnProsesTransaksi"
                        class="btn btn-rice btn-lg fw-semibold"
                    >
                        <i class="bi bi-check2-circle me-1"></i>
                        Proses & Simpan Transaksi
                    </button>

                    <a
                        href="{{ route('kasir.riwayat') }}"
                        class="btn btn-outline-secondary btn-sm"
                    >
                        <i class="bi bi-clock-history me-1"></i>
                        Lihat Riwayat Transaksi
                    </a>

                </div>

            </div>

        </div>

    </div>

</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectBeras = document.getElementById('selectBeras');
    const inputBerat = document.getElementById('inputBerat');

    const btnTambahItem = document.getElementById('btnTambahItem');
    const btnKosongkan = document.getElementById('btnKosongkan');

    const keranjangBody = document.getElementById('keranjangBody');

    const uangBayar = document.getElementById('uangBayar');
    const metodeBayar = document.getElementById('metodeBayar');

    const formKasir = document.getElementById('formKasir');
    const itemsPayload = document.getElementById('itemsPayload');

    const totalBeratText = document.getElementById('totalBeratText');
    const totalTagihanText = document.getElementById('totalTagihanText');
    const kembalianText = document.getElementById('kembalianText');

    const peringatanKurang = document.getElementById('peringatanKurang');
    const infoPembayaran = document.getElementById('infoPembayaran');

    const btnProsesTransaksi = document.getElementById('btnProsesTransaksi');

    let items = [];

    function bulatkanDua(angka) {
        return Math.round((Number(angka) + Number.EPSILON) * 100) / 100;
    }

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function formatKg(angka) {
        return Number(angka || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }) + ' Kg';
    }

    function hitungTotal() {

        let totalBerat = 0;
        let totalTagihan = 0;

        items.forEach(function (item) {

            totalBerat += Number(item.jumlah_kg);

            totalTagihan += bulatkanDua(
                Number(item.harga) * Number(item.jumlah_kg)
            );

        });

        return {
            berat: bulatkanDua(totalBerat),
            total: bulatkanDua(totalTagihan)
        };
    }

    function hitungRingkasan() {

        const hasil = hitungTotal();

        totalBeratText.textContent = formatKg(hasil.berat);

        totalTagihanText.textContent = formatRupiah(hasil.total);

        // Transfer dan QRIS menggunakan nominal tepat sesuai tagihan.
        if (metodeBayar.value !== 'Tunai') {

            uangBayar.value = hasil.total.toFixed(2);
            uangBayar.readOnly = true;

            infoPembayaran.textContent =
                'Nominal pembayaran otomatis mengikuti total tagihan.';

        } else {

            uangBayar.readOnly = false;

            infoPembayaran.textContent =
                'Masukkan nominal uang yang diterima.';

        }

        const bayar = bulatkanDua(uangBayar.value || 0);

        const selisih = bulatkanDua(bayar - hasil.total);

        if (hasil.total <= 0) {

            kembalianText.textContent = formatRupiah(0);

            kembalianText.className = 'fs-5 fw-bold text-dark';

            peringatanKurang.classList.add('d-none');

        } else if (bayar < hasil.total) {

            kembalianText.textContent = formatRupiah(0);

            kembalianText.className = 'fs-5 fw-bold text-danger';

            peringatanKurang.classList.remove('d-none');

        } else {

            kembalianText.textContent = formatRupiah(
                metodeBayar.value === 'Tunai' ? selisih : 0
            );

            kembalianText.className = 'fs-5 fw-bold text-success';

            peringatanKurang.classList.add('d-none');

        }

        return hasil;
    }

    function renderKeranjang() {

        keranjangBody.innerHTML = '';

        if (items.length === 0) {

            const tr = document.createElement('tr');

            const td = document.createElement('td');

            td.colSpan = 5;

            td.className = 'text-center text-muted py-4';

            td.textContent =
                'Belum ada item beras yang ditambahkan.';

            tr.appendChild(td);

            keranjangBody.appendChild(tr);

            hitungRingkasan();

            return;
        }

        items.forEach(function (item, index) {

            const tr = document.createElement('tr');

            // Nama produk
            const namaCell = document.createElement('td');

            namaCell.className = 'fw-semibold';

            namaCell.textContent = item.nama;

            tr.appendChild(namaCell);

            // Harga
            const hargaCell = document.createElement('td');

            hargaCell.className = 'text-end';

            hargaCell.textContent = formatRupiah(item.harga);

            tr.appendChild(hargaCell);

            // Berat
            const beratCell = document.createElement('td');

            beratCell.className = 'text-center';

            const input = document.createElement('input');

            input.type = 'number';
            input.className = 'form-control form-control-sm text-center keranjang-input ubah-berat';

            input.min = '0.01';
            input.step = '0.01';

            input.value = item.jumlah_kg;

            input.dataset.index = index;

            input.setAttribute('aria-label', 'Berat pembelian kilogram');

            beratCell.appendChild(input);

            tr.appendChild(beratCell);

            // Subtotal
            const subtotalCell = document.createElement('td');

            subtotalCell.className = 'text-end fw-semibold';

            const subtotal = bulatkanDua(
                item.harga * item.jumlah_kg
            );

            subtotalCell.textContent = formatRupiah(subtotal);

            tr.appendChild(subtotalCell);

            // Tombol hapus
            const aksiCell = document.createElement('td');

            aksiCell.className = 'text-center';

            const tombolHapus = document.createElement('button');

            tombolHapus.type = 'button';

            tombolHapus.className =
                'btn btn-sm btn-outline-danger hapus-item';

            tombolHapus.dataset.index = index;

            tombolHapus.title = 'Hapus produk';

            tombolHapus.innerHTML =
                '<i class="bi bi-x-lg"></i>';

            aksiCell.appendChild(tombolHapus);

            tr.appendChild(aksiCell);

            keranjangBody.appendChild(tr);

        });

        hitungRingkasan();
    }

    // TAMBAH PRODUK
    btnTambahItem.addEventListener('click', function () {

        const option = selectBeras.options[
            selectBeras.selectedIndex
        ];

        const jumlahKg = parseFloat(inputBerat.value);

        if (!option || !option.value) {

            alert('Silakan pilih jenis beras terlebih dahulu.');

            return;
        }

        if (
            !Number.isFinite(jumlahKg) ||
            jumlahKg <= 0 ||
            !Number.isInteger(jumlahKg * 100)
        ) {

            alert('Masukkan berat lebih dari 0 dengan maksimal dua angka desimal.');

            return;
        }

        const id = String(option.value);

        const nama = option.dataset.nama;

        const harga = parseFloat(option.dataset.harga);

        const stok = parseFloat(option.dataset.stok);

        if (
            !Number.isFinite(harga) ||
            !Number.isFinite(stok)
        ) {

            alert('Data harga atau stok produk tidak valid.');

            return;
        }

        const index = items.findIndex(function (item) {
            return item.id_beras === id;
        });

        const beratBaru = index >= 0
            ? bulatkanDua(items[index].jumlah_kg + jumlahKg)
            : jumlahKg;

        if (beratBaru > stok) {

            alert(
                'Stok tidak mencukupi. Stok tersedia: ' +
                formatKg(stok)
            );

            return;
        }

        if (index >= 0) {

            items[index].jumlah_kg = beratBaru;

        } else {

            items.push({
                id_beras: id,
                nama: nama,
                harga: harga,
                stok: stok,
                jumlah_kg: jumlahKg
            });

        }

        inputBerat.value = 1;

        renderKeranjang();

    });

    // UBAH BERAT PRODUK
    keranjangBody.addEventListener('change', function (event) {

        if (!event.target.classList.contains('ubah-berat')) {
            return;
        }

        const index = Number(event.target.dataset.index);

        const beratBaru = parseFloat(event.target.value);

        if (
            !Number.isInteger(beratBaru * 100) ||
            !Number.isFinite(beratBaru) ||
            beratBaru <= 0
        ) {

            alert('Berat harus lebih dari 0 dan maksimal dua angka desimal.');

            renderKeranjang();

            return;
        }

        if (beratBaru > items[index].stok) {

            alert(
                'Stok tidak mencukupi. Maksimal pembelian: ' +
                formatKg(items[index].stok)
            );

            renderKeranjang();

            return;
        }

        items[index].jumlah_kg = bulatkanDua(beratBaru);

        renderKeranjang();

    });

    // HAPUS PRODUK
    keranjangBody.addEventListener('click', function (event) {

        const tombol = event.target.closest('.hapus-item');

        if (!tombol) {
            return;
        }

        const index = Number(tombol.dataset.index);

        items.splice(index, 1);

        renderKeranjang();

    });

    // KOSONGKAN KERANJANG
    btnKosongkan.addEventListener('click', function () {

        if (items.length === 0) {
            return;
        }

        if (!confirm('Yakin ingin mengosongkan keranjang?')) {
            return;
        }

        items = [];

        uangBayar.value = '';

        itemsPayload.innerHTML = '';

        renderKeranjang();

    });

    // PERUBAHAN PEMBAYARAN
    uangBayar.addEventListener('input', hitungRingkasan);

    metodeBayar.addEventListener('change', hitungRingkasan);

    // KIRIM TRANSAKSI KE BACKEND
    formKasir.addEventListener('submit', function (event) {

        const hasil = hitungRingkasan();

        const bayar = bulatkanDua(uangBayar.value || 0);

        if (items.length === 0 || hasil.total <= 0) {

            event.preventDefault();

            alert('Tambahkan minimal satu produk beras.');

            return;
        }

        if (bayar < hasil.total) {

            event.preventDefault();

            alert('Uang pembayaran masih kurang dari total tagihan.');

            return;
        }

        if (
            metodeBayar.value !== 'Tunai' &&
            Math.abs(bayar - hasil.total) > 0.009
        ) {

            event.preventDefault();

            alert('Nominal Transfer atau QRIS harus sama dengan total tagihan.');

            return;
        }

        // Hapus input tersembunyi sebelumnya.
        itemsPayload.innerHTML = '';

        // Kirim ID beras dan jumlah kilogram ke Laravel.
        items.forEach(function (item, index) {

            const inputId = document.createElement('input');

            inputId.type = 'hidden';

            inputId.name = `items[${index}][id_beras]`;

            inputId.value = item.id_beras;

            itemsPayload.appendChild(inputId);

            const inputBerat = document.createElement('input');

            inputBerat.type = 'hidden';

            inputBerat.name = `items[${index}][jumlah_kg]`;

            inputBerat.value = item.jumlah_kg.toFixed(2);

            itemsPayload.appendChild(inputBerat);

        });

        // Mencegah checkout terkirim berulang kali.
        btnProsesTransaksi.disabled = true;

        btnProsesTransaksi.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan Transaksi...';

    });

    // TAMPILAN AWAL
    hitungRingkasan();

});
</script>
@endpush
