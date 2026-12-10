<?php

namespace Database\Factories;

use App\Models\KategoriKeuangan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriKeuangan>
 */
class KategoriKeuanganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'jenis' => fake()->randomElement(['masuk', 'keluar']),
            'nama' => fake()->words(2, true),
        ];
    }

    public function masuk(): static
    {
        return $this->state(['jenis' => 'masuk']);
    }

    public function keluar(): static
    {
        return $this->state(['jenis' => 'keluar']);
    }
}
