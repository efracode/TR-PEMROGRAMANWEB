@extends('layouts.app')

@section('content')
<style>
    .stat-stripe { width: 6px; height: 40px; border-radius: 999px; flex-shrink: 0; }
    .tabnum { font-variant-numeric: tabular-nums; }
    .chip { display: inline-block; min-width: 2.25rem; text-align: center; padding: .2rem .65rem; border-radius: 999px; font-size: .8rem; font-weight: 700; }
    .chip-danger { background: #faf0ef; color: #8f4a48; }
</style>

<div class="container py-3">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Ringkasan penjualan dan stok toko hari ini.</p>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#b08d4c"></span>
                    <div>
                        <div class="small text-muted">Total produk</div>
                        <div class="fs-4 fw-bold tabnum">{{ $totalProducts }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#5e8a72"></span>
                    <div>
                        <div class="small text-muted">Transaksi hari ini</div>
                        <div class="fs-4 fw-bold tabnum">{{ $todayTransactions }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#5f7c94"></span>
                    <div>
                        <div class="small text-muted">Pendapatan hari ini</div>
                        <div class="fs-4 fw-bold tabnum">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-stripe" style="background:#b0615f"></span>
                    <div>
                        <div class="small text-muted">Stok kritis</div>
                        <div class="fs-4 fw-bold tabnum">{{ $criticalStock->count() }} item</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Transaksi terbaru -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">5 Transaksi Terbaru</h2>
                    @if (Route::has('transactions.index'))
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-amber">Lihat Semua</a>
                    @endif
                </div>
                <div class="card-body px-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Waktu</th>
                                    <th>Kasir</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestTransactions as $transaction)
                                <tr>
                                    <td class="tabnum">#{{ $transaction->id }}</td>
                                    <td class="tabnum">{{ $transaction->created_at->format('H:i:s d/m/Y') }}</td>
                                    <td>{{ $transaction->user->name ?? '-' }}</td>
                                    <td class="text-end tabnum fw-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        @if (Route::has('transactions.show'))
                                            <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-ghost py-1 px-3">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok menipis -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h2 class="h6 fw-bold mb-0">Stok Menipis</h2>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($criticalStock as $product)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                            <div class="me-3">
                                <div class="small fw-semibold">{{ $product->name }}</div>
                                <div class="small text-muted">SKU: {{ $product->sku }}</div>
                            </div>
                            <span class="chip chip-danger tabnum">{{ $product->stock }}</span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-4">Semua stok aman.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
