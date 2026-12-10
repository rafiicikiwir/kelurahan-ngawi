<?php

namespace Database\Factories;

use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rt>
 */
class RtFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rw_id' => Rw::factory(),
            'nomor' => fake()->unique()->numberBetween(1, 999),
        ];
    }
}
