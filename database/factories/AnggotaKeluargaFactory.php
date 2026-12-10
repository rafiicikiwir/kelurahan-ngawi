<?php

namespace Database\Factories;

use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AnggotaKeluarga> */
class AnggotaKeluargaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kartu_keluarga_id' => KartuKeluarga::factory(),
            'penduduk_id' => Penduduk::factory(),
            'hubungan' => 'anak',
            'tanggal_masuk' => now()->toDateString(),
        ];
    }
}
