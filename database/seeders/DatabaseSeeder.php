<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            ProdiSeeder::class,
        ]);

        Mahasiswa::factory(10)->create();
        Dosen::factory(10)->create();
        Matakuliah::factory(10)->create();

        $this->call([
            UserSeeder::class,
        ]);
    }
}
