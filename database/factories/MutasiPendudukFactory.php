<?php

namespace Database\Factories;

use App\Models\Mutasi;
use App\Models\MutasiPenduduk;
use App\Models\Penduduk;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MutasiPenduduk> */
class MutasiPendudukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mutasi_id' => Mutasi::factory(),
            'penduduk_id' => Penduduk::factory(),
        ];
    }
}
