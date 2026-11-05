# Worksheet Pengembangan — TR-PEMROGRAMANWEB
## Sistem Informasi Penjualan dan Stok Toko
**Mata Kuliah:** Pemrograman Web | **Kelas:** G | **Kelompok:** G1

> [!IMPORTANT]
> Worksheet ini adalah rencana kerja hidup. Update kolom **Status** setiap kali sebuah fitur selesai dikerjakan.

---

## 1. Informasi Proyek

| Item | Detail |
|:---|:---|
| **Nama Aplikasi** | Sistem Informasi Penjualan dan Stok Toko |
| **Repository** | [github.com/efracode/TR-PEMROGRAMANWEB](https://github.com/efracode/TR-PEMROGRAMANWEB) *(Private)* |
| **Tech Stack** | Laravel 12, PHP 8.5, MySQL, Blade + Bootstrap 5, DomPDF |
| **Framework** | Laravel Framework v12.71.0 |
| **Database** | `tr_pemrogramanweb` (MySQL, utf8mb4_unicode_ci) |
| **Branch Utama** | `main` |

---

## 2. Anggota Kelompok & Pembagian Tugas

| No | Nama | NIM | Peran & Modul Utama | Jumlah Item |
|:---|:---|:---|:---|:---:|
| 1 | **Efra** *(Ketua)* | | ERD, Model & Relasi, Auth, Koordinasi | **11** |
| 2 | **Teo** | | Migration Produk/Stok + CRUD Produk | **11** |
| 3 | **Sokha** | | Migration Transaksi + Modul POS | **11** |
| 4 | **Nathan** | | Dashboard + Laporan & Ekspor PDF | **11** |
| 5 | **Arun** | | Seeder, UI/UX Layout, Pengujian | **10** |
| | | | **Total item** | **54** |

> [!NOTE]
> Setiap anggota mengerjakan ±11 item. Perbedaan 1 item antara Arun (10) dan lainnya (11) tidak signifikan karena item UI/UX milik Arun cenderung lebih kompleks secara visual.

---

## 3. Daftar Fitur & Status Pengerjaan

### ✅ Fase 0 — Setup Awal (Sudah Selesai)
| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 0.1 | Instalasi Laravel 12 & konfigurasi environment | ✅ Selesai | — |
| 0.2 | Konfigurasi database MySQL (`tr_pemrogramanweb`) | ✅ Selesai | — |
| 0.3 | Scaffolding Bootstrap Auth (`login`, `register`, `logout`) | ✅ Selesai | — |
| 0.4 | Pasang paket DomPDF (`barryvdh/laravel-dompdf`) | ✅ Selesai | — |
| 0.5 | Setup repository GitHub (Private) & initial commit | ✅ Selesai | — |
| 0.6 | Buat `README.md` dengan panduan instalasi | ✅ Selesai | — |

---

### 🔲 Fase 1 — Desain Database & Model
*Semua dikerjakan sebelum fase lain dimulai — ini fondasi proyek.*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 1.1 | Buat ERD (Entity Relationship Diagram) | ✅ Selesai | **Efra** |
| 1.2 | Migration: tabel `categories` | ✅ Selesai | **Teo** |
| 1.3 | Migration: tabel `products` (nama, SKU, harga, stok, min_stok) | ✅ Selesai | **Teo** |
| 1.4 | Migration: tabel `stock_logs` (log masuk/keluar stok) | ✅ Selesai | **Teo** |
| 1.5 | Migration: tabel `transactions` (penjualan) | ✅ Selesai | **Sokha** |
| 1.6 | Migration: tabel `transaction_items` (detail per item) | ✅ Selesai | **Sokha** |
| 1.7 | Buat Model: `Product`, `Category` beserta relasi Eloquent | ✅ Selesai | **Efra** |
| 1.8 | Buat Model: `Transaction`, `TransactionItem`, `StockLog` beserta relasi | ✅ Selesai | **Efra** |
| 1.9 | Tambahkan kolom `role` pada migration `users` (`admin` / `kasir`) | ✅ Selesai | **Efra** |
| 1.10 | Buat Seeder: data dummy kategori, produk, dan 2 user (admin + kasir) | ✅ Selesai | **Arun** |
| 1.11 | Jalankan `php artisan migrate:fresh --seed` dan verifikasi | ✅ Selesai* | **Efra** |

---

### 🔲 Fase 2 — Autentikasi & Hak Akses
> [!NOTE]
> Gunakan auth bawaan Laravel — tidak perlu middleware khusus. Ini tugas kuliah, cukup implementasi standar.

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 2.1 | Pastikan halaman `/login` dan `/register` tampil rapi dengan Bootstrap | ✅ Selesai | **Efra** |
| 2.2 | Redirect setelah login ke `/dashboard` | ✅ Selesai | **Efra** |
| 2.3 | Sembunyikan menu admin di Blade pakai `@if(auth()->user()->role == 'admin')` | ✅ Selesai | **Efra** |
| 2.4 | Blokir akses rute admin dengan cek di controller: `if(auth()->user()->role != 'admin') abort(403)` | 🔲 Belum | **Sokha** |
| 2.5 | Halaman 403 Forbidden sederhana jika kasir akses rute admin | 🔲 Belum | **Sokha** |

---

### 🔲 Fase 3 — Modul Manajemen Produk & Stok
*Dikerjakan oleh **Teo** (8 item)*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 3.1 | Buat `ProductController` dengan resource route | 🔲 Belum | **Teo** |
| 3.2 | Halaman daftar produk: tabel + kolom pencarian by nama | 🔲 Belum | **Teo** |
| 3.3 | Form tambah produk (dengan validasi server-side) | 🔲 Belum | **Teo** |
| 3.4 | Form edit produk | 🔲 Belum | **Teo** |
| 3.5 | Hapus produk dengan konfirmasi dialog | 🔲 Belum | **Teo** |
| 3.6 | Tampilkan stok real-time di tabel, highlight merah jika stok ≤ `min_stock` | 🔲 Belum | **Teo** |
| 3.7 | Form input stok masuk (restocking) + catat ke `stock_logs` | 🔲 Belum | **Teo** |
| 3.8 | Halaman riwayat stok per produk (dari `stock_logs`) | 🔲 Belum | **Teo** |

---

### 🔲 Fase 4 — Modul Transaksi Penjualan
*Dikerjakan oleh **Sokha** (8 item)*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 4.1 | Buat `TransactionController` | 🔲 Belum | **Sokha** |
| 4.2 | Halaman POS: pilih produk, masukkan qty ke keranjang | 🔲 Belum | **Sokha** |
| 4.3 | Hitung subtotal, total, dan kembalian secara otomatis | 🔲 Belum | **Sokha** |
| 4.4 | Proses transaksi: simpan ke `transactions` & `transaction_items` | 🔲 Belum | **Sokha** |
| 4.5 | Kurangi stok otomatis setelah transaksi berhasil | 🔲 Belum | **Sokha** |
| 4.6 | Catat ke `stock_logs` sebagai stok keluar | 🔲 Belum | **Sokha** |
| 4.7 | Halaman riwayat transaksi dengan filter tanggal | 🔲 Belum | **Sokha** |
| 4.8 | Halaman detail / struk transaksi | 🔲 Belum | **Sokha** |

---

### 🔲 Fase 5 — Dashboard
*Dikerjakan oleh **Nathan** (5 item)*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 5.1 | Buat `DashboardController` | 🔲 Belum | **Nathan** |
| 5.2 | Widget: total produk aktif, jumlah penjualan hari ini | 🔲 Belum | **Nathan** |
| 5.3 | Widget: total pendapatan hari ini | 🔲 Belum | **Nathan** |
| 5.4 | Widget: daftar stok kritis (produk dengan stok ≤ `min_stock`) | 🔲 Belum | **Nathan** |
| 5.5 | Tabel 5 transaksi terbaru di dashboard | 🔲 Belum | **Nathan** |

---

### 🔲 Fase 6 — Laporan & Ekspor PDF
*Dikerjakan oleh **Nathan** (6 item)*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 6.1 | Buat `ReportController` | 🔲 Belum | **Nathan** |
| 6.2 | Halaman laporan penjualan dengan filter range tanggal | 🔲 Belum | **Nathan** |
| 6.3 | Halaman laporan stok saat ini (semua produk + jumlah stok) | 🔲 Belum | **Nathan** |
| 6.4 | Template Blade PDF: header toko, tabel data, footer | 🔲 Belum | **Nathan** |
| 6.5 | Ekspor laporan penjualan ke PDF (DomPDF) | 🔲 Belum | **Nathan** |
| 6.6 | Ekspor laporan stok ke PDF (DomPDF) | 🔲 Belum | **Nathan** |

---

### 🔲 Fase 7 — UI/UX & Layout
*Dikerjakan oleh **Arun** (6 item)*

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 7.1 | Buat layout utama `layouts/app.blade.php` (navbar + sidebar + konten) | 🔲 Belum | **Arun** |
| 7.2 | Pastikan semua halaman responsif di mobile, tablet, dan desktop | 🔲 Belum | **Arun** |
| 7.3 | Flash message sukses / error dengan Bootstrap Alert di semua form | 🔲 Belum | **Arun** |
| 7.4 | Tambahkan pagination di tabel produk dan riwayat transaksi | 🔲 Belum | **Arun** |
| 7.5 | Disabled button saat form sedang di-submit (cegah double submit) | 🔲 Belum | **Arun** |
| 7.6 | Rapikan tampilan keseluruhan: warna, spacing, ikon Bootstrap | 🔲 Belum | **Arun** |

---

### 🔲 Fase 8 — Pengujian & Finalisasi

| # | Item | Status | Dikerjakan oleh |
|:---|:---|:---:|:---|
| 8.1 | Uji CRUD produk (tambah, edit, hapus, cari) | 🔲 Belum | **Teo** |
| 8.2 | Uji alur transaksi POS dari awal hingga struk tercetak | 🔲 Belum | **Sokha** |
| 8.3 | Uji ekspor PDF laporan penjualan & stok | 🔲 Belum | **Nathan** |
| 8.4 | Uji tampilan responsif di mobile (Chrome DevTools) | 🔲 Belum | **Arun** |
| 8.5 | Uji login sebagai admin dan kasir, pastikan hak akses berjalan | 🔲 Belum | **Efra** |
| 8.6 | Update `README.md` jika ada perubahan cara instalasi | 🔲 Belum | **Efra** |

---

## 4. Rekapitulasi Beban Kerja per Anggota

| Anggota | Item yang Dikerjakan | Total |
|:---|:---|:---:|
| **Efra** | 1.1, 1.7, 1.8, 1.9, 1.11, 2.1, 2.2, 2.3, 8.5, 8.6 + koordinasi | **11** |
| **Teo** | 1.2, 1.3, 1.4, 3.1–3.8, 8.1 | **11** |
| **Sokha** | 1.5, 1.6, 2.4, 2.5, 4.1–4.8, 8.2 | **11** |
| **Nathan** | 5.1–5.5, 6.1–6.6, 8.3 | **11** |
| **Arun** | 1.10, 7.1–7.6, 8.4 | **10** |
| | **Total** | **54** |

---

## 5. Skema Database (ERD Ringkas)

```
users
  id | name | email | password | role (admin/kasir) | timestamps

categories
  id | name | timestamps

products
  id | category_id (FK) | name | sku | price | stock | min_stock | timestamps

transactions
  id | user_id (FK) | total | paid | change | notes | timestamps

transaction_items
  id | transaction_id (FK) | product_id (FK) | qty | price | subtotal

stock_logs
  id | product_id (FK) | user_id (FK) | type (in/out) | qty | notes | timestamps
```

---

## 6. Rute Utama

| Rute | Method | Controller@Action | Akses |
|:---|:---|:---|:---|
| `/dashboard` | GET | DashboardController@index | Admin, Kasir |
| `/products` | GET | ProductController@index | Admin |
| `/products/create` | GET/POST | ProductController@create/store | Admin |
| `/products/{id}/edit` | GET/PUT | ProductController@edit/update | Admin |
| `/products/{id}` | DELETE | ProductController@destroy | Admin |
| `/stock/{product}/add` | GET/POST | ProductController@addStock | Admin |
| `/transactions` | GET | TransactionController@index | Admin, Kasir |
| `/transactions/create` | GET/POST | TransactionController@create/store | Admin, Kasir |
| `/transactions/{id}` | GET | TransactionController@show | Admin, Kasir |
| `/reports/sales` | GET | ReportController@sales | Admin |
| `/reports/stock` | GET | ReportController@stock | Admin |
| `/reports/sales/pdf` | GET | ReportController@salesPdf | Admin |
| `/reports/stock/pdf` | GET | ReportController@stockPdf | Admin |

---

## 7. Urutan Pengerjaan yang Disarankan

```
Fase 1 (Database & Model) ← semua kerjakan paralel
        ↓
Fase 2 (Auth) ← Efra
        ↓
Fase 3 (Produk)     Fase 4 (Transaksi) ← paralel: Teo & Sokha
        ↓                   ↓
Fase 5 (Dashboard) + Fase 6 (PDF) ← Nathan
        ↓
Fase 7 (UI Polish) ← Arun (sambil merapikan semua halaman)
        ↓
Fase 8 (Testing & Finalisasi) ← masing-masing uji modulnya sendiri
```

> [!TIP]
> **Prioritas utama**: Selesaikan Fase 1 bersama-sama dulu sebelum masing-masing mengerjakan modul sendiri, karena semua modul bergantung pada migration dan model.

---

## 8. Perintah Penting

```bash
# Buat model + migration + controller resource sekaligus
php artisan make:model Product -mcr

# Buat seeder
php artisan make:seeder ProductSeeder

# Reset database dan jalankan ulang semua seeder
php artisan migrate:fresh --seed

# Jalankan dev server
php artisan serve

# Build ulang asset Bootstrap
npm run build
```

---
