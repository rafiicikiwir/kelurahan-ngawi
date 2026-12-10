<?php

namespace Database\Factories;

use App\Models\Rw;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rw>
 */
class RwFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nomor' => fake()->unique()->numberBetween(1, 999),
        ];
    }
}
