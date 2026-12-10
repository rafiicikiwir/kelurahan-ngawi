<?php

namespace App\Actions;

use App\Models\KelurahanProfil;
use App\Models\PenomoranSurat;
use App\Models\Surat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IssueSurat
{
    public function execute(Surat $surat): Surat
    {
        if ($surat->status !== 'terbit') {
            throw ValidationException::withMessages(['status' => 'Surat belum disetujui semua tahap.']);
        }

        if ($surat->nomor_surat !== null) {
            return $surat; // Already issued
        }

        return DB::transaction(function () use ($surat): Surat {
            $tahun = now()->year;
            $bulan = now()->month;

            // Lock and get/create penomoran
            $penomoran = PenomoranSurat::query()
                ->where('level', $surat->level)
                ->where('tahun', $tahun)
                ->lockForUpdate()
                ->first();

            if (! $penomoran) {
                $penomoran = PenomoranSurat::create([
                    'level' => $surat->level,
                    'tahun' => $tahun,
                    'terakhir' => 0,
                ]);
            }

            $penomoran->terakhir += 1;
            $penomoran->save();

            // Get profil for kode wilayah
            $profil = KelurahanProfil::query()->first();
            $kodeWilayah = $profil?->kode ?? 'KEL';

            // Format: {urut 3 digit}/{kode surat}/{kode wilayah}/{bulan romawi}/{tahun}
            $urut = str_pad((string) $penomoran->terakhir, 3, '0', STR_PAD_LEFT);
            $kodeSurat = $surat->jenisSurat->kode;
            $bulanRomawi = $this->toRoman($bulan);

            $nomorSurat = "{$urut}/{$kodeSurat}/{$kodeWilayah}/{$bulanRomawi}/{$tahun}";

            $surat->nomor_surat = $nomorSurat;
            $surat->tanggal_terbit = now()->toDateString();
            $surat->save();

            return $surat->refresh();
        });
    }

    private function toRoman(int $number): string
    {
        $map = [
            12 => 'XII', 11 => 'XI', 10 => 'X',
            9 => 'IX', 8 => 'VIII', 7 => 'VII',
            6 => 'VI', 5 => 'V', 4 => 'IV',
            3 => 'III', 2 => 'II', 1 => 'I',
        ];

        return $map[$number] ?? 'I';
    }
}
