<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriSeeder::class);
        Barang::factory(30)->create();
    }
}