@extends('layouts.app')

@section('content')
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
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 receipt">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold mb-1">{{ config('app.name', 'Sistem Toko') }}</h2>
                <p class="text-muted mb-0">Struk Pembelian</p>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-sm-6"><strong>No. Transaksi:</strong> #{{ $transaction->id }}</div>
                <div class="col-sm-6"><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i:s') }}</div>
                <div class="col-sm-6"><strong>Kasir:</strong> {{ $transaction->user->name }}</div>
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
@endsection
