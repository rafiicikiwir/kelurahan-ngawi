<?php

namespace Database\Factories;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Surat> */
class SuratFactory extends Factory
{
    public function definition(): array
    {
        $jenisSurat = JenisSurat::factory()->create();

        return [
            'jenis_surat_id' => $jenisSurat->id,
            'level' => $jenisSurat->level,
            'pemohon_id' => Penduduk::factory(),
            'rt_id' => Rt::factory(),
            'keperluan' => fake()->sentence(),
            'data_tambahan' => null,
            'status' => 'menunggu_rt',
            'nomor_surat' => null,
            'tanggal_terbit' => null,
            'verifikasi_token' => Str::random(32),
            'dibuat_oleh' => User::factory(),
            'alasan_tolak' => null,
        ];
    }

    public function terbit(): static
    {
        return $this->state([
            'status' => 'terbit',
            'nomor_surat' => sprintf('%03d/%s/KEL/%s/%d',
                fake()->numberBetween(1, 999),
                strtoupper(fake()->lexify('???')),
                ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][fake()->numberBetween(0, 11)],
                now()->year
            ),
            'tanggal_terbit' => now()->toDateString(),
        ]);
    }

    public function ditolak(): static
    {
        return $this->state([
            'status' => 'ditolak_rt',
            'alasan_tolak' => fake()->sentence(),
        ]);
    }
}
