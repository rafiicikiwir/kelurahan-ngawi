<?php

namespace Database\Factories;

use App\Models\KartuKeluarga;
use App\Models\Rt;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<KartuKeluarga> */
class KartuKeluargaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'no_kk' => fake()->unique()->numerify('################'),
            'status_kk' => 'kelurahan',
            'rt_id' => Rt::factory(),
            'alamat_tinggal' => fake()->address(),
            'is_active' => true,
        ];
    }

    public function luarKelurahan(): static
    {
        return $this->state(['status_kk' => 'luar kelurahan', 'alamat_asal' => fake()->address()]);
    }
}
