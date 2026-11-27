# PRODUCT.md - SETAN STORE (Sokha Efra Teo Arun Nathan)

## 1. Tujuan Produk
**SETAN STORE (Sokha Efra Teo Arun Nathan)** adalah aplikasi web operasional untuk satu toko ritel tunggal (`Sistem Informasi Penjualan dan Stok Toko`) yang mengelola pencatatan penjualan kasir (POS multi-produk), inventaris SKU dan kategori, mutasi stok masuk/keluar, serta rekapitulasi laporan penjualan dan stok beserta ekspor PDF.

Model pemisahan peran mengikuti praktik sistem kasir open-source (seperti OSPOS, Triangle POS, dan Lakasir) yang disesuaikan secara ketat dengan ruang lingkup satu toko dan pembayaran manual.

## 2. Ruang Lingkup & Batasan Sistem

### Termasuk Dalam Lingkup
- Satu toko ritel tunggal (`single-store`) dengan dua peran pengguna: `admin` dan `kasir`.
- Otentikasi sesi berbasis Laravel (`login`, `register`, `logout`) dengan pengalihan setelah login ke `/dashboard`.
- Manajemen master kategori produk dan master produk (nama, SKU unik, harga satuan, stok, batas minimum stok).
- Pencatatan stok masuk manual (`restock`) dan histori mutasi stok (`in` / `out`) per produk.
- Pencatatan transaksi penjualan multi-produk (`transactions` + `transaction_items`) dengan kalkulasi subtotal, grand total server-side, nominal dibayar manual, dan kembalian.
- Pembaruan stok otomatis dan pencatatan `stock_logs` tipe `out` secara atomik saat transaksi disimpan.
- Struk transaksi individual yang dapat dicetak melalui browser.
- Laporan penjualan (dengan filter rentang tanggal) dan laporan posisi stok beserta ekspor PDF melalui DomPDF.

### Di Luar Ruang Lingkup (Dilarang Ditambahkan)
- Tidak ada integrasi payment gateway (QRIS otomatis, transfer virtual account, kartu kredit/debit online). Pembayaran dicatat manual pada kolom `paid` dan `change`.
- Tidak ada integrasi perangkat keras kasir fisik (printer thermal ESC/POS, cash drawer serial/USB, timbangan digital).
- Tidak ada modul akuntansi penuh (jurnal umum, buku besar, neraca, laba rugi akuntansi).
- Tidak ada kalkulasi pajak otomatis (PPN/PB1) atau skema diskon bertingkat otomatis.
- Tidak ada dukungan multi-cabang, multi-gudang, atau transfer stok antar toko.

## 3. Matriks Peran & Hak Akses

| Modul / Rute | Admin (`role === 'admin'`) | Kasir (`role === 'kasir'`) |
|---|---|---|
| Dashboard (`/dashboard`) | Ringkasan operasional toko penuh + aksi restok | Ringkasan shift kasir pribadi + status stok baca-saja |
| Kategori (`/categories/*`) | Penuh (Lihat, Tambah, Edit, Hapus bila kosong) | Diblokir (HTTP `403`) |
| Produk & Restok (`/products/*`) | Penuh (CRUD, Restok masuk, Histori stok) | Diblokir (HTTP `403`) |
| Laporan & PDF (`/reports/*`) | Penuh (Penjualan, Stok, Ekspor PDF) | Diblokir (HTTP `403`) |
| Kasir POS (`/transactions/create`, `POST /transactions`) | Diizinkan | Diizinkan |
| Riwayat & Struk (`/transactions`, `/transactions/{id}`) | Semua transaksi toko | Hanya transaksi milik akun kasir sendiri (`403` untuk milik kasir lain) |

## 4. Model Data Inti
- `users`: akun pengguna dengan `role` (`admin` atau `kasir`, default registrasi `kasir`).
- `categories`: master kategori produk dengan `name` unik; kategori yang masih memiliki produk tidak dapat dihapus.
- `products`: master SKU dengan `category_id`, `name`, `sku` unik, `price`, `stock`, dan `min_stock`.
- `transactions`: header penjualan dengan `user_id`, `total`, `paid`, `change`, dan `notes` opsional.
- `transaction_items`: detail baris per produk dengan `transaction_id`, `product_id` (unik per transaksi), `qty`, `price`, dan `subtotal`.
- `stock_logs`: ledger mutasi stok per produk dengan `type` (`in` atau `out`), `qty`, `user_id`, dan `notes`.

## 5. Aturan Integritas Transaksi
1. Setiap transaksi POS divalidasi di sisi server minimal berisi 1 item dengan `qty >= 1` dan nominal `paid >= 0`.
2. Item dengan `product_id` ganda dalam satu payload digabungkan jumlah `qty`-nya sebelum validasi stok.
3. Baris `products` dikunci menggunakan `lockForUpdate()` di dalam `DB::transaction()` untuk mencegah race condition stok negatif.
4. Harga satuan dan total dihitung ulang di sisi server dari database `products.price` (tidak mempercayai kalkulasi total dari klien).
5. Pembayaran di bawah total server-side ditolak dengan `ValidationException` pada field `paid`.
6. Setiap item terjual mengurangi `products.stock` dan mencatat entri `stock_logs` dengan `type = 'out'` dan catatan `Penjualan #TRX-{id}`.
