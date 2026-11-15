@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Detail Produk</h1>
            <p class="text-muted small mb-0">Informasi spesifikasi dan status stok produk.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="text-muted small">Nama Produk</div>
                    <div class="fs-5 fw-bold text-dark">{{ $product->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Kategori</div>
                    <div class="fs-5"><span class="badge bg-secondary">{{ $product->category->name ?? '-' }}</span></div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Kode SKU</div>
                    <div class="fs-6"><code>{{ $product->sku }}</code></div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Harga Jual</div>
                    <div class="fs-5 fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Stok Tersedia</div>
                    <div class="fs-4 fw-bold {{ $product->stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                        {{ $product->stock }} Unit
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Batas Stok Minimum</div>
                    <div class="fs-5 text-muted">{{ $product->min_stock }} Unit</div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <a href="{{ route('products.stock', $product->id) }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Stok (Restok)
                </a>
                <a href="{{ route('products.stock.history', $product->id) }}" class="btn btn-outline-info">
                    <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Mutasi Stok
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
