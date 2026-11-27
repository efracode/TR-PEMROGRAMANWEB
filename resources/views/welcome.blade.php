<!DOCTYPE html>
<<<<<<< HEAD
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SETAN STORE') }} - Portal Operasional Penjualan &amp; Stok</title>
=======
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TR-PEMROGRAMANWEB') }}</title>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681

    <link rel="preconnect" href="https://fonts.bunny.net">
<<<<<<< HEAD
    <link href="https://fonts.bunny.net/css?family=public-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F7F7F5] text-[#181816] antialiased selection:bg-[#EAF2EF] selection:text-[#1B4D3E]">

    <!-- Top Navigation -->
    <header class="border-b border-[#E3E3DE] bg-[#FFFFFF]">
        <div class="max-w-5xl mx-auto h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-md py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#1B4D3E] text-white">
                    <i class="bi bi-shop text-sm"></i>
                </span>
                <span class="text-sm font-bold tracking-tight text-[#181816]">{{ config('app.name', 'SETAN STORE') }}</span>
            </a>

            @if (Route::has('login'))
                <div class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="min-h-[40px] inline-flex items-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                            <span>Buka Dashboard</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="min-h-[40px] inline-flex items-center rounded-md border border-[#D0D0C9] bg-[#FFFFFF] px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="min-h-[40px] inline-flex items-center rounded-md bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <main class="flex-1">
        <!-- Store Operations Overview -->
        <section class="py-12 sm:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                    <div class="lg:col-span-7">
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-[#181816] leading-tight">
                            Portal Operasional Penjualan dan Stok SETAN STORE
                        </h1>
                        <p class="mt-4 text-sm sm:text-base text-[#5C5C56] leading-relaxed">
                            Aplikasi operasional internal SETAN STORE (Sokha Efra Teo Arun Nathan) untuk satu toko yang memisahkan pekerjaan kasir di meja penjualan dengan pengelolaan produk, restok barang, serta pelaporan di back-office.
                        </p>

                        @if (Route::has('login'))
                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="min-h-[44px] inline-flex items-center gap-2 rounded-md bg-[#1B4D3E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                        <span>Buka Dashboard</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center gap-2 rounded-md bg-[#1B4D3E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                        <span>Masuk ke Sistem</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center rounded-md border border-[#D0D0C9] bg-[#FFFFFF] px-5 py-2.5 text-sm font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                            Daftar Akun
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-5 rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-5 sm:p-6">
                        <h2 class="text-sm font-bold text-[#181816]">Cakupan Operasional Sistem</h2>
                        <dl class="mt-4 divide-y divide-[#E3E3DE] text-xs">
                            <div class="pb-3.5">
                                <dt class="font-semibold text-[#181816]">Transaksi Kasir Multi-Produk</dt>
                                <dd class="mt-1 text-[#5C5C56] leading-relaxed">
                                    Pencatatan penjualan dengan pilihan produk yang tersedia, input nominal bayar, hitung kembalian otomatis, dan bukti struk.
                                </dd>
                            </div>
                            <div class="py-3.5">
                                <dt class="font-semibold text-[#181816]">Kontrol Katalog &amp; Mutasi Stok</dt>
                                <dd class="mt-1 text-[#5C5C56] leading-relaxed">
                                    Pengelompokan kategori, batas stok minimum per SKU, input barang masuk, serta riwayat keluar-masuk stok yang tercatat per petugas.
                                </dd>
                            </div>
                            <div class="pt-3.5">
                                <dt class="font-semibold text-[#181816]">Laporan Penjualan &amp; Stok PDF</dt>
                                <dd class="mt-1 text-[#5C5C56] leading-relaxed">
                                    Penyaringan rekap penjualan berdasarkan rentang tanggal serta posisi stok gudang yang siap dicetak atau diunduh sebagai PDF.
                                </dd>
                            </div>
                        </dl>
                    </div>
=======
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Tailwind (halaman ini berdiri sendiri, tidak memakai layouts.app/Bootstrap) -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

    <style>
        :root {
            --ink: #26221D;
            --ink-soft: #766F63;
            --paper: #FAF9F6;
            --brass: #B08D4C;
            --brass-deep: #96763A;
            --brass-tint: #F3EAD3;
            --line: #E8E3D8;
            --in: #5E8A72;
            --out: #B0615F;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background-color: var(--paper);
            /* garis buku besar: baris tipis + garis margin kuningan */
            background-image:
                linear-gradient(to right, transparent 0, transparent calc(50% - 600px), rgba(176,141,76,.22) calc(50% - 600px), rgba(176,141,76,.22) calc(50% - 599px), transparent calc(50% - 599px)),
                repeating-linear-gradient(to bottom, transparent 0, transparent 39px, rgba(120,100,60,.07) 39px, rgba(120,100,60,.07) 40px);
            -webkit-font-smoothing: antialiased;
        }
        ::selection { background: #EADFC4; }
        a:focus-visible { outline: 2px solid var(--brass); outline-offset: 3px; border-radius: 12px; }

        .ledger {
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 1px 2px rgba(38,34,29,.05), 0 28px 60px -28px rgba(90,70,30,.28);
        }
        .row { border-top: 1px solid var(--line); }
        .tabnum { font-variant-numeric: tabular-nums; }

        /* satu momen masuk: baris log muncul berurutan */
        @keyframes rowIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
        .row-anim { opacity: 0; animation: rowIn .5s ease forwards; }
        .row-anim:nth-child(1) { animation-delay: .25s; }
        .row-anim:nth-child(2) { animation-delay: .4s; }
        .row-anim:nth-child(3) { animation-delay: .55s; }
        .row-anim:nth-child(4) { animation-delay: .7s; }

        @media (prefers-reduced-motion: reduce) {
            .row-anim { animation: none; opacity: 1; }
            * { transition: none !important; }
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden">

    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <header class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#26221D] flex items-center justify-center">
                    <span class="text-[#D8BC82] font-extrabold text-xl">T</span>
                </div>
                <span class="font-bold text-xl tracking-tight">TR-WEB</span>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-[#B08D4C] text-white text-sm font-semibold rounded-xl hover:bg-[#96763A] transition-colors active:scale-95">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-[#766F63] text-sm font-semibold hover:text-[#26221D] transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-[#B08D4C] text-white text-sm font-semibold rounded-xl hover:bg-[#96763A] transition-colors active:scale-95">
                            Daftar Sekarang
                        </a>
                    @endif
                @endauth
            </nav>
        </header>

        <!-- Hero -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-6 py-10 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">

                <!-- Teks -->
                <div class="lg:col-span-6 text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#F3EAD3] border border-[#E6D8B6] rounded-full mb-7">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#C9AC6F] opacity-70"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#B08D4C]"></span>
                        </span>
                        <span class="text-xs font-semibold text-[#7F6430]">Tugas Rancang</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl xl:text-7xl font-extrabold tracking-[-0.035em] leading-[1.05] mb-6">
                        Kelola project web lebih konsisten.
                    </h1>

                    <p class="text-lg text-[#766F63] max-w-xl mb-10 leading-relaxed">
                        Sistem manajemen inventory dan transaksi sederhana yang dirancang untuk efisiensi. Pantau stok, kategori, dan laporan dalam satu tampilan modern.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="px-8 py-4 bg-[#26221D] text-white font-bold rounded-2xl text-center hover:bg-[#3C362E] transition-colors active:scale-95">
                            Mulai Sekarang
                        </a>
                        <a href="https://laravel.com/docs" target="_blank" class="px-8 py-4 bg-white text-[#5F594E] font-bold rounded-2xl text-center border border-[#E3DDCF] hover:border-[#C9AC6F] hover:bg-[#FDFBF6] transition-colors active:scale-95">
                            Pelajari Dokumentasi
                        </a>
                    </div>
                </div>

                <!-- Pratinjau log stok -->
                <div class="lg:col-span-6">
                    <div class="ledger rounded-3xl overflow-hidden" aria-label="Contoh tampilan log stok">
                        <div class="flex items-center justify-between px-6 py-5">
                            <div>
                                <p class="font-bold">Log stok hari ini</p>
                                <p class="text-sm text-[#766F63]">Contoh tampilan data</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F3EAD3] text-[#7F6430]">Admin</span>
                        </div>

                        <div>
                            <div class="row row-anim flex items-center gap-4 px-6 py-4">
                                <span class="w-1.5 h-9 rounded-full bg-[#5E8A72]"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate">Kertas A4 80 gsm</p>
                                    <p class="text-xs text-[#766F63]">Alat Tulis · Barang masuk</p>
                                </div>
                                <p class="tabnum font-bold text-sm text-[#5E8A72]">+50</p>
                            </div>
                            <div class="row row-anim flex items-center gap-4 px-6 py-4">
                                <span class="w-1.5 h-9 rounded-full bg-[#B0615F]"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate">Spidol hitam</p>
                                    <p class="text-xs text-[#766F63]">Alat Tulis · Barang keluar</p>
                                </div>
                                <p class="tabnum font-bold text-sm text-[#B0615F]">−12</p>
                            </div>
                            <div class="row row-anim flex items-center gap-4 px-6 py-4">
                                <span class="w-1.5 h-9 rounded-full bg-[#5E8A72]"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate">Map plastik</p>
                                    <p class="text-xs text-[#766F63]">Arsip · Barang masuk</p>
                                </div>
                                <p class="tabnum font-bold text-sm text-[#5E8A72]">+30</p>
                            </div>
                            <div class="row row-anim flex items-center gap-4 px-6 py-4">
                                <span class="w-1.5 h-9 rounded-full bg-[#B0615F]"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate">Stapler</p>
                                    <p class="text-xs text-[#766F63]">Perlengkapan · Barang keluar</p>
                                </div>
                                <p class="tabnum font-bold text-sm text-[#B0615F]">−3</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fitur -->
            <div class="mt-20 grid grid-cols-1 md:grid-cols-3 bg-white/70 border border-[#E8E3D8] rounded-3xl overflow-hidden text-left">
                <div class="p-8 md:border-r border-b md:border-b-0 border-[#E8E3D8]">
                    <svg class="w-6 h-6 text-[#B08D4C] mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                    <h3 class="font-bold mb-2">Manajemen Stok</h3>
                    <p class="text-sm text-[#766F63] leading-relaxed">Pantau keluar masuk barang secara real-time dengan sistem log otomatis.</p>
                </div>
                <div class="p-8 md:border-r border-b md:border-b-0 border-[#E8E3D8]">
                    <svg class="w-6 h-6 text-[#B08D4C] mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                    <h3 class="font-bold mb-2">Sistem Kategori</h3>
                    <p class="text-sm text-[#766F63] leading-relaxed">Organisir produk berdasarkan kategori untuk mempermudah pencarian.</p>
                </div>
                <div class="p-8">
                    <svg class="w-6 h-6 text-[#B08D4C] mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    <h3 class="font-bold mb-2">Role Based Access</h3>
                    <p class="text-sm text-[#766F63] leading-relaxed">Keamanan akses data berdasarkan role user yang telah ditentukan.</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                </div>
            </div>
        </section>

<<<<<<< HEAD
        <!-- Two Real Workspaces Section -->
        <section class="border-t border-[#E3E3DE] bg-[#F1F1ED] py-12 sm:py-14">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="max-w-2xl">
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#181816]">
                        Dua Ruang Kerja Sesuai Peran
                    </h2>
                    <p class="mt-1.5 text-sm text-[#5C5C56]">
                        Hak akses dipisahkan agar kegiatan penjualan harian dan pengelolaan data inventaris berjalan tertib.
                    </p>
                </div>

                <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-base font-bold text-[#181816]">Admin Back-Office</h3>
                            <span class="inline-flex items-center rounded border border-[#C5DCD3] bg-[#EAF2EF] px-2 py-0.5 text-[11px] font-semibold text-[#1B4D3E]">
                                Admin
                            </span>
                        </div>
                        <p class="mt-2.5 text-xs sm:text-sm text-[#5C5C56] leading-relaxed">
                            Mengelola seluruh data master toko, pergerakan stok barang, pemantauan transaksi toko, serta pelaporan berkala.
                        </p>
                        <ul class="mt-4 space-y-2 border-t border-[#E3E3DE] pt-4 text-xs text-[#181816]">
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Kelola kategori dan katalog produk beserta harga jual</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Catat restok barang masuk dan telusuri histori mutasi</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Akses laporan penjualan, posisi stok, dan ekspor PDF</span>
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-base font-bold text-[#181816]">Kasir Penjualan</h3>
                            <span class="inline-flex items-center rounded border border-[#E3E3DE] bg-[#F1F1ED] px-2 py-0.5 text-[11px] font-semibold text-[#5C5C56]">
                                Kasir
                            </span>
                        </div>
                        <p class="mt-2.5 text-xs sm:text-sm text-[#5C5C56] leading-relaxed">
                            Berfokus pada layanan transaksi pelanggan yang cepat, akurat, dan terhubung langsung dengan stok barang tersedia.
                        </p>
                        <ul class="mt-4 space-y-2 border-t border-[#E3E3DE] pt-4 text-xs text-[#181816]">
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Catat transaksi penjualan multi-item dalam satu struk</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Hitung total belanja dan kembalian pembayaran tunai</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="bi bi-check2 text-[#1B4D3E]"></i>
                                <span>Lihat ringkasan shift dan riwayat transaksi pribadi</span>
                            </li>
                        </ul>
                    </div>
                </div>
=======
        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-10 border-t border-[#E8E3D8] flex flex-col md:flex-row justify-between items-center gap-4 text-[#9A9487] text-sm">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'TR-PEMROGRAMANWEB') }}. Dibuat dengan Laravel v{{ app()->version() }}.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-[#5F594E] transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-[#5F594E] transition-colors">Terms of Service</a>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#E3E3DE] bg-[#FFFFFF] py-5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#6B6B64]">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-[#181816]">{{ config('app.name', 'SETAN STORE') }}</span>
                <span>&bull;</span>
                <span>Sokha Efra Teo Arun Nathan - Sistem Operasional Penjualan &amp; Stok Toko</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="font-medium text-[#5C5C56] hover:text-[#1B4D3E]">Dashboard</a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="font-medium text-[#5C5C56] hover:text-[#1B4D3E]">Masuk</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="font-medium text-[#5C5C56] hover:text-[#1B4D3E]">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </footer>

</body>
</html>
