@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Riwayat Mutasi Stok</h1>
            <p class="text-muted small mb-0">Log seluruh aktivitas stok masuk dan keluar untuk: <strong>{{ $product->name }}</strong> (SKU: <code>{{ $product->sku }}</code>)</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Produk
            </a>
            <a href="{{ route('products.stock', $product->id) }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i> Restok Produk Ini
            </a>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-primary border-4">
                <div class="card-body">
                    <span class="text-muted small">Total Stok Saat Ini</span>
                    <h3 class="fw-bold mb-0 {{ $product->stock <= $product->min_stock ? 'text-danger' : 'text-primary' }}">{{ $product->stock }} Unit</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body">
                    <span class="text-muted small">Batas Stok Minimum</span>
                    <h3 class="fw-bold mb-0 text-warning">{{ $product->min_stock }} Unit</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-info border-4">
                <div class="card-body">
                    <span class="text-muted small">Kategori</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ $product->category->name ?? '-' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-1"></i> Log Aktivitas Stok</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th>Tanggal &amp; Waktu</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Jumlah (Qty)</th>
                            <th>Petugas / User</th>
                            <th>Keterangan / Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr>
                                <td class="ps-3 text-muted">{{ $logs->firstItem() + $index }}</td>
                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="text-center">
                                    @if($log->type === 'in')
                                        <span class="badge bg-success"><i class="bi bi-arrow-down-left me-1"></i> Masuk (In)</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-arrow-up-right me-1"></i> Keluar (Out)</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold fs-6 {{ $log->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $log->type === 'in' ? '+' : '-' }}{{ $log->qty }}
                                </td>
                                <td><i class="bi bi-person me-1 text-muted"></i>{{ $log->user->name ?? 'Sistem' }}</td>
                                <td class="text-muted">{{ $log->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Belum ada catatan mutasi stok untuk produk ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex justify-content-end">
                    {{ $logs->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
