<?php

namespace Database\Factories;

use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Kelahiran> */
class KelahiranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kartu_keluarga_id' => KartuKeluarga::factory(),
            'penduduk_id' => Penduduk::factory(),
            'ayah_id' => null,
            'ibu_id' => null,
            'anak_ke' => fake()->numberBetween(1, 5),
            'nomor_akta' => fake()->optional()->numerify('AKTA-#####'),
            'dicatat_oleh' => User::factory(),
            'dibatalkan_pada' => null,
            'alasan_batal' => null,
        ];
    }
}
