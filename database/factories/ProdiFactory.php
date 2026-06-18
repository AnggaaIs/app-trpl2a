<?php

namespace Database\Factories;

use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prodi>
 */
class ProdiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_prodi' => $this->faker->word(),
            'jenjang_studi' => $this->faker->randomElement(['D4', 'D3']),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
