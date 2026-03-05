<?php

namespace Database\Factories;

use App\Models\ProgramKerja;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramKerjaFactory extends Factory
{
    protected $model = ProgramKerja::class;

    public function definition(): array
    {
        $tanggalMulai = fake()->dateTimeBetween('-3 months', '+3 months');
        $tanggalSelesai = fake()->dateTimeBetween($tanggalMulai, '+6 months');

        return [
            'nama_program' => fake()->randomElement([
                'Webinar Teknologi',
                'Workshop UI/UX Design',
                'Bakti Sosial',
                'Musyawarah Besar',
                'Pelatihan Leadership',
                'Seminar Nasional',
                'Lomba Coding',
                'Study Tour',
                'Pengabdian Masyarakat',
                'Open Recruitment',
                'Gathering Tahunan',
                'Workshop Data Science',
            ]),
            'deskripsi' => fake('id_ID')->paragraphs(3, true),
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status' => fake()->randomElement(['perencanaan', 'berjalan', 'selesai', 'dibatalkan']),
        ];
    }
}
