<?php

namespace Database\Factories;

use App\Models\KartuKeluarga;
use App\Models\Mutasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Mutasi> */
class MutasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'jenis' => fake()->randomElement(['pindah_datang', 'pindah_keluar']),
            'kartu_keluarga_id' => KartuKeluarga::factory(),
            'tanggal_mutasi' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'alamat_lama' => fake()->address(),
            'alamat_baru' => fake()->address(),
            'alasan' => 'Pekerjaan',
            'nomor_surat_pindah' => fake()->optional()->numerify('SKP-#####'),
            'dicatat_oleh' => User::factory(),
            'dibatalkan_pada' => null,
            'alasan_batal' => null,
        ];
    }
}
