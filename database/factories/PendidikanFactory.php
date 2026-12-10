<?php

namespace Database\Factories;

use App\Models\Pendidikan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pendidikan>
 */
class PendidikanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenjang = fake()->randomElement([
            'Tidak/Belum Sekolah',
            'SD/Sederajat',
            'SMP/Sederajat',
            'SMA/SMK/Sederajat',
            'D3/D4',
            'S1',
            'S2',
            'S3',
        ]);

        return [
            'nama' => $jenjang.' #'.fake()->unique()->numerify('#####'),
        ];
    }
}
