<?php

namespace Database\Factories;

use App\Models\KartuKeluarga;
use App\Models\Kematian;
use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Kematian> */
class KematianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'penduduk_id' => Penduduk::factory(),
            'kartu_keluarga_id' => KartuKeluarga::factory(),
            'tanggal_meninggal' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'tempat_meninggal' => fake()->city(),
            'penyebab' => 'Sakit',
            'nomor_akta' => fake()->optional()->numerify('AKTA-KMT-#####'),
            'keterangan' => null,
            'dicatat_oleh' => User::factory(),
            'dibatalkan_pada' => null,
            'alasan_batal' => null,
        ];
    }
}
