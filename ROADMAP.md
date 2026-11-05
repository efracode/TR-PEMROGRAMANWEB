# 🗺️ ROADMAP — Sistem Informasi Penjualan & Stok Toko
> **Kelompok G1** | Pemrograman Web | Laravel 12 + Bootstrap 5
> Gunakan file ini sebagai **peta navigasi** — untuk setiap task, sudah tercantum file mana yang harus **dibuat** atau **diedit**.

---

## 📁 Panduan Struktur Folder Laravel (Yang Penting)

```
TR-PEMROGRAMANWEB/
│
├── app/
│   ├── Http/
│   │   └── Controllers/        ← 📌 Semua controller dibuat di sini
│   └── Models/                 ← 📌 Semua model dibuat di sini
│
├── database/
│   ├── migrations/             ← 📌 File migration tabel (urutan eksekusi = urutan nama file)
│   ├── seeders/                ← 📌 Data awal / dummy (DatabaseSeeder.php + seeder lain)
│   └── factories/              ← (opsional, untuk testing)
│
├── resources/
│   ├── views/                  ← 📌 Semua tampilan Blade (.blade.php)
│   │   ├── layouts/            ← Layout utama (navbar, sidebar)
│   │   ├── auth/               ← Halaman login, register (sudah ada)
│   │   ├── dashboard/          ← Halaman dashboard
│   │   ├── products/           ← Halaman CRUD produk & stok
│   │   ├── transactions/       ← Halaman POS & riwayat transaksi
│   │   ├── reports/            ← Halaman laporan & PDF
│   │   └── errors/             ← Halaman error (403, 404, dsb)
│   └── sass/
│       └── app.scss            ← CSS global (tambah style custom di sini)
│
├── routes/
│   └── web.php                 ← 📌 Semua URL/rute didaftarkan di sini
│
├── .env                        ← Konfigurasi database, app name, dsb (JANGAN di-commit)
├── .env.example                ← Template .env (ini yang di-commit)
└── ROADMAP.md                  ← File ini
```

> **Folder yang TIDAK perlu disentuh:** `vendor/`, `node_modules/`, `bootstrap/cache/`, `storage/`, `config/`, `public/`

---

## 🚦 STATUS TASK (Update ini saat mengerjakan)

| Simbol | Arti |
|--------|------|
| ⬜ | Belum dikerjakan |
| 🔄 | Sedang dikerjakan |
| ✅ | Selesai |

---

## FASE 1 — Database & Model
> **Tujuan:** Siapkan semua tabel dan model sebelum mulai coding fitur apapun.
> **Perintah setelah selesai semua:** `php artisan migrate:fresh --seed`

---

### ✅ [1.1] Buat ERD — **Efra**
> Rancang di kertas/draw.io dulu sebelum buat migration
- **Tabel yang perlu ada:** `users`, `categories`, `products`, `transactions`, `transaction_items`, `stock_logs`
- File: tidak ada file kode, cukup diagram

---

### ⬜ [1.2] Migration: tabel `categories` — **Teo** | Issue #2
**BUAT file baru:**
```
database/migrations/XXXX_XX_XX_create_categories_table.php
```
**Perintah:**
```bash
php artisan make:migration create_categories_table
```
**Isi kolom:** `id`, `name` (string), `timestamps`

---

### ⬜ [1.3] Migration: tabel `products` — **Teo** | Issue #3
**BUAT file baru:**
```
database/migrations/XXXX_XX_XX_create_products_table.php
```
**Perintah:**
```bash
php artisan make:migration create_products_table
```
**Isi kolom:** `id`, `category_id` (FK→categories), `name`, `sku`, `price` (decimal), `stock` (int), `min_stock` (int), `timestamps`

---

### ⬜ [1.4] Migration: tabel `stock_logs` — **Teo** | Issue #4
**BUAT file baru:**
```
database/migrations/XXXX_XX_XX_create_stock_logs_table.php
```
**Perintah:**
```bash
php artisan make:migration create_stock_logs_table
```
**Isi kolom:** `id`, `product_id` (FK), `user_id` (FK), `type` (enum: in/out), `qty` (int), `notes` (nullable), `timestamps`

