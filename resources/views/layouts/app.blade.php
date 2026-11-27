<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SETAN STORE') }}</title>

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

        <div class="min-h-screen flex">
            <!-- Mobile Sidebar Backdrop -->
            <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-[#181816]/40 hidden lg:hidden no-print"></div>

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
