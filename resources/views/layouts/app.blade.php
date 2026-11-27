<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SETAN STORE') }}</title>

<<<<<<< HEAD
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=public-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#F7F7F5] text-[#181816] antialiased selection:bg-[#EAF2EF] selection:text-[#1B4D3E]">
    @auth
        @php
            $user = Auth::user();
            $isAdmin = $user->role === 'admin';
            $roleLabel = $isAdmin ? 'Admin' : 'Kasir';

            $breadcrumbTitle = config('app.name', 'SETAN STORE');
            if (request()->routeIs('dashboard')) {
                $breadcrumbTitle = 'Dashboard';
            } elseif (request()->routeIs('transactions.create')) {
                $breadcrumbTitle = 'Catat Transaksi';
            } elseif (request()->routeIs('transactions.show')) {
                $breadcrumbTitle = 'Detail Transaksi';
            } elseif (request()->routeIs('transactions.*')) {
                $breadcrumbTitle = 'Riwayat Transaksi';
            } elseif (request()->routeIs('products.create')) {
                $breadcrumbTitle = 'Tambah Produk';
            } elseif (request()->routeIs('products.edit')) {
                $breadcrumbTitle = 'Edit Produk';
            } elseif (request()->routeIs('products.show')) {
                $breadcrumbTitle = 'Detail Produk';
            } elseif (request()->routeIs('products.stock')) {
                $breadcrumbTitle = 'Input Restok Barang';
            } elseif (request()->routeIs('products.stock.history')) {
                $breadcrumbTitle = 'Riwayat Mutasi Stok';
            } elseif (request()->routeIs('products.*')) {
                $breadcrumbTitle = 'Produk & Stok';
            } elseif (request()->routeIs('categories.create')) {
                $breadcrumbTitle = 'Tambah Kategori';
            } elseif (request()->routeIs('categories.edit')) {
                $breadcrumbTitle = 'Edit Kategori';
            } elseif (request()->routeIs('categories.*')) {
                $breadcrumbTitle = 'Kategori';
            } elseif (request()->routeIs('reports.sales*')) {
                $breadcrumbTitle = 'Laporan Penjualan';
            } elseif (request()->routeIs('reports.stock*')) {
                $breadcrumbTitle = 'Laporan Stok';
            }
        @endphp
