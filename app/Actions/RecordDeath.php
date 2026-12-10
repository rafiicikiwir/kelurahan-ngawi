<?php

namespace App\Actions;

use App\Models\KartuKeluarga;
use App\Models\Kematian;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordDeath
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Kematian
    {
        $kartuKeluarga = $data['kartu_keluarga_id'] instanceof KartuKeluarga
            ? $data['kartu_keluarga_id']
            : KartuKeluarga::query()->findOrFail($data['kartu_keluarga_id']);

        $user = auth()->user();
        if (! $user instanceof User || ! $user->can('Create:Kematian')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mencatat kematian.']);
        }

        AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);

        $penduduk = $data['penduduk_id'] instanceof Penduduk
            ? $data['penduduk_id']
            : Penduduk::query()->findOrFail($data['penduduk_id']);

        if (! $penduduk->is_active) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk tidak aktif.']);
        }

        $anggotaKeluarga = $kartuKeluarga->anggotaAktif()
            ->where('penduduk_id', $penduduk->id)
            ->first();

        if (! $anggotaKeluarga) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk bukan merupakan anggota aktif di KK ini.']);
        }

        // Cek langsung ke tabel: batasan unique (penduduk_id, aktif) berlaku
        // lintas wilayah, jadi tidak boleh ikut tersaring scope wilayah.
        $sudahAda = DB::table('kematians')
            ->where('penduduk_id', $penduduk->id)
            ->whereNull('dibatalkan_pada')
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages(['penduduk_id' => 'Penduduk sudah memiliki catatan kematian aktif.']);
        }

        $tanggalMeninggal = Carbon::parse($data['tanggal_meninggal'])->toDateString();
        if (Carbon::parse($tanggalMeninggal)->isFuture()) {
            throw ValidationException::withMessages(['tanggal_meninggal' => 'Tanggal meninggal tidak boleh di masa depan.']);
        }

        if ($penduduk->tanggal_lahir && Carbon::parse($tanggalMeninggal)->isBefore($penduduk->tanggal_lahir)) {
            throw ValidationException::withMessages(['tanggal_meninggal' => 'Tanggal meninggal tidak boleh mendahului tanggal lahir.']);
        }

        $isKepalaKeluarga = $anggotaKeluarga->hubungan === 'kepala keluarga';
        $adaAnggotaLain = $kartuKeluarga->anggotaAktif()
            ->where('penduduk_id', '!=', $penduduk->id)
            ->exists();

        if ($isKepalaKeluarga && $adaAnggotaLain) {
            $kepalaBaruId = $data['kepala_baru_id'] ?? null;
            if (empty($kepalaBaruId)) {
                throw ValidationException::withMessages(['kepala_baru_id' => 'Pilih kepala keluarga baru dari anggota aktif tersisa.']);
            }

            $kepalaBaruValid = $kartuKeluarga->anggotaAktif()
                ->where('penduduk_id', '!=', $penduduk->id)
                ->where('penduduk_id', $kepalaBaruId)
                ->exists();
            if (! $kepalaBaruValid) {
                throw ValidationException::withMessages(['kepala_baru_id' => 'Kepala keluarga baru harus anggota aktif KK ini.']);
            }
        }

        return DB::transaction(function () use ($kartuKeluarga, $penduduk, $anggotaKeluarga, $data, $tanggalMeninggal, $isKepalaKeluarga, $adaAnggotaLain): Kematian {
            $penduduk->update([
                'is_active' => false,
                'status_domisili' => 'meninggal',
            ]);

            $anggotaKeluarga->update([
                'tanggal_keluar' => $tanggalMeninggal,
                'alasan_keluar' => 'meninggal',
                'aktif_penduduk_id' => null,
            ]);

            if ($isKepalaKeluarga && $adaAnggotaLain) {
                $kartuKeluarga->anggotaAktif()
                    ->where('penduduk_id', $data['kepala_baru_id'])
                    ->update(['hubungan' => 'kepala keluarga']);
            }

            if (! $kartuKeluarga->anggotaAktif()->exists()) {
                $kartuKeluarga->update(['is_active' => false]);
            }

            return Kematian::query()->create([
                'penduduk_id' => $penduduk->id,
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'tanggal_meninggal' => $tanggalMeninggal,
                'tempat_meninggal' => $data['tempat_meninggal'],
                'penyebab' => $data['penyebab'],
                'nomor_akta' => $data['nomor_akta'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
                'dicatat_oleh' => $data['dicatat_oleh'] ?? auth()->id(),
            ]);
        });
    }
}
