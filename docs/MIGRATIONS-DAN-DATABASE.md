# Panduan Database, Migration, dan phpMyAdmin

Dokumen ini menjelaskan cara kerja database pada aplikasi Sistem Informasi
Penjualan dan Stok Toko, khususnya hubungan antara migration Laravel,
seeder, model, file `.env`, dan SQL biasa di phpMyAdmin.

## 1. Gambaran singkat

Proyek ini menggunakan Laravel sebagai aplikasi dan MySQL/MariaDB sebagai
database.

Ada dua cara untuk membuat struktur database:

1. **Cara Laravel** menggunakan migration:

   ```powershell
   php artisan migrate --seed
   ```

2. **Cara SQL biasa** menggunakan phpMyAdmin dengan mengimpor:

   ```text
   database/schema.sql
   ```

Kedua cara tersebut memiliki tujuan yang sama, yaitu membuat tabel dan data
awal. Pilih salah satu cara saja untuk satu database. Jangan mengimpor
`schema.sql`, lalu menjalankan migration pada database yang sama.

## 2. Apa itu migration?

Migration adalah file PHP yang berisi definisi struktur tabel database.
Migration berfungsi seperti riwayat perubahan database yang dapat disimpan
di Git dan dijalankan ulang oleh anggota tim lain.

Contoh migration kategori:

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->timestamps();
});
```

Laravel menerjemahkan kode tersebut menjadi SQL MySQL yang membuat tabel
`categories`.

Migration tidak berisi data produk atau akun. Migration hanya mengatur
struktur seperti:

- nama tabel;
- nama dan tipe kolom;
- primary key;
- unique key;
- foreign key;
- aturan penghapusan data;
- timestamp.

## 3. Cara Laravel menjalankan migration

Saat menjalankan:

```powershell
php artisan migrate
```

Laravel akan:

1. membaca file pada `database/migrations`;
2. mengurutkan file berdasarkan nama timestamp;
3. menjalankan migration yang belum pernah dijalankan;
4. mencatat migration yang berhasil pada tabel `migrations`.

Pada proyek ini, urutan utama migration adalah:

```text
users
categories
products
stock_logs
transactions
transaction_items
```

Urutan tersebut penting karena foreign key membutuhkan tabel induk yang sudah
tersedia. Contohnya, `products.category_id` mengarah ke `categories.id`, jadi
`categories` harus dibuat lebih dahulu.

Jika migration `users` sudah pernah dijalankan sebelum kolom `role` ditambahkan,
jalankan `php artisan migrate` kembali. Migration korektif
`2026_11_05_000006_add_role_to_users_table` akan menambahkan kolom tersebut
tanpa menghapus data pengguna yang sudah ada.

Setiap migration memiliki dua bagian:

### `up()`

Berisi perubahan yang dilakukan, misalnya membuat tabel:

```php
public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->timestamps();
    });
}
```

### `down()`

Berisi cara membatalkan perubahan:

```php
public function down(): void
{
    Schema::dropIfExists('categories');
}
```

Perintah untuk membatalkan migration terakhir:

```powershell
php artisan migrate:rollback
```

## 4. Struktur tabel Fase 1

Fase 1 menggunakan tabel berikut:

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan akun admin dan kasir |
| `categories` | Menyimpan kategori produk |
| `products` | Menyimpan produk, harga, stok, dan batas minimum stok |
| `stock_logs` | Mencatat stok masuk dan stok keluar |
| `transactions` | Menyimpan transaksi penjualan |
| `transaction_items` | Menyimpan detail produk dalam transaksi |
| `sessions` | Menyimpan sesi login Laravel |

Relasinya:

```text
categories 1 --- banyak products
products    1 --- banyak stock_logs
users       1 --- banyak stock_logs
users       1 --- banyak transactions
transactions 1 -- banyak transaction_items
products     1 -- banyak transaction_items
```

Diagram lengkap tersedia di [`database/ERD.md`](../database/ERD.md).

## 5. Apa itu seeder?

Seeder adalah file PHP untuk memasukkan data awal atau data contoh.

Pada proyek ini:

- `CategorySeeder` membuat kategori makanan, minuman, dan sembako;
- `ProductSeeder` membuat tiga produk contoh;
- `UserSeeder` membuat akun admin dan kasir;
- `DatabaseSeeder` memanggil ketiga seeder tersebut.

Perintah berikut menjalankan migration sekaligus seeder:

```powershell
php artisan migrate --seed
```

Untuk menghapus seluruh tabel, membuat ulang, lalu mengisi data awal:

```powershell
php artisan migrate:fresh --seed
```

**Peringatan:** `migrate:fresh --seed` menghapus semua data pada database
yang dipilih. Gunakan hanya untuk development atau saat database memang
boleh di-reset.

## 6. Apa itu model?

Model adalah class PHP yang digunakan aplikasi untuk berinteraksi dengan
tabel database.

Contohnya:

```text
app/Models/Product.php
        ↕
