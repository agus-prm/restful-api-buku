<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'penerbit' => fake()->company(),
            'tahun_terbit' => fake()->numberBetween(2000, 2025),
            'genre' => fake()->randomElement([
                'Novel',
                'Pendidikan',
                'Teknologi',
                'Sejarah',
                'Komik',
                'Biografi'
            ]),
            'stok' => fake()->numberBetween(1, 50),
        ];
    }
}