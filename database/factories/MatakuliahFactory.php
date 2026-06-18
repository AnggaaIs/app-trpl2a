<?php

namespace Database\Factories;

use App\Models\Matakuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matakuliah>
 */
class MatakuliahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_matakuliah' => $this->faker->unique()->bothify('RPL-###'),
            'nama_matakuliah' => $this->faker->sentence(3),
            'semester' => $this->faker->numberBetween(1, 8),
            'jenis_matakuliah' => $this->faker->randomElement(['Teori', 'Praktek']),
            'sks' => $this->faker->numberBetween(1, 4),
            'jam' => $this->faker->numberBetween(1, 4),
            'keterangan' => $this->faker->paragraph(),
        ];
    }
}
