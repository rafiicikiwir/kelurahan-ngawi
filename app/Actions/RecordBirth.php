<?php

namespace App\Actions;

use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordBirth
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Kelahiran
    {
        $kartuKeluarga = $data['kartu_keluarga_id'] instanceof KartuKeluarga
            ? $data['kartu_keluarga_id']
            : KartuKeluarga::query()->findOrFail($data['kartu_keluarga_id']);

        $user = auth()->user();
        if (! $user instanceof User || ! $user->can('Create:Kelahiran')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mencatat kelahiran.']);
        }

        AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);

        if (! $kartuKeluarga->is_active) {
            throw ValidationException::withMessages(['kartu_keluarga_id' => 'Kartu keluarga tidak aktif.']);
        }

        $tanggalLahir = Carbon::parse($data['tanggal_lahir'])->toDateString();
        if (Carbon::parse($tanggalLahir)->isFuture()) {
            throw ValidationException::withMessages(['tanggal_lahir' => 'Tanggal lahir tidak boleh di masa depan.']);
        }

        if (! empty($data['ayah_id'])) {
            $ayahAktif = $kartuKeluarga->anggotaAktif()->where('penduduk_id', $data['ayah_id'])->exists();
            if (! $ayahAktif) {
                throw ValidationException::withMessages(['ayah_id' => 'Ayah harus merupakan anggota aktif di KK terpilih.']);
            }
        }

        if (! empty($data['ibu_id'])) {
            $ibuAktif = $kartuKeluarga->anggotaAktif()->where('penduduk_id', $data['ibu_id'])->exists();
            if (! $ibuAktif) {
                throw ValidationException::withMessages(['ibu_id' => 'Ibu harus merupakan anggota aktif di KK terpilih.']);
            }
        }

        $nik = ! empty($data['nik']) ? trim((string) $data['nik']) : null;
        if ($nik !== null) {
            if (! preg_match('/^\d{16}$/', $nik)) {
                throw ValidationException::withMessages(['nik' => 'NIK harus berupa 16 digit angka.']);
            }

            // Cek langsung ke tabel: penduduk yang di-soft-delete atau berada di
            // luar wilayah user tetap menempati unique index penduduks.nik.
            if (DB::table('penduduks')->where('nik', $nik)->exists()) {
                throw ValidationException::withMessages(['nik' => 'NIK sudah terdaftar.']);
            }
        }

        return DB::transaction(function () use ($kartuKeluarga, $data, $tanggalLahir, $nik): Kelahiran {
            $agamaId = $data['agama_id'] ?? null;
            if (! $agamaId && ! empty($data['ibu_id'])) {
                $agamaId = Penduduk::query()->find($data['ibu_id'])?->agama_id;
            }
            if (! $agamaId && ! empty($data['ayah_id'])) {
                $agamaId = Penduduk::query()->find($data['ayah_id'])?->agama_id;
            }
            if (! $agamaId) {
                $agamaId = Agama::query()->first()?->id;
            }

            $bayi = Penduduk::query()->create([
                'nama' => $data['nama'],
                'nik' => $nik,
                'nik_status' => $nik !== null ? 'terbit' : 'belum_terbit',
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $tanggalLahir,
                'rt_id' => $kartuKeluarga->rt_id,
                'status_domisili' => 'tetap',
                'tanggal_masuk' => $tanggalLahir,
                'is_active' => true,
                'agama_id' => $agamaId,
                'status_perkawinan' => 'belum kawin',
            ]);

            AnggotaKeluarga::query()->create([
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'penduduk_id' => $bayi->id,
                'hubungan' => 'anak',
                'tanggal_masuk' => $tanggalLahir,
                'aktif_penduduk_id' => $bayi->id,
            ]);

            return Kelahiran::query()->create([
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'penduduk_id' => $bayi->id,
                'ayah_id' => $data['ayah_id'] ?? null,
                'ibu_id' => $data['ibu_id'] ?? null,
                'anak_ke' => (int) $data['anak_ke'],
                'nomor_akta' => $data['nomor_akta'] ?? null,
                'dicatat_oleh' => $data['dicatat_oleh'] ?? auth()->id(),
            ]);
        });
    }
}
