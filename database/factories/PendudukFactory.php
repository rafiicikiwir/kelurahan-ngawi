<?php

namespace Database\Factories;

use App\Models\Agama;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\Rt;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Penduduk> */
class PendudukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nik' => fake()->unique()->numerify('################'),
            'nik_status' => 'terbit',
            'nama' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-80 years', '-1 year')->format('Y-m-d'),
            'agama_id' => Agama::factory()->state(['nama' => fake()->unique()->word()]),
            'status_perkawinan' => 'belum kawin',
            'pendidikan_id' => Pendidikan::factory()->state(['nama' => fake()->unique()->word()]),
            'pekerjaan_id' => Pekerjaan::factory()->state(['nama' => fake()->unique()->word()]),
            'rt_id' => Rt::factory(),
            'alamat' => fake()->streetAddress(),
            'status_domisili' => 'tetap',
            'is_active' => true,
        ];
    }

    public function tanpaNik(): static
    {
        return $this->state(['nik' => null, 'nik_status' => 'belum terbit']);
    }
}
