<?php

namespace App\Actions;

use App\Models\Surat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancelSurat
{
    public function execute(Surat $surat, string $alasan): Surat
    {
        $user = auth()->user();

        if (! $user?->can('surat.batalkan')) {
            throw ValidationException::withMessages(['role' => 'Hanya Admin yang dapat membatalkan surat.']);
        }

        if ($surat->status !== 'terbit') {
            throw ValidationException::withMessages(['status' => 'Hanya surat yang sudah terbit yang dapat dibatalkan.']);
        }

        if (empty($alasan)) {
            throw ValidationException::withMessages(['alasan' => 'Alasan pembatalan harus diisi.']);
        }

        return DB::transaction(function () use ($surat, $alasan): Surat {
            $surat->status = 'dibatalkan';
            $surat->alasan_tolak = $alasan;
            $surat->save();

            return $surat->refresh();
        });
    }
}
