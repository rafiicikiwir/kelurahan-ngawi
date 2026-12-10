<?php

namespace Database\Factories;

use App\Models\JenisSurat;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JenisSurat> */
class JenisSuratFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => strtoupper(fake()->unique()->lexify('???')),
            'nama' => fake()->sentence(3),
            'level' => fake()->randomElement(['rt', 'rw', 'kelurahan']),
            'format_ttd' => 'pejabat_penerbit',
            'template' => 'Yang bertanda tangan di bawah ini menerangkan bahwa: {{nama}} (NIK: {{nik}}) adalah penduduk {{rt}}, {{kelurahan}}.',
            'field_tambahan' => null,
            'is_active' => true,
        ];
    }
}
