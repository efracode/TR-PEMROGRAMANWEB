<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ config('app.name', 'SETAN STORE') }}</title>
    <style>
        body {
<<<<<<< HEAD
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #181816;
            background-color: #FFFFFF;
=======
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #26221d;
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            margin: 0;
            padding: 24px;
        }
        .header {
<<<<<<< HEAD
            border-bottom: 2px solid #1B4D3E;
            padding-bottom: 12px;
            margin-bottom: 18px;
=======
            text-align: center;
            border-bottom: 2px solid #b08d4c;
            padding-bottom: 10px;
            margin-bottom: 20px;
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        }
        .header h1 {
            margin: 0;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            color: #1B4D3E;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
<<<<<<< HEAD
            color: #5C5C56;
=======
            color: #766f63;
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        }
        .meta {
            margin-bottom: 14px;
        }
        .meta h2 {
            margin: 0;
            font-size: 13px;
            font-weight: bold;
            color: #181816;
        }
        .meta p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #5C5C56;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
<<<<<<< HEAD
        th, td {
            border: 1px solid #E3E3DE;
            padding: 7px 8px;
            font-size: 10.5px;
        }
        th {
            background-color: #F1F1ED;
=======
        table, th, td {
            border: 1px solid #d9d2c1;
        }
        th {
            background-color: #f3ead3;
            color: #5f4a1f;
            padding: 6px;
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            text-align: left;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #5C5C56;
        }
        .total-row th {
            background-color: #F8F8F6;
            color: #181816;
            font-size: 10.5px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mono {
            font-family: Courier, monospace;
        }
        .footer {
            margin-top: 28px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
            font-size: 10.5px;
            color: #181816;
        }
        .signature-space {
            height: 56px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name', 'SETAN STORE') }}</h1>
        <p>SETAN STORE (Sokha Efra Teo Arun Nathan) - Dokumen Rekapitulasi Operasional</p>
    </div>

    <div class="meta">
        <h2>LAPORAN TRANSAKSI PENJUALAN</h2>
        @if (isset($startDate) && isset($endDate) && $startDate && $endDate)
            <p>Periode Filter: {{ $startDate }} s/d {{ $endDate }} | Dicetak: {{ date('d/m/Y H:i') }}</p>
        @else
            <p>Periode Filter: Semua Transaksi | Dicetak: {{ date('d/m/Y H:i') }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%" class="text-center">No</th>
                <th width="18%">No. Transaksi</th>
                <th width="22%">Tanggal &amp; Waktu</th>
                <th width="28%">Kasir</th>
                <th width="26%" class="text-right">Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse ($transactions as $key => $transaction)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="mono">#TRX-{{ $transaction->id }}</td>
                    <td class="mono">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->user->name ?? 'Kasir' }}</td>
                    <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                </tr>
                @php $grandTotal += $transaction->total; @endphp
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if (count($transactions) > 0)
            <tfoot>
                <tr class="total-row">
                    <th colspan="4" class="text-right">Grand Total</th>
                    <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <div class="signature-box">
<<<<<<< HEAD
            <p>{{ date('d F Y') }}</p>
            <p>Penanggung Jawab Operasional,</p>
=======
            <p>Kota, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p>Manager Operasional,</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            <div class="signature-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>
</body>
</html>
