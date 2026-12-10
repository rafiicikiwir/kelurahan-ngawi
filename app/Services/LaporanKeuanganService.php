<?php

namespace App\Services;

use App\Models\Kas;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanKeuanganService
{
    /**
     * @return array{
     *     kas: Kas,
     *     tahun: int,
     *     bulan: ?int,
     *     saldo_awal: float,
     *     total_masuk: float,
     *     total_keluar: float,
     *     saldo_akhir: float,
     *     transaksis: Collection
     * }
     */
    public function getLaporan(Kas $kas, int $tahun, ?int $bulan = null): array
    {
        $transaksiQuery = $kas->transaksis()->with(['kategori', 'dibuatOleh'])->where('status', 'valid');

        if ($bulan !== null && $bulan > 0) {
            $startDate = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $endDate = Carbon::create($tahun, $bulan, 1)->endOfMonth();

            $masukSebelum = (float) $kas->transaksis()
                ->where('status', 'valid')
                ->where('tanggal', '<', $startDate->toDateString())
                ->where('jenis', 'masuk')
                ->sum('nominal');

            $keluarSebelum = (float) $kas->transaksis()
                ->where('status', 'valid')
                ->where('tanggal', '<', $startDate->toDateString())
                ->where('jenis', 'keluar')
                ->sum('nominal');

            $saldoAwalPeriode = (float) ($kas->saldo_awal + $masukSebelum - $keluarSebelum);

            $transaksis = $transaksiQuery
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderBy('tanggal')
                ->get();
        } else {
            $startDate = Carbon::create($tahun, 1, 1)->startOfYear();
            $endDate = Carbon::create($tahun, 12, 31)->endOfYear();

            $masukSebelum = (float) $kas->transaksis()
                ->where('status', 'valid')
                ->where('tanggal', '<', $startDate->toDateString())
                ->where('jenis', 'masuk')
                ->sum('nominal');

            $keluarSebelum = (float) $kas->transaksis()
                ->where('status', 'valid')
                ->where('tanggal', '<', $startDate->toDateString())
                ->where('jenis', 'keluar')
                ->sum('nominal');

            $saldoAwalPeriode = (float) ($kas->saldo_awal + $masukSebelum - $keluarSebelum);

            $transaksis = $transaksiQuery
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderBy('tanggal')
                ->get();
        }

        $totalMasuk = (float) $transaksis->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (float) $transaksis->where('jenis', 'keluar')->sum('nominal');
        $saldoAkhir = $saldoAwalPeriode + $totalMasuk - $totalKeluar;

        return [
            'kas' => $kas,
            'tahun' => $tahun,
            'bulan' => ($bulan !== null && $bulan > 0) ? $bulan : null,
            'saldo_awal' => $saldoAwalPeriode,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_akhir' => $saldoAkhir,
            'transaksis' => $transaksis,
        ];
    }

    public function downloadCsv(Kas $kas, int $tahun, ?int $bulan = null): StreamedResponse
    {
        $data = $this->getLaporan($kas, $tahun, $bulan);
        $periodLabel = $bulan ? "Bulan-{$bulan}-Tahun-{$tahun}" : "Tahun-{$tahun}";
        $filename = 'laporan-kas-'.str($kas->nama)->slug()."-{$periodLabel}.csv";

        return response()->streamDownload(function () use ($data): void {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM so Excel opens it with correct encoding
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN KEUANGAN KAS']);
            fputcsv($handle, ['Nama Kas', $data['kas']->nama]);
            fputcsv($handle, ['Tahun', $data['tahun']]);
            fputcsv($handle, ['Bulan', $data['bulan'] ?? 'Semua Bulan']);
            fputcsv($handle, ['Saldo Awal', number_format($data['saldo_awal'], 2, ',', '.')]);
            fputcsv($handle, ['Total Pemasukan', number_format($data['total_masuk'], 2, ',', '.')]);
            fputcsv($handle, ['Total Pengeluaran', number_format($data['total_keluar'], 2, ',', '.')]);
            fputcsv($handle, ['Saldo Akhir', number_format($data['saldo_akhir'], 2, ',', '.')]);
            fputcsv($handle, []);
            fputcsv($handle, ['No', 'Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan', 'Dibuat Oleh']);

            foreach ($data['transaksis'] as $index => $trx) {
                fputcsv($handle, [
                    $index + 1,
                    $trx->tanggal->format('d-m-Y'),
                    strtoupper($trx->jenis),
                    $trx->kategori?->nama ?? '-',
                    number_format((float) $trx->nominal, 2, ',', '.'),
                    $trx->keterangan,
                    $trx->dibuatOleh?->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
