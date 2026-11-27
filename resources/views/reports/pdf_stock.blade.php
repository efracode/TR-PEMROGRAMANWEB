<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - {{ config('app.name', 'SETAN STORE') }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #181816;
            background-color: #FFFFFF;
            margin: 0;
            padding: 24px;
        }
        .header {
            border-bottom: 2px solid #1B4D3E;
            padding-bottom: 12px;
            margin-bottom: 18px;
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
            color: #5C5C56;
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
        th, td {
            border: 1px solid #E3E3DE;
            padding: 7px 8px;
            font-size: 10.5px;
        }
        th {
            background-color: #F1F1ED;
            text-align: left;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #5C5C56;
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
        <h2>LAPORAN POSISI STOK PRODUK</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%" class="text-center">No</th>
                <th width="16%">SKU</th>
                <th width="34%">Nama Produk</th>
                <th width="18%">Kategori</th>
                <th width="16%" class="text-right">Harga Jual</th>
                <th width="10%" class="text-right">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $key => $product)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'Tanpa Kategori' }}</td>
                    <td class="text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ $product->stock }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>{{ date('d F Y') }}</p>
            <p>Penanggung Jawab Gudang,</p>
            <div class="signature-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>
</body>
</html>
