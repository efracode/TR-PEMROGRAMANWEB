<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SETAN STORE') }} - Portal Operasional Penjualan &amp; Stok</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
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
                </div>
            </div>
        </section>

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
