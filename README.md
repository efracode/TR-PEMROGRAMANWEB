# TR-PEMROGRAMANWEB: SETAN STORE

Sistem Informasi Penjualan dan Stok Toko untuk Tugas Rancang Akhir Semester mata kuliah Pemrograman Web (Kelas G, Kelompok Jangan Mencuri / G1).

Repository: https://github.com/efracode/TR-PEMROGRAMANWEB

Panduan detail database tersedia di [docs/MIGRATIONS-DAN-DATABASE.md](docs/MIGRATIONS-DAN-DATABASE.md) dan skema relasi tabel di [database/ERD.md](database/ERD.md).

## Anggota kelompok dan pembagian tugas

| No | Anggota | Peran dan modul utama | Jumlah item |
|----|---------|-----------------------|-------------|
| 1 | Efra (Ketua) | Desain ERD, relasi model Eloquent (`Product`, `Category`, `Transaction`, `TransactionItem`, `StockLog`), autentikasi dan redirect dashboard, visibilitas menu berbasis peran, koordinasi, serta pembaruan README | 11 |
| 2 | Teo | Migration tabel `categories`, `products`, dan `stock_logs`; modul CRUD produk (`ProductController`), pencarian produk/SKU, penanda stok menipis, form restok masuk, dan riwayat mutasi stok | 11 |
| 3 | Sokha | Migration tabel `transactions` dan `transaction_items`, pembatasan akses rute admin (HTTP 403), halaman error `403`, modul kasir POS (`TransactionController`), pengurangan stok, pencatatan log stok keluar, riwayat transaksi, dan struk | 11 |
| 4 | Nathan | Dashboard operasional (`DashboardController`) serta modul laporan penjualan, laporan posisi stok, dan ekspor PDF via DomPDF (`ReportController`) | 11 |
| 5 | Arun | Seeder data awal (`CategorySeeder`, `ProductSeeder`, `UserSeeder`), layout utama (`layouts/app.blade.php`), responsivitas tampilan, alert flash message, pagination, pencegahan double submit, dan pengujian UI | 10 |

## Deskripsi aplikasi

SETAN STORE (Sokha Efra Teo Arun Nathan) adalah aplikasi web untuk satu toko ritel yang memisahkan pekerjaan kasir di meja penjualan dari pengelolaan barang dan pelaporan di back-office. Aplikasi memakai autentikasi sesi Laravel dengan dua peran pengguna, yaitu `admin` dan `kasir`.

Pembayaran dicatat secara manual pada kolom nominal dibayar (`paid`) dan kembalian (`change`). Ruang lingkup sistem dibatasi untuk satu toko tanpa integrasi payment gateway, printer thermal, modul akuntansi penuh, kalkulasi pajak otomatis, atau manajemen multi-cabang.

## Fitur utama

- Autentikasi dan kontrol akses berbasis peran di `/login`, `/register` (default peran `kasir`), dan pengalihan otomatis ke `/dashboard`, disertai penolakan HTTP `403` saat kasir membuka rute admin.
- Dashboard Admin di `/dashboard` berisi ringkasan jumlah SKU, jumlah kategori, transaksi dan pendapatan hari ini, 5 transaksi toko terbaru, dan daftar produk dengan stok di bawah atau sama dengan batas minimum beserta tautan restok.
- Dashboard Kasir di `/dashboard` hanya menampilkan ringkasan transaksi dan penerimaan shift pribadi kasir tersebut hari ini, jumlah produk siap jual, 5 transaksi terakhir miliknya, dan daftar stok menipis dalam mode baca-saja.
- Manajemen kategori (`/categories`) dan manajemen produk (`/products`) khusus Admin untuk menambah, mengubah, mencari produk berdasarkan nama atau SKU, serta menghapus data (kategori yang masih memiliki produk tidak dapat dihapus).
- Restok barang masuk (`/products/{id}/stock`) dan riwayat mutasi stok (`/products/{id}/stock-history`) khusus Admin untuk mencatat penambahan stok (`in`) serta memantau log keluar-masuk per produk dan petugas.
- Kasir POS multi-produk (`/transactions/create`) dengan filter kategori, pencarian produk, keranjang belanja, dan perhitungan subtotal, total, serta kembalian. Validasi stok, perhitungan harga dari database, penguncian baris (`lockForUpdate()`), pengurangan stok, dan pencatatan `stock_logs` tipe `out` dijalankan di server dalam satu transaksi database.
- Riwayat transaksi (`/transactions`) dengan filter tanggal dan halaman detail struk siap cetak (`/transactions/{id}`). Kasir hanya dapat melihat riwayat dan struk miliknya sendiri, sedangkan Admin dapat melihat seluruh transaksi toko.
- Laporan penjualan (`/reports/sales`) dengan filter rentang tanggal, laporan posisi stok (`/reports/stock`), serta ekspor PDF untuk kedua laporan melalui `/reports/sales/pdf` dan `/reports/stock/pdf`.

## Teknologi dan berkas database

