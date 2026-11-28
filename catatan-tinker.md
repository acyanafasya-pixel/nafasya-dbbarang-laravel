> Cek Jumlah Data Awal
Barang::count();
Hasil: = 30
Keterangan: Setelah seeding, data ada 30

1. CREATE
Barang::create(['kategori_id'=>1,'kode'=>'BRG-9999','nama'=>'Laptop Test','stok'=>10,'harga'=>5000000,'deskripsi'=>'coba']);
Hasil: Berhasil, data baru Laptop Test masuk

2. FIND - Cek 1 
DataBarang::find(1);
Hasil: Berhasil menemukan data barang pertama
3. WHERE - Cek Stok > 50
Barang::where('stok','>',50)->get();
Hasil: Menampilkan barang yang stoknya di atas 50
4. DELETE - Hapus id 2
Barang::find(2)->delete();
Hasil: Data id 2 hilang dari halaman /barang
5. SoftDeletes - Cek yang Kehapus
Barang::withTrashed()->find(2);
Hasil: Data masih ada, tapi kolom deleted_at terisi
Kesimpulan: SoftDeletes berhasil, data yang dihapus hanya disembunyikan, tidak hilang permanen.