---

### ⬜ [1.5] Migration: tabel `transactions` — **Sokha** | Issue #5
**BUAT file baru:**
```
database/migrations/XXXX_XX_XX_create_transactions_table.php
```
**Perintah:**
```bash
php artisan make:migration create_transactions_table
```
**Isi kolom:** `id`, `user_id` (FK), `total` (decimal), `paid` (decimal), `change` (decimal), `notes` (nullable), `timestamps`

---

### ⬜ [1.6] Migration: tabel `transaction_items` — **Sokha** | Issue #6
**BUAT file baru:**
```
database/migrations/XXXX_XX_XX_create_transaction_items_table.php
```
**Perintah:**
```bash
php artisan make:migration create_transaction_items_table
```
**Isi kolom:** `id`, `transaction_id` (FK), `product_id` (FK), `qty`, `price` (decimal), `subtotal` (decimal)
> ⚠️ Tidak perlu `timestamps` di tabel ini (opsional)

---

### ⬜ [1.7] Model: `Product` & `Category` + relasi — **Efra** | Issue #7
**BUAT file baru:**
```
app/Models/Category.php
app/Models/Product.php
```
**Perintah:**
```bash
php artisan make:model Category
php artisan make:model Product
```
**Relasi yang dibuat:**
- `Category` → `hasMany(Product::class)`
- `Product` → `belongsTo(Category::class)`

---

### ⬜ [1.8] Model: `Transaction`, `TransactionItem`, `StockLog` + relasi — **Efra** | Issue #8
**BUAT file baru:**
```
app/Models/Transaction.php
app/Models/TransactionItem.php
app/Models/StockLog.php
```
**Perintah:**
```bash
php artisan make:model Transaction
php artisan make:model TransactionItem
php artisan make:model StockLog
```
**Relasi:**
- `Transaction` → `hasMany(TransactionItem::class)`, `belongsTo(User::class)`
- `TransactionItem` → `belongsTo(Transaction::class)`, `belongsTo(Product::class)`
- `StockLog` → `belongsTo(Product::class)`, `belongsTo(User::class)`

---

### ⬜ [1.9] Tambah kolom `role` di migration users — **Efra** | Issue #9
**EDIT file yang sudah ada:**
```
database/migrations/0001_01_01_000000_create_users_table.php
```
**Tambahkan di dalam `Schema::create('users', ...)`:**
```php
$table->enum('role', ['admin', 'kasir'])->default('kasir');
```

---

### ⬜ [1.10] Seeder: kategori, produk, 2 user — **Arun** | Issue #10
**BUAT file baru + EDIT DatabaseSeeder:**
```
database/seeders/CategorySeeder.php     ← BUAT
database/seeders/ProductSeeder.php      ← BUAT
database/seeders/UserSeeder.php         ← BUAT
database/seeders/DatabaseSeeder.php     ← EDIT (panggil ketiga seeder di atas)
```
**Perintah:**
```bash
php artisan make:seeder CategorySeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder UserSeeder
```
**Data user yang dibuat:**
- Admin: email `admin@toko.com`, password `password`, role `admin`
- Kasir: email `kasir@toko.com`, password `password`, role `kasir`

---

### ⬜ [1.11] Jalankan `migrate:fresh --seed` dan verifikasi — **Efra** | Issue #11
**Perintah:**
```bash
php artisan migrate:fresh --seed
```
Cek di HeidiSQL/phpMyAdmin bahwa semua tabel terbuat dan data dummy muncul.

---

## FASE 2 — Autentikasi & Role
> **Tujuan:** Login/logout berjalan, admin dan kasir punya akses berbeda.

---

### ⬜ [2.1] Rapikan halaman `/login` dan `/register` — **Efra** | Issue #12
**EDIT file yang sudah ada:**
```
resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
```
Rapikan tampilan Bootstrap agar konsisten.

