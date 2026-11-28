<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use SoftDeletes, HasFactory; // INI YANG KURANG TADI!

    protected $fillable = ['kategori_id', 'kode', 'nama', 'stok', 'harga', 'deskripsi'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}