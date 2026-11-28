<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<div class="container">
    <h1>Tambah Barang</h1>
    <form action="/barang" method="POST">
        @csrf
      <label>Kode</label><br>
<input type="text" name="kode"><br><br>

<label>Nama</label><br>
<input type="text" name="nama"><br><br>

<label>Kategori</label><br>
<select name="kategori_id">
    @foreach($kategoris as $k)
        <option value="{{ $k->id }}">{{ $k->nama }}</option>
    @endforeach
</select><br><br>

<label>Stok</label><br>
<input type="number" name="stok"><br><br>

<label>Harga</label><br>
<input type="number" name="harga"><br><br>

<label>Deskripsi</label><br>
<textarea name="deskripsi"></textarea><br><br>

        <button type="submit" class="btn">Simpan</button>
    </form>
    <br><a href="/barang" class="btn btn-back">Kembali</a>
</div>