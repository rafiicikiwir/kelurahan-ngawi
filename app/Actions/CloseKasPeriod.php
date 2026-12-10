<?php

namespace App\Actions;

use App\Models\Kas;
use App\Models\PeriodeKas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CloseKasPeriod
{
    public function execute(Kas $kas, User $user, int $tahun, int $bulan): PeriodeKas
    {
        $sekarang = Carbon::now();
        if ($tahun > $sekarang->year || ($tahun === $sekarang->year && $bulan > $sekarang->month)) {
            throw ValidationException::withMessages([
                'bulan' => 'Periode di masa depan tidak dapat ditutup.',
            ]);
        }

        if (! $user->can('closePeriod', $kas)) {
            throw ValidationException::withMessages([
                'kas_id' => 'Pengguna tidak berwenang menutup periode kas ini.',
            ]);
        }

        return DB::transaction(function () use ($kas, $user, $tahun, $bulan): PeriodeKas {
            $periode = PeriodeKas::query()->firstOrNew([
                'kas_id' => $kas->id,
                'tahun' => $tahun,
                'bulan' => $bulan,
            ]);

            if ($periode->ditutup_pada !== null) {
                throw ValidationException::withMessages([
                    'bulan' => 'Periode ini sudah ditutup sebelumnya.',
                ]);
            }

            $periode->ditutup_pada = Carbon::now();
            $periode->ditutup_oleh = $user->id;
            $periode->save();

            return $periode;
        });
    }
}
