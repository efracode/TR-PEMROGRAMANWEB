@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
<<<<<<< HEAD
            <div class="flex items-center gap-2 text-xs font-medium text-[#5C5C56] mb-1">
                <a href="{{ route('products.index') }}" class="hover:text-[#1B4D3E] hover:underline">Katalog Produk</a>
                <span>/</span>
                <span class="font-mono text-[#181816] font-semibold">{{ $product->sku }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Edit Produk: {{ $product->name }}</h1>
=======
            <h1 class="h3 mb-1 fw-bold">Edit Produk</h1>
            <p class="text-muted small mb-0">Perbarui data produk <strong>{{ $product->name }}</strong>.</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors shrink-0">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

<<<<<<< HEAD
    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          onsubmit="const btn = this.querySelector('[data-submit-btn]'); if (btn) { btn.disabled = true; }"
          class="space-y-6">
        @csrf
        @method('PUT')
=======
    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681

        <!-- Block 1: Identitas -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 space-y-1">
                <h2 class="text-sm font-semibold text-[#181816]">Identitas &amp; Klasifikasi SKU</h2>
                <p class="text-xs text-[#5C5C56] leading-relaxed">
                    Perbarui kategori, kode SKU, atau nama produk yang tampil pada katalog dan struk transaksi.
                </p>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E3E3DE] rounded-lg p-6 grid grid-cols-1 sm:grid-cols-6 gap-5">
                <div class="sm:col-span-3">
                    <label for="category_id" class="block text-xs font-semibold text-[#181816] mb-1.5">
                        Kategori Produk <span class="text-[#991B1B]">*</span>
                    </label>
                    <select name="category_id"
                            id="category_id"
                            required
                            class="block w-full rounded-lg border {{ $errors->has('category_id') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 text-sm text-[#181816] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-3">
                    <label for="sku" class="block text-xs font-semibold text-[#181816] mb-1.5">
                        Kode SKU <span class="text-[#991B1B]">*</span>
                    </label>
                    <input type="text"
                           name="sku"
                           id="sku"
                           value="{{ old('sku', $product->sku) }}"
                           required
                           class="block w-full rounded-lg border {{ $errors->has('sku') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 font-mono text-sm text-[#181816] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                    @error('sku')
                        <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-6">
                    <label for="name" class="block text-xs font-semibold text-[#181816] mb-1.5">
                        Nama Lengkap Produk <span class="text-[#991B1B]">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $product->name) }}"
                           required
                           class="block w-full rounded-lg border {{ $errors->has('name') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 text-sm text-[#181816] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Block 2: Harga & Stok -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start pt-5 border-t border-[#E3E3DE]">
            <div class="lg:col-span-4 space-y-1">
                <h2 class="text-sm font-semibold text-[#181816]">Harga Jual &amp; Parameter Stok</h2>
                <p class="text-xs text-[#5C5C56] leading-relaxed">
                    Untuk mencatat penambahan barang masuk dari supplier beserta histori log-nya, gunakan menu <strong class="font-semibold text-[#181816]">Restok</strong>.
                </p>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
                <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="price" class="block text-xs font-semibold text-[#181816] mb-1.5">
                            Harga Jual (Rp) <span class="text-[#991B1B]">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 text-xs font-semibold text-[#5C5C56]">Rp</span>
                            <input type="number"
                                   step="0.01"
                                   name="price"
                                   id="price"
                                   value="{{ old('price', $product->price) }}"
                                   min="0"
                                   required
                                   class="block w-full rounded-lg border {{ $errors->has('price') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white pl-9 pr-3.5 py-2.5 text-sm font-semibold text-[#181816] tabular-nums focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        </div>
                        @error('price')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-xs font-semibold text-[#181816] mb-1.5">
                            Stok Saat Ini <span class="text-[#991B1B]">*</span>
                        </label>
                        <input type="number"
                               name="stock"
                               id="stock"
                               value="{{ old('stock', $product->stock) }}"
                               min="0"
                               required
                               class="block w-full rounded-lg border {{ $errors->has('stock') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 font-mono text-sm text-[#181816] tabular-nums focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        @error('stock')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_stock" class="block text-xs font-semibold text-[#181816] mb-1.5">
                            Batas Minimum <span class="text-[#991B1B]">*</span>
                        </label>
                        <input type="number"
                               name="min_stock"
                               id="min_stock"
                               value="{{ old('min_stock', $product->min_stock) }}"
                               min="0"
                               required
                               class="block w-full rounded-lg border {{ $errors->has('min_stock') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 font-mono text-sm text-[#181816] tabular-nums focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        @error('min_stock')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-end gap-2.5">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-4 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            data-submit-btn
                            class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-5 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                        <i class="bi bi-check2"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
