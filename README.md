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

### Cara Menjalankan Proyek di Lokal

1. **Clone repository:**
   ```bash
   git clone https://github.com/efracode/TR-PEMROGRAMANWEB.git
   cd TR-PEMROGRAMANWEB
   ```

2. **Install dependency backend dan frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi environment:**
   ```bash
   # Linux / macOS / Git Bash
   cp .env.example .env

   # Windows (CMD / PowerShell)
   copy .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Persiapkan Database:**
   - Pastikan service MySQL/MariaDB aktif.
   - Buat database baru bernama `tr_pemrogramanweb`.
   - Sesuaikan konfigurasi `DB_USERNAME` dan `DB_PASSWORD` di file `.env` jika diperlukan.
   - Jalankan migration:
     ```bash
     php artisan migrate --seed
     ```

6. **Build asset Bootstrap (Vite):**
   ```bash
   npm run build
   ```
   *(Atau gunakan `npm run dev` untuk mode pengembangan).*

7. **Jalankan development server:**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di: `http://127.0.0.1:8000` (atau port yang ditunjuk).
