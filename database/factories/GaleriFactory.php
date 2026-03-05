<?php

namespace Database\Factories;

use App\Models\Galeri;
use Illuminate\Database\Eloquent\Factories\Factory;

class GaleriFactory extends Factory
{
    protected $model = Galeri::class;

    public function definition(): array
    {
        return [
            'judul' => fake('id_ID')->sentence(4),
            'foto' => 'galeri/fotos/placeholder.jpg',
            'kategori' => fake()->randomElement([
                'Kegiatan',
                'Seminar',
                'Workshop',
                'Lomba',
                'Sosial',
                'Gathering',
            ]),
            'tanggal' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
