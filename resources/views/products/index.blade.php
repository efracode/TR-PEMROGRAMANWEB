@extends('layouts.app')

@section('content')
@php
    $pageCollection = $products->getCollection();
    $pageCriticalCount = $pageCollection->filter(fn($p) => $p->stock > 0 && $p->stock <= $p->min_stock)->count();
    $pageOutCount = $pageCollection->filter(fn($p) => $p->stock <= 0)->count();
    $pageSafeCount = $pageCollection->count() - $pageCriticalCount - $pageOutCount;
@endphp

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
<<<<<<< HEAD
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Katalog Produk &amp; Stok</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Kelola master SKU, pantau kapasitas stok gudang terhadap batas minimum, dan catat restok barang masuk.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('reports.stock') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-file-earmark-text text-[#5C5C56]"></i>
                <span>Laporan Stok</span>
            </a>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Produk Baru</span>
            </a>
        </div>
    </div>

    <!-- Inventory Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E3E3DE] rounded-lg p-4">
            <span class="text-xs font-medium text-[#5C5C56]">Total Katalog Terdaftar</span>
            <div class="mt-1.5 text-xl font-semibold text-[#181816] tabular-nums">
                {{ number_format($products->total(), 0, ',', '.') }} SKU
=======
            <h1 class="h3 mb-1 fw-bold">Manajemen Produk &amp; Stok</h1>
            <p class="text-muted small mb-0">Kelola katalog produk, pantau stok terkini, dan lakukan penambahan stok (restok).</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama produk atau SKU..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request('search'))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Product Table Card -->
    <div class="card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-box-seam me-1"></i> Daftar Produk</h6>
            <span class="badge bg-light text-dark border">Total: {{ $products->total() }} Produk</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min. Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-3" style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            @php
                                $isCritical = $product->stock <= $product->min_stock;
                            @endphp
                            <tr class="{{ $isCritical ? 'table-danger' : '' }}">
                                <td class="ps-3 text-muted">{{ $products->firstItem() + $index }}</td>
                                <td><code>{{ $product->sku }}</code></td>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td><span class="badge bg-secondary">{{ $product->category->name ?? '-' }}</span></td>
                                <td class="text-end fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center fw-bold fs-6 {{ $isCritical ? 'text-danger' : 'text-success' }}">
                                    {{ $product->stock }}
                                </td>
                                <td class="text-center text-muted">{{ $product->min_stock }}</td>
                                <td class="text-center">
                                    @if($product->stock <= 0)
                                        <span class="badge bg-dark">Habis</span>
                                    @elseif($isCritical)
                                        <span class="badge bg-danger">Menipis</span>
                                    @else
                                        <span class="badge bg-success">Aman</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('products.stock', $product->id) }}" class="btn btn-outline-success" title="Restok">
                                            <i class="bi bi-plus-lg"></i> Restok
                                        </a>
                                        <a href="{{ route('products.stock.history', $product->id) }}" class="btn btn-outline-info" title="Riwayat Stok">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Hapus" onclick="if(confirm('Yakin ingin menghapus produk {{ $product->name }}?')) { document.getElementById('delete-form-{{ $product->id }}').submit(); }">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Tidak ada data produk yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </div>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-4">
            <span class="text-xs font-medium text-[#5C5C56]">Stok Aman (Halaman Ini)</span>
            <div class="mt-1.5 text-xl font-semibold text-[#166534] tabular-nums">
                {{ $pageSafeCount }} Produk
            </div>
        </div>

        <div class="bg-white border {{ ($pageCriticalCount + $pageOutCount) > 0 ? 'border-[#FDE68A]' : 'border-[#E3E3DE]' }} rounded-lg p-4">
            <span class="text-xs font-medium {{ ($pageCriticalCount + $pageOutCount) > 0 ? 'text-[#92400E]' : 'text-[#5C5C56]' }}">
                Menipis / Habis (Halaman Ini)
            </span>
            <div class="mt-1.5 text-xl font-semibold {{ ($pageCriticalCount + $pageOutCount) > 0 ? 'text-[#92400E]' : 'text-[#181816]' }} tabular-nums">
                {{ $pageCriticalCount + $pageOutCount }} Produk
            </div>
        </div>
    </div>

    <!-- Main Product Table Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <!-- Integrated Search & Count Bar -->
        <div class="p-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form action="{{ route('products.index') }}" method="GET" class="flex-1 max-w-lg flex items-center gap-2">
                <div class="relative flex-1">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-[#5C5C56] text-xs"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan nama produk atau kode SKU..."
                           aria-label="Cari berdasarkan nama produk atau kode SKU"
                           class="block w-full rounded-lg border border-[#D0D0C9] bg-white pl-9 pr-3 py-2 text-xs text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                </div>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#181816] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#2F2F2C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                    <span>Filter</span>
                </button>
                @if (request('search'))
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3 py-2 text-xs font-semibold text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-[#5C5C56] tabular-nums">
                Menampilkan <strong class="font-semibold text-[#181816]">{{ $products->firstItem() ?? 0 }} s/d {{ $products->lastItem() ?? 0 }}</strong> dari <strong class="font-semibold text-[#181816]">{{ $products->total() }}</strong> SKU
            </div>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-12">No</th>
                        <th class="py-3 px-3">SKU</th>
                        <th class="py-3 px-3">Nama Produk</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3 text-right">Harga Jual</th>
                        <th class="py-3 px-3">Stok &amp; Min Stok</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($products as $index => $product)
                        @php
                            $isOut = $product->stock <= 0;
                            $isCritical = !$isOut && $product->stock <= $product->min_stock;
                            $stockPercent = $product->min_stock > 0
                                ? min(100, max(5, round(($product->stock / ($product->min_stock * 2.5)) * 100)))
                                : ($product->stock > 0 ? 100 : 0);
                        @endphp
                        <tr class="hover:bg-[#F8F8F6] transition-colors">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $products->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="font-mono text-xs font-medium text-[#181816] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-2 py-0.5">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3">
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="font-semibold text-[#181816] hover:text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center rounded-md bg-[#F1F1ED] border border-[#E3E3DE] px-2.5 py-0.5 text-xs font-medium text-[#181816]">
                                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="w-36 space-y-1">
                                    <div class="flex items-center justify-between text-xs tabular-nums">
                                        <span class="font-mono font-semibold {{ $isOut ? 'text-[#991B1B]' : ($isCritical ? 'text-[#92400E]' : 'text-[#181816]') }}">
                                            {{ $product->stock }} unit
                                        </span>
                                        <span class="font-mono text-[11px] text-[#5C5C56]">Min {{ $product->min_stock }}</span>
                                    </div>
                                    <div class="h-1.5 w-full rounded-sm bg-[#F1F1ED] overflow-hidden">
                                        <div class="h-full rounded-sm {{ $isOut ? 'bg-[#991B1B]' : ($isCritical ? 'bg-[#92400E]' : 'bg-[#1B4D3E]') }}" style="width: {{ $stockPercent }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if ($isOut)
                                    <span class="inline-flex items-center rounded-md bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] px-2.5 py-0.5 text-xs font-semibold">
                                        Habis
                                    </span>
                                @elseif ($isCritical)
                                    <span class="inline-flex items-center rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2.5 py-0.5 text-xs font-semibold">
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] px-2.5 py-0.5 text-xs font-semibold">
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('products.stock', $product->id) }}"
                                       class="inline-flex items-center gap-1 rounded-md bg-[#EAF2EF] border border-[#C5DCD3] px-2.5 py-1 text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white hover:border-[#1B4D3E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Restok</span>
                                    </a>
                                    <a href="{{ route('products.stock.history', $product->id) }}"
                                       class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                        <span>Riwayat</span>
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1 text-xs font-medium text-[#5C5C56] hover:border-[#FECACA] hover:bg-[#FEF2F2] hover:text-[#991B1B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">Tidak ada produk ditemukan</p>
                                <p class="mt-1 text-xs text-[#5C5C56]">Belum ada SKU yang terdaftar atau kata kunci pencarian tidak cocok.</p>
                                <div class="mt-4 flex items-center justify-center gap-2">
                                    @if (request('search'))
                                        <a href="{{ route('products.index') }}"
                                           class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors">
                                            Tampilkan Semua SKU
                                        </a>
                                    @endif
                                    <a href="{{ route('products.create') }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Produk Pertama</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E3E3DE] bg-[#F8F8F6]">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
