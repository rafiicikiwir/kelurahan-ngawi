<?php

namespace App\Services;

use App\Models\KelurahanProfil;
use App\Models\Surat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuratPdfService
{
    /**
     * Render the surat as a PDF document.
     */
    public function render(Surat $surat): \Barryvdh\DomPDF\PDF
    {
        $profil = KelurahanProfil::query()->first();
        $surat->loadMissing([
            'jenisSurat',
            'pemohon.agama',
            'pemohon.pekerjaan',
            'pemohon.pendidikan',
            'rt.rw',
            'persetujuans.user',
            'dibuatOleh',
        ]);

        $verifikasiUrl = route('surat.verifikasi', $surat->verifikasi_token);
        $qrDataUri = $this->qrDataUri($verifikasiUrl);
        $rawIsi = $this->renderTemplate($surat);
        $tanggalTerbitIndo = $this->tanggalIndo($surat->tanggal_terbit ?? now());
        $penandatangan = $this->getPenandatanganData($surat, $profil, $tanggalTerbitIndo);

        return Pdf::loadView('surat.pdf', [
            'surat' => $surat,
            'profil' => $profil,
            'qrDataUri' => $qrDataUri,
            'verifikasiUrl' => $verifikasiUrl,
            'isiSurat' => $rawIsi,
            'isiHtml' => $this->formatBodyToHtml($rawIsi),
            'tanggalTerbitIndo' => $tanggalTerbitIndo,
            'penandatangan' => $penandatangan,
            'formatTtd' => $surat->jenisSurat->format_ttd ?? 'pejabat_penerbit',
        ])->setPaper('a4');
    }

    public function stream(Surat $surat)
    {
        return $this->render($surat)->stream($this->filename($surat));
    }

    public function download(Surat $surat)
    {
        return $this->render($surat)->download($this->filename($surat));
    }

    public function filename(Surat $surat): string
    {
        $nomor = str_replace('/', '-', (string) $surat->nomor_surat);

        return "surat-{$nomor}.pdf";
    }

    /**
     * Build the QR code as a base64 data URI (works offline in DomPDF).
     */
    public function qrDataUri(string $content): string
    {
        $svg = (string) QrCode::format('svg')->size(160)->margin(1)->generate($content);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    /**
     * Replace placeholders in the jenis surat template with penduduk data.
     */
    public function renderTemplate(Surat $surat): string
    {
        $pemohon = $surat->pemohon;

        $replacements = [
            '{{nama}}' => $pemohon?->nama ?? '-',
            '{{nik}}' => $pemohon?->nik ?? '(belum terbit)',
            '{{tempat_lahir}}' => $pemohon?->tempat_lahir ?? '-',
            '{{tanggal_lahir}}' => $pemohon?->tanggal_lahir ? $this->tanggalIndo($pemohon->tanggal_lahir) : '-',
            '{{jenis_kelamin}}' => $pemohon?->jenis_kelamin === 'L' ? 'Laki-laki' : ($pemohon?->jenis_kelamin === 'P' ? 'Perempuan' : '-'),
            '{{agama}}' => $pemohon?->agama?->nama ?? '-',
            '{{pekerjaan}}' => $pemohon?->pekerjaan?->nama ?? '-',
            '{{pendidikan}}' => $pemohon?->pendidikan?->nama ?? '-',
            '{{status_perkawinan}}' => $pemohon?->status_perkawinan ?? '-',
            '{{no_hp}}' => $pemohon?->no_hp ?? '-',
            '{{alamat}}' => $this->alamat($surat),
            '{{rt}}' => $surat->rt?->nomor ?? '-',
            '{{rw}}' => $surat->rt?->rw?->nomor ?? '-',
            '{{kelurahan}}' => KelurahanProfil::query()->value('nama') ?? 'Kelurahan Ngawi',
            '{{keperluan}}' => $surat->keperluan ?? '-',
        ];

        $isi = str_replace(array_keys($replacements), array_values($replacements), $surat->jenisSurat->template);

        // Append extra fields (field_tambahan) from data_tambahan.
        $fieldTambahan = $surat->jenisSurat->field_tambahan ?? [];
        $dataTambahan = $surat->data_tambahan ?? [];
        $extraLines = [];

        foreach ($fieldTambahan as $field) {
            $key = is_array($field) ? ($field['key'] ?? null) : $field;
            if ($key === null) {
                continue;
            }
            $label = is_array($field) ? ($field['label'] ?? $key) : $key;
            $value = $dataTambahan[$key] ?? null;
            if ($value !== null && $value !== '') {
                $extraLines[] = "{$label}\t: {$value}";
            }
        }

        if ($extraLines !== []) {
            $isi .= "\n\n".implode("\n", $extraLines);
        }

        return $isi;
    }

    /**
     * Converts the rendered plain text into structured, elegant HTML.
     * Biodata key-value lines are parsed into a neat 3-column table so colons align perfectly.
     */
    public function formatBodyToHtml(string $text): string
    {
        $paragraphs = preg_split('/\n\s*\n/', trim($text));
        $html = '';

        foreach ($paragraphs as $para) {
            $para = trim($para);
            if ($para === '') {
                continue;
            }

            $lines = explode("\n", $para);
            $matchCount = 0;
            $parsedLines = [];

            foreach ($lines as $line) {
                $trimmedLine = trim($line);
                // Label is between 2 and 40 chars, followed by colon and value
                if (preg_match('/^([^\t:]{2,40})[\t\s]*:[\t\s]*(.+)$/', $trimmedLine, $matches)) {
                    $matchCount++;
                    $parsedLines[] = [
                        'type' => 'pair',
                        'label' => trim($matches[1]),
                        'value' => trim($matches[2]),
                    ];
                } else {
                    $parsedLines[] = [
                        'type' => 'text',
                        'text' => $trimmedLine,
                    ];
                }
            }

            if ($matchCount > 0 && ($matchCount >= count($lines) / 2)) {
                $html .= "<table class=\"table-biodata\">\n";
                foreach ($parsedLines as $item) {
                    if ($item['type'] === 'pair') {
                        $html .= '  <tr><td class="col-label">'.htmlspecialchars($item['label']).'</td><td class="col-sep">:</td><td class="col-value">'.htmlspecialchars($item['value'])."</td></tr>\n";
                    } else {
                        $html .= '  <tr><td colspan="3" class="col-note">'.htmlspecialchars($item['text'])."</td></tr>\n";
                    }
                }
                $html .= "</table>\n";
            } else {
                $html .= '<p class="paragraf">'.nl2br(htmlspecialchars($para))."</p>\n";
            }
        }

        return $html;
    }

    /**
     * Prepare data for RT, RW, and Lurah signatories.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getPenandatanganData(Surat $surat, ?KelurahanProfil $profil, string $tanggalTerbitIndo): array
    {
        // 1. Ketua RT
        $rtNomor = $surat->rt?->nomor ?? '-';
        $rtUser = rescue(fn () => User::role('rt')->where('rt_id', $surat->rt_id)->first(), null, false);
        $rtPersetujuan = $surat->persetujuans->firstWhere('tahap', 'rt');

        if ($rtUser) {
            $rtNama = $rtUser->name;
        } elseif ($rtPersetujuan && $rtPersetujuan->user && rescue(fn () => $rtPersetujuan->user->hasRole('rt'), false, false)) {
            $rtNama = $rtPersetujuan->user->name;
        } else {
            $rtNama = "Ketua RT {$rtNomor}";
        }

        $rtDisetujui = $rtPersetujuan && $rtPersetujuan->keputusan === 'setuju';

        // 2. Ketua RW
        $rwNomor = $surat->rt?->rw?->nomor ?? '-';
        $rwUser = rescue(fn () => User::role('rw')->where('rw_id', $surat->rt?->rw_id)->first(), null, false);
        $rwPersetujuan = $surat->persetujuans->firstWhere('tahap', 'rw');

        if ($rwUser) {
            $rwNama = $rwUser->name;
        } elseif ($rwPersetujuan && $rwPersetujuan->user && rescue(fn () => $rwPersetujuan->user->hasRole('rw'), false, false)) {
            $rwNama = $rwPersetujuan->user->name;
        } else {
            $rwNama = "Ketua RW {$rwNomor}";
        }

        $rwDisetujui = $rwPersetujuan && $rwPersetujuan->keputusan === 'setuju';

        // 3. Lurah
        $lurahUser = rescue(fn () => User::role('lurah')->first(), null, false);
        $lurahNama = $profil?->nama_lurah ?? $lurahUser?->name ?? 'Lurah Ngawi';
        $lurahNip = $profil?->nip_lurah;
        $lurahDisetujui = $surat->status === 'terbit' || $surat->persetujuans->where('tahap', 'lurah')->where('keputusan', 'setuju')->isNotEmpty();

        return [
            'rt' => [
                'nomor' => $rtNomor,
                'nama' => $rtNama,
                'disetujui' => $rtDisetujui,
                'tanggal' => $rtPersetujuan?->diputuskan_pada ? $this->tanggalIndo($rtPersetujuan->diputuskan_pada) : $tanggalTerbitIndo,
            ],
            'rw' => [
                'nomor' => $rwNomor,
                'nama' => $rwNama,
                'disetujui' => $rwDisetujui,
                'tanggal' => $rwPersetujuan?->diputuskan_pada ? $this->tanggalIndo($rwPersetujuan->diputuskan_pada) : $tanggalTerbitIndo,
            ],
            'lurah' => [
                'nama' => $lurahNama,
                'nip' => $lurahNip,
                'disetujui' => $lurahDisetujui,
                'tanggal' => $tanggalTerbitIndo,
            ],
        ];
    }

    /**
     * Indonesian standard date format: "16 Oktober 2026".
     */
    public function tanggalIndo(Carbon|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return $carbon->format('d').' '.$bulan[(int) $carbon->format('m')].' '.$carbon->format('Y');
    }

    private function alamat(Surat $surat): string
    {
        $kk = $surat->pemohon?->anggotaKeluargas()
            ->whereNotNull('aktif_penduduk_id')
            ->with('kartuKeluarga')
            ->first()
            ?->kartuKeluarga;

        $alamatTinggal = $kk?->alamat_tinggal;
        $rtNomor = $surat->rt?->nomor ? 'RT '.$surat->rt->nomor : '';
        $rwNomor = $surat->rt?->rw?->nomor ? 'RW '.$surat->rt->rw->nomor : '';
        $wilayah = trim("{$rtNomor} {$rwNomor}");

        if ($alamatTinggal) {
            if ($wilayah !== '' && ! str_contains(strtoupper($alamatTinggal), 'RT')) {
                return "{$alamatTinggal}, {$wilayah}";
            }

            return $alamatTinggal;
        }

        return $wilayah !== '' ? $wilayah : '-';
    }
}
