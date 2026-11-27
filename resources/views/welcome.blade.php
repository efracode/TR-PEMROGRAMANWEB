<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TR-PEMROGRAMANWEB') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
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
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-10 border-t border-[#E8E3D8] flex flex-col md:flex-row justify-between items-center gap-4 text-[#9A9487] text-sm">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'TR-PEMROGRAMANWEB') }}. Dibuat dengan Laravel v{{ app()->version() }}.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-[#5F594E] transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-[#5F594E] transition-colors">Terms of Service</a>
            </div>
        </footer>
    </div>

</body>
</html>
