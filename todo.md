# Rencana Eksekusi Bertahap (todo.md)

- [ ] Task 1: Setup project Laravel, repository Git (`main`, `develop`, `feature/*`), konfigurasi `.env`/`.env.example`, database MySQL `kasir_toko_beras`, Bootstrap 5 via npm/Vite, dan layout Blade utama (`layouts/app.blade.php`) beserta partial navbar, sidebar, dan notifikasi.
- [ ] Task 2: Buat 11 migration sesuai urutan dependensi foreign key (pengguna, supplier, kategori_beras, status_penjualan, metode_pembayaran, beras, penjualan, detail_penjualan, pembayaran, struk, riwayat_stok) beserta indeks dan `restrictOnDelete()`.
- [ ] Task 3: Buat model Eloquent dengan relasi antarmodel dan seeder (metode pembayaran, status penjualan, akun Admin awal dengan `Hash::make()`, contoh kategori).
- [ ] Task 4: Implementasikan autentikasi (login/logout, cek akun aktif), middleware role (admin/kasir/pemilik), pengelompokan route per prefix, dan redirect dashboard sesuai role (TC-01 s.d. TC-04).
- [ ] Task 5: Implementasikan master data Admin: CRUD pengguna, supplier, kategori beras, dan beras (upload foto tervalidasi ke public storage, `storage:link`, status nonaktif alih-alih hapus permanen).
- [ ] Task 6: Implementasikan manajemen stok (masuk, keluar, penyesuaian) dengan keterangan wajib, validasi stok tidak negatif, dan pencatatan atomik ke `riwayat_stok` (TC-07, TC-08).
- [ ] Task 7: Buat `PenjualanService` untuk transaksi multi-item: hitung subtotal/total di backend, snapshot harga, validasi stok dan pembayaran (Tunai/Transfer/QRIS), `DB::transaction` + `lockForUpdate()`, pengurangan stok, dan riwayat stok keluar (TC-09 s.d. TC-13).
- [ ] Task 8: Buat `PenjualanController`/`PembayaranController` dan antarmuka Kasir (dashboard, pencarian produk, keranjang, form pembayaran) yang tipis dan memanggil service (patuh SRP).
- [ ] Task 9: Implementasikan struk (tampilan cetak, pencatatan `struk`, cetak ulang) dan riwayat transaksi beserta detailnya (TC-14).
- [ ] Task 10: Implementasikan dashboard Pemilik dan laporan penjualan (filter rentang tanggal, hanya status `Berhasil`, ringkasan total/jumlah transaksi/rincian produk, halaman cetak) (TC-15, TC-16).
- [ ] Task 11: Implementasikan profil pengguna (nama, username, telepon, foto, password) yang hanya dapat mengubah data milik sendiri (TC-17).
- [ ] Task 12: Tulis pengujian PHPUnit/Pest dan uji manual browser (Chrome, Edge, Firefox) untuk seluruh TC-01 s.d. TC-17, termasuk hak akses, validasi input <= 0, dan rollback transaksi.
- [ ] Task 13: Integrasi seluruh branch ke `develop` melalui Pull Request, perbaiki bug, siapkan data demo, perbarui dokumentasi, lalu gabungkan versi stabil ke `main`.
