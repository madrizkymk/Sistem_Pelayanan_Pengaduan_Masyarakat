<?php

namespace Database\Factories;

use App\Models\Pelapor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelapor>
 */
class PelaporFactory extends Factory
{
    protected $model = Pelapor::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'no_hp' => $this->faker->phoneNumber(),
            'alamat' => $this->faker->address(),
        ];
    }
}
