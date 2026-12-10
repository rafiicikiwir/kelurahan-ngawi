<?php

namespace Database\Factories;

use App\Models\Surat;
use App\Models\SuratPersetujuan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SuratPersetujuan> */
class SuratPersetujuanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'surat_id' => Surat::factory(),
            'tahap' => fake()->randomElement(['rt', 'rw', 'verifikasi_admin', 'lurah']),
            'user_id' => User::factory(),
            'keputusan' => 'setuju',
            'catatan' => fake()->optional()->sentence(),
            'diputuskan_pada' => now(),
        ];
    }
}
