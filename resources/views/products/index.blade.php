@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Manajemen Produk &amp; Stok</h1>
            <p class="text-muted small mb-0">Kelola katalog produk, pantau stok terkini, dan lakukan penambahan stok (restok).</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="card shadow-sm mb-4 border-0">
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
    <div class="card shadow-sm border-0">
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
            </div>
        </div>
        @if($products->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex justify-content-end">
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
