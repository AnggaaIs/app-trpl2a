<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prodi::firstOrCreate(
            ['nama_prodi' => 'TRPL', 'jenjang_studi' => 'D4'],
            ['keterangan' => 'Prodi D4 TRPL di jurusan TI'],
        );

        Prodi::firstOrCreate(
            ['nama_prodi' => 'Manajemen Informatika', 'jenjang_studi' => 'D3'],
            ['keterangan' => 'Prodi D3 MI di jurusan TI'],
        );

        Prodi::firstOrCreate(
            ['nama_prodi' => 'Teknik Komputer', 'jenjang_studi' => 'D3'],
            ['keterangan' => 'Prodi D3 TEKOM di jurusan TI'],
        );
    }
}
