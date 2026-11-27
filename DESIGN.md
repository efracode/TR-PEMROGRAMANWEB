# DESIGN.md - Restrained Operational Light Design System

## 1. Filosofi Visual
Antarmuka dirancang dengan pendekatan **Restrained Operational Light** untuk operasional toko ritel harian: terang, tenang, padat informasi yang jelas, mudah dibaca berjam-jam di meja kasir maupun back-office, dan bebas dari dekorasi berlebih.

## 2. Palet Warna Resmi

### Permukaan & Batas
- Canvas halaman utama: `#F7F7F5` (Warm Stone)
- Surface kartu & panel utama: `#FFFFFF` (Crisp White)
- Surface sekunder (sidebar, header tabel, toolbar): `#F1F1ED` (Warm Muted)
- Border garis halus kartu & pemisah: `#E3E3DE` (Hairline Border)
- Border input formulir: `#D0D0C9` (Input Border)

### Tinta & Tipografi
- Tinta utama (judul, angka utama, isi sel): `#181816` (Primary Ink)
- Tinta sekunder (label pendukung, subjudul): `#5C5C56` (Secondary Ink)
- Tinta redup (metadata, placeholder, caption): `#6B6B64` (Muted Ink)

### Aksen Tunggal
- Aksen utama: `#1B4D3E` (Deep Pine Green) untuk tombol aksi utama, tautan aktif, dan penanda fokus
- Hover aksen: `#143A2F`
- Tint aktif lembut (item menu aktif, sorotan ringan): `#EAF2EF`
- Border aksen lembut: `#C5DCD3`

### Status Semantik (Hanya Jika Diperlukan Data)
- Aman / Stok Masuk (`in`): teks `#166534`, latar `#F0FDF4`, border `#BBF7D0`
- Peringatan / Stok Menipis: teks `#92400E`, latar `#FFFBEB`, border `#FDE68A`
- Bahaya / Stok Habis / Stok Keluar (`out`) / Error: teks `#991B1B`, latar `#FEF2F2`, border `#FECACA`

## 3. Larangan Keras (Anti-Slop Guardrails)
- Dilarang menggunakan warna neon atau spektrum `indigo`, `violet`, `purple`, `sky`, atau `cyan`.
- Dilarang menggunakan dark banner hero atau sidebar gelap yang kontras ekstrem dengan konten terang.
- Dilarang menggunakan gradien CSS, efek glow bayangan berwarna, atau glassmorphism (`backdrop-blur`).
- Dilarang menggunakan aksen garis kiri berwarna (`border-l-*`) pada kartu atau item menu aktif.
- Dilarang menggunakan kotak ikon warna-warni atau avatar inisial berwarna sebagai hiasan tabel/metrik.
- Dilarang menggunakan eyebrow/kicker pill di atas judul `H1`.
- Dilarang menggunakan tanda em-dash (karakter Unicode U+2014 atau entitas HTML mdash) di salinan teks UI maupun dokumen; gunakan tanda hubung biasa (`-`), titik dua (`:`), atau pemisah kata yang wajar.
- Dilarang menampilkan angka statistik palsu atau hardcode di halaman landing (`welcome.blade.php`).

## 4. Tipografi & Penyelarasan Angka
- Font antarmuka utama: `Public Sans` (dimuat melalui Bunny Fonts `public-sans:400,500,600,700`, fallback sistem sans-serif).
- Font monospace (`ui-monospace`): digunakan hanya untuk kode `SKU`, nomor struk `#TRX-{id}`, tanggal terstruktur, dan nilai kuantitas/rupiah yang membutuhkan penyelarasan kolom.
- Seluruh nominal uang, jumlah stok, dan total transaksi wajib memakai `tabular-nums` dan perataan kanan pada tabel.

## 5. Tata Letak, Komponen & Interaksi
- Kartu menggunakan elevasi datar: `bg-white border border-[#E3E3DE] rounded-lg` tanpa bayangan tebal.
- Halaman POS (`/transactions/create`) menggunakan split 2 kolom pada layar desktop (katalog produk yang dapat dicari & difilter di kiri, keranjang aktif + input pembayaran manual di kanan).
- Halaman cetak & struk (`/transactions/{id}` dan laporan PDF DomPDF) menjaga tata letak bersih berlatar putih dengan aturan garis `#1B4D3E` dan `#E3E3DE`, menyembunyikan elemen navigasi melalui `.no-print`.
- Target sentuh navigasi dan tombol aksi pada layar mobile minimal tinggi `44px`, dengan ring fokus `focus-visible:ring-2 focus-visible:ring-[#1B4D3E]` yang terlihat jelas.
- Seluruh form submit utama harus mencegah double-submit dan menampilkan pesan error validasi per field secara langsung.
