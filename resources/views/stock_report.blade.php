@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Laporan Stok Produk</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Stok Saat Ini</h6>
<<<<<<< HEAD
            <button onclick="window.print()" class="btn btn-sm btn-secondary">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
=======
            <div>
                <a href="{{ route('reports.stock.pdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf"></i> Ekspor PDF
                </a>
                <button onclick="window.print()" class="btn btn-sm btn-secondary">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
>>>>>>> 2abb0af (override ntn)
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok Terkini</th>
                            <th>Min. Stok</th>
                            <th>Status Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $key => $product)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><strong>{{ $product->sku }}</strong></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                <strong class="{{ $product->stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                                    {{ $product->stock }}
                                </strong>
                            </td>
                            <td>{{ $product->min_stock }}</td>
                            <td>
                                @if($product->stock <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="badge bg-warning text-dark">Stok Kritis</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
