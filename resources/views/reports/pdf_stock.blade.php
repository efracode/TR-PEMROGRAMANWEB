<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - {{ config('app.name', 'Toko Kami') }}</title>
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
        <h2>LAPORAN STOK PRODUK TERKINI</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>

    <!-- Data Tabel -->
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">SKU</th>
                <th width="35%">Nama Produk</th>
                <th width="20%">Kategori</th>
                <th width="12%" class="text-right">Harga</th>
                <th width="13%" class="text-center">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $key => $product)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                <td class="text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="text-center">{{ $product->stock }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer Tanda Tangan & Tanggal -->
    <div class="footer">
        <div class="signature-box">
            <p>Kota, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p>Kepala Gudang,</p>
            <div class="signature-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>

</body>
</html>
