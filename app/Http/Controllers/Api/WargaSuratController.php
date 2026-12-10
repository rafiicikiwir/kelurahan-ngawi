<?php

namespace App\Http\Controllers\Api;

use App\Actions\SubmitSurat;
use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Services\SuratPdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class WargaSuratController extends Controller
{
    /**
     * Quick NIK validation for citizen portal form.
     */
    public function cekNik(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/'],
        ], [
            'nik.size' => 'NIK harus 16 digit.',
            'nik.regex' => 'NIK harus berupa angka 16 digit.',
        ]);

        $penduduk = Penduduk::query()
            ->with('rt.rw')
            ->where('nik', $validated['nik'])
            ->where('is_active', true)
            ->first();

        if (! $penduduk) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak terdaftar dalam data kependudukan Kelurahan Ngawi atau status tidak aktif.',
            ], 404);
        }

        $alamat = $penduduk->alamat;
        if (! $alamat) {
            $kk = $penduduk->anggotaKeluargas()
                ->whereNotNull('aktif_penduduk_id')
                ->with('kartuKeluarga')
                ->first()
                ?->kartuKeluarga;
            $alamat = $kk?->alamat_tinggal;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'nama' => $penduduk->nama,
                'rt' => $penduduk->rt?->nomor,
                'rw' => $penduduk->rt?->rw?->nomor,
                'alamat' => $alamat,
            ],
        ]);
    }

    /**
     * Get all active jenis surat available for warga.
     */
    public function jenisSurat(): JsonResponse
    {
        $jenisSurat = JenisSurat::query()
            ->where('is_active', true)
            ->whereIn('level', ['rt', 'rw', 'kelurahan'])
            ->select(['id', 'kode', 'nama', 'level', 'field_tambahan'])
            ->orderBy('level')
            ->orderBy('nama')
            ->get()
            ->map(function ($js) {
                return [
                    'id' => $js->id,
                    'kode' => $js->kode,
                    'nama' => $js->nama,
                    'level' => $js->level,
                    'level_label' => match ($js->level) {
                        'rt' => 'RT',
                        'rw' => 'RW',
                        'kelurahan' => 'Kelurahan',
                        default => $js->level,
                    },
                    'field_tambahan' => $js->field_tambahan ?? [],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $jenisSurat,
        ]);
    }

    /**
     * Get field_tambahan for a specific jenis surat.
     */
    public function fields(int $id): JsonResponse
    {
        $jenisSurat = JenisSurat::query()
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $jenisSurat->id,
                'kode' => $jenisSurat->kode,
                'nama' => $jenisSurat->nama,
                'level' => $jenisSurat->level,
                'field_tambahan' => $jenisSurat->field_tambahan ?? [],
            ],
        ]);
    }

    /**
     * Submit a new surat from warga.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis_surat_id' => ['required', 'integer', 'exists:jenis_surats,id'],
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/'],
            'keperluan' => ['required', 'string', 'max:500'],
            'data_tambahan' => ['nullable', 'array'],
            'data_tambahan.*' => ['nullable'],
        ], [
            'nik.size' => 'NIK harus 16 digit.',
            'nik.regex' => 'NIK harus berupa angka 16 digit.',
        ]);

        $jenisSurat = JenisSurat::query()->findOrFail($validated['jenis_surat_id']);

        if (! $jenisSurat->is_active) {
            throw ValidationException::withMessages([
                'jenis_surat_id' => 'Jenis surat tidak aktif.',
            ]);
        }

        // Find pemohon by NIK
        $pemohon = Penduduk::query()
            ->where('nik', $validated['nik'])
            ->where('is_active', true)
            ->first();

        if (! $pemohon) {
            throw ValidationException::withMessages([
                'nik' => 'NIK tidak ditemukan atau penduduk tidak aktif.',
            ]);
        }

        // Validate field_tambahan against jenis_surat definition
        if ($jenisSurat->field_tambahan && $validated['data_tambahan']) {
            $definedKeys = collect($jenisSurat->field_tambahan)->pluck('key')->toArray();
            $providedKeys = array_keys($validated['data_tambahan']);
            $invalidKeys = array_diff($providedKeys, $definedKeys);

            if ($invalidKeys) {
                throw ValidationException::withMessages([
                    'data_tambahan' => 'Field tambahan tidak valid: '.implode(', ', $invalidKeys),
                ]);
            }
        }

        $surat = app(SubmitSurat::class)->execute([
            'jenis_surat_id' => $jenisSurat->id,
            'pemohon_id' => $pemohon->id,
            'keperluan' => $validated['keperluan'],
            'data_tambahan' => $validated['data_tambahan'] ?? null,
        ], null);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan surat berhasil dikirim. Silakan simpan token untuk melacak status.',
            'data' => [
                'id' => $surat->id,
                'nomor_surat' => $surat->nomor_surat,
                'status' => $surat->status,
                'verifikasi_token' => $surat->verifikasi_token,
                'jenis_surat' => $surat->jenisSurat->nama,
                'pemohon' => $surat->pemohon->nama,
                'tanggal_pengajuan' => $surat->created_at->toISOString(),
            ],
        ], 201);
    }

    /**
     * Check surat status by token.
     */
    public function status(string $token): JsonResponse
    {
        $surat = Surat::query()
            ->with(['jenisSurat', 'rt.rw', 'pemohon', 'persetujuans.user'])
            ->where('verifikasi_token', $token)
            ->first();

        if (! $surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan.',
            ], 404);
        }

        $statusLabels = [
            'menunggu_rt' => 'Menunggu Persetujuan RT',
            'menunggu_rw' => 'Menunggu Persetujuan RW',
            'menunggu_verifikasi' => 'Menunggu Verifikasi Admin',
            'menunggu_lurah' => 'Menunggu Tanda Tangan Lurah',
            'terbit' => 'Terbit',
            'ditolak_rt' => 'Ditolak RT',
            'ditolak_rw' => 'Ditolak RW',
            'ditolak_verifikasi' => 'Ditolak Verifikasi',
            'ditolak_lurah' => 'Ditolak Lurah',
            'dibatalkan' => 'Dibatalkan',
        ];

        $approvals = $surat->persetujuans->map(function ($p) {
            return [
                'tahap' => $p->tahap,
                'tahap_label' => match ($p->tahap) {
                    'rt' => 'RT',
                    'rw' => 'RW',
                    'verifikasi_admin' => 'Verifikasi Admin',
                    'lurah' => 'Lurah',
                    default => $p->tahap,
                },
                'keputusan' => $p->keputusan,
                'catatan' => $p->catatan,
                'user' => $p->user?->name,
                'diputuskan_pada' => $p->diputuskan_pada?->toISOString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $surat->id,
                'nomor_surat' => $surat->nomor_surat,
                'status' => $surat->status,
                'status_label' => $statusLabels[$surat->status] ?? $surat->status,
                'jenis_surat' => $surat->jenisSurat->nama,
                'pemohon' => [
                    'nama' => $surat->pemohon->nama,
                    'nik' => $this->maskNik($surat->pemohon->nik),
                ],
                'keperluan' => $surat->keperluan,
                'data_tambahan' => $surat->data_tambahan,
                'rt' => $surat->rt?->nomor,
                'rw' => $surat->rt?->rw?->nomor,
                'alasan_tolak' => $surat->alasan_tolak,
                'tanggal_terbit' => $surat->tanggal_terbit?->toISOString(),
                'tanggal_pengajuan' => $surat->created_at->toISOString(),
                'approvals' => $approvals,
                'can_download_pdf' => $surat->status === 'terbit',
                'verifikasi_url' => route('surat.verifikasi', ['token' => $surat->verifikasi_token]),
            ],
        ]);
    }

    /**
     * Download PDF by token (public access for warga).
     */
    public function pdf(string $token, SuratPdfService $pdf): Response|JsonResponse
    {
        $surat = Surat::query()
            ->where('verifikasi_token', $token)
            ->first();

        if (! $surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan.',
            ], 404);
        }

        if ($surat->status !== 'terbit') {
            return response()->json([
                'success' => false,
                'message' => 'Surat belum terbit, tidak dapat diunduh.',
            ], 403);
        }

        return $pdf->download($surat);
    }

    /**
     * Public verification page data (JSON version of existing verifikasi).
     */
    public function verifikasi(string $token): JsonResponse
    {
        $surat = Surat::query()
            ->with(['jenisSurat', 'rt.rw'])
            ->where('verifikasi_token', $token)
            ->first();

        if (! $surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'valid' => $surat->status === 'terbit',
                'dibatalkan' => $surat->status === 'dibatalkan',
                'nomor_surat' => $surat->nomor_surat,
                'jenis_surat' => $surat->jenisSurat->nama,
                'nama_pemohon' => $this->maskNama($surat->pemohon?->nama),
                'nik_pemohon' => $this->maskNik($surat->pemohon?->nik),
                'tanggal_terbit' => $surat->tanggal_terbit?->toISOString(),
                'rt' => $surat->rt?->nomor,
                'rw' => $surat->rt?->rw?->nomor,
            ],
        ]);
    }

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

    private function maskNik(?string $nik): ?string
    {
        if ($nik === null || strlen($nik) !== 16) {
            return $nik;
        }

        return substr($nik, 0, 6).str_repeat('*', 8).substr($nik, 14, 2);
    }
}
