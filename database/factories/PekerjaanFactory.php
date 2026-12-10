<?php

namespace Database\Factories;

use App\Models\Pekerjaan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pekerjaan>
 */
class PekerjaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenis = fake()->randomElement([
            'Petani/Pekebun',
            'Buruh Tani/Perkebunan',
            'Karyawan Swasta',
            'Wiraswasta',
            'Pedagang',
            'PNS',
            'TNI/Polri',
            'Guru',
            'Buruh Harian Lepas',
            'Mengurus Rumah Tangga',
            'Pelajar/Mahasiswa',
            'Tidak Bekerja',
        ]);

        return [
            'nama' => $jenis.' #'.fake()->unique()->numerify('#####'),
        ];
    }
}
