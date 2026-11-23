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
            --amber: #f59e0b;
            --ink: #111827;
        }
        body {
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            background: linear-gradient(180deg, #fffdf7 0%, #ffffff 40%);
            color: var(--ink);
        }
        .navbar {
            background: rgba(255, 255, 255, .85) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f1f5f9;
        }
        .brand-badge {
            width: 38px; height: 38px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #fff; font-weight: 800;
            box-shadow: 0 6px 16px rgba(245, 158, 11, .35);
        }
        .navbar-brand { letter-spacing: -.02em; font-weight: 800; color: var(--ink) !important; }
        .nav-link {
            color: #4b5563 !important;
            font-weight: 500;
            border-radius: 10px;
            padding: .5rem .9rem !important;
            transition: .18s;
        }
        .nav-link:hover { color: var(--ink) !important; background: #fff7ed; }
        .nav-link.active { color: #b45309 !important; background: #fff7ed; }
        .btn-amber {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            border: none; color: #fff; font-weight: 600;
            border-radius: 12px; padding: .5rem 1.15rem;
            box-shadow: 0 8px 20px rgba(245, 158, 11, .3);
            transition: .18s;
        }
        .btn-amber:hover { transform: translateY(-1px); color: #fff; box-shadow: 0 10px 24px rgba(245,158,11,.4); }
        .btn-ghost {
            background: #fff; border: 1px solid #e5e7eb; color: #374151;
            font-weight: 600; border-radius: 12px; padding: .5rem 1.15rem;
        }
        .btn-ghost:hover { background: #f9fafb; color: var(--ink); }
        .dropdown-menu { border: 1px solid #f1f5f9; border-radius: 14px; box-shadow: 0 12px 30px rgba(17,24,39,.08); }
        .alert { border: none; border-radius: 14px; }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm sticky-top">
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
                                    <span class="badge bg-warning text-dark rounded-pill ms-1">{{ Auth::user()->role ?? 'user' }}</span>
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
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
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