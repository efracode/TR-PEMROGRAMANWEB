# TR-PEMROGRAMANWEB
## Sistem Informasi Penjualan dan Stok Toko

Tugas Rancang Akhir Semester - Pemrograman Web  
**Kelas:** G  
**Kelompok:** Jangan Mencuri 
**Tema:** Sistem Informasi Penjualan dan Stok Toko  

Repository: https://github.com/efracode/TR-PEMROGRAMANWEB

Panduan database lengkap: [`docs/MIGRATIONS-DAN-DATABASE.md`](docs/MIGRATIONS-DAN-DATABASE.md)

---

## Tech Stack & Versi

| Komponen | Detail |
|----------|--------|
| Framework | Laravel 12 (v12.71.0) |
| Bahasa | PHP >= 8.2 (PHP 8.5.12) |
| Database | MySQL / MariaDB (collation `utf8mb4_unicode_ci`) |
| Frontend / UI | Blade + Bootstrap 5 (`laravel/ui`) |
| Laporan | DomPDF (`barryvdh/laravel-dompdf`) |
| Build Tool | Vite + Node.js (v26.12.1) |

---

## A. Setup Awal (Pertama Kali)

Panduan ini memakai `git init` lalu `git pull`, tanpa `git clone`.

### 1. Ambil source code dari GitHub

```bash
mkdir TR-PEMROGRAMANWEB
cd TR-PEMROGRAMANWEB
git init
git branch -M main
git remote add origin https://github.com/efracode/TR-PEMROGRAMANWEB.git
git pull origin main
```

### 2. Install dependency

```bash
composer install
npm install
```

### 3. Salin file environment

```bash
# Linux / macOS / Git Bash
cp .env.example .env

# Windows (CMD / PowerShell)
copy .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Siapkan database

1. Pastikan service MySQL/MariaDB aktif.
2. Buat database baru bernama `tr_pemrogramanweb`.
3. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di file `.env` jika diperlukan.
4. Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Alternatif untuk membuat tabel Fase 1 melalui phpMyAdmin: buka menu **Import**,
pilih [`database/schema.sql`](./database/schema.sql), lalu jalankan import.
Skrip tersebut sudah menggunakan MySQL/MariaDB dan berisi schema domain,
akun dummy, serta tabel `sessions` untuk login berbasis database.

### 6. Build asset

```bash
npm run build
```

Atau gunakan `npm run dev` untuk mode pengembangan.

### 7. Jalankan server

```bash
php artisan serve
```

Akses aplikasi di `http://127.0.0.1:8000` (atau port yang ditunjuk).

---

## B. Update Proyek (Git Pull)

Dipakai setiap kali ingin mengambil perubahan terbaru dari anggota lain.

### 1. Simpan perubahan lokal dulu

```bash
git status
git add .
git commit -m "pesan commit"
```

Atau simpan sementara:

```bash
git stash
```

### 2. Tarik perubahan terbaru

```bash
git pull origin main
```

Jika tadi memakai `git stash`, kembalikan dengan `git stash pop`.

### 3. Sinkronkan proyek

Jalankan hanya yang diperlukan:

| Kondisi | Perintah |
|---------|----------|
| `composer.json` / `composer.lock` berubah | `composer install` |
| `package.json` / `package-lock.json` berubah | `npm install` |
| Ada migration baru | `php artisan migrate` |
| Ada perubahan frontend | `npm run build` |
| Muncul error aneh setelah pull | `php artisan optimize:clear` |

> **Peringatan:** `php artisan migrate:fresh --seed` akan menghapus **semua data** di database lokal. Gunakan hanya jika memang ingin reset total.

---

## C. Alur Kerja Kontribusi

1. Selalu `git pull origin main` sebelum mulai mengerjakan fitur baru.
2. Buat branch baru untuk setiap fitur:
   ```bash
   git checkout -b fitur/nama-fitur
   ```
3. Commit dengan pesan yang jelas, lalu push:
   ```bash
   git add .
   git commit -m "feat: deskripsi singkat"
   git push origin fitur/nama-fitur
   ```
4. Buat **Pull Request** ke branch `main` di GitHub dan minta review dari anggota kelompok.

---

## Catatan

- Jangan commit file `.env`, folder `vendor/`, dan `node_modules/`.
- Jika `.env.example` berubah, sesuaikan `.env` lokal secara manual.
- Jika terjadi konflik merge, selesaikan konflik di file terkait, lalu jalankan `git add .` dan `git commit`.
