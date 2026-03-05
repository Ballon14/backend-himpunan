<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);

        Anggota::factory(20)->create();
        Berita::factory(10)->create();
        ProgramKerja::factory(8)->create();
        Galeri::factory(15)->create();
    }
}