---

### ⬜ [2.2] Redirect setelah login ke `/dashboard` — **Efra** | Issue #13
**EDIT file:**
```
app/Http/Controllers/Auth/LoginController.php
```
Ubah:
```php
protected $redirectTo = '/dashboard';
```

---

### ⬜ [2.3] Sembunyikan menu admin di Blade — **Efra** | Issue #14
**EDIT file (nanti setelah layout dibuat):**
```
resources/views/layouts/app.blade.php
```
Tambahkan kondisi:
```blade
@if(auth()->user()->role == 'admin')
    {{-- menu khusus admin --}}
@endif
```

---

### ⬜ [2.4] Blokir akses rute admin di controller — **Sokha** | Issue #15
**EDIT setiap controller admin** (dilakukan saat buat controller masing-masing):
```php
// Baris pertama di setiap method yang perlu dibatasi:
if (auth()->user()->role != 'admin') abort(403);
```

---

### ⬜ [2.5] Buat halaman 403 — **Sokha** | Issue #16
**BUAT file baru:**
```
resources/views/errors/403.blade.php
```
Isi: tampilan sederhana "Akses Ditolak" dengan link kembali ke dashboard.

---

## FASE 3 — Manajemen Produk & Stok
> **Tujuan:** Admin bisa kelola produk dan input stok masuk.
> **Dikerjakan oleh: Teo (semua)**

---

### ⬜ [3.1] `ProductController` + route — **Teo** | Issue #17
**BUAT file baru:**
```
app/Http/Controllers/ProductController.php
```
**Perintah:**
```bash
php artisan make:controller ProductController --resource
```
**EDIT routes:**
```
routes/web.php
```
Tambahkan:
```php
Route::resource('products', ProductController::class)->middleware('auth');
Route::get('products/{product}/stock', [ProductController::class, 'stockForm'])->middleware('auth');
Route::post('products/{product}/stock', [ProductController::class, 'stockStore'])->middleware('auth');
```

---

### ⬜ [3.2] Halaman daftar produk — **Teo** | Issue #18
**BUAT file baru:**
```
resources/views/products/index.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method index()
```

---

### ⬜ [3.3] Form tambah produk — **Teo** | Issue #19
**BUAT file baru:**
```
resources/views/products/create.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method create() & store()
```

---

### ⬜ [3.4] Form edit produk — **Teo** | Issue #20
**BUAT file baru:**
```
resources/views/products/edit.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method edit() & update()
```

---

