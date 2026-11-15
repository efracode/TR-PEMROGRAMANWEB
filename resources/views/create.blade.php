<!-- CUMA UJI COBA -- GANTI UI FULL SAJA  -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
</head>
<body>
    <h1>Tambah Produk</h1>

    @if ($errors->any())
        <ul style="color: red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <p>
            <label>Kategori</label><br>
            <select name="category_id">
                <option value="">-- pilih --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Nama</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </p>

        <p>
            <label>SKU</label><br>
            <input type="text" name="sku" value="{{ old('sku') }}">
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}">
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stock" value="{{ old('stock', 0) }}">
        </p>

        <p>
            <label>Stok Minimum</label><br>
            <input type="number" name="min_stock" value="{{ old('min_stock', 0) }}">
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('products.index') }}">Batal</a>
    </form>
</body>
</html>