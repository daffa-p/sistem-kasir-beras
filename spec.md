# Product Requirements Document (PRD): Sistem Informasi Kasir Toko Beras Berbasis Web

## 1. Core User Flows
1. Pengguna (Admin/Kasir/Pemilik) login menggunakan username dan password; sistem memvalidasi akun aktif dan mengarahkan ke dashboard sesuai role.
2. Admin mengelola data master (pengguna, supplier, kategori beras, data beras berikut harga per kg, foto, dan status) serta stok (masuk, keluar, penyesuaian) dengan keterangan wajib; setiap perubahan dicatat ke `riwayat_stok`.
3. Kasir membuat transaksi penjualan: mencari dan memilih satu atau lebih produk beras, lalu mengisi jumlah kilogram per item.
4. Sistem memvalidasi di backend: jumlah kg > 0, stok mencukupi, harga diambil terbaru dari database.
5. Sistem menghitung subtotal dan total secara otomatis di backend:
   - Subtotal item = `jumlah_kg × harga_per_kg` (snapshot harga saat transaksi)
   - Total transaksi = jumlah seluruh subtotal item
6. Kasir memilih metode pembayaran dan mengisi nominal:
   - Tunai: bayar >= total; uang kembali = bayar - total
   - Transfer/QRIS: dicatat manual, nominal harus memenuhi total (tanpa verifikasi otomatis)
7. Sistem menyimpan `penjualan`, `detail_penjualan`, `pembayaran`, pengurangan stok, dan `riwayat_stok` dalam satu database transaction (dengan `lockForUpdate()` pada baris produk); jika gagal, seluruh perubahan di-rollback.
8. Sistem menampilkan struk transaksi berhasil yang dapat dicetak ulang dari riwayat transaksi.
9. Pemilik Toko memfilter laporan berdasarkan rentang tanggal, melihat total penjualan, jumlah transaksi, rincian produk terjual (hanya status `Berhasil`), lalu mencetak laporan melalui browser.
10. Semua pengguna dapat melihat dan memperbarui profil sendiri.

## 2. Data Model & Schema
Database: `kasir_toko_beras` (MySQL, 11 tabel).

- Entity Pengguna: id_pengguna (BIGINT), nama (String), username (String, unique), password (String, hash), role (admin|kasir|pemilik), status_akun (aktif|nonaktif), no_telp (String, nullable), foto_profil (String path, nullable), timestamps
- Entity Supplier: id_supplier (BIGINT), nama_supplier (String), alamat (Text, nullable), no_telp (String, nullable), timestamps
- Entity KategoriBeras: id_kategori (BIGINT), nama_kategori (String, unique), deskripsi (Text, nullable), timestamps
- Entity Beras: id_beras (BIGINT), id_supplier (FK), id_kategori (FK), nama_beras (String), harga_per_kg (Decimal 12,2 > 0), stok_kg (Decimal 10,2 >= 0), foto (String path, nullable), status_beras (aktif|nonaktif), timestamps
- Entity RiwayatStok: id_riwayat_stok (BIGINT), id_beras (FK), id_pengguna (FK), jenis_perubahan (masuk|keluar|penyesuaian), jumlah_kg (Decimal), stok_sebelum (Decimal), stok_sesudah (Decimal), keterangan (Text), tanggal (DateTime), timestamps
- Entity StatusPenjualan: id_status (BIGINT), nama_status (String, unique; Berhasil|Batal), timestamps
- Entity MetodePembayaran: id_metode (BIGINT), nama_metode (String, unique; Tunai|Transfer|QRIS), timestamps
- Entity Penjualan: id_penjualan (BIGINT), id_pengguna (FK kasir), id_status (FK), tanggal (DateTime), total_harga (Decimal 12,2), timestamps
- Entity DetailPenjualan: id_detail (BIGINT), id_penjualan (FK), id_beras (FK), jumlah_kg (Decimal > 0), harga_per_kg (Decimal, snapshot), subtotal (Decimal), timestamps
- Entity Pembayaran: id_pembayaran (BIGINT), id_penjualan (FK, unique), id_metode (FK), jumlah_bayar (Decimal), uang_kembali (Decimal >= 0), status_pembayaran (String, mis. Lunas), tanggal_bayar (DateTime), timestamps
- Entity Struk: id_struk (BIGINT), id_penjualan (FK), tanggal_cetak (DateTime), timestamps
- Relasi utama: Pengguna 1-N Penjualan/RiwayatStok; Supplier & KategoriBeras 1-N Beras; Beras 1-N DetailPenjualan/RiwayatStok; Penjualan 1-N DetailPenjualan, 1-1 Pembayaran, 1-N Struk.
- Urutan migration: pengguna, supplier, kategori_beras, status_penjualan, metode_pembayaran, beras, penjualan, detail_penjualan, pembayaran, struk, riwayat_stok.
- Laporan tidak memiliki tabel sendiri; dihitung dari `penjualan`, `detail_penjualan`, dan `beras`.
- Foto disimpan di Laravel public storage (`beras/`, `profil/`), database hanya menyimpan path (bukan BLOB).

## 3. Tech Stack & Constraints
- Bahasa: PHP / Framework: Laravel, Arsitektur: Monolithic MVC (server-rendered), Blade Template + Bootstrap 5, MySQL, Eloquent ORM, Vite/npm, Composer, Git/GitHub.
- Larangan Keras (Anti-Patterns):
  - Dilarang mempercayai nilai harga, subtotal, total, atau uang kembali dari browser; perhitungan final wajib di backend.
  - Dilarang membatasi hak akses hanya dengan menyembunyikan menu di Blade; wajib middleware/policy di backend.
  - Dilarang menyimpan password plaintext (wajib hash Laravel) dan menyimpan gambar sebagai BLOB.
  - Dilarang menghapus permanen data master yang sudah direferensikan transaksi (gunakan status nonaktif / `restrictOnDelete()`).
  - Dilarang meletakkan logika bisnis transaksi/stok di Controller; gunakan `PenjualanService` (patuh Single Responsibility Principle).
  - Dilarang commit file `.env` dan push langsung ke `main`.
- Di luar ruang lingkup: pengadaan/hutang supplier, payment gateway/verifikasi otomatis, penjualan online, pelanggan/loyalty/pajak, aplikasi mobile/SPA.

## 4. Acceptance Criteria
- Akun nonaktif atau password salah ditolak login; Kasir yang membuka URL Admin ditolak.
- Input harga <= 0, jumlah kg <= 0, atau stok akhir negatif ditolak melalui validasi backend.
- Penjualan melebihi stok ditolak dan stok tidak berubah; pembayaran Tunai kurang dari total ditolak; uang kembali dihitung benar.
- Kegagalan saat menyimpan transaksi menyebabkan rollback penuh (penjualan, detail, pembayaran, stok, riwayat stok).
- Perubahan harga produk setelahnya tidak mengubah transaksi lama (snapshot harga).
- Setiap perubahan stok (manual maupun penjualan) tercatat di `riwayat_stok`.
- Struk menampilkan item, jumlah, harga, total, metode, dan waktu; laporan hanya menghitung transaksi `Berhasil` pada rentang tanggal terpilih dan dapat dicetak.
- Seluruh perubahan skema disertai migration dan seeder (metode pembayaran, status penjualan, akun Admin awal dengan `Hash::make()`).
- Penamaan class, variabel, dan method mengikuti konvensi Laravel (PascalCase class, camelCase method/variabel) sesuai disiplin Clean Code.
