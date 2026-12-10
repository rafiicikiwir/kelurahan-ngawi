<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Surat;
use App\Services\SuratPdfService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratController extends Controller
{
    /**
     * Public verification page reached by scanning the surat QR code.
     * Shows validity, jenis, nomor, tanggal, and a masked pemohon name.
     * Never exposes full NIK or other personal data.
     */
    public function verifikasi(string $token): View
    {
        $surat = Surat::query()
            ->with(['jenisSurat', 'rt.rw', 'pemohon'])
            ->where('verifikasi_token', $token)
            ->first();

        return view('surat.verifikasi', [
            'surat' => $surat,
            'token' => $token,
            'valid' => $surat !== null && $surat->status === 'terbit',
            'dibatalkan' => $surat !== null && $surat->status === 'dibatalkan',
            'namaMasked' => $surat ? $this->maskNama($surat->pemohon?->nama) : null,
        ]);
    }

    /**
     * Stream the surat PDF (authenticated, wilayah-scoped via model binding).
     */
    public function pdf(Request $request, Surat $surat, SuratPdfService $pdf)
    {
        $this->authorize('view', $surat);

        ActivityLog::query()->create([
            'log_name' => 'cetak_surat_pdf',
            'description' => 'Cetak surat PDF '.$surat->nomor_surat,
            'subject_type' => $surat->getMorphClass(),
            'subject_id' => $surat->id,
            'causer_type' => $request->user()?->getMorphClass(),
            'causer_id' => $request->user()?->id,
            'properties' => ['nomor_surat' => $surat->nomor_surat, 'ip' => $request->ip()],
        ]);

        return $pdf->download($surat);
    }

    /**
     * Mask all but the first letters of each word: "Budi Santoso" -> "B*** S******".
     */
    private function maskNama(?string $nama): ?string
    {
        if ($nama === null || $nama === '') {
            return $nama;
        }

        return implode(' ', array_map(function (string $word): string {
            $first = mb_substr($word, 0, 1);

            return $first.str_repeat('*', max(mb_strlen($word) - 1, 0));
        }, explode(' ', $nama)));
    }
}
