<?php

namespace App\Actions;

use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManageAnggotaKeluarga
{
    public function add(KartuKeluarga $kartuKeluarga, Penduduk $penduduk, string $hubungan, string $tanggalMasuk): AnggotaKeluarga
    {
        $this->pastikanAkses($kartuKeluarga, 'Create:KartuKeluarga');

        if ($kartuKeluarga->rt_id !== $penduduk->rt_id) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk harus berada pada RT yang sama dengan KK.']);
        }

        if (AnggotaKeluarga::query()->where('aktif_penduduk_id', $penduduk->id)->exists()) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk sudah menjadi anggota aktif di KK lain.']);
        }

        // Unique index anggota_kk_masuk_unique (KK, penduduk, tanggal masuk).
        if (AnggotaKeluarga::query()
            ->where('kartu_keluarga_id', $kartuKeluarga->id)
            ->where('penduduk_id', $penduduk->id)
            ->where('tanggal_masuk', $tanggalMasuk)
            ->exists()) {
            throw ValidationException::withMessages([
                'tanggal_masuk' => 'Penduduk sudah tercatat masuk ke KK ini pada tanggal tersebut.',
            ]);
        }

        return DB::transaction(function () use ($kartuKeluarga, $penduduk, $hubungan, $tanggalMasuk): AnggotaKeluarga {
            if ($hubungan === 'kepala keluarga' && $kartuKeluarga->anggotaAktif()->where('hubungan', 'kepala keluarga')->exists()) {
                throw ValidationException::withMessages(['hubungan' => 'KK hanya dapat memiliki satu kepala keluarga aktif.']);
            }

            $anggota = AnggotaKeluarga::query()->create([
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'penduduk_id' => $penduduk->id,
                'hubungan' => $hubungan,
                'tanggal_masuk' => $tanggalMasuk,
                'aktif_penduduk_id' => $penduduk->id,
            ]);

            $kartuKeluarga->update(['is_active' => true]);

            return $anggota;
        });
    }

    public function remove(AnggotaKeluarga $anggotaKeluarga, string $tanggalKeluar, ?string $alasanKeluar = null, ?Penduduk $kepalaBaru = null): void
    {
        $kartuKeluarga = $anggotaKeluarga->kartuKeluarga()->withoutGlobalScopes()->firstOrFail();
        $this->pastikanAkses($kartuKeluarga, 'Update:KartuKeluarga');

        DB::transaction(function () use ($anggotaKeluarga, $kartuKeluarga, $tanggalKeluar, $alasanKeluar, $kepalaBaru): void {
            $anggotaAktif = $kartuKeluarga->anggotaAktif()->whereKeyNot($anggotaKeluarga->id);

            if ($anggotaKeluarga->hubungan === 'kepala keluarga' && $anggotaAktif->exists()) {
                if ($kepalaBaru === null || ! $anggotaAktif->where('penduduk_id', $kepalaBaru->id)->exists()) {
                    throw ValidationException::withMessages(['kepala_baru_id' => 'Pilih kepala keluarga baru dari anggota aktif.']);
                }

                $kartuKeluarga->anggotaAktif()->where('penduduk_id', $kepalaBaru->id)->update(['hubungan' => 'kepala keluarga']);
            }

            $anggotaKeluarga->update([
                'tanggal_keluar' => $tanggalKeluar,
                'alasan_keluar' => $alasanKeluar,
                'aktif_penduduk_id' => null,
            ]);

            if (! $kartuKeluarga->anggotaAktif()->exists()) {
                $kartuKeluarga->update(['is_active' => false]);
            }
        });
    }

    private function pastikanAkses(KartuKeluarga $kartuKeluarga, string $permission): void
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $user->can($permission)) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mengelola anggota keluarga.']);
        }

        AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);
    }
}
