<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ config('app.name', 'Toko Kami') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #26221d;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b08d4c;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #766f63;
        }
        .title {
            text-align: center;
            margin-bottom: 15px;
        }
        .title h2 {
            margin: 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #d9d2c1;
        }
        th {
            background-color: #f3ead3;
            color: #5f4a1f;
            padding: 6px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 6px;
            font-size: 11px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            width: 100%;
        }
        .footer table {
            border: none;
        }
        .footer td {
            border: none;
            padding: 0;
        }
        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <!-- Header Nama Toko -->
    <div class="header">
        <h1>{{ config('app.name', 'SI PENJUALAN & STOK TOKO') }}</h1>
        <p>Jl. Raya Utama No. 123, Kota | Telp: (021) 12345678</p>
    </div>

    <!-- Judul Laporan -->
    <div class="title">
        <h2>LAPORAN PENJUALAN</h2>
        @if(isset($startDate) && isset($endDate))
            <p>Periode: {{ $startDate }} s/d {{ $endDate }}</p>
        @else
            <p>Periode: Semua Transaksi</p>
        @endif
    </div>

    <!-- Data Tabel -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No. Transaksi</th>
                <th width="20%">Tanggal</th>
                <th width="15%">Kasir</th>
                <th width="20%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($transactions as $key => $transaction)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td>#TRX-{{ $transaction->id }}</td>
                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $transaction->user->name ?? 'Kasir' }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += $transaction->total; @endphp
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
        @if(count($transactions) > 0)
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Grand Total</th>
                <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- Footer Tanda Tangan & Tanggal -->
    <div class="footer">
        <div class="signature-box">
            <p>Kota, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p>Manager Operasional,</p>
            <div class="signature-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>

</body>
</html>
