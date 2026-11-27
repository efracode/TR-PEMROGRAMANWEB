@extends('layouts.app')

@section('content')
@php
    $posProducts = $products->map(function ($product) {
        return [
            'id' => (int) $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'category_id' => (int) $product->category_id,
            'category_name' => $product->category->name ?? 'Tanpa Kategori',
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'min_stock' => (int) $product->min_stock,
        ];
    })->values();

    $oldItems = collect(old('items', []))->map(function ($item) {
        return [
            'product_id' => isset($item['product_id']) ? (int) $item['product_id'] : 0,
            'qty' => isset($item['qty']) ? max(1, (int) $item['qty']) : 1,
        ];
    })->filter(fn ($item) => $item['product_id'] > 0)->values();
@endphp

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Catat Transaksi Penjualan</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Pilih produk tersedia ke keranjang, atur jumlah beli, lalu masukkan nominal pembayaran tunai.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('transactions.index') }}"
               class="min-h-[44px] sm:min-h-[38px] inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-receipt"></i>
                <span>Riwayat Transaksi</span>
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs text-[#991B1B]">
            <div class="flex items-start gap-2.5">
                <i class="bi bi-exclamation-circle text-sm mt-0.5 shrink-0"></i>
                <div class="space-y-1">
                    <p class="font-semibold">Transaksi tidak dapat disimpan. Periksa kembali data berikut:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Split POS Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left 7 Columns: Searchable & Category-Filterable Product Catalog -->
        <section aria-label="Katalog Produk Kasir" class="lg:col-span-7 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
            <!-- Search & Category Filter Toolbar -->
            <div class="p-4 border-b border-[#E3E3DE] bg-[#F8F8F6] space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-[#6B6B64] text-xs"></i>
                        <input type="text"
                               id="pos-product-search"
                               placeholder="Cari nama produk atau kode SKU..."
                               aria-label="Cari nama produk atau kode SKU"
                               autocomplete="off"
                               class="block w-full rounded-lg border border-[#D0D0C9] bg-white pl-9 pr-9 py-2.5 text-xs text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        <button type="button"
                                id="pos-clear-search"
                                aria-label="Hapus pencarian"
                                class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1 text-[#6B6B64] hover:text-[#181816]">
                            <i class="bi bi-x-lg text-xs"></i>
                        </button>
                    </div>

                    <div class="text-xs text-[#5C5C56] tabular-nums shrink-0">
                        Menampilkan <strong id="pos-visible-count" class="font-semibold text-[#181816]">{{ $products->count() }}</strong> produk
                    </div>
                </div>

                <!-- Category Filter Buttons -->
                <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter kategori produk">
                    <button type="button"
                            data-category-filter="all"
                            aria-pressed="true"
                            class="pos-category-btn min-h-[44px] sm:min-h-[36px] rounded-md border border-[#1B4D3E] bg-[#1B4D3E] px-3 py-1.5 text-xs font-semibold text-white transition-colors">
                        Semua
                    </button>
                    @foreach ($categories as $category)
                        <button type="button"
                                data-category-filter="{{ $category->id }}"
                                aria-pressed="false"
                                class="pos-category-btn min-h-[44px] sm:min-h-[36px] rounded-md border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-medium text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Product Grid -->
            <div class="p-4">
                @if ($products->isEmpty())
                    <div class="py-12 px-4 text-center">
                        <p class="text-sm font-semibold text-[#181816]">Belum ada produk dengan stok tersedia</p>
                        <p class="mt-1 text-xs text-[#5C5C56]">Produk dengan stok lebih dari 0 unit akan otomatis tampil di daftar kasir ini.</p>
                        @if (auth()->user()->role === 'admin')
                            <div class="mt-4">
                                <a href="{{ route('products.index') }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                    <span>Kelola Stok Produk</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div id="pos-product-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($products as $product)
                            @php
                                $isLow = $product->stock <= $product->min_stock;
                            @endphp
                            <article data-product-card="{{ $product->id }}"
                                     data-name="{{ strtolower($product->name) }}"
                                     data-sku="{{ strtolower($product->sku) }}"
                                     data-category-id="{{ $product->category_id }}"
                                     class="flex flex-col justify-between gap-3 rounded-lg border border-[#E3E3DE] bg-white p-3.5 hover:border-[#D0D0C9] transition-colors">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-[11px] font-medium text-[#181816] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-1.5 py-0.5">
                                            {{ $product->sku }}
                                        </span>
                                        <span class="truncate text-[11px] font-medium text-[#5C5C56]">
                                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                                        </span>
                                    </div>

                                    <h2 class="text-sm font-semibold text-[#181816] leading-snug">
                                        {{ $product->name }}
                                    </h2>

                                    <div class="flex items-center justify-between gap-2 pt-0.5">
                                        <span class="text-sm font-semibold text-[#181816] tabular-nums">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>

                                        @if ($isLow)
                                            <span class="inline-flex items-center rounded border border-[#FDE68A] bg-[#FFFBEB] px-2 py-0.5 text-[11px] font-semibold text-[#92400E] tabular-nums">
                                                Stok: {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded border border-[#E3E3DE] bg-[#F1F1ED] px-2 py-0.5 text-[11px] font-medium text-[#5C5C56] tabular-nums">
                                                Stok: {{ $product->stock }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-[#E3E3DE] flex items-center justify-between gap-2">
                                    <span data-cart-status="{{ $product->id }}" class="text-[11px] font-medium text-[#5C5C56] tabular-nums">
                                        Siap dipilih
                                    </span>
                                    <button type="button"
                                            data-add-product="{{ $product->id }}"
                                            class="min-h-[44px] sm:min-h-[36px] inline-flex items-center justify-center gap-1.5 rounded-md border border-[#C5DCD3] bg-[#EAF2EF] px-3 py-1.5 text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white hover:border-[#1B4D3E] disabled:opacity-60 disabled:cursor-not-allowed transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- JS Filter Empty State -->
                    <div id="pos-filter-empty" class="hidden py-12 px-4 text-center">
                        <p class="text-sm font-semibold text-[#181816]">Produk tidak ditemukan</p>
                        <p class="mt-1 text-xs text-[#5C5C56]">Tidak ada produk yang cocok dengan kata kunci atau kategori yang dipilih.</p>
                        <div class="mt-4">
                            <button type="button"
                                    id="pos-reset-filters"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Right 5 Columns: Active Cart & Manual Payment Form -->
        <section aria-label="Keranjang dan Pembayaran" class="lg:col-span-5 lg:sticky lg:top-6 bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
            <form id="pos-transaction-form" action="{{ route('transactions.store') }}" method="POST" novalidate>
                @csrf

                <!-- Cart Header -->
                <div class="px-4 py-3.5 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-[#181816]">Keranjang Transaksi</h2>
                        <p id="pos-cart-summary-label" class="text-xs text-[#5C5C56] tabular-nums mt-0.5">0 item dipilih</p>
                    </div>
                    <button type="button"
                            id="pos-clear-cart"
                            class="hidden rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1.5 text-xs font-medium text-[#5C5C56] hover:border-[#FECACA] hover:bg-[#FEF2F2] hover:text-[#991B1B] transition-colors">
                        Kosongkan
                    </button>
                </div>

                <!-- Cart Items Area -->
                <div class="p-4">
                    <div id="pos-cart-empty" class="rounded-lg border border-dashed border-[#D0D0C9] bg-[#F7F7F5] px-4 py-8 text-center">
                        <p class="text-xs font-semibold text-[#181816]">Belum ada produk dipilih...</p>
                        <p class="mt-1 text-xs text-[#5C5C56]">Klik tombol + Tambah pada daftar produk di sebelah kiri untuk menambahkan ke transaksi.</p>
                    </div>

                    <div id="pos-cart-rows" class="hidden divide-y divide-[#E3E3DE] max-h-80 overflow-y-auto pr-1"></div>

                    @error('items')
                        <p class="mt-2 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Payment Calculation & Manual Input -->
                <div class="border-t border-[#E3E3DE] bg-[#F8F8F6] p-4 space-y-4">
                    <div class="rounded-lg border border-[#E3E3DE] bg-white p-3.5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-[#5C5C56]">
                            <span>Total Unit</span>
                            <span id="pos-total-units" class="font-mono font-medium text-[#181816] tabular-nums">0 unit</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-[#E3E3DE] pt-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#5C5C56]">Grand Total</span>
                            <span id="pos-grand-total" class="text-xl font-bold text-[#181816] tabular-nums">Rp 0</span>
                        </div>
                    </div>

                    <!-- Manual Paid Input -->
                    <div>
                        <label for="pos-paid-input" class="block text-xs font-semibold text-[#181816] mb-1.5">
                            Nominal Dibayar (Rp) <span class="text-[#991B1B]">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 text-xs font-semibold text-[#5C5C56]">Rp</span>
                            <input type="number"
                                   id="pos-paid-input"
                                   name="paid"
                                   min="0"
                                   step="any"
                                   inputmode="numeric"
                                   value="{{ old('paid', '') }}"
                                   placeholder="0"
                                   class="block w-full rounded-lg border {{ $errors->has('paid') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white pl-10 pr-3.5 py-2.5 text-sm font-semibold text-[#181816] tabular-nums placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                        </div>
                        @error('paid')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror

                        <!-- Quick Cash Helpers -->
                        <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                            <button type="button"
                                    data-quick-cash="exact"
                                    class="min-h-[44px] sm:min-h-[36px] rounded-md border border-[#C5DCD3] bg-[#EAF2EF] px-2 py-1.5 text-[11px] font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                Uang Pas
                            </button>
                            <button type="button"
                                    data-quick-cash="10000"
                                    class="min-h-[44px] sm:min-h-[36px] rounded-md border border-[#D0D0C9] bg-white px-2 py-1.5 text-[11px] font-semibold text-[#181816] hover:bg-[#F1F1ED] tabular-nums transition-colors">
                                +Rp 10.000
                            </button>
                            <button type="button"
                                    data-quick-cash="50000"
                                    class="min-h-[44px] sm:min-h-[36px] rounded-md border border-[#D0D0C9] bg-white px-2 py-1.5 text-[11px] font-semibold text-[#181816] hover:bg-[#F1F1ED] tabular-nums transition-colors">
                                +Rp 50.000
                            </button>
                            <button type="button"
                                    data-quick-cash="100000"
                                    class="min-h-[44px] sm:min-h-[36px] rounded-md border border-[#D0D0C9] bg-white px-2 py-1.5 text-[11px] font-semibold text-[#181816] hover:bg-[#F1F1ED] tabular-nums transition-colors">
                                +Rp 100.000
                            </button>
                        </div>
                    </div>

                    <!-- Live Calculated Change & Deficit Alert -->
                    <div id="pos-change-box" class="rounded-lg border border-[#E3E3DE] bg-white px-3.5 py-2.5 flex items-center justify-between text-xs">
                        <span class="font-medium text-[#5C5C56]">Kembalian</span>
                        <span id="pos-change-value" class="text-sm font-bold text-[#181816] tabular-nums">Rp 0</span>
                    </div>

                    <div id="pos-payment-error" class="hidden rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2 text-xs font-medium text-[#991B1B]" role="status">
                        Nominal pembayaran masih kurang dari total transaksi.
                    </div>

                    <!-- Optional Notes -->
                    <div>
                        <label for="pos-notes" class="block text-xs font-semibold text-[#181816] mb-1.5">
                            Catatan (Opsional)
                        </label>
                        <textarea id="pos-notes"
                                  name="notes"
                                  rows="2"
                                  maxlength="255"
                                  placeholder="Catatan transaksi atau nama pelanggan (opsional)..."
                                  class="block w-full rounded-lg border {{ $errors->has('notes') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3 py-2 text-xs text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Action -->
                    <button type="submit"
                            id="pos-submit-btn"
                            disabled
                            class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                        <i class="bi bi-check2-circle"></i>
                        <span id="pos-submit-label">Simpan Transaksi</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const productsList = {{ Js::from($posProducts) }};
    const oldItems = {{ Js::from($oldItems) }};

    const productMap = new Map();
    productsList.forEach((p) => productMap.set(Number(p.id), p));

    // Cart state: array of { product_id, qty }
    const cart = [];
    let selectedCategory = 'all';
    let searchTerm = '';
    let isSubmitting = false;

    const searchInput = document.getElementById('pos-product-search');
    const clearSearchBtn = document.getElementById('pos-clear-search');
    const visibleCountEl = document.getElementById('pos-visible-count');
    const productGridEl = document.getElementById('pos-product-grid');
    const filterEmptyEl = document.getElementById('pos-filter-empty');
    const resetFiltersBtn = document.getElementById('pos-reset-filters');
    const categoryBtns = document.querySelectorAll('[data-category-filter]');
    const productCards = document.querySelectorAll('[data-product-card]');

    const formEl = document.getElementById('pos-transaction-form');
    const cartEmptyEl = document.getElementById('pos-cart-empty');
    const cartRowsEl = document.getElementById('pos-cart-rows');
    const cartSummaryLabelEl = document.getElementById('pos-cart-summary-label');
    const clearCartBtn = document.getElementById('pos-clear-cart');
    const totalUnitsEl = document.getElementById('pos-total-units');
    const grandTotalEl = document.getElementById('pos-grand-total');
    const paidInput = document.getElementById('pos-paid-input');
    const exactCashBtn = document.querySelector('[data-quick-cash="exact"]');
    const quickCashBtns = document.querySelectorAll('[data-quick-cash]');
    const changeBoxEl = document.getElementById('pos-change-box');
    const changeValueEl = document.getElementById('pos-change-value');
    const paymentErrorEl = document.getElementById('pos-payment-error');
    const submitBtn = document.getElementById('pos-submit-btn');
    const submitLabelEl = document.getElementById('pos-submit-label');

    const formatRupiah = (amount) => {
        const value = Math.round(Number(amount) || 0);
        return 'Rp ' + value.toLocaleString('id-ID');
    };

    const escapeHtml = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    const getCartItem = (productId) => cart.find((item) => item.product_id === productId);

    const getCartTotals = () => {
        let total = 0;
        let units = 0;
        let allQtyValid = cart.length > 0;

        cart.forEach((item) => {
            const product = productMap.get(item.product_id);
            if (!product) return;
            const qty = Number(item.qty);
            if (!Number.isInteger(qty) || qty < 1 || qty > product.stock) {
                allQtyValid = false;
            }
            const safeQty = Number.isFinite(qty) && qty > 0 ? qty : 0;
            units += safeQty;
            total += Number(product.price) * safeQty;
        });

        return {
            total: Math.round(total * 100) / 100,
            units,
            allQtyValid,
        };
    };

    const applyCatalogFilters = () => {
        if (!productGridEl) return;

        const query = searchTerm.trim().toLowerCase();
        let visibleCount = 0;

        productCards.forEach((card) => {
            const name = card.getAttribute('data-name') || '';
            const sku = card.getAttribute('data-sku') || '';
            const categoryId = card.getAttribute('data-category-id') || '';

            const matchesCategory = selectedCategory === 'all' || categoryId === String(selectedCategory);
            const matchesSearch = query === '' || name.includes(query) || sku.includes(query);
            const visible = matchesCategory && matchesSearch;

            card.classList.toggle('hidden', !visible);
            if (visible) visibleCount += 1;
        });

        if (visibleCountEl) visibleCountEl.textContent = String(visibleCount);
        if (filterEmptyEl) filterEmptyEl.classList.toggle('hidden', visibleCount > 0);
        if (productGridEl) productGridEl.classList.toggle('hidden', visibleCount === 0);
        if (clearSearchBtn) clearSearchBtn.classList.toggle('hidden', query === '');
    };

    const updateCatalogButtons = () => {
        productCards.forEach((card) => {
            const productId = Number(card.getAttribute('data-product-card'));
            const product = productMap.get(productId);
            if (!product) return;

            const cartItem = getCartItem(productId);
            const inCartQty = cartItem ? (Number(cartItem.qty) || 0) : 0;
            const atMax = inCartQty >= product.stock;

            const statusEl = card.querySelector(`[data-cart-status="${productId}"]`);
            const addBtn = card.querySelector(`[data-add-product="${productId}"]`);

            if (statusEl) {
                if (inCartQty === 0) {
                    statusEl.textContent = 'Siap dipilih';
                    statusEl.className = 'text-[11px] font-medium text-[#5C5C56] tabular-nums';
                } else if (atMax) {
                    statusEl.textContent = `Di keranjang: ${inCartQty} (Maks. stok)`;
                    statusEl.className = 'text-[11px] font-semibold text-[#92400E] tabular-nums';
                } else {
                    statusEl.textContent = `Di keranjang: ${inCartQty} unit`;
                    statusEl.className = 'text-[11px] font-semibold text-[#1B4D3E] tabular-nums';
                }
            }

            if (addBtn) {
                addBtn.disabled = atMax;
                if (atMax) {
                    addBtn.innerHTML = '<span>Stok Maks</span>';
                    addBtn.className = 'min-h-[44px] sm:min-h-[36px] inline-flex items-center justify-center gap-1.5 rounded-md border border-[#FDE68A] bg-[#FFFBEB] px-3 py-1.5 text-xs font-semibold text-[#92400E] opacity-80 cursor-not-allowed';
                } else {
                    addBtn.innerHTML = '<i class="bi bi-plus-lg"></i><span>Tambah</span>';
                    addBtn.className = 'min-h-[44px] sm:min-h-[36px] inline-flex items-center justify-center gap-1.5 rounded-md border border-[#C5DCD3] bg-[#EAF2EF] px-3 py-1.5 text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white hover:border-[#1B4D3E] transition-colors';
                }
            }
        });
    };

    const updatePaymentSummary = () => {
        const { total, units, allQtyValid } = getCartTotals();

        if (cartSummaryLabelEl) {
            cartSummaryLabelEl.textContent = `${cart.length} produk, ${units} unit`;
        }
        if (totalUnitsEl) {
            totalUnitsEl.textContent = `${units.toLocaleString('id-ID')} unit`;
        }
        if (grandTotalEl) {
            grandTotalEl.textContent = formatRupiah(total);
        }
        if (exactCashBtn) {
            exactCashBtn.disabled = cart.length === 0 || total <= 0;
        }

        const rawPaid = paidInput ? paidInput.value.trim() : '';
        const hasPaidInput = rawPaid !== '' && !Number.isNaN(Number(rawPaid));
        const paidVal = hasPaidInput ? Number(rawPaid) : 0;
        const change = Math.round((paidVal - total) * 100) / 100;

        if (cart.length === 0) {
            if (changeBoxEl) {
                changeBoxEl.className = 'rounded-lg border border-[#E3E3DE] bg-white px-3.5 py-2.5 flex items-center justify-between text-xs';
            }
            if (changeValueEl) {
                changeValueEl.className = 'text-sm font-bold text-[#181816] tabular-nums';
                changeValueEl.textContent = 'Rp 0';
            }
            if (paymentErrorEl) paymentErrorEl.classList.add('hidden');
        } else if (hasPaidInput && paidVal >= total) {
            if (changeBoxEl) {
                changeBoxEl.className = 'rounded-lg border border-[#BBF7D0] bg-[#F0FDF4] px-3.5 py-2.5 flex items-center justify-between text-xs text-[#166534]';
            }
            if (changeValueEl) {
                changeValueEl.className = 'text-sm font-bold text-[#166534] tabular-nums';
                changeValueEl.textContent = formatRupiah(change);
            }
            if (paymentErrorEl) paymentErrorEl.classList.add('hidden');
        } else {
            if (changeBoxEl) {
                changeBoxEl.className = 'rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2.5 flex items-center justify-between text-xs text-[#991B1B]';
            }
            if (changeValueEl) {
                changeValueEl.className = 'text-sm font-bold text-[#991B1B] tabular-nums';
                changeValueEl.textContent = 'Rp 0';
            }
            if (paymentErrorEl) {
                const deficit = Math.max(0, total - paidVal);
                paymentErrorEl.textContent = hasPaidInput
                    ? `Nominal dibayar kurang ${formatRupiah(deficit)} dari total transaksi.`
                    : `Masukkan nominal dibayar minimal ${formatRupiah(total)}.`;
                paymentErrorEl.classList.remove('hidden');
            }
        }

        const canSubmit = !isSubmitting && cart.length >= 1 && allQtyValid && hasPaidInput && paidVal >= total;
        if (submitBtn) {
            submitBtn.disabled = !canSubmit;
        }
    };

    const renderCart = () => {
        if (!cartRowsEl || !cartEmptyEl) return;

        const hasItems = cart.length > 0;
        cartEmptyEl.classList.toggle('hidden', hasItems);
        cartRowsEl.classList.toggle('hidden', !hasItems);
        if (clearCartBtn) clearCartBtn.classList.toggle('hidden', !hasItems);

        if (!hasItems) {
            cartRowsEl.innerHTML = '';
            updateCatalogButtons();
            updatePaymentSummary();
            return;
        }

        cartRowsEl.innerHTML = cart.map((item, index) => {
            const product = productMap.get(item.product_id);
            if (!product) return '';

            const qty = item.qty;
            const validQty = Number.isInteger(Number(qty)) ? Number(qty) : 0;
            const subtotal = Number(product.price) * Math.max(0, validQty);
            const atMax = validQty >= product.stock;
            const atMin = validQty <= 1;

            return `
                <div class="py-3 first:pt-0 last:pb-0 space-y-2" data-cart-row="${product.id}">
                    <input type="hidden" name="items[${index}][product_id]" value="${product.id}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#181816] truncate">${escapeHtml(product.name)}</p>
                            <p class="text-[11px] text-[#5C5C56] tabular-nums">
                                <span class="font-mono">${escapeHtml(product.sku)}</span> &bull; ${formatRupiah(product.price)} / unit
                            </p>
                        </div>
                        <button type="button"
                                data-remove-product="${product.id}"
                                aria-label="Hapus ${escapeHtml(product.name)} dari keranjang"
                                class="shrink-0 min-h-[44px] min-w-[44px] sm:min-h-[36px] sm:min-w-[36px] inline-flex items-center justify-center rounded-md p-1.5 text-[#6B6B64] hover:bg-[#FEF2F2] hover:text-[#991B1B] transition-colors">
                            <i class="bi bi-trash text-xs"></i>
                        </button>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <div class="inline-flex items-center rounded-md border border-[#D0D0C9] bg-white">
                            <button type="button"
                                    data-dec-product="${product.id}"
                                    aria-label="Kurangi jumlah ${escapeHtml(product.name)}"
                                    ${atMin ? 'disabled' : ''}
                                    class="h-11 w-11 sm:h-8 sm:w-8 inline-flex items-center justify-center text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] disabled:opacity-40 disabled:cursor-not-allowed rounded-l-md">
                                -
                            </button>
                            <input type="number"
                                   name="items[${index}][qty]"
                                   value="${qty === '' ? '' : validQty}"
                                   min="1"
                                   max="${product.stock}"
                                   data-qty-input="${product.id}"
                                   aria-label="Jumlah ${escapeHtml(product.name)}"
                                   class="h-11 sm:h-8 w-14 border-x border-[#D0D0C9] text-center font-mono text-xs font-semibold text-[#181816] tabular-nums focus:outline-none focus:bg-[#EAF2EF]">
                            <button type="button"
                                    data-inc-product="${product.id}"
                                    aria-label="Tambah jumlah ${escapeHtml(product.name)}"
                                    ${atMax ? 'disabled' : ''}
                                    class="h-11 w-11 sm:h-8 sm:w-8 inline-flex items-center justify-center text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] disabled:opacity-40 disabled:cursor-not-allowed rounded-r-md">
                                +
                            </button>
                        </div>

                        <div class="text-right">
                            <div data-row-subtotal="${product.id}" class="text-xs font-bold text-[#181816] tabular-nums">
                                ${formatRupiah(subtotal)}
                            </div>
                            ${atMax ? `<div class="text-[10px] font-medium text-[#92400E] tabular-nums">Maks. stok (${product.stock})</div>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        updateCatalogButtons();
        updatePaymentSummary();
    };

    const addProductToCart = (productId) => {
        const product = productMap.get(productId);
        if (!product || product.stock <= 0) return;

        const existing = getCartItem(productId);
        if (existing) {
            if (Number(existing.qty) < product.stock) {
                existing.qty = Number(existing.qty) + 1;
            }
        } else {
            cart.push({ product_id: productId, qty: 1 });
        }

        renderCart();
    };

    // Restore old('items') if redirected back after server validation error
    if (Array.isArray(oldItems) && oldItems.length > 0) {
        oldItems.forEach((oldItem) => {
            const product = productMap.get(Number(oldItem.product_id));
            if (!product || product.stock <= 0) return;
            const clampedQty = Math.min(product.stock, Math.max(1, Number(oldItem.qty) || 1));
            const existing = getCartItem(product.id);
            if (existing) {
                existing.qty = Math.min(product.stock, existing.qty + clampedQty);
            } else {
                cart.push({ product_id: product.id, qty: clampedQty });
            }
        });
    }

    // Event bindings: Search & Category Filters
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchTerm = searchInput.value || '';
            applyCatalogFilters();
        });
    }

    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', () => {
            searchTerm = '';
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            applyCatalogFilters();
        });
    }

    categoryBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedCategory = btn.getAttribute('data-category-filter') || 'all';
            categoryBtns.forEach((other) => {
                const isActive = other === btn;
                other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                other.className = isActive
                    ? 'pos-category-btn min-h-[44px] sm:min-h-[36px] rounded-md border border-[#1B4D3E] bg-[#1B4D3E] px-3 py-1.5 text-xs font-semibold text-white transition-colors'
                    : 'pos-category-btn min-h-[44px] sm:min-h-[36px] rounded-md border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-medium text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors';
            });
            applyCatalogFilters();
        });
    });

    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', () => {
            searchTerm = '';
            selectedCategory = 'all';
            if (searchInput) searchInput.value = '';
            const allBtn = document.querySelector('[data-category-filter="all"]');
            if (allBtn) allBtn.click();
            else applyCatalogFilters();
        });
    }

    // Event bindings: Catalog Add Buttons
    if (productGridEl) {
        productGridEl.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-add-product]');
            if (!btn || btn.disabled) return;
            const productId = Number(btn.getAttribute('data-add-product'));
            addProductToCart(productId);
        });
    }

    // Event bindings: Cart Row Controls
    if (cartRowsEl) {
        cartRowsEl.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('[data-remove-product]');
            if (removeBtn) {
                const id = Number(removeBtn.getAttribute('data-remove-product'));
                const idx = cart.findIndex((item) => item.product_id === id);
                if (idx !== -1) {
                    cart.splice(idx, 1);
                    renderCart();
                }
                return;
            }

            const decBtn = e.target.closest('[data-dec-product]');
            if (decBtn) {
                const id = Number(decBtn.getAttribute('data-dec-product'));
                const item = getCartItem(id);
                if (item && Number(item.qty) > 1) {
                    item.qty = Number(item.qty) - 1;
                    renderCart();
                }
                return;
            }

            const incBtn = e.target.closest('[data-inc-product]');
            if (incBtn) {
                const id = Number(incBtn.getAttribute('data-inc-product'));
                const item = getCartItem(id);
                const product = productMap.get(id);
                if (item && product && Number(item.qty) < product.stock) {
                    item.qty = Number(item.qty) + 1;
                    renderCart();
                }
            }
        });

        cartRowsEl.addEventListener('input', (e) => {
            const qtyField = e.target.closest('[data-qty-input]');
            if (!qtyField) return;
            const id = Number(qtyField.getAttribute('data-qty-input'));
            const item = getCartItem(id);
            const product = productMap.get(id);
            if (!item || !product) return;

            const raw = qtyField.value.trim();
            if (raw === '') {
                item.qty = '';
                const subtotalEl = cartRowsEl.querySelector(`[data-row-subtotal="${id}"]`);
                if (subtotalEl) subtotalEl.textContent = formatRupiah(0);
                updatePaymentSummary();
                return;
            }

            let parsed = parseInt(raw, 10);
            if (Number.isNaN(parsed)) parsed = 1;
            if (parsed > product.stock) {
                parsed = product.stock;
                qtyField.value = String(parsed);
            }
            if (parsed < 1) {
                parsed = 1;
                qtyField.value = String(parsed);
            }

            item.qty = parsed;
            const subtotalEl = cartRowsEl.querySelector(`[data-row-subtotal="${id}"]`);
            if (subtotalEl) subtotalEl.textContent = formatRupiah(Number(product.price) * parsed);
            updateCatalogButtons();
            updatePaymentSummary();
        });

        cartRowsEl.addEventListener('change', (e) => {
            const qtyField = e.target.closest('[data-qty-input]');
            if (!qtyField) return;
            const id = Number(qtyField.getAttribute('data-qty-input'));
            const item = getCartItem(id);
            const product = productMap.get(id);
            if (!item || !product) return;

            let parsed = parseInt(qtyField.value, 10);
            if (Number.isNaN(parsed) || parsed < 1) parsed = 1;
            if (parsed > product.stock) parsed = product.stock;
            item.qty = parsed;
            renderCart();
        });
    }

    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', () => {
            cart.length = 0;
            renderCart();
        });
    }

    // Paid Input & Quick Cash
    if (paidInput) {
        paidInput.addEventListener('input', updatePaymentSummary);
    }

    quickCashBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!paidInput) return;
            const mode = btn.getAttribute('data-quick-cash');
            const { total } = getCartTotals();

            if (mode === 'exact') {
                if (total > 0) {
                    paidInput.value = String(Math.round(total * 100) / 100);
                }
            } else {
                const increment = Number(mode) || 0;
                const current = Number(paidInput.value) || 0;
                paidInput.value = String(current + increment);
            }
            updatePaymentSummary();
        });
    });

    // Double-submit guard
    if (formEl) {
        formEl.addEventListener('submit', (e) => {
            const { total, allQtyValid } = getCartTotals();
            const rawPaid = paidInput ? paidInput.value.trim() : '';
            const paidVal = rawPaid === '' ? NaN : Number(rawPaid);

            if (isSubmitting || cart.length < 1 || !allQtyValid || Number.isNaN(paidVal) || paidVal < total) {
                e.preventDefault();
                updatePaymentSummary();
                return;
            }

            isSubmitting = true;
            if (submitBtn) submitBtn.disabled = true;
            if (submitLabelEl) submitLabelEl.textContent = 'Menyimpan Transaksi...';
        });
    }

    applyCatalogFilters();
    renderCart();
});
</script>
@endsection
