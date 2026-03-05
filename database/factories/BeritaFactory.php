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
        $judul = fake('id_ID')->sentence(6);
        $status = fake()->randomElement(['draft', 'published']);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul) . '-' . Str::random(5),
            'isi' => '<p>' . implode('</p><p>', fake('id_ID')->paragraphs(5)) . '</p>',
            'thumbnail' => null,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-6 months', 'now') : null,
            'status' => $status,
        ];
    }
}