### ⬜ [3.5] Hapus produk — **Teo** | Issue #21
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method destroy()
```
**EDIT view:**
```
resources/views/products/index.blade.php    ← tambah tombol hapus + JS confirm()
```

---

### ⬜ [3.6] Highlight stok kritis — **Teo** | Issue #22
**EDIT view:**
```
resources/views/products/index.blade.php
```
Tambahkan kondisi: `@if($product->stock <= $product->min_stock)` → tambah class `table-danger`

---

### ⬜ [3.7] Form stok masuk (restocking) — **Teo** | Issue #23
**BUAT file baru:**
```
resources/views/products/stock.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method stockForm() & stockStore()
```
Simpan ke `stock_logs` dengan `type = 'in'`, update `products.stock`.

---

### ⬜ [3.8] Riwayat stok per produk — **Teo** | Issue #24
**BUAT file baru:**
```
resources/views/products/stock_history.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ProductController.php  → method stockHistory()
```
**EDIT routes:**
```
routes/web.php  ← tambah route GET products/{product}/stock-history
```

---

## FASE 4 — Transaksi POS
> **Tujuan:** Kasir bisa memproses transaksi penjualan.
> **Dikerjakan oleh: Sokha (semua)**

---

### ⬜ [4.1] `TransactionController` + route — **Sokha** | Issue #25
**BUAT file baru:**
```
app/Http/Controllers/TransactionController.php
```
**Perintah:**
```bash
php artisan make:controller TransactionController --resource
```
**EDIT routes:**
```
routes/web.php
```

---

### ⬜ [4.2] Halaman POS — **Sokha** | Issue #26
**BUAT file baru:**
```
resources/views/transactions/create.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/TransactionController.php  → method create()
```

---

### ⬜ [4.3] Hitung subtotal, total, kembalian — **Sokha** | Issue #27
**EDIT view:**
```
resources/views/transactions/create.blade.php   ← tambah JavaScript kalkulasi otomatis
```

---

### ⬜ [4.4] Simpan transaksi ke DB — **Sokha** | Issue #28
**EDIT controller:**
```
app/Http/Controllers/TransactionController.php  → method store()
```
Gunakan `DB::transaction()` untuk menyimpan ke `transactions` + `transaction_items` sekaligus.

---

### ⬜ [4.5] Kurangi stok setelah transaksi — **Sokha** | Issue #29
**EDIT controller (dalam method store()):**
```
app/Http/Controllers/TransactionController.php
```
Setelah simpan transaction_items, loop tiap item → `$product->decrement('stock', $item->qty)`.

---

### ⬜ [4.6] Catat stock_log stok keluar — **Sokha** | Issue #30
**EDIT controller (dalam method store()):**
```
app/Http/Controllers/TransactionController.php
```
Buat entri `StockLog` dengan `type = 'out'` untuk tiap item terjual.

---

### ⬜ [4.7] Riwayat transaksi + filter tanggal — **Sokha** | Issue #31
**BUAT file baru:**
```
resources/views/transactions/index.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/TransactionController.php  → method index()
```

---

### ⬜ [4.8] Detail / struk transaksi — **Sokha** | Issue #32
**BUAT file baru:**
```
resources/views/transactions/show.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/TransactionController.php  → method show()
```

---

## FASE 5 — Dashboard
> **Tujuan:** Halaman utama setelah login dengan ringkasan data.
> **Dikerjakan oleh: Nathan (semua)**

---

### ⬜ [5.1] `DashboardController` — **Nathan** | Issue #33
**BUAT file baru:**
```
app/Http/Controllers/DashboardController.php
```
**Perintah:**
```bash
php artisan make:controller DashboardController
```
**EDIT routes:**
```
routes/web.php  ← ubah Route::get('/dashboard', ...) ke DashboardController@index
```

---

### ⬜ [5.2] Widget: total produk & transaksi hari ini — **Nathan** | Issue #34
**EDIT controller:**
```
app/Http/Controllers/DashboardController.php  → method index()
```
```php
$totalProducts = Product::count();
$todayTransactions = Transaction::whereDate('created_at', today())->count();
```

---

### ⬜ [5.3] Widget: pendapatan hari ini — **Nathan** | Issue #35
**EDIT controller (tambah di method index()):**
```
app/Http/Controllers/DashboardController.php
```
```php
$todayRevenue = Transaction::whereDate('created_at', today())->sum('total');
```

---

### ⬜ [5.4] Widget: stok kritis — **Nathan** | Issue #36
**EDIT controller (tambah di method index()):**
```
app/Http/Controllers/DashboardController.php
```
```php
$criticalStock = Product::whereColumn('stock', '<=', 'min_stock')->get();
```

---

### ⬜ [5.5] Tabel 5 transaksi terbaru — **Nathan** | Issue #37
**EDIT controller + view:**
```
app/Http/Controllers/DashboardController.php   ← query latest(5)
resources/views/dashboard/index.blade.php      ← BUAT tampilan
```

---

## FASE 6 — Laporan & PDF
> **Tujuan:** Cetak laporan penjualan dan stok ke PDF.
> **Dikerjakan oleh: Nathan (semua)**

---

### ⬜ [6.1] `ReportController` — **Nathan** | Issue #38
**BUAT file baru:**
```
app/Http/Controllers/ReportController.php
```
**Perintah:**
```bash
php artisan make:controller ReportController
```
**EDIT routes:**
```
routes/web.php
```

---

### ⬜ [6.2] Laporan penjualan + filter tanggal — **Nathan** | Issue #39
**BUAT file baru:**
```
resources/views/reports/sales.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ReportController.php  → method sales()
```

---

### ⬜ [6.3] Laporan stok saat ini — **Nathan** | Issue #40
**BUAT file baru:**
```
resources/views/reports/stock.blade.php
```
**EDIT controller:**
```
app/Http/Controllers/ReportController.php  → method stock()
```

---

### ⬜ [6.4] Template Blade untuk PDF — **Nathan** | Issue #41
**BUAT file baru:**
```
resources/views/reports/pdf/sales_pdf.blade.php
resources/views/reports/pdf/stock_pdf.blade.php
```
> Gunakan CSS inline, hindari Bootstrap (DomPDF tidak support JS/CDN).

---

### ⬜ [6.5] Ekspor laporan penjualan ke PDF — **Nathan** | Issue #42
**EDIT controller:**
```
app/Http/Controllers/ReportController.php  → method exportSalesPdf()
```
```php
use Barryvdh\DomPDF\Facade\Pdf;
$pdf = Pdf::loadView('reports.pdf.sales_pdf', compact('transactions'));
return $pdf->download('laporan-penjualan.pdf');
```

---

### ⬜ [6.6] Ekspor laporan stok ke PDF — **Nathan** | Issue #43
**EDIT controller:**
```
app/Http/Controllers/ReportController.php  → method exportStockPdf()
```

---

## FASE 7 — UI/UX & Responsif
> **Tujuan:** Tampilan rapi, responsif, dan konsisten di semua halaman.
> **Dikerjakan oleh: Arun (semua)**

---

### ⬜ [7.1] Layout utama `layouts/app.blade.php` — **Arun** | Issue #44
**EDIT file yang sudah ada (atau buat ulang):**
```
resources/views/layouts/app.blade.php
```
Struktur layout:
```
Navbar atas (Bootstrap)
├── Sidebar kiri (menu navigasi berdasarkan role)
└── Konten utama (@yield('content'))
Footer
```
> ⚠️ Semua view lain harus `@extends('layouts.app')` dan menggunakan `@section('content')`

---

### ⬜ [7.2] Pastikan semua halaman responsif — **Arun** | Issue #45
**EDIT semua file view di:**
```
resources/views/products/*.blade.php
resources/views/transactions/*.blade.php
resources/views/reports/*.blade.php
resources/views/dashboard/index.blade.php
```
Gunakan class Bootstrap: `col-md-*`, `table-responsive`, `d-flex`, `container-fluid`

---

### ⬜ [7.3] Flash message sukses/error — **Arun** | Issue #46
**EDIT layout:**
```
resources/views/layouts/app.blade.php   ← tambah section flash message
```
Tambahkan di atas `@yield('content')`:
```blade
@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible">{{ session('error') }}</div>
@endif
```
Di controller, tambahkan: `return redirect()->route('...')->with('success', 'Berhasil disimpan!');`

---

### ⬜ [7.4] Pagination — **Arun** | Issue #47
**EDIT semua controller** yang menampilkan list panjang:
```
app/Http/Controllers/ProductController.php      → index(): ->paginate(15)
app/Http/Controllers/TransactionController.php  → index(): ->paginate(15)
```
**EDIT view** tambahkan:
```blade
{{ $products->links() }}
```

---

### ⬜ [7.5] Disabled button saat submit — **Arun** | Issue #48
**EDIT semua view form:**
```
resources/views/products/create.blade.php
resources/views/products/edit.blade.php
resources/views/transactions/create.blade.php
```
Tambahkan di tombol submit:
```html
<button type="submit" onclick="this.disabled=true; this.form.submit();">Simpan</button>
```

---

### ⬜ [7.6] Rapikan tampilan: ikon, warna, spacing — **Arun** | Issue #49
**EDIT semua view** — pastikan menggunakan:
- Bootstrap Icons: `<i class="bi bi-..."></i>` (tambahkan CDN di layout)
- Badge warna untuk status stok
- Konsistensi padding `p-3`, margin `mb-3`

---

## FASE 8 — Testing & Finalisasi
> **Tujuan:** Verifikasi semua fitur berjalan sebelum dikumpulkan.

---

### ⬜ [8.1] Uji CRUD produk end-to-end — **Teo** | Issue #50
Checklist manual:
- [ ] Tambah produk → tersimpan di DB
- [ ] Edit produk → data berubah
- [ ] Hapus produk → terhapus dari DB
- [ ] Cari produk → hasil filter benar

---

### ⬜ [8.2] Uji alur transaksi POS — **Sokha** | Issue #51
Checklist manual:
- [ ] Pilih produk & qty → subtotal terhitung
- [ ] Input nominal bayar → kembalian terhitung
- [ ] Submit → tersimpan di `transactions` + `transaction_items`
- [ ] Stok produk berkurang
- [ ] Log stok masuk ke `stock_logs`
- [ ] Halaman struk tampil dengan benar

---

### ⬜ [8.3] Uji ekspor PDF — **Nathan** | Issue #52
Checklist manual:
- [ ] Klik export PDF laporan penjualan → file ter-download
- [ ] Klik export PDF laporan stok → file ter-download
- [ ] Konten PDF sesuai dengan data di halaman

---

### ⬜ [8.4] Uji responsif di mobile — **Arun** | Issue #53
- Buka browser → F12 → Toggle Device Toolbar
- Cek di lebar 375px (iPhone) dan 768px (tablet)
- Pastikan tidak ada overflow horizontal

---

### ⬜ [8.5] Uji login admin & kasir — **Efra** | Issue #54
Checklist:
- [ ] Login admin → semua menu tampil
- [ ] Login kasir → menu admin tersembunyi
- [ ] Kasir akses URL admin → muncul halaman 403

---

### ⬜ [8.6] Update README.md — **Efra** | Issue #55
**EDIT file:**
```
README.md
```
Perbarui jika ada langkah instalasi baru, lalu:
```bash
git add README.md
git commit -m "docs: update README"
git push
```

---

## 🔧 Perintah Artisan yang Sering Dipakai

```bash
# Buat migration
php artisan make:migration create_NAMA_TABLE_table

# Buat model
php artisan make:model NamaModel

# Buat controller (dengan method CRUD)
php artisan make:controller NamaController --resource

# Buat seeder
php artisan make:seeder NamaSeeder

# Jalankan semua migration + seeder (RESET database)
php artisan migrate:fresh --seed

# Jalankan migration saja (tanpa reset)
php artisan migrate

# Jalankan server lokal
php artisan serve

# Compile CSS/JS
npm run build
```

---

## 🌿 Alur Git untuk Kelompok

```bash
# Sebelum mulai ngoding, selalu pull dulu!
git pull origin main

# Buat branch per fitur
git checkout -b feat/nama-fitur

# Setelah selesai
git add .
git commit -m "feat: deskripsi singkat"
git push origin feat/nama-fitur

# Buat Pull Request di GitHub, minta review ke ketua (Efra)
```

**Konvensi nama branch:**
- `feat/product-crud` — fitur baru
- `fix/login-redirect` — perbaikan bug
- `ui/navbar-layout` — perubahan tampilan

---

## 📊 Ringkasan Pembagian Kerja

| Anggota | Fase | Issue | Jumlah |
|---------|------|-------|--------|
| **Efra** (Ketua) | 1, 2, 8 | #1,7,8,9,11,12,13,14,54,55 | 11 task |
| **Teo** | 1, 3, 8 | #2,3,4,17–24,50 | 11 task |
| **Sokha** | 1, 2, 4, 8 | #5,6,15,16,25–32,51 | 11 task |
| **Nathan** | 5, 6, 8 | #33–43,52 | 11 task |
| **Arun** | 1, 7, 8 | #10,44–49,53 | 10 task |

---

*Terakhir diperbarui: November 2026*