| Komponen | Detail |
|----------|--------|
| Framework | Laravel 12 (`laravel/framework` `^12.0`) |
| Bahasa | PHP `>= 8.2` (diuji pada PHP 8.5.12) |
| Database | MySQL / MariaDB (`utf8mb4_unicode_ci`) |
| Antarmuka | Blade, Tailwind CSS v4, Bootstrap 5 (`laravel/ui`) |
| Laporan PDF | DomPDF (`barryvdh/laravel-dompdf` `^3.1`) |
| Build tool | Vite (`vite` `^6.0.11`) dan Node.js |

Berkas database berada di direktori berikut:

- `database/migrations/` berisi migration untuk tabel `users` (termasuk kolom `role`), `categories`, `products`, `stock_logs`, `transactions`, `transaction_items`, serta tabel bawaan Laravel (`cache`, `jobs`, `sessions`).
- `database/seeders/` berisi `CategorySeeder`, `ProductSeeder`, `UserSeeder`, dan `DatabaseSeeder` untuk mengisi 3 kategori awal, 3 produk contoh, dan 2 akun pengguna (`admin` dan `kasir`).
- `database/schema.sql` disediakan sebagai alternatif impor struktur tabel dan data awal langsung melalui phpMyAdmin.

## Cara menjalankan aplikasi

### 1. Ambil source code

```bash
git clone https://github.com/efracode/TR-PEMROGRAMANWEB.git
cd TR-PEMROGRAMANWEB
```

Jika ingin menginisialisasi folder lokal tanpa `git clone`, gunakan urutan `git init`, `git remote add origin https://github.com/efracode/TR-PEMROGRAMANWEB.git`, lalu `git pull origin main`.

### 2. Install dependency

```bash
composer install
npm install
```

### 3. Salin dan atur file environment

```bash
# Linux / macOS / Git Bash
cp .env.example .env

# Windows (CMD / PowerShell)
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Siapkan database, migration, dan seeder

1. Pastikan layanan MySQL atau MariaDB berjalan.
2. Buat database baru bernama `tr_pemrogramanweb`.
3. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` bila berbeda dengan konfigurasi lokal Anda.
4. Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jika memakai phpMyAdmin tanpa menjalankan migration Artisan, impor [database/schema.sql](database/schema.sql) ke database `tr_pemrogramanweb` (pilih salah satu cara saja agar tidak bentrok).

Akun bawaan hasil `UserSeeder`:

| Peran | Email | Password |
|-------|-------|----------|
| Admin | `admin@toko.com` | `whisky12345` |
| Kasir | `kasir@toko.com` | `password` |

### 5. Build aset frontend dan jalankan server

```bash
npm run build
php artisan serve
```

Untuk mode pengembangan frontend dengan hot reload, gunakan `npm run dev` pada terminal terpisah. Buka aplikasi di `http://127.0.0.1:8000`.

### Sinkronisasi proyek setelah git pull

```bash
git pull origin main
```

Sesuaikan perintah lanjutan dengan perubahan yang masuk:

| Kondisi | Perintah |
|---------|----------|
| `composer.json` atau `composer.lock` berubah | `composer install` |
| `package.json` atau `package-lock.json` berubah | `npm install` |
| Ada file migration baru | `php artisan migrate` |
| Ada perubahan tampilan atau aset | `npm run build` |
| Cache rute atau konfigurasi perlu dibersihkan | `php artisan optimize:clear` |

Perintah `php artisan migrate:fresh --seed` menghapus seluruh data di database lokal sebelum membuat ulang tabel, jadi gunakan hanya saat ingin mereset data pengujian.

### Alur kerja kontribusi

1. Tarik perubahan terbaru dengan `git pull origin main` sebelum membuat cabang baru.
2. Buat branch untuk fitur atau perbaikan yang dikerjakan (`git checkout -b fitur/nama-fitur`).
3. Commit perubahan, push ke remote branch, lalu buka Pull Request ke `main`.
4. Jangan commit file `.env`, folder `vendor/`, dan `node_modules/`.

## Tangkapan layar aplikasi

### Halaman utama

Rute `/` menampilkan ringkasan cakupan sistem serta pembagian ruang kerja Admin dan Kasir sebelum login.

![Halaman utama SETAN STORE](docs/screenshots/01-halaman-utama.png)

### Dashboard utama (Admin)

Ringkasan operasional toko pada `/dashboard` untuk Admin memuat total SKU, total kategori, jumlah transaksi dan pendapatan hari ini, 5 transaksi terbaru, serta antrean stok menipis.

![Dashboard utama Admin](docs/screenshots/02-dashboard-admin.png)

### Dashboard kasir

Akun Kasir pada `/dashboard` hanya memperoleh menu kelompok Kasir & Penjualan dan ringkasan shift pribadinya.

![Dashboard Kasir](docs/screenshots/08-dashboard-kasir.png)

### Manajemen produk dan stok

Admin mengelola daftar SKU, kategori, harga jual, status batas minimum stok, serta aksi restok, riwayat mutasi, edit, dan hapus di `/products`.

