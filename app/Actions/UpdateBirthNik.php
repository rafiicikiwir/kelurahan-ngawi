<?php

namespace App\Actions;

use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateBirthNik
{
    public function execute(Penduduk $penduduk, string $nik, ?string $nama = null): Penduduk
    {
        $user = auth()->user();
        if (! $user instanceof User || ! $user->can('Update:Kelahiran')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang memperbarui NIK kelahiran.']);
        }

        AksesWilayah::pastikanRtId($penduduk->rt_id);

        $nik = trim($nik);
        if (! preg_match('/^\d{16}$/', $nik)) {
            throw ValidationException::withMessages(['nik' => 'NIK harus berupa 16 digit angka.']);
        }

        // Cek langsung ke tabel: penduduk yang di-soft-delete atau berada di luar
        // wilayah user tetap menempati unique index penduduks.nik.
        $exists = DB::table('penduduks')
            ->where('nik', $nik)
            ->where('id', '!=', $penduduk->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages(['nik' => 'NIK sudah terdaftar pada penduduk lain.']);
        }

        return DB::transaction(function () use ($penduduk, $nik, $nama): Penduduk {
            $updates = [
                'nik' => $nik,
                'nik_status' => 'terbit',
            ];

            if ($nama !== null && trim($nama) !== '') {
                $updates['nama'] = trim($nama);
            }

            $penduduk->update($updates);

            return $penduduk->refresh();
        });
    }
}
