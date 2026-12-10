<?php

namespace App\Actions;

use App\Models\Surat;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResubmitSurat
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Surat $surat, array $data = []): Surat
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $user->can('Update:Surat')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mengajukan ulang surat.']);
        }

        AksesWilayah::pastikanRtId($surat->rt_id);

        $statusDitolak = ['ditolak_rt', 'ditolak_rw', 'ditolak_verifikasi', 'ditolak_lurah'];

        if (! in_array($surat->status, $statusDitolak)) {
            throw ValidationException::withMessages(['status' => 'Hanya surat yang ditolak yang dapat diajukan ulang.']);
        }

        return DB::transaction(function () use ($surat, $data): Surat {
            // Update data if provided
            if (! empty($data['keperluan'])) {
                $surat->keperluan = $data['keperluan'];
            }
            if (isset($data['data_tambahan'])) {
                $surat->data_tambahan = $data['data_tambahan'];
            }

            $surat->status = 'menunggu_rt';
            $surat->alasan_tolak = null;
            $surat->save();

            return $surat->refresh();
        });
    }
}
