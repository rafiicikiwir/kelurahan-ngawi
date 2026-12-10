<?php

namespace App\Actions;

use App\Models\PeriodeKas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifyKasPeriod
{
    public function execute(PeriodeKas $periodeKas, User $user): PeriodeKas
    {
        if ($periodeKas->kas->level !== 'kelurahan') {
            throw ValidationException::withMessages([
                'kas_id' => 'Hanya laporan kas kelurahan yang dapat diverifikasi oleh Lurah.',
            ]);
        }

        if ($periodeKas->ditutup_pada === null) {
            throw ValidationException::withMessages([
                'ditutup_pada' => 'Periode harus ditutup terlebih dahulu sebelum diverifikasi.',
            ]);
        }

        if (! $user->can('verifyPeriod', $periodeKas->kas)) {
            throw ValidationException::withMessages([
                'user' => 'Hanya Lurah yang dapat memverifikasi laporan kas kelurahan.',
            ]);
        }

        return DB::transaction(function () use ($periodeKas, $user): PeriodeKas {
            $periodeKas->update([
                'diverifikasi_pada' => Carbon::now(),
                'diverifikasi_oleh' => $user->id,
            ]);

            return $periodeKas->refresh();
        });
    }
}
