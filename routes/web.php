<?php

use Illuminate\Support\Facades\Route;
use App\Models\Barang;

//TUGAS 01
Route::get('/', function () {
    return "hai everyone welcome! nama saya Nafasya, Kelas 11 pplg";
})->name('home');

Route::get('/profil', function () {
    return "Nama: Nafasya <br> Sekolah:smk generasi madani <br> Tempat PKL: mechatron robotic school";
})->name('profil');

Route::get('/tentang-pkl', function () {
    return "Kegiatan PKL saya belajar tentang robotik, belajar tentang pemrograman robot, merakit robot seperti spm nxt brick dan arduino, dn belajar tentang desain mekanik robot yang dapat bergerak dan melakukan tugas lainnya.";
})->name('tentang-pkl');

Route::get('/hitung/{a}/{b}', function ($a, $b) {
    $tambah = $a + $b;
    $kurang = $a - $b;
    $kali = $a * $b;
    $bagi = $b != 0 ? $a / $b : 'Tidak bisa dibagi 0';
    return "<h1>Hitung $a dan $b</h1><p>Penjumlahan: $a + $b = $tambah<br>Pengurangan: $a - $b = $kurang<br>Perkalian: $a x $b = $kali<br>Pembagian: $a : $b = $bagi</p>";
})->where(['a' => '[0-9]+', 'b' => '[0-9]+'])->name('hitung');

Route::get('/salam/{nama?}', function ($nama = 'Tamu') {
    return "Halo, $nama";
})->name('salam');

Route::fallback(function () {
    return "404 - Halaman Tidak Ditemukan!";
});

//TUGAS 02
Route::get('/beranda', function () {
    return view('beranda');
})->name('beranda');

Route::get('/profil-pkl', function () {
    return view('profil');
})->name('profil-pkl');

Route::get('/kegiatan', function () {
    $kegiatans = [
        ['judul' => 'Hari Pertama PKL', 'tanggal' => 'Senin, 05 Oktober 2026', 'deskripsi' => 'Perkenalan tempat PKL, kenalan sama pembimbing, dan belajar ngerakit brick'],
        ['judul' => 'Belajar Merakit Robot dengan modul studio 0.2', 'tanggal' => 'selasa, 06 Oktober 2026', 'deskripsi' => 'Hari ini belajar merakit komponen robot dari awal'],
        ['judul' => 'ngerakit lego education', 'tanggal' => 'Jumat, 08 Oktober 2026', 'deskripsi' => 'project dengan 19 file'],
        ['judul' => 'coding di scratch', 'tanggal' => 'Senin, 10 Oktober 2026', 'deskripsi' => 'buat codingan'],
    ];
    return view('kegiatan', compact('kegiatans'));
})->name('kegiatan');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/barang', function () {
    $barangs = Barang::with('kategori')->get();
    return view('barang', compact('barangs'));
});
Route::get('/barang/create', function () {
    $kategoris = \App\Models\Kategori::all();
    return view('barang_create', compact('kategoris'));
});

Route::post('/barang', function () {
    \App\Models\Barang::create([
        'kode' => request('kode'),
        'nama' => request('nama'),
        'kategori_id' => request('kategori_id'),
        'stok' => request('stok'),
        'harga' => request('harga'),
        'deskripsi' => request('deskripsi'),
    ]);
    return redirect('/barang');
});