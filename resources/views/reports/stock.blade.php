@extends('layouts.app')

@section('content')
<<<<<<< HEAD
@php
    $totalSkuCount = $products->count();
    $totalUnitsCount = $products->sum(fn($p) => max(0, $p->stock));
    $totalInventoryValue = $products->sum(fn($p) => $p->price * max(0, $p->stock));
    $criticalOrOutCount = $products->filter(fn($p) => $p->stock <= $p->min_stock)->count();
@endphp

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Laporan Posisi Stok Produk</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Audit menyeluruh ketersediaan barang gudang, valuasi stok, dan evaluasi ambang batas minimum.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0 no-print">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-printer text-[#5C5C56]"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('reports.stock.pdf') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>Ekspor PDF</span>
            </a>
        </div>
    </div>

    <!-- Inventory Valuation & Health Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Total SKU Terdaftar</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#181816] tabular-nums">{{ number_format($totalSkuCount, 0, ',', '.') }}</div>
            <span class="mt-1 block text-xs text-[#5C5C56]">Produk dalam katalog</span>
=======
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 fw-bold">Laporan Stok Produk</h1>
    </div>

    <div class="card mb-4">
        <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Data Stok Saat Ini</h6>
            <div>
                <a href="{{ route('reports.stock.pdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf"></i> Ekspor PDF
                </a>
                <button onclick="window.print()" class="btn btn-sm btn-secondary">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Total Unit Tersedia</span>
            <div class="mt-1.5 text-2xl font-semibold font-mono text-[#181816] tabular-nums">{{ number_format($totalUnitsCount, 0, ',', '.') }}</div>
            <span class="mt-1 block text-xs text-[#5C5C56]">Akumulasi fisik seluruh SKU</span>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Valuasi Persediaan</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#1B4D3E] tabular-nums">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</div>
            <span class="mt-1 block text-xs text-[#5C5C56]">Estimasi nilai harga jual</span>
        </div>

        <div class="bg-white border {{ $criticalOrOutCount > 0 ? 'border-[#FDE68A]' : 'border-[#E3E3DE]' }} rounded-lg p-5">
            <span class="text-xs font-medium {{ $criticalOrOutCount > 0 ? 'text-[#92400E]' : 'text-[#5C5C56]' }}">Perlu Restok / Habis</span>
            <div class="mt-1.5 text-2xl font-semibold {{ $criticalOrOutCount > 0 ? 'text-[#92400E]' : 'text-[#166534]' }} tabular-nums">
                {{ number_format($criticalOrOutCount, 0, ',', '.') }} SKU
            </div>
            <span class="mt-1 block text-xs {{ $criticalOrOutCount > 0 ? 'text-[#92400E]' : 'text-[#5C5C56]' }}">
                {{ $criticalOrOutCount > 0 ? 'Stok di bawah batas minimum' : 'Seluruh stok berada di batas aman' }}
            </span>
        </div>
    </div>

    <!-- Stock Audit Table Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold text-[#181816]">Rekapitulasi Posisi Stok Gudang</h2>
                <p class="text-xs text-[#5C5C56] tabular-nums mt-0.5">Status stok per {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#1B4D3E] hover:underline no-print">
                Buka Katalog Produk &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-12">No</th>
                        <th class="py-3 px-3">Kode SKU</th>
                        <th class="py-3 px-3">Nama Produk</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3 text-right">Harga Satuan</th>
                        <th class="py-3 px-3 text-right">Stok Terkini</th>
                        <th class="py-3 px-3 text-right">Min. Stok</th>
                        <th class="py-3 pl-3 pr-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($products as $key => $product)
                        @php
                            $isOut = $product->stock <= 0;
                            $isCritical = !$isOut && $product->stock <= $product->min_stock;
                        @endphp
                        <tr class="hover:bg-[#F8F8F6] transition-colors">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $key + 1 }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="font-mono text-xs font-medium text-[#181816] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-2 py-0.5">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-[#181816]">
                                <a href="{{ route('products.show', $product->id) }}" class="hover:text-[#1B4D3E] hover:underline">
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
                            <td class="py-3.5 px-3 text-right font-mono text-sm font-semibold tabular-nums {{ $isOut ? 'text-[#991B1B]' : ($isCritical ? 'text-[#92400E]' : 'text-[#181816]') }}">
                                {{ $product->stock }}
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono text-[#5C5C56] tabular-nums">
                                {{ $product->min_stock }}
                            </td>
                            <td class="py-3.5 pl-3 pr-5 whitespace-nowrap">
                                <div class="flex items-center justify-between gap-2">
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

                                    @if ($isOut || $isCritical)
                                        <a href="{{ route('products.stock', $product->id) }}"
                                           class="no-print inline-flex items-center rounded-md bg-[#EAF2EF] border border-[#C5DCD3] px-2 py-0.5 text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white hover:border-[#1B4D3E] transition-colors">
                                            + Restok
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">Belum ada produk terdaftar</p>
                                <p class="mt-1 text-xs text-[#5C5C56]">Tambahkan produk terlebih dahulu di menu Katalog &amp; Stok.</p>
                                <div class="mt-4 no-print">
                                    <a href="{{ route('products.create') }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Produk Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
