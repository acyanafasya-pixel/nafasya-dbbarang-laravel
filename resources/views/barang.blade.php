<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
  <h1>Daftar Barang</h1>
<a href="/barang/create" class="btn">+ Tambah Barang</a>

    <table>
        <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr>
        @foreach($barangs as $b)
        <tr>
            <td>{{ $b->kode }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->kategori->nama }}</td>
            <td>{{ $b->stok }}</td>
            <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
</div>
</body>
</html>