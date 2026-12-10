<?php

namespace App\Actions;

use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssignHeadOfFamily
{
    public function execute(KartuKeluarga $kartuKeluarga, Penduduk $penduduk): AnggotaKeluarga
    {
        $user = auth()->user();
        if (! $user instanceof User || ! $user->can('Update:KartuKeluarga')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mengubah kepala keluarga.']);
        }

        AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);

        $anggotaAktif = $kartuKeluarga->anggotaAktif()
            ->where('penduduk_id', $penduduk->id)
            ->first();

        if (! $anggotaAktif) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk bukan merupakan anggota aktif di KK ini.']);
        }

        return DB::transaction(function () use ($kartuKeluarga, $anggotaAktif): AnggotaKeluarga {
            $kartuKeluarga->anggotaAktif()
                ->where('hubungan', 'kepala keluarga')
                ->whereKeyNot($anggotaAktif->id)
                ->update(['hubungan' => 'famili lain']);

            $anggotaAktif->update(['hubungan' => 'kepala keluarga']);

            return $anggotaAktif->refresh();
        });
    }
}