=======
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --amber: #b08d4c;        /* aksen utama (kuningan), nama variabel dipertahankan */
            --amber-deep: #96763a;
            --amber-tint: #f3ead3;
            --ink: #26221d;
            --ink-soft: #766f63;
            --paper: #faf9f6;
            --line: #e8e3d8;
        }
        body {
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            color: var(--ink);
            background-color: var(--paper);
            /* garis baris tipis ala buku besar */
            background-image: repeating-linear-gradient(to bottom, transparent 0, transparent 39px, rgba(120, 100, 60, .06) 39px, rgba(120, 100, 60, .06) 40px);
            -webkit-font-smoothing: antialiased;
        }
        ::selection { background: #eadfc4; }
        a:focus-visible, button:focus-visible, .form-control:focus-visible {
            outline: 2px solid var(--amber);
            outline-offset: 2px;
        }

        /* Navbar */
        .navbar {
            background: rgba(250, 249, 246, .85) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            box-shadow: none !important;
        }
        .brand-badge {
            width: 38px; height: 38px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 12px;
            background: var(--ink);
            color: #d8bc82; font-weight: 800;
        }
        .navbar-brand { letter-spacing: -.02em; font-weight: 800; color: var(--ink) !important; }
        .navbar-toggler:focus { box-shadow: 0 0 0 2px rgba(176, 141, 76, .35); }
        .nav-link {
            color: var(--ink-soft) !important;
            font-weight: 500;
            border-radius: 10px;
            padding: .5rem .9rem !important;
            transition: color .18s, background-color .18s;
        }
        .nav-link:hover { color: var(--ink) !important; background: #fff; }
        .nav-link.active { color: #7f6430 !important; background: var(--amber-tint); }

        /* Tombol */
        .btn-amber {
            background: var(--amber);
            border: none; color: #fff; font-weight: 600;
            border-radius: 12px; padding: .5rem 1.15rem;
            transition: background-color .18s, transform .18s;
        }
        .btn-amber:hover, .btn-amber:focus { background: var(--amber-deep); color: #fff; }
        .btn-amber:active { transform: scale(.97); }
        .btn-ghost {
            background: #fff; border: 1px solid #e3ddcf; color: #5f594e;
            font-weight: 600; border-radius: 12px; padding: .5rem 1.15rem;
            transition: border-color .18s, background-color .18s;
        }
        .btn-ghost:hover { background: #fdfbf6; border-color: #c9ac6f; color: var(--ink); }

        /* Badge role */
        .role-badge {
            display: inline-block;
            padding: .15rem .6rem;
            margin-left: .25rem;
            border-radius: 999px;
            background: var(--amber-tint);
            color: #7f6430;
            font-size: .7rem;
            font-weight: 700;
            text-transform: capitalize;
            vertical-align: middle;
        }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: .4rem;
            box-shadow: 0 12px 30px rgba(60, 45, 20, .1);
        }
        .dropdown-item { color: #5f594e; font-weight: 500; }
        .dropdown-item:hover, .dropdown-item:focus { background: var(--amber-tint); color: var(--ink); }

        /* Alert */
        .alert { border: 1px solid transparent; border-radius: 14px; font-weight: 500; }
        .alert-success { background: #eef5f0; border-color: #cfe0d5; color: #3f6b52; }
        .alert-danger  { background: #faf0ef; border-color: #ebcfce; color: #8f4a48; }

        /* Komponen Bootstrap yang dipakai halaman lain, diselaraskan */
        .card { border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 1px 2px rgba(38, 34, 29, .04), 0 18px 40px -24px rgba(90, 70, 30, .25); }
        .form-control, .form-select { border-color: #e3ddcf; border-radius: 12px; }
        .form-control:focus, .form-select:focus { border-color: #c9ac6f; box-shadow: 0 0 0 .2rem rgba(176, 141, 76, .18); }
        .table > :not(caption) > * > * { border-color: var(--line); }
        .table thead th { color: var(--ink-soft); font-weight: 600; font-size: .85rem; }

        /* Warna bawaan Bootstrap (biru) dipetakan ke palet kuningan.
           Ditulis dengan properti langsung (bukan variabel --bs-*) agar jalan di semua versi Bootstrap 5. */
        .btn.btn-primary, .btn.btn-primary:focus {
            background-color: #b08d4c; border-color: #b08d4c; color: #fff;
            border-radius: 12px; font-weight: 600;
        }
        .btn.btn-primary:hover { background-color: #96763a; border-color: #96763a; color: #fff; }
        .btn.btn-primary:active { background-color: #8a6c34; border-color: #8a6c34; color: #fff; }
        .btn.btn-primary:focus-visible { box-shadow: 0 0 0 .2rem rgba(176, 141, 76, .35); }
        main a:not(.btn):not(.dropdown-item):not(.page-link):not(.nav-link):not(.list-group-item):not(.alert-link) { color: #96763a; }
        main a:not(.btn):not(.dropdown-item):not(.page-link):not(.nav-link):not(.list-group-item):not(.alert-link):hover { color: #7f6430; }
        .card { --bs-card-bg: #fff; background-color: #fff; }
        .form-check-input:checked { background-color: #b08d4c; border-color: #b08d4c; }
        .form-check-input:focus { border-color: #c9ac6f; box-shadow: 0 0 0 .2rem rgba(176, 141, 76, .18); }

        /* ===== Tema warna semantik: seluruh warna Bootstrap dipetakan ke palet kuningan ===== */
        :root {
            --bs-primary-rgb: 150, 118, 58;
            --bs-success-rgb: 94, 138, 114;
            --bs-danger-rgb: 176, 97, 95;
            --bs-info-rgb: 95, 124, 148;
            --bs-warning-rgb: 191, 144, 62;
            --bs-secondary-rgb: 118, 111, 99;
            --bs-dark-rgb: 38, 34, 29;
            --bs-light-rgb: 243, 239, 228;
        }
        code { color: #96763a; }

        /* Tombol solid */
        .btn.btn-success, .btn.btn-danger, .btn.btn-info, .btn.btn-dark, .btn.btn-secondary {
            background-color: var(--b); border-color: var(--b); color: #fff;
            border-radius: 12px; font-weight: 600;
        }
        .btn.btn-success:hover, .btn.btn-danger:hover, .btn.btn-info:hover, .btn.btn-dark:hover, .btn.btn-secondary:hover {
            background-color: var(--bh); border-color: var(--bh); color: #fff;
        }
        .btn.btn-success   { --b: #5e8a72; --bh: #4f7a63; }
        .btn.btn-danger    { --b: #b0615f; --bh: #9a5250; }
        .btn.btn-info      { --b: #5f7c94; --bh: #51697f; }
        .btn.btn-dark      { --b: #26221d; --bh: #3c362e; }
        .btn.btn-secondary { --b: #766f63; --bh: #655f54; }
        .btn.btn-light { background-color: #f3efe4; border-color: #f3efe4; color: #5f594e; border-radius: 12px; font-weight: 600; }
        .btn.btn-light:hover { background-color: #ebe5d6; border-color: #ebe5d6; color: #26221d; }
        .btn-link { color: #96763a; }
        .btn-link:hover { color: #7f6430; }

        /* Tombol outline */
        .btn.btn-outline-success, .btn.btn-outline-danger, .btn.btn-outline-info, .btn.btn-outline-primary {
            color: var(--b); border-color: var(--b); background-color: transparent; font-weight: 600;
        }
        .btn.btn-outline-success:hover, .btn.btn-outline-danger:hover, .btn.btn-outline-info:hover, .btn.btn-outline-primary:hover {
            background-color: var(--b); border-color: var(--b); color: #fff;
        }
        .btn.btn-outline-success { --b: #5e8a72; }
        .btn.btn-outline-danger  { --b: #b0615f; }
        .btn.btn-outline-info    { --b: #5f7c94; }
        .btn.btn-outline-primary { --b: #96763a; }
        .btn.btn-outline-secondary { color: #5f594e; border-color: #d9d2c1; background-color: #fff; border-radius: 12px; font-weight: 600; }
        .btn.btn-outline-secondary:hover { background-color: #faf7f0; border-color: #c9ac6f; color: #26221d; }

        /* Tabel */
        .table-light { --bs-table-bg: #f6f2e8; --bs-table-border-color: #e8e3d8; color: #5f594e; }
        .table-dark { --bs-table-bg: #2f2b26; --bs-table-border-color: #443e36; }
        .table-danger { --bs-table-bg: #faf0ef; --bs-table-border-color: #ebcfce; --bs-table-hover-bg: #f6e8e7; --bs-table-striped-bg: #f6e8e7; color: #26221d; }
        .table-hover > tbody > tr:hover > * { --bs-table-hover-bg: #fbf8f0; }

        /* Alert tambahan */
        .alert-info    { background: #eef3f7; border-color: #d3dfe8; color: #4a6379; }
        .alert-warning { background: #fbf5e6; border-color: #ecdcb4; color: #7f6430; }
        .alert-light   { background: #fbfaf6; border-color: var(--line); color: #5f594e; }

        /* Paginasi */
        .page-link { color: #96763a; border-color: var(--line); }
        .page-link:hover { background: var(--amber-tint); color: #7f6430; border-color: var(--line); }
        .page-link:focus { box-shadow: 0 0 0 .2rem rgba(176, 141, 76, .18); }
        .page-item.active .page-link { background-color: #b08d4c; border-color: #b08d4c; color: #fff; }

        /* Cetak: hilangkan garis buku besar */
        @media print { body { background: none !important; } .navbar { display: none !important; } }

        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <span class="brand-badge">{{ substr(config('app.name', 'Sistem Toko'), 0, 1) }}</span>
                    {{ config('app.name', 'Sistem Toko') }}
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto gap-1">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                </a>
                            </li>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681

        <div class="min-h-screen flex">
            <!-- Mobile Sidebar Backdrop -->
            <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-[#181816]/40 hidden lg:hidden no-print"></div>

<<<<<<< HEAD
            <!-- Warm Stone Operational Sidebar -->
            <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full lg:translate-x-0 lg:static lg:inset-0 flex flex-col bg-[#F1F1ED] text-[#181816] border-r border-[#E3E3DE] transition-transform duration-150 ease-out no-print">
                <!-- Brand Header -->
                <div class="h-16 px-4 flex items-center justify-between border-b border-[#E3E3DE]">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0 rounded-md px-1 py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#1B4D3E] text-white">
                            <i class="bi bi-shop text-sm"></i>
                        </span>
                        <div class="min-w-0 leading-tight">
                            <span class="block truncate text-sm font-bold tracking-tight text-[#181816]">{{ config('app.name', 'SETAN STORE') }}</span>
                            <span class="block truncate text-[11px] font-medium text-[#5C5C56]">Sokha Efra Teo Arun Nathan</span>
                        </div>
                    </a>

                    <button type="button"
                            id="sidebar-close-btn"
                            aria-label="Tutup menu navigasi"
                            class="lg:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-md text-[#5C5C56] hover:bg-[#E3E3DE]/60 hover:text-[#181816] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
=======
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('reports.*') ? 'active fw-bold' : '' }}" href="#" id="reportDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-file-earmark-text me-1"></i> Laporan
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="reportDropdown">
                                    <li><a class="dropdown-item rounded-3" href="{{ route('reports.sales') }}"><i class="bi bi-receipt me-1"></i> Laporan Penjualan</a></li>
                                    <li><a class="dropdown-item rounded-3" href="{{ route('reports.stock') }}"><i class="bi bi-boxes me-1"></i> Laporan Stok</a></li>
                                </ul>
                            </li>
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto align-items-md-center gap-2">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-amber" href="{{ route('register') }}">Daftar Sekarang</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                                    <span class="role-badge">{{ Auth::user()->role ?? 'user' }}</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item rounded-3" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-1 text-danger"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                </div>

                <!-- Role-Aware Navigation -->
                <nav aria-label="Menu Utama" class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                    <!-- Group 1: Kasir & Penjualan (Visible to both Admin & Kasir) -->
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#6B6B64]">
                            Kasir &amp; Penjualan
                        </div>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('dashboard') }}"
                                   class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('dashboard') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                    <i class="bi bi-grid-1x2 text-sm w-4 text-center"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            @if (Route::has('transactions.create'))
                                <li>
                                    <a href="{{ route('transactions.create') }}"
                                       class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('transactions.create') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                        <i class="bi bi-cart-plus text-sm w-4 text-center"></i>
                                        <span>Catat Transaksi</span>
                                    </a>
                                </li>
                            @endif
                            @if (Route::has('transactions.index'))
                                <li>
                                    <a href="{{ route('transactions.index') }}"
                                       class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                        <i class="bi bi-receipt text-sm w-4 text-center"></i>
                                        <span>Riwayat Transaksi</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <!-- Group 2: Manajemen Toko (Admin Only) -->
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#6B6B64]">
                                Manajemen Toko
                            </div>
                            <ul class="space-y-1">
                                <li>
                                    <a href="{{ route('products.index') }}"
                                       class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('products.*') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                        <i class="bi bi-box-seam text-sm w-4 text-center"></i>
                                        <span>Produk &amp; Stok</span>
                                    </a>
                                </li>
                                @if (Route::has('categories.index'))
                                    <li>
                                        <a href="{{ route('categories.index') }}"
                                           class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('categories.*') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                            <i class="bi bi-tags text-sm w-4 text-center"></i>
                                            <span>Kategori</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <!-- Group 3: Laporan (Admin Only) -->
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#6B6B64]">
                                Laporan
                            </div>
                            <ul class="space-y-1">
                                <li>
                                    <a href="{{ route('reports.sales') }}"
                                       class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('reports.sales*') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                        <i class="bi bi-file-earmark-bar-graph text-sm w-4 text-center"></i>
                                        <span>Laporan Penjualan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('reports.stock') }}"
                                       class="min-h-[44px] lg:min-h-[38px] flex items-center gap-2.5 rounded-md px-3 py-2 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] {{ request()->routeIs('reports.stock*') ? 'bg-[#EAF2EF] text-[#1B4D3E] font-semibold border border-[#C5DCD3]' : 'text-[#5C5C56] font-medium border border-transparent hover:bg-[#E3E3DE]/60 hover:text-[#181816]' }}">
                                        <i class="bi bi-clipboard2-data text-sm w-4 text-center"></i>
                                        <span>Laporan Stok</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </nav>

                <!-- User Profile Footer -->
                <div class="p-3.5 border-t border-[#E3E3DE] bg-[#F1F1ED]">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#D0D0C9] bg-[#FFFFFF] text-[#181816] text-xs font-semibold">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-[#181816]">{{ $user->name }}</p>
                                <span class="inline-flex items-center rounded border border-[#D0D0C9] bg-[#FFFFFF] px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                        </div>

                        <button type="button"
                                onclick="document.getElementById('logout-form').submit();"
                                title="Keluar dari akun"
                                aria-label="Keluar dari akun"
                                class="min-h-[44px] min-w-[44px] lg:min-h-[36px] lg:min-w-[36px] inline-flex items-center justify-center rounded-md border border-transparent text-[#5C5C56] hover:border-[#FECACA] hover:bg-[#FEF2F2] hover:text-[#991B1B] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                            <i class="bi bi-box-arrow-right text-sm"></i>
                        </button>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Workspace Column -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Operational Topbar -->
                <header class="h-16 border-b border-[#E3E3DE] bg-[#FFFFFF] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 no-print">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                                id="sidebar-open-btn"
                                aria-expanded="false"
                                aria-controls="app-sidebar"
                                aria-label="Buka menu navigasi"
                                class="lg:hidden min-h-[44px] min-w-[44px] -ml-2 inline-flex items-center justify-center rounded-md text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                            <i class="bi bi-list text-lg"></i>
                        </button>

                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs min-w-0">
                            <span class="hidden sm:inline text-[#6B6B64]">Workspace</span>
                            <i class="hidden sm:inline bi bi-chevron-right text-[10px] text-[#6B6B64]"></i>
                            <span class="truncate font-semibold text-[#181816]">{{ $breadcrumbTitle }}</span>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        @if (auth()->user()->role === 'admin')
                            <form action="{{ route('products.index') }}" method="GET" class="hidden md:block relative w-60 lg:w-64">
                                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-[#6B6B64] text-xs"></i>
                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       placeholder="Cari SKU atau produk..."
                                       aria-label="Cari cepat SKU atau produk"
                                       class="w-full rounded-md border border-[#D0D0C9] bg-[#F7F7F5] pl-8 pr-3 py-1.5 text-xs text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:bg-[#FFFFFF] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/15 transition-colors">
                            </form>
                        @endif

                        <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-[11px] font-semibold {{ $isAdmin ? 'border-[#C5DCD3] bg-[#EAF2EF] text-[#1B4D3E]' : 'border-[#E3E3DE] bg-[#F1F1ED] text-[#5C5C56]' }}">
                            {{ $roleLabel }}
                        </span>

                        <div class="hidden sm:flex items-center gap-1.5 rounded-md border border-[#E3E3DE] bg-[#F7F7F5] px-2.5 py-1 text-xs font-medium text-[#5C5C56] font-mono tabular-nums">
                            <i class="bi bi-calendar3 text-[#5C5C56]"></i>
                            <span>{{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                </header>

                <!-- Main Content Slot -->
                <main class="flex-1">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                        @if (session('success'))
                            <div role="alert" class="mb-6 flex items-center justify-between gap-3 rounded-lg border border-[#BBF7D0] bg-[#F0FDF4] px-4 py-3 text-xs font-medium text-[#166534]">
                                <div class="flex items-center gap-2.5">
                                    <i class="bi bi-check-circle text-sm shrink-0"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                                <button type="button"
                                        data-dismiss-alert
                                        aria-label="Tutup pesan"
                                        class="min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-md text-[#166534] hover:bg-[#BBF7D0]/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div role="alert" class="mb-6 flex items-center justify-between gap-3 rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs font-medium text-[#991B1B]">
                                <div class="flex items-center gap-2.5">
                                    <i class="bi bi-exclamation-circle text-sm shrink-0"></i>
                                    <span>{{ session('error') }}</span>
                                </div>
                                <button type="button"
                                        data-dismiss-alert
                                        aria-label="Tutup pesan"
                                        class="min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-md text-[#991B1B] hover:bg-[#FECACA]/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    @else
        <!-- Clean Warm Stone Guest Shell (Login / Register / Password Recovery) -->
        <div class="min-h-screen flex flex-col bg-[#F7F7F5]">
            <header class="h-16 border-b border-[#E3E3DE] bg-[#FFFFFF]">
                <div class="max-w-5xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-md py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#1B4D3E] text-white">
                            <i class="bi bi-shop text-xs"></i>
                        </span>
                        <span class="text-sm font-bold tracking-tight text-[#181816]">{{ config('app.name', 'SETAN STORE') }}</span>
                    </a>

                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-2 text-xs font-semibold text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                        <i class="bi bi-arrow-left"></i>
                        <span>Halaman Utama</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 flex items-center justify-center px-4 py-10 sm:px-6">
                @yield('content')
            </main>

            <footer class="border-t border-[#E3E3DE] bg-[#FFFFFF] py-4">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6B6B64]">
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'SETAN STORE') }}</span>
                    <span>SETAN STORE - Sokha Efra Teo Arun Nathan</span>
                </div>
            </footer>
        </div>
    @endauth
</body>
</html>
