<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Kategori;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artikel>
 */
class ArtikelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'judul' => $this->faker->sentence(4),
        'isi' => $this->faker->paragraph(5),
        'gambar' => $this->faker->imageUrl(),
        'status' => $this->faker->boolean(),
        'slug' => Str::slug($this->faker->sentence(4)),
        'id_kategori' => Kategori::inRandomOrder()->first()?->id ?? Kategori::factory(),
    ];
}
}
