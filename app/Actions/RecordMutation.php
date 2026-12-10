<?php

namespace App\Actions;

use App\Models\KartuKeluarga;
use App\Models\Mutasi;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordMutation
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Mutasi
    {
        $jenis = $data['jenis'] ?? null;
        if (! in_array($jenis, ['pindah_datang', 'pindah_rt', 'pindah_keluar'], true)) {
            throw ValidationException::withMessages(['jenis' => 'Jenis mutasi tidak valid.']);
        }

        $kartuKeluarga = $data['kartu_keluarga_id'] instanceof KartuKeluarga
            ? $data['kartu_keluarga_id']
            : KartuKeluarga::query()->findOrFail($data['kartu_keluarga_id']);

        $user = auth()->user();
        if (! $user instanceof User || ! $user->can('Create:Mutasi')) {
            throw ValidationException::withMessages(['user' => 'Anda tidak berwenang mencatat mutasi.']);
        }

        AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);

        $pendudukIds = collect($data['penduduk_ids'] ?? [])->filter()->values()->all();
        if (empty($pendudukIds)) {
            throw ValidationException::withMessages(['penduduk_ids' => 'Pilih minimal satu anggota keluarga yang dimutasi.']);
        }

        $tanggalMutasi = Carbon::parse($data['tanggal_mutasi'])->toDateString();
        if (Carbon::parse($tanggalMutasi)->isFuture()) {
            throw ValidationException::withMessages(['tanggal_mutasi' => 'Tanggal mutasi tidak boleh di masa depan.']);
        }

        if ($jenis === 'pindah_rt') {
            $tujuan = KartuKeluarga::query()->find($data['kartu_keluarga_tujuan_id'] ?? null);
            if (! $tujuan || $tujuan->id === $kartuKeluarga->id || ! $tujuan->is_active) {
                throw ValidationException::withMessages(['kartu_keluarga_tujuan_id' => 'Pilih KK tujuan yang aktif dan berbeda.']);
            }

            AksesWilayah::pastikanRtId($tujuan->rt_id, 'kartu_keluarga_tujuan_id');

            if ($tujuan->rt?->rw_id !== $kartuKeluarga->rt?->rw_id) {
                throw ValidationException::withMessages(['kartu_keluarga_tujuan_id' => 'Pindah RT harus tetap dalam RW yang sama.']);
            }

            $anggotaAktif = $kartuKeluarga->anggotaAktif()->whereIn('penduduk_id', $pendudukIds)->get();
            if ($anggotaAktif->count() !== count($pendudukIds)) {
                throw ValidationException::withMessages(['penduduk_ids' => 'Pilih anggota aktif dari KK asal.']);
            }

            $alamatLama = $kartuKeluarga->alamat_tinggal;
            $alamatBaru = $tujuan->alamat_tinggal;
        } elseif ($jenis === 'pindah_datang') {
            if ($kartuKeluarga->status_kk !== 'luar kelurahan') {
                throw ValidationException::withMessages([
                    'kartu_keluarga_id' => 'Pindah datang hanya untuk KK dari luar kelurahan.',
                ]);
            }

            $anggotaKk = $kartuKeluarga->anggotaKeluargas()->whereIn('penduduk_id', $pendudukIds)->get();
            if ($anggotaKk->count() !== count($pendudukIds)) {
                throw ValidationException::withMessages(['penduduk_ids' => 'Penduduk yang dimutasi harus merupakan anggota KK terpilih.']);
            }

            $sudahPunyaMasuk = Penduduk::query()
                ->whereIn('id', $pendudukIds)
                ->whereNotNull('tanggal_masuk')
                ->exists();

            if ($sudahPunyaMasuk) {
                throw ValidationException::withMessages(['penduduk_ids' => 'Penduduk sudah memiliki tanggal masuk.']);
            }

            $alamatLama = $data['alamat_lama'] ?? $kartuKeluarga->alamat_asal ?? $kartuKeluarga->alamat_tinggal;
            $alamatBaru = $data['alamat_baru'] ?? $kartuKeluarga->alamat_tinggal;
        } else {
            // pindah_keluar
            $alamatBaru = trim((string) ($data['alamat_baru'] ?? ''));
            if ($alamatBaru === '') {
                throw ValidationException::withMessages(['alamat_baru' => 'Alamat baru wajib diisi untuk pindah keluar.']);
            }

            $alamatLama = $data['alamat_lama'] ?? $kartuKeluarga->alamat_tinggal;

            $anggotaAktif = $kartuKeluarga->anggotaAktif()->whereIn('penduduk_id', $pendudukIds)->get();
            if ($anggotaAktif->count() !== count($pendudukIds)) {
                throw ValidationException::withMessages(['penduduk_ids' => 'Anggota yang dimutasi keluar harus aktif di KK terpilih.']);
            }

            $pendudukAktif = Penduduk::query()->whereIn('id', $pendudukIds)->where('is_active', true)->count();
            if ($pendudukAktif !== count($pendudukIds)) {
                throw ValidationException::withMessages(['penduduk_ids' => 'Anggota yang dimutasi keluar harus dalam status aktif.']);
            }

            $adaKepalaPindah = $anggotaAktif->contains('hubungan', 'kepala keluarga');
            $anggotaTersisa = $kartuKeluarga->anggotaAktif()->whereNotIn('penduduk_id', $pendudukIds);

            if ($adaKepalaPindah && $anggotaTersisa->exists()) {
                $kepalaBaruId = $data['kepala_baru_id'] ?? null;
                if (empty($kepalaBaruId)) {
                    throw ValidationException::withMessages(['kepala_baru_id' => 'Pilih kepala keluarga baru dari anggota aktif tersisa.']);
                }

                $kepalaBaruValid = $anggotaTersisa->where('penduduk_id', $kepalaBaruId)->exists();
                if (! $kepalaBaruValid) {
                    throw ValidationException::withMessages(['kepala_baru_id' => 'Kepala keluarga baru harus anggota aktif KK tersisa.']);
                }
            }
        }

        return DB::transaction(function () use ($kartuKeluarga, $pendudukIds, $jenis, $tanggalMutasi, $alamatLama, $alamatBaru, $data): Mutasi {
            if ($jenis === 'pindah_rt') {
                $tujuan = KartuKeluarga::query()->findOrFail($data['kartu_keluarga_tujuan_id']);
                $kartuKeluarga->anggotaAktif()->whereIn('penduduk_id', $pendudukIds)->update([
                    'tanggal_keluar' => $tanggalMutasi,
                    'alasan_keluar' => 'pindah_rt',
                    'aktif_penduduk_id' => null,
                ]);

                foreach ($pendudukIds as $pendudukId) {
                    $penduduk = Penduduk::query()->findOrFail($pendudukId);
                    $penduduk->update(['rt_id' => $tujuan->rt_id]);
                    $tujuan->anggotaKeluargas()->create([
                        'penduduk_id' => $pendudukId,
                        'hubungan' => 'famili lain',
                        'tanggal_masuk' => $tanggalMutasi,
                        'aktif_penduduk_id' => $pendudukId,
                    ]);
                }
            } elseif ($jenis === 'pindah_datang') {
                Penduduk::query()->whereIn('id', $pendudukIds)->update([
                    'status_domisili' => 'tetap',
                    'tanggal_masuk' => $tanggalMutasi,
                    'is_active' => true,
                ]);

                // Aktifkan kembali keanggotaan KK untuk penduduk yang pindah datang.
                // Hanya satu baris per penduduk yang diaktifkan (aktif_penduduk_id unik).
                foreach ($pendudukIds as $pendudukId) {
                    $kartuKeluarga->aktifkanKembaliAnggota($pendudukId);
                }

                $kartuKeluarga->update(['is_active' => true]);
            } else {
                Penduduk::query()->whereIn('id', $pendudukIds)->update([
                    'is_active' => false,
                    'status_domisili' => 'pindah',
                ]);

                $kartuKeluarga->anggotaAktif()->whereIn('penduduk_id', $pendudukIds)->update([
                    'tanggal_keluar' => $tanggalMutasi,
                    'alasan_keluar' => 'pindah',
                    'aktif_penduduk_id' => null,
                ]);

                if (! empty($data['kepala_baru_id'])) {
                    $kartuKeluarga->anggotaAktif()
                        ->where('penduduk_id', $data['kepala_baru_id'])
                        ->update(['hubungan' => 'kepala keluarga']);
                }

                if (! $kartuKeluarga->anggotaAktif()->exists()) {
                    $kartuKeluarga->update(['is_active' => false]);
                }
            }

            $mutasi = Mutasi::query()->create([
                'jenis' => $jenis,
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'tanggal_mutasi' => $tanggalMutasi,
                'alamat_lama' => $alamatLama,
                'alamat_baru' => $alamatBaru,
                'alasan' => $data['alasan'] ?? null,
                'nomor_surat_pindah' => $data['nomor_surat_pindah'] ?? null,
                'dicatat_oleh' => $data['dicatat_oleh'] ?? auth()->id(),
            ]);

            $mutasi->penduduks()->attach($pendudukIds);

            return $mutasi;
        });
    }
}
