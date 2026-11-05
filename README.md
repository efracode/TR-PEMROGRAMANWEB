# TR-PEMROGRAMANWEB
## Sistem Informasi Penjualan dan Stok Toko

Tugas Rancang Akhir Semester - Pemrograman Web  
**Kelas:** G  
**Kelompok:** G1  
**Tema:** Sistem Informasi Penjualan dan Stok Toko  

---

### Tech Stack & Versi
- **Framework:** Laravel 12 (v12.71.0)
- **Bahasa:** PHP >= 8.2 (PHP 8.5.12)
- **Database:** MySQL / MariaDB (Collation: `utf8mb4_unicode_ci`)
- **Frontend / UI:** Blade + Bootstrap 5 (`laravel/ui`)
- **Laporan:** DomPDF (`barryvdh/laravel-dompdf`)
- **Build Tool:** Vite + Node.js (v26.12.1)

---

### Panduan Contributor: Update Proyek Lokal (Git Pull)

Panduan ini untuk anggota kelompok yang **sudah pernah clone** repository dan ingin mengambil perubahan terbaru dari anggota lain.

1. **Masuk ke folder proyek dan pastikan berada di branch yang benar:**
   ```bash
   cd TR-PEMROGRAMANWEB
   git checkout main
   ```

2. **Simpan atau commit perubahan lokal terlebih dahulu** agar tidak terjadi konflik saat pull:
   ```bash
   git status
   git add .
   git commit -m "pesan commit"
   # atau simpan sementara:
   git stash
   ```

3. **Ambil perubahan terbaru dari remote:**
   ```bash
   git pull origin main
   ```
   *(Jika tadi memakai `git stash`, kembalikan perubahan dengan `git stash pop`.)*

4. **Update dependency jika `composer.json` / `package.json` berubah:**
   ```bash
   composer install
   npm install
   ```

5. **Jalankan migration jika ada perubahan database:**
   ```bash
   php artisan migrate
   ```
   > Gunakan `php artisan migrate:fresh --seed` hanya jika ingin mereset seluruh data lokal (**semua data akan terhapus**).

6. **Bersihkan cache Laravel** (jika muncul error aneh setelah pull):
   ```bash
   php artisan optimize:clear
   ```

7. **Rebuild asset jika ada perubahan frontend:**
   ```bash
   npm run build
   ```
   *(Atau gunakan `npm run dev` untuk mode pengembangan).*

8. **Jalankan development server:**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses di: `http://127.0.0.1:8000` (atau port yang ditunjuk).

---

### Alur Kerja Kontribusi

1. Selalu `git pull origin main` sebelum mulai mengerjakan fitur baru.
2. Buat branch baru untuk setiap fitur:
   ```bash
   git checkout -b fitur/nama-fitur
   ```
3. Commit dengan pesan yang jelas, lalu push:
   ```bash
   git push origin fitur/nama-fitur
   ```
4. Buat **Pull Request** ke branch `main` di GitHub dan minta review dari anggota kelompok.

### Catatan
- Jangan commit file `.env`, folder `vendor/`, dan `node_modules/`.
- Jika file `.env.example` berubah, sesuaikan `.env` lokal kamu secara manual.
- Jika terjadi konflik merge, selesaikan konflik di file terkait, lalu `git add .` dan `git commit`.
