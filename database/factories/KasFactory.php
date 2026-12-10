<?php

namespace Database\Factories;

use App\Models\Kas;
use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kas>
 */
class KasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'level' => 'kelurahan',
            'rt_id' => null,
            'rw_id' => null,
            'nama' => 'Kas Kelurahan',
            'saldo_awal' => 0,
        ];
    }

    public function rt(?Rt $rt = null): static
    {
        return $this->state(function () use ($rt) {
            $targetRt = $rt ?? Rt::factory()->create();

            return [
                'level' => 'rt',
                'rt_id' => $targetRt->id,
                'rw_id' => $targetRt->rw_id,
                'nama' => 'Kas RT '.$targetRt->nomor,
            ];
        });
    }

    public function rw(?Rw $rw = null): static
    {
        return $this->state(function () use ($rw) {
            $targetRw = $rw ?? Rw::factory()->create();

            return [
                'level' => 'rw',
                'rt_id' => null,
                'rw_id' => $targetRw->id,
                'nama' => 'Kas RW '.$targetRw->nomor,
            ];
        });
    }
}
