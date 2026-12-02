@extends('layouts.app')

@section('title', 'Antarmuka Kasir')
@section('header_title', 'Antarmuka Kasir')
@section('header_subtitle', 'Input penjualan beras, hitung total dan kembalian, lalu proses transaksi')

@section('content')
<form id="formKasir" action="#" method="POST">
    @csrf
    <div class="row g-3 g-lg-4">
        <!-- Kolom Kiri: Pilih Produk Beras & Keranjang -->
        <div class="col-lg-8">
            <!-- Panel Pilih Produk Beras -->
            <div class="rice-card p-3 p-md-4 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Pilih Jenis Beras</h6>
                        <small class="text-muted">Pilih jenis beras dan masukkan berat (Kg) untuk ditambahkan ke daftar</small>
                    </div>
                    <span class="badge badge-soft-success px-3 py-2">
                        <i class="bi bi-box-seam me-1"></i> Satuan: Kilogram (Kg)
                    </span>
                </div>

                <div class="row g-2 g-md-3 align-items-end">
                    <div class="col-md-6">
                        <label for="selectBeras" class="form-label small fw-semibold">Jenis Beras</label>
                        <select id="selectBeras" class="form-select">
                            <option value="" selected disabled>-- Pilih jenis beras --</option>
                            @isset($produkBeras)
                                @foreach($produkBeras as $item)
                                    <option value="{{ $item->id }}"
                                            data-nama="{{ $item->nama ?? $item->nama_beras }}"
                                            data-harga="{{ $item->harga ?? $item->harga_per_kg }}"
                                            data-stok="{{ $item->stok ?? 100 }}">
                                        {{ $item->nama ?? $item->nama_beras }} — Rp {{ number_format($item->harga ?? $item->harga_per_kg, 0, ',', '.') }}/Kg (Stok: {{ $item->stok ?? 100 }} Kg)
                                    </option>
                                @endforeach
                            @else
                                <option value="1" data-nama="Beras Pandan Wangi" data-harga="17000" data-stok="50">
                                    Beras Pandan Wangi — Rp 17.000/Kg (Stok: 50 Kg)
                                </option>
                                <option value="2" data-nama="Beras Merah Organik" data-harga="17500" data-stok="25">
                                    Beras Merah Organik — Rp 17.500/Kg (Stok: 25 Kg)
                                </option>
                                <option value="3" data-nama="Beras Setra Ramos" data-harga="13000" data-stok="120">
                                    Beras Setra Ramos — Rp 13.000/Kg (Stok: 120 Kg)
                                </option>
                            @endisset
                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="inputBerat" class="form-label small fw-semibold">Berat (Kg)</label>
                        <input type="number" id="inputBerat" class="form-control" min="0.5" step="0.5" value="1" placeholder="0">
                    </div>

                    <div class="col-6 col-md-3 d-grid">
                        <button type="button" id="btnTambahItem" class="btn btn-rice fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>

            <!-- Panel Daftar Item Transaksi -->
            <div class="rice-card p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Daftar Item Transaksi</h6>
                    <button type="button" id="btnKosongkan" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash3 me-1"></i> Kosongkan
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small" id="tabelKeranjang">
                        <thead class="table-light">
                            <tr>
                                <th>Produk Beras</th>
                                <th class="text-end">Harga/Kg</th>
                                <th class="text-center" style="width: 110px;">Berat (Kg)</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center" style="width: 60px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="keranjangBody">
                            <tr id="barisKosong">
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada item beras yang ditambahkan ke transaksi.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Pembayaran -->
        <div class="col-lg-4">
            <div class="rice-card p-3 p-md-4">
                <h6 class="fw-bold mb-3">Ringkasan Pembayaran</h6>

                <div class="mb-3">
                    <label for="namaPelanggan" class="form-label small fw-semibold">Nama Pembeli / Pelanggan (Opsional)</label>
                    <input type="text" id="namaPelanggan" name="nama_pelanggan" class="form-control" placeholder="Contoh: Pelanggan Umum">
                </div>

                <div class="mb-3">
                    <label for="metodeBayar" class="form-label small fw-semibold">Metode Pembayaran</label>
                    <select id="metodeBayar" name="metode_pembayaran" class="form-select">
                        <option value="tunai" selected>Tunai (Cash)</option>
                        <option value="transfer">Transfer Bank / QRIS</option>
                    </select>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span class="text-muted">Total Berat</span>
                    <span class="fw-semibold" id="totalBeratText">0 Kg</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold">Total Tagihan</span>
                    <span class="fs-4 fw-bold text-success" id="totalTagihanText">Rp 0</span>
                </div>

                <input type="hidden" id="totalTagihanInput" name="total_harga" value="0">

                <div class="mb-3">
                    <label for="uangBayar" class="form-label small fw-semibold">Uang Bayar (Rp)</label>
                    <input type="number" id="uangBayar" name="uang_bayar" class="form-control form-control-lg fw-bold" min="0" step="500" placeholder="0">
                </div>

                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-muted">Kembalian</span>
                        <span class="fs-5 fw-bold" id="kembalianText">Rp 0</span>
                    </div>
                    <small class="text-danger d-none" id="peringatanKurang">
                        Uang bayar masih kurang dari total tagihan.
                    </small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" id="btnProsesTransaksi" class="btn btn-rice btn-lg fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Proses &amp; Simpan Transaksi
                    </button>
                    <a href="#" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Transaksi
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
    const formKasir = document.getElementById('formKasir');

    const totalBeratText = document.getElementById('totalBeratText');
    const totalTagihanText = document.getElementById('totalTagihanText');
    const totalTagihanInput = document.getElementById('totalTagihanInput');
    const kembalianText = document.getElementById('kembalianText');
    const peringatanKurang = document.getElementById('peringatanKurang');

    let items = [];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function formatKg(nilai) {
        return Number(nilai || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Kg';
    }

    function renderKeranjang() {
        keranjangBody.innerHTML = '';

        if (items.length === 0) {
            keranjangBody.innerHTML = `
                <tr id="barisKosong">
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada item beras yang ditambahkan ke transaksi.
                    </td>
                </tr>
            `;
            hitungRingkasan();
            return;
        }

        items.forEach((item, index) => {
            const subtotal = item.harga * item.berat;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="fw-semibold">${item.nama}</td>
                <td class="text-end">${formatRupiah(item.harga)}</td>
                <td class="text-center">
                    <input type="number" class="form-control form-control-sm text-center ubah-berat"
                           data-index="${index}" min="0.5" step="0.5" value="${item.berat}">
                </td>
                <td class="text-end fw-semibold">${formatRupiah(subtotal)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger hapus-item" data-index="${index}" title="Hapus">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;
            keranjangBody.appendChild(tr);
        });

        hitungRingkasan();
    }

    function hitungRingkasan() {
        let totalBerat = 0;
        let totalTagihan = 0;

        items.forEach(item => {
            totalBerat += Number(item.berat);
            totalTagihan += Number(item.harga) * Number(item.berat);
        });

        totalBeratText.textContent = formatKg(totalBerat);
        totalTagihanText.textContent = formatRupiah(totalTagihan);
        totalTagihanInput.value = totalTagihan;

        const bayar = Number(uangBayar.value || 0);
        const selisih = bayar - totalTagihan;

        if (totalTagihan === 0 || bayar === 0) {
            kembalianText.textContent = formatRupiah(0);
            kembalianText.className = 'fs-5 fw-bold text-dark';
            peringatanKurang.classList.add('d-none');
        } else if (selisih < 0) {
            kembalianText.textContent = formatRupiah(0);
            kembalianText.className = 'fs-5 fw-bold text-danger';
            peringatanKurang.classList.remove('d-none');
        } else {
            kembalianText.textContent = formatRupiah(selisih);
            kembalianText.className = 'fs-5 fw-bold text-success';
            peringatanKurang.classList.add('d-none');
        }
    }

    btnTambahItem.addEventListener('click', function () {
        const option = selectBeras.options[selectBeras.selectedIndex];
        const berat = parseFloat(inputBerat.value);

        if (!option || !option.value) {
            alert('Silakan pilih jenis beras terlebih dahulu.');
            return;
        }
        if (isNaN(berat) || berat <= 0) {
            alert('Masukkan berat beras (Kg) lebih dari 0.');
            return;
        }

        const id = option.value;
        const nama = option.getAttribute('data-nama');
        const harga = parseFloat(option.getAttribute('data-harga'));
        const stok = parseFloat(option.getAttribute('data-stok'));

        const existingIndex = items.findIndex(i => i.id === id);
        const beratBaru = existingIndex >= 0 ? items[existingIndex].berat + berat : berat;

        if (beratBaru > stok) {
            alert('Berat melebihi stok tersedia (' + stok + ' Kg).');
            return;
        }

        if (existingIndex >= 0) {
            items[existingIndex].berat = beratBaru;
        } else {
            items.push({ id, nama, harga, berat });
        }

        inputBerat.value = 1;
        renderKeranjang();
    });

    keranjangBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('ubah-berat')) {
            const index = parseInt(e.target.getAttribute('data-index'), 10);
            const beratBaru = parseFloat(e.target.value);
            if (isNaN(beratBaru) || beratBaru <= 0) {
                alert('Berat minimal 0.5 Kg.');
                renderKeranjang();
                return;
            }
            items[index].berat = beratBaru;
            renderKeranjang();
        }
    });

    keranjangBody.addEventListener('click', function (e) {
        const btn = e.target.closest('.hapus-item');
        if (btn) {
            const index = parseInt(btn.getAttribute('data-index'), 10);
            items.splice(index, 1);
            renderKeranjang();
        }
    });

    btnKosongkan.addEventListener('click', function () {
        items = [];
        uangBayar.value = '';
        renderKeranjang();
    });

    uangBayar.addEventListener('input', hitungRingkasan);

    formKasir.addEventListener('submit', function (e) {
        const totalTagihan = Number(totalTagihanInput.value || 0);
        const bayar = Number(uangBayar.value || 0);

        if (items.length === 0 || totalTagihan <= 0) {
            e.preventDefault();
            alert('Tambahkan minimal satu item beras sebelum memproses transaksi.');
            return;
        }

        if (bayar < totalTagihan) {
            e.preventDefault();
            alert('Uang bayar kurang dari total tagihan.');
            return;
        }

        if (formKasir.getAttribute('action') === '#') {
            e.preventDefault();
            alert('Tampilan antarmuka kasir siap! Hubungkan action form ke route penyimpanan transaksi milik tim.');
        }
    });
});
</script>
@endpush