<?php

namespace Database\Factories;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BeritaFactory extends Factory
{
    protected $model = Berita::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        $title = $faker->sentence(mt_rand(5, 12));

        return [
            'judul' => $title,
            'slug' => Str::slug($title),
            'penulis' => $faker->name(),
            'isi' => $faker->paragraph(mt_rand(3, 6)),
        ];
    }
}
