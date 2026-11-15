@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Tambah Stok (Restok)</h1>
            <p class="text-muted small mb-0">Input penambahan stok masuk untuk produk ini.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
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
            </div>

            <form action="{{ route('products.stock.store', $product->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="qty" class="form-label fw-semibold">Jumlah Stok Masuk <span class="text-danger">*</span></label>
                    <input type="number" name="qty" id="qty" class="form-control form-control-lg @error('qty') is-invalid @enderror" value="{{ old('qty', 1) }}" min="1" required autofocus>
                    @error('qty')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label fw-semibold">Catatan / Keterangan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Pembelian dari Supplier X, Faktur #12345...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg" onclick="this.disabled=true; this.form.submit();">
                        <i class="bi bi-plus-circle me-1"></i> Simpan Stok Masuk
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
