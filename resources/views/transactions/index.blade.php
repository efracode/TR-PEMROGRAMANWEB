@extends('layouts.app')

@section('content')
<<<<<<< HEAD
@php
    $isAdmin = auth()->user()?->role === 'admin';
    $todayStr = now()->format('Y-m-d');
    $weekStartStr = now()->subDays(6)->format('Y-m-d');
    $monthStartStr = now()->startOfMonth()->format('Y-m-d');
    $pageRevenue = $transactions->getCollection()->sum('total');
@endphp

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Riwayat Transaksi Penjualan</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">
                {{ $isAdmin ? 'Seluruh daftar struk transaksi penjualan toko berdasarkan periode tanggal.' : 'Daftar struk transaksi penjualan yang Anda catat pada kasir.' }}
            </p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('transactions.create') }}"
               class="min-h-[44px] sm:min-h-[38px] inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-cart-plus"></i>
                <span>Catat Transaksi Baru</span>
            </a>
        </div>
    </div>

    <!-- Main History Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <!-- Date Range Filter & Quick Presets -->
        <div class="p-4 border-b border-[#E3E3DE] bg-[#F8F8F6] space-y-3">
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2">
                        <label for="start_date" class="text-xs font-semibold text-[#5C5C56]">Dari</label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ $startDate ?? '' }}"
                               class="rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs text-[#181816] font-mono focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                    </div>
                    <div class="flex items-center gap-2">
                        <label for="end_date" class="text-xs font-semibold text-[#5C5C56]">Sampai</label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ $endDate ?? '' }}"
                               class="rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs text-[#181816] font-mono focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                    </div>
                    <button type="submit"
                            class="min-h-[36px] inline-flex items-center gap-1.5 rounded-lg bg-[#181816] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#2F2F2C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                        <i class="bi bi-funnel"></i>
                        <span>Terapkan</span>
                    </button>
                    @if ($startDate || $endDate)
                        <a href="{{ route('transactions.index') }}"
                           class="min-h-[36px] inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3 py-1.5 text-xs font-semibold text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors">
                            Reset
                        </a>
                    @endif
                </form>

                <!-- Quick Presets -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold text-[#6B6B64] mr-1">Periode:</span>
                    <a href="{{ route('transactions.index', ['start_date' => $todayStr, 'end_date' => $todayStr]) }}"
                       class="min-h-[34px] inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $todayStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white border border-[#1B4D3E]' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('transactions.index', ['start_date' => $weekStartStr, 'end_date' => $todayStr]) }}"
                       class="min-h-[34px] inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $weekStartStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white border border-[#1B4D3E]' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                        7 Hari
                    </a>
                    <a href="{{ route('transactions.index', ['start_date' => $monthStartStr, 'end_date' => $todayStr]) }}"
                       class="min-h-[34px] inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ ($startDate === $monthStartStr && $endDate === $todayStr) ? 'bg-[#1B4D3E] text-white border border-[#1B4D3E]' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                        Bulan Ini
                    </a>
                    <a href="{{ route('transactions.index') }}"
                       class="min-h-[34px] inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ (!$startDate && !$endDate) ? 'bg-[#1B4D3E] text-white border border-[#1B4D3E]' : 'bg-white border border-[#D0D0C9] text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816]' }}">
                        Semua
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#E3E3DE] text-xs text-[#5C5C56]">
                <span class="tabular-nums">
                    Total ditemukan: <strong class="font-semibold text-[#181816]">{{ number_format($transactions->total(), 0, ',', '.') }}</strong> transaksi
                </span>
                <span class="tabular-nums">
                    Akumulasi halaman ini: <strong class="font-semibold text-[#1B4D3E]">Rp {{ number_format($pageRevenue, 0, ',', '.') }}</strong>
                </span>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-12">No</th>
                        <th class="py-3 px-3">No. Transaksi</th>
                        <th class="py-3 px-3">Tanggal &amp; Jam</th>
                        <th class="py-3 px-3">Kasir</th>
                        <th class="py-3 px-3 text-right">Jumlah Item</th>
                        <th class="py-3 px-3 text-right">Total</th>
                        <th class="py-3 px-3 text-right">Dibayar</th>
                        <th class="py-3 px-3 text-right">Kembalian</th>
                        <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($transactions as $index => $transaction)
                        @php
                            $itemUnits = $transaction->items->sum('qty');
                        @endphp
                        <tr class="hover:bg-[#F8F8F6] transition-colors">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $transactions->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                   class="inline-flex items-center rounded border border-[#C5DCD3] bg-[#EAF2EF] px-2 py-0.5 font-mono text-xs font-semibold text-[#1B4D3E] hover:bg-[#1B4D3E] hover:text-white transition-colors">
                                    #TRX-{{ $transaction->id }}
                                </a>
                            </td>
                            <td class="py-3.5 px-3 font-mono text-[#5C5C56] tabular-nums whitespace-nowrap">
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-3 font-medium text-[#181816] whitespace-nowrap">
                                {{ $transaction->user->name ?? 'Kasir' }}
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono text-[#181816] tabular-nums whitespace-nowrap">
                                {{ number_format($itemUnits, 0, ',', '.') }} item
                            </td>
                            <td class="py-3.5 px-3 text-right font-semibold text-[#181816] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-right text-[#5C5C56] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($transaction->paid, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-right text-[#166534] font-medium tabular-nums whitespace-nowrap">
                                Rp {{ number_format($transaction->change, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                   class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1.5 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                    <i class="bi bi-receipt"></i>
                                    <span>Lihat Struk</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">
                                    @if ($startDate || $endDate)
                                        Tidak ada transaksi pada periode ini
                                    @else
                                        Belum ada riwayat transaksi
                                    @endif
                                </p>
                                <p class="mt-1 text-xs text-[#5C5C56]">
                                    @if ($startDate || $endDate)
                                        Ubah rentang tanggal atau reset filter untuk melihat seluruh transaksi yang tersedia.
                                    @else
                                        Catat transaksi penjualan pertama untuk melihat riwayat dan struknya di halaman ini.
                                    @endif
                                </p>
                                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                                    @if ($startDate || $endDate)
                                        <a href="{{ route('transactions.index') }}"
                                           class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors">
                                            Tampilkan Semua
                                        </a>
                                    @endif
                                    <a href="{{ route('transactions.create') }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                        <i class="bi bi-cart-plus"></i>
                                        <span>Catat Transaksi Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E3E3DE] bg-[#F8F8F6]">
                {{ $transactions->withQueryString()->links() }}
=======
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Riwayat Transaksi</h1>
            <p class="text-muted mb-0">Lihat transaksi dan cetak kembali struk.</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn btn-amber">
            <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('transactions.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Dari tanggal</label>
                    <input id="start_date" name="start_date" type="date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Sampai tanggal</label>
                    <input id="end_date" name="end_date" type="date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['start_date', 'end_date']))
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Kembalian</th>
                            <th class="text-end pe-3">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="ps-3 fw-semibold">#{{ $transaction->id }}</td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->user->name }}</td>
                                <td class="text-end">Rp {{ number_format((float) $transaction->total, 2, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format((float) $transaction->paid, 2, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format((float) $transaction->change, 2, ',', '.') }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-receipt me-1"></i> Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada transaksi pada rentang tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transactions->hasPages())
            <div class="card-footer bg-white">
                {{ $transactions->links() }}
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </div>
        @endif
    </div>
</div>
@endsection
