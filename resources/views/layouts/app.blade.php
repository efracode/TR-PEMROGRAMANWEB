<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Toko') }}</title>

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

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}" href="{{ route('products.index') }}">
                                    <i class="bi bi-box-seam me-1"></i> Produk &amp; Stok
                                </a>
                            </li>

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
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            @yield('content')
        </main>
    </div>
</body>
</html>
