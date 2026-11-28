<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Kategori;

class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->first()->id,
            'kode' => 'BRG-' . $this->faker->unique()->numberBetween(1000, 9999),
            'nama' => $this->faker->words(3, true),
            'stok' => $this->faker->numberBetween(1, 100),
            'harga' => $this->faker->numberBetween(10000, 5000000),
            'deskripsi' => $this->faker->sentence(),
        ];
    }
}