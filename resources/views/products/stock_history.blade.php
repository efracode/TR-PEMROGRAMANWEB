@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
<<<<<<< HEAD
            <div class="flex items-center gap-2 text-xs font-medium text-[#5C5C56] mb-1">
                <a href="{{ route('products.index') }}" class="hover:text-[#1B4D3E] hover:underline">Katalog Produk</a>
                <span>/</span>
                <span class="font-mono font-semibold text-[#181816]">{{ $product->sku }}</span>
                <span>/</span>
                <span class="text-[#181816]">Ledger Mutasi</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Ledger Mutasi Stok: {{ $product->name }}</h1>
=======
            <h1 class="h3 mb-1 fw-bold">Riwayat Mutasi Stok</h1>
            <p class="text-muted small mb-0">Log seluruh aktivitas stok masuk dan keluar untuk: <strong>{{ $product->name }}</strong> (SKU: <code>{{ $product->sku }}</code>)</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Katalog</span>
            </a>
            <a href="{{ route('products.stock', $product->id) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Input Stok Masuk</span>
            </a>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Product Context Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Saldo Stok Saat Ini</span>
            <div class="mt-1.5 text-2xl font-semibold font-mono tabular-nums {{ $product->stock <= 0 ? 'text-[#991B1B]' : ($product->stock <= $product->min_stock ? 'text-[#92400E]' : 'text-[#181816]') }}">
                {{ $product->stock }} <span class="text-xs font-sans font-normal text-[#5C5C56]">Unit</span>
            </div>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Ambang Batas Minimum</span>
            <div class="mt-1.5 text-2xl font-semibold font-mono text-[#181816] tabular-nums">
                {{ $product->min_stock }} <span class="text-xs font-sans font-normal text-[#5C5C56]">Unit</span>
            </div>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Klasifikasi &amp; SKU</span>
            <div class="mt-1.5 text-base font-semibold text-[#181816]">{{ $product->category->name ?? '-' }}</div>
            <span class="mt-1 inline-block font-mono text-xs font-medium text-[#181816] bg-[#F1F1ED] border border-[#E3E3DE] rounded px-1.5 py-0.5">{{ $product->sku }}</span>
        </div>
    </div>

    <!-- Logs Table Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-[#181816]">Jurnal Pergerakan Barang (In / Out)</h2>
                <p class="text-xs text-[#5C5C56] mt-0.5">Rekaman kronologis penambahan stok supplier dan pengurangan penjualan.</p>
            </div>
            <span class="rounded-md bg-[#F1F1ED] border border-[#E3E3DE] px-2.5 py-1 text-xs font-semibold text-[#181816] tabular-nums">
                {{ $logs->total() }} aktivitas
            </span>
=======
    <!-- Summary Card -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-start border-primary border-4">
                <div class="card-body">
                    <span class="text-muted small">Total Stok Saat Ini</span>
                    <h3 class="fw-bold mb-0 {{ $product->stock <= $product->min_stock ? 'text-danger' : 'text-primary' }}">{{ $product->stock }} Unit</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-warning border-4">
                <div class="card-body">
                    <span class="text-muted small">Batas Stok Minimum</span>
                    <h3 class="fw-bold mb-0 text-warning">{{ $product->min_stock }} Unit</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-info border-4">
                <div class="card-body">
                    <span class="text-muted small">Kategori</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ $product->category->name ?? '-' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="card">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-1"></i> Log Aktivitas Stok</h6>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-12">No</th>
                        <th class="py-3 px-3">Timestamp</th>
                        <th class="py-3 px-3">Jenis Mutasi</th>
                        <th class="py-3 px-3 text-right">Kuantitas</th>
                        <th class="py-3 px-3">Petugas Pencatat</th>
                        <th class="py-3 pl-3 pr-5">Keterangan / Referensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($logs as $index => $log)
                        <tr class="hover:bg-[#F8F8F6] transition-colors">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $logs->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-3 font-mono text-[#5C5C56] tabular-nums whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if ($log->type === 'in')
                                    <span class="inline-flex items-center rounded-md bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] px-2.5 py-0.5 text-xs font-semibold">
                                        Stok Masuk (IN)
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] px-2.5 py-0.5 text-xs font-semibold">
                                        Stok Keluar (OUT)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono text-sm font-semibold tabular-nums {{ $log->type === 'in' ? 'text-[#166534]' : 'text-[#991B1B]' }}">
                                {{ $log->type === 'in' ? '+' : '-' }}{{ $log->qty }}
                            </td>
                            <td class="py-3.5 px-3 font-medium text-[#181816]">
                                {{ $log->user->name ?? 'Sistem' }}
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-[#5C5C56]">
                                {{ $log->notes ?: 'Tanpa keterangan tambahan' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">Belum ada riwayat mutasi stok</p>
                                <p class="mt-1 text-xs text-[#5C5C56]">Setiap penambahan restok atau penjualan produk ini akan tercatat otomatis di sini.</p>
                                <div class="mt-4">
                                    <a href="{{ route('products.stock', $product->id) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Catat Restok Pertama</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E3E3DE] bg-[#F8F8F6]">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