products
```

Migration menentukan bentuk tabel `products`, sedangkan `Product` digunakan
untuk membaca, menambah, mengubah, dan menghapus data produk.

Relasi pada model juga mencerminkan foreign key database. Contohnya:

```php
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

Artinya setiap produk dimiliki oleh satu kategori.

## 7. Apa fungsi file `.env`?

File `.env` menyimpan konfigurasi lokal yang dapat berbeda pada setiap
komputer, terutama:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tr_pemrogramanweb
DB_USERNAME=root
DB_PASSWORD=
```

Laravel membaca nilai tersebut melalui `config/database.php`.

Cara membuat `.env` pada Windows:

```powershell
copy .env.example .env
php artisan key:generate
```

File `.env` sebaiknya tidak di-commit karena dapat berisi password database
dan konfigurasi rahasia.

### Apakah bisa tanpa `.env`?

Bisa secara teknis, tetapi tidak disarankan. Tanpa `.env`, konfigurasi harus
ditulis langsung di file `config/*.php` atau diberikan melalui environment
variable sistem. Cara tersebut membuat konfigurasi dan kemungkinan password
lebih mudah ikut masuk ke repository.

Cara yang dianjurkan:

- commit `.env.example`;
- buat `.env` secara lokal pada setiap komputer;
- jangan commit `.env`;
- isi kredensial MySQL sesuai komputer masing-masing.

## 8. Menggunakan Laravel migration

Gunakan cara ini jika aplikasi Laravel yang bertugas membuat database.

### Persiapan

1. Pastikan MySQL atau MariaDB aktif, misalnya melalui XAMPP.
2. Buat database kosong bernama `tr_pemrogramanweb` melalui phpMyAdmin.
3. Buat dan isi `.env`.
4. Jalankan:

   ```powershell
   php artisan migrate:fresh --seed
   ```

### Hasil

Laravel membuat tabel dari migration dan mengisi:

```text
admin@toko.com / password
kasir@toko.com / password
```

## 9. Menggunakan SQL biasa di phpMyAdmin

Gunakan cara ini jika ingin membuat database dengan SQL langsung.

1. Pastikan MySQL atau MariaDB aktif.
2. Buka phpMyAdmin.
3. Pilih menu **Import**.
4. Pilih file [`database/schema.sql`](../database/schema.sql).
5. Klik **Go** atau **Kirim**.
6. Pastikan database `tr_pemrogramanweb` dan tabel-tabelnya sudah muncul.

File `schema.sql` berisi:

- pembuatan database;
- pembuatan tabel;
- foreign key;
- index;
- akun admin dan kasir;
- kategori dan produk contoh.

Setelah import berhasil, Laravel tetap membutuhkan `.env` agar aplikasi tahu
cara terhubung ke database tersebut. Jadi, SQL menggantikan proses pembuatan
tabel, bukan menggantikan konfigurasi koneksi aplikasi.

## 10. Kapan memakai masing-masing cara?

| Kebutuhan | Cara yang dipakai |
|---|---|
| Pengembangan Laravel sehari-hari | Migration dan seeder |
| Membuat database cepat melalui phpMyAdmin | `database/schema.sql` |
| Membagikan perubahan struktur ke tim | Migration |
| Import database manual untuk demo | `schema.sql` |
| Mengulang database development dari awal | `migrate:fresh --seed` |

Untuk tugas kuliah yang diminta menggunakan SQL biasa dari phpMyAdmin,
gunakan `schema.sql`. Namun file migration tetap dipertahankan karena itu
merupakan standar Laravel dan berguna ketika aplikasi dikembangkan lebih
lanjut.

## 11. Alur yang disarankan untuk kelompok

### Setup pertama kali dengan phpMyAdmin

```text
1. Nyalakan MySQL/XAMPP.
2. Buat atau import database menggunakan database/schema.sql.
3. Buat file .env dari .env.example.
4. Isi nama database dan kredensial MySQL.
5. Jalankan php artisan serve.
```

### Jika migration berubah pada masa pengembangan

```powershell
php artisan migrate
```

Jangan menjalankan `migrate:fresh` pada database yang menyimpan data penting.

## 12. Ringkasan

```text
Migration = definisi struktur database melalui kode Laravel
Seeder    = data awal/contoh
Model     = penghubung kode PHP dengan tabel
.env      = konfigurasi koneksi database lokal
schema.sql = definisi dan data database dalam SQL biasa
phpMyAdmin = alat untuk menjalankan SQL secara visual
```

Migration dan `schema.sql` bukan dua database yang berbeda. Keduanya adalah
dua cara untuk menghasilkan struktur database yang sama. Pilih cara yang
sesuai kebutuhan, dan pastikan konfigurasi `.env` tetap tersedia agar Laravel
dapat terhubung ke MySQL.
