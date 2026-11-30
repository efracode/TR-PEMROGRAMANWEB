@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-[#5C5C56] mb-1">
                <a href="{{ route('products.index') }}" class="hover:text-[#1B4D3E] hover:underline">Katalog Produk</a>
                <span>/</span>
                <span class="font-mono font-semibold text-[#181816]">{{ $product->sku }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">{{ $product->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('products.edit', $product->id) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-pencil"></i>
                <span>Edit SKU</span>
            </a>
            <a href="{{ route('products.stock', $product->id) }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Input Restok</span>
            </a>
        </div>
    </div>

    <!-- KPI Strip for Single Product -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Harga Jual Satuan</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#181816] tabular-nums">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>
            <span class="mt-1 block text-xs text-[#5C5C56]">Kategori: {{ $product->category->name ?? '-' }}</span>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Posisi Stok Gudang</span>
            <div class="mt-1.5 text-2xl font-semibold font-mono tabular-nums {{ $product->stock <= 0 ? 'text-[#991B1B]' : ($product->stock <= $product->min_stock ? 'text-[#92400E]' : 'text-[#166534]') }}">
                {{ $product->stock }} <span class="text-sm font-sans font-normal text-[#5C5C56]">Unit</span>
            </div>
            <span class="mt-1 block text-xs text-[#5C5C56] tabular-nums">Ambang minimum: {{ $product->min_stock }} unit</span>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Estimasi Nilai Persediaan</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#181816] tabular-nums">
                Rp {{ number_format($product->price * max(0, $product->stock), 0, ',', '.') }}
            </div>
            <span class="mt-1 block text-xs text-[#5C5C56]">Harga jual &times; stok tersedia</span>
        </div>
    </div>

    <!-- Detailed Attributes Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between">
            <span class="text-xs font-semibold text-[#181816]">Spesifikasi Master Produk</span>
            @if ($product->stock <= 0)
                <span class="inline-flex items-center rounded-md bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] px-2.5 py-0.5 text-xs font-semibold">
                    Stok Habis
                </span>
            @elseif ($product->stock <= $product->min_stock)
                <span class="inline-flex items-center rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] px-2.5 py-0.5 text-xs font-semibold">
                    Stok Menipis
                </span>
            @else
                <span class="inline-flex items-center rounded-md bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] px-2.5 py-0.5 text-xs font-semibold">
                    Stok Aman
                </span>
            @endif
        </div>

        <dl class="divide-y divide-[#E3E3DE] text-xs">
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="text-[#5C5C56] font-medium">Nama Produk</dt>
                <dd class="sm:col-span-2 text-[#181816] font-semibold">{{ $product->name }}</dd>
            </div>
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="text-[#5C5C56] font-medium">Kode SKU</dt>
                <dd class="sm:col-span-2">
                    <span class="font-mono font-medium text-[#181816] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-2 py-0.5">
                        {{ $product->sku }}
                    </span>
                </dd>
            </div>
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="text-[#5C5C56] font-medium">Kategori</dt>
                <dd class="sm:col-span-2 text-[#181816] font-medium">{{ $product->category->name ?? '-' }}</dd>
            </div>
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="text-[#5C5C56] font-medium">Terakhir Diperbarui</dt>
                <dd class="sm:col-span-2 font-mono text-[#5C5C56] tabular-nums">{{ $product->updated_at ? $product->updated_at->format('d/m/Y H:i') : '-' }}</dd>
            </div>
        </dl>

        <div class="px-6 py-4 border-t border-[#E3E3DE] bg-[#F8F8F6] flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('products.stock.history', $product->id) }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                <i class="bi bi-clock-history"></i>
                <span>Buka Ledger Riwayat Mutasi Stok</span>
            </a>
            <a href="{{ route('products.stock', $product->id) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#181816] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2F2F2C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Stok Masuk</span>
            </a>
        </div>
    </div>
</div>
@endsection
