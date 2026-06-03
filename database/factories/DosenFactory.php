<?php

namespace Database\Factories;

use App\Models\Dosen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dosen>
 */
class DosenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik' => $this->faker->numerify('##################'),
            'nama' => $this->faker->name(),
            'email' => $this->faker->email(),
            'no_telp' => $this->faker->numerify('###########'),
            'prodi' => $this->faker->randomElement([
                'TRPL',
                'MI',
                'TEKOM'
            ]),
            'alamat' => $this->faker->address(),
        ];
    }
}
