<?php

namespace App\Actions;

use App\Models\Surat;
use App\Models\SuratPersetujuan;
use App\Models\User;
use App\Support\AksesWilayah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DecideSurat
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Surat $surat, string $keputusan, ?string $catatan = null): Surat
    {
        $user = auth()->user();

        // Determine current tahap based on status
        $tahapMap = [
            'menunggu_rt' => 'rt',
            'menunggu_rw' => 'rw',
            'menunggu_verifikasi' => 'verifikasi_admin',
            'menunggu_lurah' => 'lurah',
        ];

        if (! isset($tahapMap[$surat->status])) {
            throw ValidationException::withMessages(['status' => 'Surat tidak dalam status menunggu persetujuan.']);
        }

        $tahap = $tahapMap[$surat->status];

        // Validate user has permission for this tahap
        $this->validateUserForTahap($user, $tahap, $surat);

        if (! in_array($keputusan, ['setuju', 'tolak'])) {
            throw ValidationException::withMessages(['keputusan' => 'Keputusan harus setuju atau tolak.']);
        }

        return DB::transaction(function () use ($surat, $tahap, $keputusan, $catatan, $user): Surat {
            // Record approval
            SuratPersetujuan::create([
                'surat_id' => $surat->id,
                'tahap' => $tahap,
                'user_id' => $user->id,
                'keputusan' => $keputusan,
                'catatan' => $catatan,
                'diputuskan_pada' => now(),
            ]);

            if ($keputusan === 'tolak') {
                $statusMap = [
                    'rt' => 'ditolak_rt',
                    'rw' => 'ditolak_rw',
                    'verifikasi_admin' => 'ditolak_verifikasi',
                    'lurah' => 'ditolak_lurah',
                ];
                $surat->status = $statusMap[$tahap];
                $surat->alasan_tolak = $catatan;
            } else {
                // Progress to next status
                $nextStatusMap = [
                    'rt' => $surat->level === 'rt' ? 'terbit' : 'menunggu_rw',
                    'rw' => $surat->level === 'rw' ? 'terbit' : 'menunggu_lurah',
                    'verifikasi_admin' => 'menunggu_lurah',
                    'lurah' => 'terbit',
                ];
                $surat->status = $nextStatusMap[$tahap];
                $surat->alasan_tolak = null;
            }

            $surat->save();

            // Auto-issue if status becomes terbit
            if ($surat->status === 'terbit') {
                $issueSurat = new IssueSurat;

                return $issueSurat->execute($surat);
            }

            return $surat->refresh();
        });
    }

    public static function izinTahap(string $tahap): string
    {
        return match ($tahap) {
            'rt' => 'surat.setujui_rt',
            'rw' => 'surat.setujui_rw',
            'verifikasi_admin' => 'surat.verifikasi_kelurahan',
            'lurah' => 'surat.tanda_tangan_lurah',
            default => throw ValidationException::withMessages(['tahap' => 'Tahap persetujuan tidak dikenal.']),
        };
    }

    public static function bolehPutuskan(?User $user, Surat $surat): bool
    {
        $tahap = match ($surat->status) {
            'menunggu_rt' => 'rt',
            'menunggu_rw' => 'rw',
            'menunggu_verifikasi' => 'verifikasi_admin',
            'menunggu_lurah' => 'lurah',
            default => null,
        };

        if ($tahap === null || ! $user?->can(self::izinTahap($tahap))) {
            return false;
        }

        return ! in_array($tahap, ['rt', 'rw'], true)
            || AksesWilayah::dapatAksesRt($user, $surat->rt_id);
    }

    private function validateUserForTahap(?User $user, string $tahap, Surat $surat): void
    {
        if (! $user?->can(self::izinTahap($tahap))) {
            $message = match ($tahap) {
                'rt' => 'Anda tidak berwenang menyetujui di tahap RT ini.',
                'rw' => 'Hanya RW yang dapat menyetujui di tahap ini.',
                'verifikasi_admin' => 'Hanya Admin yang dapat memverifikasi.',
                'lurah' => 'Hanya Lurah yang dapat menandatangani.',
            };

            throw ValidationException::withMessages(['tahap' => $message]);
        }

        if (in_array($tahap, ['rt', 'rw'], true)) {
            AksesWilayah::pastikanRtId($surat->rt_id, 'tahap');
        }
    }
}
