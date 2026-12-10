<?php

namespace Database\Factories;

use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransaksiKeuangan>
 */
class TransaksiKeuanganFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['masuk', 'keluar']);

        return [
            'kas_id' => Kas::factory(),
            'tanggal' => fake()->date(),
            'jenis' => $jenis,
            'kategori_id' => KategoriKeuangan::factory()->state(['jenis' => $jenis]),
            'nominal' => fake()->numberBetween(10000, 500000),
            'keterangan' => fake()->sentence(),
            'bukti_path' => null,
            'status' => 'valid',
            'alasan_void' => null,
            'dibuat_oleh' => User::factory(),
        ];
    }

    public function masuk(): static
    {
        return $this->state(fn () => [
            'jenis' => 'masuk',
            'kategori_id' => KategoriKeuangan::factory()->masuk(),
        ]);
    }

    public function keluar(): static
    {
        return $this->state(fn () => [
            'jenis' => 'keluar',
            'kategori_id' => KategoriKeuangan::factory()->keluar(),
        ]);
    }

    public function void(?string $alasan = 'Pembatalan transaksi'): static
    {
        return $this->state([
            'status' => 'void',
            'alasan_void' => $alasan,
        ]);
    }
}
