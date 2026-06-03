<?php

namespace Database\Factories;

use App\Models\Ruangan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ruangan>
 */
class RuanganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_ruangan' => $this->faker->bothify('ANGGA-######'),
            'nama_ruangan' => $this->faker->word(),
            'gedung' => $this->faker->word(),
            'lantai' => $this->faker->numberBetween(1, 5),
            'kapasitas' => $this->faker->numberBetween(10, 100),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