![Katalog produk dan stok](docs/screenshots/03-produk-stok.png)

### Kasir POS multi-produk

Tampilan `/transactions/create` membagi katalog produk dengan filter kategori di panel kiri dan keranjang belanja beserta input pembayaran tunai di panel kanan.

![Halaman kasir POS](docs/screenshots/04-kasir-pos.png)

### Detail dan struk transaksi

Setiap transaksi menghasilkan struk `#TRX-{id}` di `/transactions/{id}` berisi waktu transaksi, nama kasir, daftar barang, nominal dibayar, kembalian, dan tombol cetak.

![Detail struk transaksi](docs/screenshots/05-struk-transaksi.png)

### Laporan penjualan dan ekspor PDF

Admin dapat menyaring transaksi per rentang tanggal, melihat omzet serta unit terjual, dan mengunduh berkas PDF melalui `/reports/sales`.

![Laporan penjualan](docs/screenshots/06-laporan-penjualan.png)

### Laporan posisi stok

Rekapitulasi stok pada `/reports/stock` merangkum total SKU terdaftar, total unit tersedia, valuasi persediaan berdasarkan harga jual, status batas minimum, serta tombol Ekspor PDF.

![Laporan posisi stok](docs/screenshots/07-laporan-stok.png)

## Bukti pengujian fitur

### Pengujian otomatis PHPUnit

Pengujian otomatis dijalankan dengan `php artisan test --no-ansi` menggunakan konfigurasi SQLite in-memory di `phpunit.xml`. Seluruh 9 kasus uji (118 assertion) pada `Tests\Unit\ExampleTest`, `Tests\Feature\ExampleTest`, dan `Tests\Feature\RoleAndWorkflowTest` lulus:

```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true                                                                                            0.01s

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response                                                                0.22s

   PASS  Tests\Feature\RoleAndWorkflowTest
  ✓ guest is redirected to login on protected routes                                                             0.13s
  ✓ kasir gets 403 on admin only routes                                                                          0.07s
  ✓ admin can crud category and cannot delete category with existing products                                    0.05s
  ✓ admin can crud product and restock creates stock log in                                                      0.05s
  ✓ kasir can access dashboard and create multi item pos transaction                                             0.04s
  ✓ pos rejects insufficient stock and insufficient payment                                                      0.02s
  ✓ kasir is scoped to own transactions while admin can view all                                                 0.06s

  Tests:    9 passed (118 assertions)
  Duration: 0.81s
```

Skenario pada `RoleAndWorkflowTest` memverifikasi:

- Tamu yang belum login diarahkan ke `/login` saat membuka `/dashboard`, `/categories`, `/products`, `/transactions`, atau `/reports/sales`.
- Akun kasir menerima respons HTTP `403` saat mengakses rute kategori, produk, restok, riwayat stok, laporan penjualan, laporan stok, dan ekspor PDF.
- Admin dapat menambah, mengubah, dan menghapus kategori, serta tertahan ketika mencoba menghapus kategori yang masih memiliki produk.
- Admin dapat menambah, mengubah, dan menghapus produk, serta menambahkan stok masuk melalui form restok dengan entri `stock_logs` bertipe `in`.
- Kasir dapat mencatat transaksi POS multi-item, mengurangi stok produk secara atomik, mencatat `stock_logs` bertipe `out`, dan membuka halaman struk.
- Transaksi POS ditolak dengan error validasi pada `items` atau `paid` tanpa mengubah stok bila stok produk kurang atau nominal dibayar kurang dari total server-side.
- Kasir hanya dapat mengakses riwayat dan struk miliknya sendiri (`403` untuk struk kasir lain), sementara Admin dapat melihat seluruh transaksi dan menyaring berdasarkan tanggal.

### Pengujian fungsional di browser dan ekspor PDF

Pengujian langsung pada server lokal `http://127.0.0.1:8000` dengan database MySQL `tr_pemrogramanweb` memverifikasi alur berikut:

- Login Admin (`admin@toko.com`) memuat `/dashboard`, `/products`, `/transactions/create`, `/transactions/4`, `/reports/sales`, dan `/reports/stock` dengan status HTTP `200`.
- Simulasi keranjang pada `/transactions/create` dengan 2 unit Roti Tawar (`Rp 15.000`) dan 3 unit Air Mineral 600ml (`Rp 4.000`) menghasilkan total `Rp 42.000`, dan input bayar `Rp 50.000` menghitung kembalian `Rp 8.000`.
- Pemanggilan ekspor PDF pada `ReportController::salesPdf` dan `ReportController::stockPdf` menghasilkan respons HTTP `200` bertipe `application/pdf` (2.741 byte untuk laporan penjualan dan 2.955 byte untuk laporan stok).
- Login Kasir (`kasir@toko.com`) menyembunyikan menu Admin di sidebar (`/dashboard`), dan percobaan membuka `/products` secara langsung diblokir oleh sistem dengan halaman `HTTP 403`.

![Bukti pengujian pembatasan akses HTTP 403 pada peran Kasir](docs/screenshots/09-uji-403-kasir.png)
