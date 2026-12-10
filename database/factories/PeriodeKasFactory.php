<?php

namespace Database\Factories;

use App\Models\Kas;
use App\Models\PeriodeKas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PeriodeKas>
 */
class PeriodeKasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kas_id' => Kas::factory(),
            'tahun' => 2026,
            'bulan' => 10,
            'ditutup_pada' => null,
            'ditutup_oleh' => null,
            'diverifikasi_pada' => null,
            'diverifikasi_oleh' => null,
        ];
    }

    public function ditutup(?User $user = null): static
    {
        return $this->state(fn () => [
            'ditutup_pada' => now(),
            'ditutup_oleh' => $user?->id ?? User::factory(),
        ]);
    }

    public function diverifikasi(?User $user = null): static
    {
        return $this->state(fn () => [
            'ditutup_pada' => now(),
            'ditutup_oleh' => User::factory(),
            'diverifikasi_pada' => now(),
            'diverifikasi_oleh' => $user?->id ?? User::factory(),
        ]);
    }
}
