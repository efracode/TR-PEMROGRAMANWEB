@extends('layouts.app')

@section('content')
<<<<<<< HEAD
@php
    $totalUnits = $transaction->items->sum('qty');
@endphp

<div class="max-w-2xl mx-auto space-y-6">
    <!-- Top Document Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 no-print">
        <a href="{{ route('transactions.index') }}"
           class="min-h-[40px] inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Riwayat</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('transactions.create') }}"
               class="min-h-[40px] inline-flex items-center gap-1.5 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-cart-plus"></i>
                <span>Transaksi Baru</span>
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="min-h-[40px] inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-printer"></i>
                <span>Cetak Struk</span>
=======
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="h3 mb-1 fw-bold">Struk Transaksi #{{ $transaction->id }}</h1>
            <p class="text-muted mb-0">Detail pembayaran dan produk yang dibeli.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Riwayat
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Struk
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </button>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Printable Receipt Document -->
    <article class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <!-- Store Header -->
        <header class="px-6 py-5 border-b-2 border-[#1B4D3E] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg font-bold tracking-tight text-[#181816]">{{ config('app.name', 'SETAN STORE') }}</h1>
                <p class="mt-0.5 text-xs text-[#5C5C56]">Sokha Efra Teo Arun Nathan - Struk Bukti Transaksi Penjualan</p>
            </div>
            <div class="sm:text-right">
                <div class="font-mono text-base font-bold text-[#1B4D3E]">#TRX-{{ $transaction->id }}</div>
                <span class="mt-1 inline-flex items-center rounded border border-[#BBF7D0] bg-[#F0FDF4] px-2 py-0.5 text-[11px] font-semibold text-[#166534]">
                    Pembayaran Lunas
                </span>
            </div>
        </header>

        <!-- Transaction Metadata -->
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 px-6 py-4 border-b border-[#E3E3DE] bg-[#F8F8F6] text-xs">
            <div>
                <dt class="text-[#5C5C56]">Nomor Struk</dt>
                <dd class="mt-0.5 font-mono font-semibold text-[#181816]">#TRX-{{ $transaction->id }}</dd>
            </div>
            <div>
                <dt class="text-[#5C5C56]">Tanggal &amp; Jam</dt>
                <dd class="mt-0.5 font-mono font-semibold text-[#181816] tabular-nums">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</dd>
            </div>
            <div>
                <dt class="text-[#5C5C56]">Petugas Kasir</dt>
                <dd class="mt-0.5 font-semibold text-[#181816]">{{ $transaction->user->name ?? 'Kasir' }}</dd>
            </div>
        </dl>

        <!-- Itemized Lines Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-6 pr-3">Produk</th>
                        <th class="py-3 px-3 text-right">Harga</th>
                        <th class="py-3 px-3 text-right">Qty</th>
                        <th class="py-3 pl-3 pr-6 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @foreach ($transaction->items as $item)
                        <tr>
                            <td class="py-3.5 pl-6 pr-3">
                                <div class="font-semibold text-[#181816]">{{ $item->product->name ?? 'Produk' }}</div>
                                <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-[11px] text-[#5C5C56]">
                                    @if ($item->product?->sku)
                                        <span class="font-mono">{{ $item->product->sku }}</span>
                                    @endif
                                    @if ($item->product?->category?->name)
                                        <span>&bull;</span>
                                        <span>{{ $item->product->category->name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-right text-[#5C5C56] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                {{ $item->qty }}
                            </td>
                            <td class="py-3.5 pl-3 pr-6 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals & Notes Summary -->
        <div class="px-6 py-5 border-t border-[#E3E3DE] bg-[#F8F8F6] space-y-4">
            <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between text-[#5C5C56]">
                    <span>Jumlah Barang</span>
                    <span class="font-mono font-medium text-[#181816] tabular-nums">{{ number_format($totalUnits, 0, ',', '.') }} unit</span>
                </div>
                <div class="flex items-center justify-between border-t border-[#E3E3DE] pt-2.5">
                    <span class="text-sm font-semibold text-[#181816]">Total</span>
                    <span class="text-lg font-bold text-[#181816] tabular-nums">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-[#5C5C56]">
                    <span>Nominal Dibayar</span>
                    <span class="font-semibold text-[#181816] tabular-nums">Rp {{ number_format($transaction->paid, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between rounded-md border border-[#BBF7D0] bg-[#F0FDF4] px-3 py-2 text-[#166534]">
                    <span class="font-semibold">Kembalian</span>
                    <span class="font-bold tabular-nums">Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="border-t border-[#E3E3DE] pt-3 text-xs">
                <span class="font-semibold text-[#5C5C56]">Catatan:</span>
                <p class="mt-1 text-[#181816]">{{ $transaction->notes ?: '-' }}</p>
            </div>
        </div>

        <footer class="px-6 py-3.5 border-t border-[#E3E3DE] bg-white text-center text-[11px] text-[#5C5C56]">
            Terima kasih telah berbelanja di {{ config('app.name', 'SETAN STORE') }} (Sokha Efra Teo Arun Nathan). Simpan struk ini sebagai bukti transaksi resmi.
        </footer>
    </article>
</div>
=======
    <div class="card receipt">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold mb-1">{{ config('app.name', 'Sistem Toko') }}</h2>
                <p class="text-muted mb-0">Struk Pembelian</p>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-sm-6"><strong>No. Transaksi:</strong> #{{ $transaction->id }}</div>
                <div class="col-sm-6"><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i:s') }}</div>
                <div class="col-sm-6"><strong>Kasir:</strong> {{ $transaction->user->name ?? '-' }}</div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td class="text-end">Rp {{ number_format((float) $item->price, 2, ',', '.') }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-end">Rp {{ number_format((float) $item->subtotal, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-6 col-lg-5">
                    <dl class="row mb-0">
                        <dt class="col-6">Total</dt>
                        <dd class="col-6 text-end">Rp {{ number_format((float) $transaction->total, 2, ',', '.') }}</dd>
                        <dt class="col-6">Dibayar</dt>
                        <dd class="col-6 text-end">Rp {{ number_format((float) $transaction->paid, 2, ',', '.') }}</dd>
                        <dt class="col-6">Kembalian</dt>
                        <dd class="col-6 text-end fw-bold">Rp {{ number_format((float) $transaction->change, 2, ',', '.') }}</dd>
                    </dl>
                </div>
            </div>

            @if($transaction->notes)
                <p class="mt-3 mb-0"><strong>Catatan:</strong> {{ $transaction->notes }}</p>
            @endif

            <p class="text-center text-muted small mt-4 mb-0">Terima kasih telah berbelanja.</p>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .receipt, .receipt * {
            visibility: visible;
        }

        .receipt {
            position: absolute;
            inset: 0;
            width: 100%;
            box-shadow: none !important;
        }

        .no-print {
            display: none !important;
        }
    }
</style>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
@endsection
