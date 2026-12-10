<?php

namespace App\Actions;

use App\Models\PeriodeKas;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReopenKasPeriod
{
    public function execute(PeriodeKas $periodeKas, User $user, string $alasan): PeriodeKas
    {
        if (! $user->can('reopenPeriod', $periodeKas->kas)) {
            throw ValidationException::withMessages([
                'user' => 'Hanya Admin yang dapat membuka kembali periode kas.',
            ]);
        }

        $alasan = trim($alasan);
        if ($alasan === '') {
            throw ValidationException::withMessages([
                'alasan' => 'Alasan pembukaan kembali periode harus diisi.',
            ]);
        }

        return DB::transaction(function () use ($periodeKas): PeriodeKas {
            $periodeKas->update([
                'ditutup_pada' => null,
                'ditutup_oleh' => null,
                'diverifikasi_pada' => null,
                'diverifikasi_oleh' => null,
            ]);

            return $periodeKas->refresh();
        });
    }
}
