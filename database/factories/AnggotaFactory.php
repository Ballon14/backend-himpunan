<?php

namespace Database\Factories;

use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnggotaFactory extends Factory
{
    protected $model = Anggota::class;

    public function definition(): array
    {
        $jabatanOptions = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Koordinator Divisi', 'Anggota', null];

        return [
            'nama' => fake('id_ID')->name(),
            'nim' => fake()->unique()->numerify('##########'),
            'jurusan' => fake()->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Teknik Elektro',
                'Teknik Mesin',
                'Teknik Sipil',
                'Manajemen',
                'Akuntansi',
            ]),
            'angkatan' => (string) fake()->numberBetween(2020, 2025),
            'jabatan' => fake()->randomElement($jabatanOptions),
            'status_aktif' => fake()->boolean(85),
        ];
    }
}
