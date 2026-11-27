@extends('layouts.app')

@section('content')
<<<<<<< HEAD
@php
    $pageRevenue = $transactions->getCollection()->sum('total');
    $pageItemsSold = $transactions->getCollection()->sum(fn($t) => $t->items->sum('qty'));
    $todayStr = now()->format('Y-m-d');
    $weekStartStr = now()->subDays(6)->format('Y-m-d');
    $monthStartStr = now()->startOfMonth()->format('Y-m-d');
@endphp

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Laporan Transaksi Penjualan</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Audit riwayat penjualan per periode tanggal, rincian item terjual, dan unduh dokumen PDF resmi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0 no-print">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                <i class="bi bi-printer text-[#5C5C56]"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('reports.sales.pdf', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>Ekspor PDF</span>
            </a>
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Total Transaksi Terfilter</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#181816] tabular-nums">
                {{ number_format($transactions->total(), 0, ',', '.') }} Struk
            </div>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Omzet (Halaman Ini)</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#1B4D3E] tabular-nums">
                Rp {{ number_format($pageRevenue, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white border border-[#E3E3DE] rounded-lg p-5">
            <span class="text-xs font-medium text-[#5C5C56]">Unit Terjual (Halaman Ini)</span>
            <div class="mt-1.5 text-2xl font-semibold text-[#181816] tabular-nums">
                {{ number_format($pageItemsSold, 0, ',', '.') }} Item
            </div>
        </div>
    </div>

    <!-- Main Report Table Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <!-- Integrated Date Filter & Quick Period Shortcuts -->
        <div class="p-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 no-print">
            <form action="{{ route('reports.sales') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2">
                    <label for="start_date" class="text-xs font-semibold text-[#181816]">Dari</label>
                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="{{ $startDate ?? '' }}"
                           class="rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs text-[#181816] font-mono focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                </div>
                <div class="flex items-center gap-2">
                    <label for="end_date" class="text-xs font-semibold text-[#181816]">Sampai</label>
                    <input type="date"
                           id="end_date"
                           name="end_date"
                           value="{{ $endDate ?? '' }}"
                           class="rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs text-[#181816] font-mono focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                </div>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#181816] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#2F2F2C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                    <i class="bi bi-funnel"></i>
                    <span>Terapkan</span>
                </button>
                @if ($startDate || $endDate)
                    <a href="{{ route('reports.sales') }}"
                       class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-semibold text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors">
                        Reset
=======
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 fw-bold">Laporan Penjualan</h1>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 fw-bold text-primary">Filter Periode Tanggal</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.sales') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate ?? '' }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-amber">
                        <i class="fas fa-filter"></i> Filter Data
                    </button>
                    <a href="{{ route('reports.sales') }}" class="btn btn-secondary">Reset</a>
                    <a href="{{ route('reports.sales.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Ekspor PDF
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                    </a>
                @endif
            </form>

<<<<<<< HEAD
            <!-- Quick Period Shortcut Links -->
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-xs font-medium text-[#5C5C56] mr-1">Periode:</span>
                <a href="{{ route('reports.sales', ['start_date' => $todayStr, 'end_date' => $todayStr]) }}"
                   class="rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $todayStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                    Hari Ini
                </a>
                <a href="{{ route('reports.sales', ['start_date' => $weekStartStr, 'end_date' => $todayStr]) }}"
                   class="rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $weekStartStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                    7 Hari
                </a>
                <a href="{{ route('reports.sales', ['start_date' => $monthStartStr, 'end_date' => $todayStr]) }}"
                   class="rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $monthStartStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('reports.sales') }}"
                   class="rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ (!$startDate && !$endDate) ? 'bg-[#1B4D3E] text-white' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                    Semua
                </a>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-12">No</th>
                        <th class="py-3 px-3">ID Struk</th>
                        <th class="py-3 px-3">Tanggal &amp; Jam</th>
                        <th class="py-3 px-3">Petugas Kasir</th>
                        <th class="py-3 px-3">Rincian Barang Terjual</th>
                        <th class="py-3 pl-3 pr-5 text-right">Total Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($transactions as $key => $transaction)
                        <tr class="hover:bg-[#F8F8F6] transition-colors align-top">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $transactions->firstItem() + $key }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                   class="font-mono text-xs font-semibold text-[#1B4D3E] hover:underline">
                                    #TRX-{{ $transaction->id }}
                                </a>
                            </td>
                            <td class="py-3.5 px-3 font-mono text-[#5C5C56] tabular-nums whitespace-nowrap">
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-3 font-medium text-[#181816]">
                                {{ $transaction->user->name ?? 'Kasir' }}
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($transaction->items as $item)
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-[#F1F1ED] border border-[#E3E3DE] px-2 py-0.5 text-[11px]">
                                            <strong class="font-semibold text-[#181816]">{{ $item->product->name ?? 'Produk' }}</strong>
                                            <span class="font-mono text-[#5C5C56] tabular-nums">{{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </span>
=======
    <!-- Table Transactions -->
    <div class="card mb-4">
        <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Data Transaksi</h6>
            @if($startDate && $endDate)
                <span class="badge bg-info text-dark">Periode: {{ $startDate }} s/d {{ $endDate }}</span>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kasir</th>
                            <th>Total Pembayaran</th>
                            <th>Detail Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $key => $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $key }}</td>
                            <td><strong>#TRX-{{ $transaction->id }}</strong></td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->user->name ?? 'Kasir' }}</td>
                            <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td>
                                <ul class="mb-0 ps-3">
                                    @foreach($transaction->items as $item)
                                        <li>{{ $item->product->name ?? 'Produk' }} ({{ $item->qty }}x @ Rp {{ number_format($item->price, 0, ',', '.') }})</li>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">Tidak ada transaksi pada periode ini</p>
                                <p class="mt-1 text-xs text-[#5C5C56]">Ubah rentang tanggal filter atau klik Semua untuk menampilkan seluruh riwayat penjualan.</p>
                                @if ($startDate || $endDate)
                                    <div class="mt-4">
                                        <a href="{{ route('reports.sales') }}"
                                           class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors">
                                            Tampilkan Semua Transaksi
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E3E3DE] bg-[#F8F8F6] no-print">
                {{ $transactions->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
