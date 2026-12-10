<?php

namespace App\Actions;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmitSurat
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, ?User $user = null): Surat
    {
        $pemohon = Penduduk::query()->findOrFail($data['pemohon_id']);

        if (! $pemohon->is_active) {
            throw ValidationException::withMessages(['pemohon_id' => 'Pemohon tidak aktif.']);
        }

        $jenisSurat = JenisSurat::query()->findOrFail($data['jenis_surat_id']);

        if (! $jenisSurat->is_active) {
            throw ValidationException::withMessages(['jenis_surat_id' => 'Jenis surat tidak aktif.']);
        }

        if ($user !== null) {
            if (! $user->can('Create:Surat')) {
                throw ValidationException::withMessages(['user' => 'Anda tidak berwenang membuat surat.']);
            }

            AksesWilayah::pastikanRtId($pemohon->rt_id, 'pemohon_id');
        }

        return DB::transaction(function () use ($data, $pemohon, $jenisSurat, $user): Surat {
            $surat = new Surat([
                'jenis_surat_id' => $jenisSurat->id,
                'level' => $jenisSurat->level,
                'pemohon_id' => $pemohon->id,
                'rt_id' => $pemohon->rt_id,
                'keperluan' => $data['keperluan'],
                'data_tambahan' => $data['data_tambahan'] ?? null,
                'status' => 'menunggu_rt',
                'verifikasi_token' => Str::random(32),
                'dibuat_oleh' => $user?->id,
            ]);

            $surat->save();

            return $surat;
        });
    }
}
