@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
<<<<<<< HEAD
            <div class="flex items-center gap-2 text-xs font-medium text-[#5C5C56] mb-1">
                <a href="{{ route('products.index') }}" class="hover:text-[#1B4D3E] hover:underline">Katalog Produk</a>
                <span>/</span>
                <span class="font-mono font-semibold text-[#181816]">{{ $product->sku }}</span>
                <span>/</span>
                <span class="text-[#181816]">Restok</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Input Penambahan Stok (Restok)</h1>
=======
            <h1 class="h3 mb-1 fw-bold">Tambah Stok (Restok)</h1>
            <p class="text-muted small mb-0">Input penambahan stok masuk untuk produk ini.</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors shrink-0">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

<<<<<<< HEAD
    <!-- Clean White Bordered Live Stock Projection Summary Strip -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
        <div>
            <span class="text-xs font-medium text-[#5C5C56]">Target SKU</span>
            <div class="mt-1 text-sm font-semibold text-[#181816] truncate">{{ $product->name }}</div>
            <div class="mt-1 flex items-center gap-2 text-xs text-[#5C5C56]">
                <span class="font-mono text-[11px] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-1.5 py-0.5 text-[#181816]">{{ $product->sku }}</span>
                <span class="tabular-nums">Min: {{ $product->min_stock }}</span>
=======
    <div class="card">
        <div class="card-body p-4">
            <div class="alert alert-light border mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="text-muted small d-block">Produk</span>
                        <strong class="fs-6">{{ $product->name }}</strong>
                        <span class="text-muted small d-block">SKU: <code>{{ $product->sku }}</code></span>
                    </div>
                    <div class="col-auto text-end">
                        <span class="text-muted small d-block">Stok Saat Ini</span>
                        <span class="fs-4 fw-bold {{ $product->stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">{{ $product->stock }}</span>
                    </div>
                </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </div>
        </div>

        <div class="rounded-lg bg-[#F8F8F6] border border-[#E3E3DE] p-3.5">
            <span class="text-xs font-medium text-[#5C5C56] block">Stok Gudang Saat Ini</span>
            <span class="mt-1 block text-xl font-semibold font-mono tabular-nums {{ $product->stock <= 0 ? 'text-[#991B1B]' : ($product->stock <= $product->min_stock ? 'text-[#92400E]' : 'text-[#181816]') }}">
                {{ $product->stock }} <span class="text-xs font-sans font-normal text-[#5C5C56]">unit</span>
            </span>
        </div>

        <div class="rounded-lg bg-[#EAF2EF] border border-[#C5DCD3] p-3.5">
            <span class="text-xs font-semibold text-[#1B4D3E] block">Proyeksi Stok Akhir</span>
            <div class="mt-1 flex items-baseline gap-1">
                <span id="projected-stock-value"
                      data-current-stock="{{ $product->stock }}"
                      class="text-xl font-semibold font-mono text-[#1B4D3E] tabular-nums">
                    {{ $product->stock + (int) old('qty', 1) }}
                </span>
                <span class="text-xs text-[#1B4D3E]">unit</span>
            </div>
        </div>
    </div>

    <!-- Restock Form Card -->
    <form action="{{ route('products.stock.store', $product->id) }}"
          method="POST"
          onsubmit="const btn = this.querySelector('[data-submit-btn]'); if (btn) { btn.disabled = true; }"
          class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        @csrf

        <div class="p-6 space-y-5">
            <div>
                <label for="qty" class="block text-xs font-semibold text-[#181816] mb-1.5">
                    Jumlah Barang Masuk (Unit) <span class="text-[#991B1B]">*</span>
                </label>
                <input type="number"
                       name="qty"
                       id="qty"
                       value="{{ old('qty', 1) }}"
                       min="1"
                       required
                       autofocus
                       class="block w-full rounded-lg border {{ $errors->has('qty') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 font-mono text-base font-semibold text-[#181816] tabular-nums focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                <p class="mt-1.5 text-xs text-[#5C5C56]">Jumlah ini akan langsung ditambahkan ke saldo stok produk dan dicatat sebagai mutasi masuk (IN).</p>
                @error('qty')
                    <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-[#181816] mb-1.5">
                    Catatan Penerimaan / No. Faktur Supplier
                </label>
                <textarea name="notes"
                          id="notes"
                          rows="3"
                          placeholder="Masukkan nomor surat jalan, nama supplier, atau keterangan restok..."
                          class="block w-full rounded-lg border {{ $errors->has('notes') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#E3E3DE] bg-[#F8F8F6] flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('products.stock.history', $product->id) }}"
               class="text-xs font-semibold text-[#1B4D3E] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] rounded">
                <i class="bi bi-clock-history mr-1"></i> Lihat histori mutasi produk ini
            </a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-4 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                    Batal
                </a>
                <button type="submit"
                        data-submit-btn
                        class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-5 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                    <i class="bi bi-check2"></i>
                    <span>Konfirmasi Stok Masuk</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
