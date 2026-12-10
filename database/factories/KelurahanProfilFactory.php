<?php

namespace Database\Factories;

use App\Models\KelurahanProfil;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KelurahanProfil>
 */
class KelurahanProfilFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Kelurahan '.fake()->unique()->city(),
            'kode' => '35.21.'.fake()->unique()->numerify('##.##'),
            'alamat' => fake()->address(),
            'nama_lurah' => fake()->name(),
            'nip_lurah' => fake()->unique()->numerify('##################'),
            'logo_path' => null,
        ];
    }
}
