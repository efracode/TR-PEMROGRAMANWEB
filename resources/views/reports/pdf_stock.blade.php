<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - {{ config('app.name', 'SETAN STORE') }}</title>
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
<<<<<<< HEAD
            <p>{{ date('d F Y') }}</p>
            <p>Penanggung Jawab Gudang,</p>
=======
            <p>Kota, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p>Kepala Gudang,</p>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            <div class="signature-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>
</body>
</html>
