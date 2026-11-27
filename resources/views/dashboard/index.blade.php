@extends('layouts.app')

@section('content')
<<<<<<< HEAD
@php
    $isAdmin = $isAdmin ?? (auth()->user()?->role === 'admin');
@endphp

<div class="space-y-6">
    @if ($isAdmin)
        <!-- Admin Dashboard Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">
                    Ringkasan Operasional Toko
                </h1>
                <p class="mt-1 text-sm text-[#5C5C56]">
                    Selamat bertugas, {{ Auth::user()->name }}. Pantau transaksi hari ini, master katalog, dan antrean stok menipis.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('transactions.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-4 py-2.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                    <i class="bi bi-cart-plus text-[#1B4D3E]"></i>
                    <span>Catat Transaksi</span>
                </a>
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </div>

        <!-- 4-Column Admin Summary Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-medium text-[#5C5C56]">Total Produk</span>
                    <div class="mt-2 text-2xl font-semibold tracking-tight text-[#181816] tabular-nums">
                        {{ number_format($totalProducts, 0, ',', '.') }}
                        <span class="text-xs font-normal text-[#5C5C56]">SKU</span>
=======
<style>
    .stat-stripe { width: 6px; height: 40px; border-radius: 999px; flex-shrink: 0; }
    .tabnum { font-variant-numeric: tabular-nums; }
    .chip { display: inline-block; min-width: 2.25rem; text-align: center; padding: .2rem .65rem; border-radius: 999px; font-size: .8rem; font-weight: 700; }
    .chip-danger { background: #faf0ef; color: #8f4a48; }
</style>

<div class="container py-3">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Ringkasan penjualan dan stok toko hari ini.</p>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#b08d4c"></span>
                    <div>
                        <div class="small text-muted">Total produk</div>
                        <div class="fs-4 fw-bold tabnum">{{ $totalProducts }}</div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-[#E3E3DE] flex items-center justify-between text-xs">
                    <span class="text-[#5C5C56]">Katalog aktif</span>
                    <a href="{{ route('products.index') }}" class="font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                        Kelola Produk &rarr;
                    </a>
                </div>
            </div>

            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-medium text-[#5C5C56]">Total Kategori</span>
                    <div class="mt-2 text-2xl font-semibold tracking-tight text-[#181816] tabular-nums">
                        {{ number_format($totalCategories ?? 0, 0, ',', '.') }}
                        <span class="text-xs font-normal text-[#5C5C56]">Kategori</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-[#E3E3DE] flex items-center justify-between text-xs">
                    <span class="text-[#5C5C56]">Kelompok barang</span>
                    <a href="{{ route('categories.index') }}" class="font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                        Kelola Kategori &rarr;
                    </a>
                </div>
            </div>

            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-medium text-[#5C5C56]">Transaksi Hari Ini</span>
                    <div class="mt-2 text-2xl font-semibold tracking-tight text-[#181816] tabular-nums">
                        {{ number_format($todayTransactions, 0, ',', '.') }}
                        <span class="text-xs font-normal text-[#5C5C56]">Struk</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-[#E3E3DE] flex items-center justify-between text-xs">
                    <span class="text-[#5C5C56] tabular-nums">{{ now()->format('d/m/Y') }}</span>
                    <a href="{{ route('transactions.index') }}" class="font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                        Riwayat &rarr;
                    </a>
                </div>
            </div>

            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-medium text-[#5C5C56]">Pendapatan Hari Ini</span>
                    <div class="mt-2 text-2xl font-semibold tracking-tight text-[#1B4D3E] tabular-nums">
                        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-[#E3E3DE] flex items-center justify-between text-xs">
                    <span class="text-[#5C5C56]">Akumulasi kas masuk</span>
                    <a href="{{ route('reports.sales', ['start_date' => now()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                        Laporan &rarr;
                    </a>
                </div>
            </div>
        </div>

<<<<<<< HEAD
        <!-- Admin 2-Column Operational Split -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Latest 5 Store Transactions -->
            <div class="lg:col-span-7 xl:col-span-8 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-[#181816]">5 Transaksi Toko Terbaru</h2>
                        <p class="text-xs text-[#5C5C56] mt-0.5">Struk penjualan terakhir yang tercatat pada sistem.</p>
=======
        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#5e8a72"></span>
                    <div>
                        <div class="small text-muted">Transaksi hari ini</div>
                        <div class="fs-4 fw-bold tabnum">{{ $todayTransactions }}</div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                    </div>
                    <a href="{{ route('transactions.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-md border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors shrink-0">
                        <span>Semua Transaksi</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

<<<<<<< HEAD
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                                <th class="py-3 pl-5 pr-3">No. Struk</th>
                                <th class="py-3 px-3">Waktu</th>
                                <th class="py-3 px-3">Kasir</th>
                                <th class="py-3 px-3 text-right">Total</th>
                                <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E3E3DE] text-xs">
                            @forelse ($latestTransactions as $transaction)
                                <tr class="hover:bg-[#F8F8F6] transition-colors">
                                    <td class="py-3.5 pl-5 pr-3">
                                        <a href="{{ route('transactions.show', $transaction->id) }}"
                                           class="font-mono font-semibold text-[#1B4D3E] hover:underline">
                                            #TRX-{{ $transaction->id }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-3 font-mono text-[#5C5C56] tabular-nums whitespace-nowrap">
                                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="py-3.5 px-3 font-medium text-[#181816]">
                                        {{ $transaction->user->name ?? 'Kasir' }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 pl-3 pr-5 text-right">
                                        <a href="{{ route('transactions.show', $transaction->id) }}"
                                           class="inline-flex items-center rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                            Lihat Struk
                                        </a>
=======
        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#5f7c94"></span>
                    <div>
                        <div class="small text-muted">Pendapatan hari ini</div>
                        <div class="fs-4 fw-bold tabnum">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#b0615f"></span>
                    <div>
                        <div class="small text-muted">Stok kritis</div>
                        <div class="fs-4 fw-bold tabnum">{{ $criticalStock->count() }} item</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Transaksi terbaru -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">5 Transaksi Terbaru</h2>
                    @if (Route::has('transactions.index'))
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-amber">Lihat Semua</a>
                    @endif
                </div>
                <div class="card-body px-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Waktu</th>
                                    <th>Kasir</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestTransactions as $transaction)
                                <tr>
                                    <td class="tabnum">#{{ $transaction->id }}</td>
                                    <td class="tabnum">{{ $transaction->created_at->format('H:i:s d/m/Y') }}</td>
                                    <td>{{ $transaction->user->name ?? '-' }}</td>
                                    <td class="text-end tabnum fw-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        @if (Route::has('transactions.show'))
                                            <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-ghost py-1 px-3">Detail</a>
                                        @endif
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                                    </td>
                                </tr>
                            @empty
                                <tr>
<<<<<<< HEAD
                                    <td colspan="5" class="py-12 px-4 text-center">
                                        <p class="text-sm font-semibold text-[#181816]">Belum ada transaksi penjualan</p>
                                        <p class="mt-1 text-xs text-[#5C5C56]">Transaksi yang dicatat melalui kasir akan muncul di sini.</p>
                                        <div class="mt-4">
                                            <a href="{{ route('transactions.create') }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                                <i class="bi bi-cart-plus"></i>
                                                <span>Catat Transaksi Pertama</span>
                                            </a>
                                        </div>
                                    </td>
=======
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi hari ini.</td>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Low Stock Queue with Direct Restock Action -->
            <div class="lg:col-span-5 xl:col-span-4 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-semibold text-[#181816]">Antrean Stok Menipis</h2>
                        <p class="text-xs text-[#5C5C56] mt-0.5">Produk dengan stok &le; batas minimum.</p>
                    </div>
                    @if ($criticalStock->count() > 0)
                        <span class="rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2.5 py-0.5 text-xs font-semibold tabular-nums">
                            {{ $criticalStock->count() }} SKU
                        </span>
                    @endif
                </div>

                <div class="divide-y divide-[#E3E3DE]">
                    @forelse ($criticalStock as $product)
                        @php
                            $isOut = $product->stock <= 0;
                        @endphp
                        <div class="p-4 hover:bg-[#F8F8F6] transition-colors flex items-start justify-between gap-3">
                            <div class="min-w-0 space-y-1">
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="block truncate text-xs font-semibold text-[#181816] hover:text-[#1B4D3E] hover:underline">
                                    {{ $product->name }}
                                </a>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-[#5C5C56]">
                                    <span class="font-mono text-[11px] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-1.5 py-0.5 text-[#181816]">
                                        {{ $product->sku }}
                                    </span>
                                    <span class="tabular-nums">Min. {{ $product->min_stock }}</span>
                                </div>
                                <div class="pt-0.5">
                                    @if ($isOut)
                                        <span class="inline-flex items-center rounded-md bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] px-2 py-0.5 text-[11px] font-semibold tabular-nums">
                                            Habis (0 unit)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2 py-0.5 text-[11px] font-semibold tabular-nums">
                                            Sisa {{ $product->stock }} unit
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('products.stock', $product->id) }}"
                               class="shrink-0 inline-flex items-center gap-1 rounded-md bg-[#EAF2EF] border border-[#C5DCD3] px-2.5 py-1.5 text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white hover:border-[#1B4D3E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                <i class="bi bi-plus-lg"></i>
                                <span>Restok</span>
                            </a>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-sm font-semibold text-[#181816]">Stok Gudang Aman</p>
                            <p class="mt-1 text-xs text-[#5C5C56]">Seluruh produk berada di atas batas minimum stok.</p>
                            <div class="mt-3">
                                <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#1B4D3E] hover:underline">
                                    Lihat Katalog Produk &rarr;
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <!-- Kasir Front-Desk Dashboard -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">
                    Kasir Shift Hari Ini
                </h1>
                <p class="mt-1 text-sm text-[#5C5C56]">
                    Petugas aktif: {{ Auth::user()->name }}. Catat transaksi penjualan dan pantau riwayat shift Anda hari ini.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-4 py-2.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                    <i class="bi bi-receipt"></i>
                    <span>Riwayat Transaksi</span>
                </a>
                <a href="{{ route('transactions.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                    <i class="bi bi-cart-plus"></i>
                    <span>Catat Transaksi Baru</span>
                </a>
            </div>
        </div>

<<<<<<< HEAD
        <!-- 3 Kasir Metrics -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
                <span class="text-xs font-medium text-[#5C5C56]">Transaksi Saya Hari Ini</span>
                <div class="mt-2 text-2xl font-semibold tracking-tight text-[#181816] tabular-nums">
                    {{ number_format($myTodayTransactions ?? 0, 0, ',', '.') }}
                    <span class="text-xs font-normal text-[#5C5C56]">Struk</span>
                </div>
                <p class="mt-2 text-xs text-[#5C5C56] tabular-nums">Tanggal {{ now()->format('d/m/Y') }}</p>
            </div>

            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
                <span class="text-xs font-medium text-[#5C5C56]">Penjualan Saya Hari Ini</span>
                <div class="mt-2 text-2xl font-semibold tracking-tight text-[#1B4D3E] tabular-nums">
                    Rp {{ number_format($myTodayRevenue ?? 0, 0, ',', '.') }}
=======
        <!-- Stok menipis -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h2 class="h6 fw-bold mb-0">Stok Menipis</h2>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($criticalStock as $product)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                            <div class="me-3">
                                <div class="small fw-semibold">{{ $product->name }}</div>
                                <div class="small text-muted">SKU: {{ $product->sku }}</div>
                            </div>
                            <span class="chip chip-danger tabnum">{{ $product->stock }}</span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-4">Semua stok aman.</li>
                        @endforelse
                    </ul>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                </div>
                <p class="mt-2 text-xs text-[#5C5C56]">Total penerimaan shift hari ini</p>
            </div>

            <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
                <span class="text-xs font-medium text-[#5C5C56]">Produk Siap Jual</span>
                <div class="mt-2 text-2xl font-semibold tracking-tight text-[#181816] tabular-nums">
                    {{ number_format($availableProductsCount ?? 0, 0, ',', '.') }}
                    <span class="text-xs font-normal text-[#5C5C56]">SKU</span>
                </div>
                <p class="mt-2 text-xs text-[#5C5C56]">Stok tersedia di kasir (&gt; 0 unit)</p>
            </div>
        </div>

        <!-- Kasir Main Split: My Latest Transactions + Read-only Low Stock Alert -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- 5 Latest Transactions by Current Kasir -->
            <div class="lg:col-span-7 xl:col-span-8 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-[#181816]">5 Transaksi Terakhir Saya</h2>
                        <p class="text-xs text-[#5C5C56] mt-0.5">Struk transaksi terbaru yang Anda catat.</p>
                    </div>
                    <a href="{{ route('transactions.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-md border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors shrink-0">
                        <span>Lihat Semua</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                                <th class="py-3 pl-5 pr-3">No. Struk</th>
                                <th class="py-3 px-3">Waktu</th>
                                <th class="py-3 px-3 text-right">Total</th>
                                <th class="py-3 px-3 text-right">Dibayar</th>
                                <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E3E3DE] text-xs">
                            @forelse ($latestTransactions as $transaction)
                                <tr class="hover:bg-[#F8F8F6] transition-colors">
                                    <td class="py-3.5 pl-5 pr-3">
                                        <a href="{{ route('transactions.show', $transaction->id) }}"
                                           class="font-mono font-semibold text-[#1B4D3E] hover:underline">
                                            #TRX-{{ $transaction->id }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-3 font-mono text-[#5C5C56] tabular-nums whitespace-nowrap">
                                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right text-[#5C5C56] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($transaction->paid, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 pl-3 pr-5 text-right">
                                        <a href="{{ route('transactions.show', $transaction->id) }}"
                                           class="inline-flex items-center rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                            Lihat Struk
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-4 text-center">
                                        <p class="text-sm font-semibold text-[#181816]">Belum ada transaksi pada shift ini</p>
                                        <p class="mt-1 text-xs text-[#5C5C56]">Klik tombol di bawah untuk mulai mencatat penjualan baru.</p>
                                        <div class="mt-4">
                                            <a href="{{ route('transactions.create') }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                                <i class="bi bi-cart-plus"></i>
                                                <span>Catat Transaksi Baru</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Read-Only Low Stock Alert for Kasir -->
            <div class="lg:col-span-5 xl:col-span-4 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-semibold text-[#181816]">Peringatan Stok Menipis</h2>
                        <p class="text-xs text-[#5C5C56] mt-0.5">Informasi baca-saja untuk dilaporkan ke Admin.</p>
                    </div>
                    @if ($criticalStock->count() > 0)
                        <span class="rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2.5 py-0.5 text-xs font-semibold tabular-nums">
                            {{ $criticalStock->count() }} SKU
                        </span>
                    @endif
                </div>

                <div class="divide-y divide-[#E3E3DE]">
                    @forelse ($criticalStock as $product)
                        @php
                            $isOut = $product->stock <= 0;
                        @endphp
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-[#181816]">{{ $product->name }}</p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-[#5C5C56]">
                                    <span class="font-mono text-[11px] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-1.5 py-0.5 text-[#181816]">
                                        {{ $product->sku }}
                                    </span>
                                    <span class="tabular-nums">Min. {{ $product->min_stock }}</span>
                                </div>
                            </div>

                            @if ($isOut)
                                <span class="shrink-0 inline-flex items-center rounded-md bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] px-2.5 py-1 text-xs font-semibold tabular-nums">
                                    Habis (0)
                                </span>
                            @else
                                <span class="shrink-0 inline-flex items-center rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2.5 py-1 text-xs font-semibold tabular-nums">
                                    Sisa {{ $product->stock }}
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-sm font-semibold text-[#181816]">Semua Stok Tersedia</p>
                            <p class="mt-1 text-xs text-[#5C5C56]">Tidak ada produk dengan stok menipis atau habis saat ini.</p>
                        </div>
                    @endforelse
                </div>

                @if ($criticalStock->count() > 0)
                    <div class="px-4 py-3 border-t border-[#E3E3DE] bg-[#F8F8F6] text-xs text-[#5C5C56]">
                        Laporkan daftar produk di atas ke Admin toko apabila stok perlu segera diisi ulang.
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
