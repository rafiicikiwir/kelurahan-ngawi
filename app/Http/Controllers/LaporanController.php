<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\StatistikService;
use App\Support\AksesWilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function penduduk(Request $request, StatistikService $service): View
    {
        abort_unless($request->user()?->can('View:LaporanPenduduk'), 403);

        return view('laporan.penduduk-cetak', $this->hitungLaporanPenduduk($request, $service));
    }

    public function pendudukExcel(Request $request, StatistikService $service): StreamedResponse
    {
        abort_unless($request->user()?->can('View:LaporanPenduduk'), 403);

        $data = $this->hitungLaporanPenduduk($request, $service);

        $this->catatEkspor($request, 'laporan.penduduk.excel');

        return $this->streamCsv('laporan-jumlah-penduduk', function ($handle) use ($data): void {
            fputcsv($handle, ['LAPORAN JUMLAH PENDUDUK']);
            fputcsv($handle, ['Wilayah', $data['wilayah_label']]);
            fputcsv($handle, ['Tanggal Cetak', now()->format('d-m-Y')]);
            fputcsv($handle, []);

            fputcsv($handle, ['Total Penduduk Aktif', $data['total_aktif']]);
            fputcsv($handle, []);

            fputcsv($handle, ['Per Jenis Kelamin']);
            fputcsv($handle, ['Jenis Kelamin', 'Jumlah']);
            foreach ($data['per_jenis_kelamin'] as $jenisKelamin => $total) {
                fputcsv($handle, [$jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan', $total]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['Per Kelompok Umur']);
            fputcsv($handle, ['Kelompok Umur', 'Jumlah']);
            foreach ($data['per_kelompok_umur'] as $kelompok => $total) {
                fputcsv($handle, [$kelompok.' tahun', $total]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['Per Status Domisili']);
            fputcsv($handle, ['Status Domisili', 'Jumlah']);
            foreach ($data['per_status_domisili'] as $status => $total) {
                fputcsv($handle, [str_replace('_', ' ', $status), $total]);
            }
        });
    }

    public function kartuKeluarga(Request $request, StatistikService $service): View
    {
        abort_unless($request->user()?->can('View:LaporanKartuKeluarga'), 403);

        return view('laporan.kartu-keluarga-cetak', $this->hitungLaporanKartuKeluarga($request, $service));
    }

    public function kartuKeluargaExcel(Request $request, StatistikService $service): StreamedResponse
    {
        abort_unless($request->user()?->can('View:LaporanKartuKeluarga'), 403);

        $data = $this->hitungLaporanKartuKeluarga($request, $service);

        $this->catatEkspor($request, 'laporan.kartu-keluarga.excel');

        return $this->streamCsv('laporan-jumlah-kk', function ($handle) use ($data): void {
            fputcsv($handle, ['LAPORAN JUMLAH KARTU KELUARGA']);
            fputcsv($handle, ['Wilayah', $data['wilayah_label']]);
            fputcsv($handle, ['Tanggal Cetak', now()->format('d-m-Y')]);
            fputcsv($handle, []);

            fputcsv($handle, ['Total KK Aktif', $data['total_aktif']]);
            fputcsv($handle, ['KK Nonaktif', $data['per_status']['nonaktif']]);
            fputcsv($handle, ['Rata-rata Anggota per KK', number_format($data['rata_rata_anggota'], 2, ',', '.')]);
            fputcsv($handle, []);

            fputcsv($handle, ['Per Jenis KK']);
            fputcsv($handle, ['Jenis KK', 'Jumlah']);
            foreach ($data['per_status_kk'] as $jenisKk => $total) {
                fputcsv($handle, [str_replace('_', ' ', $jenisKk), $total]);
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    protected function hitungLaporanPenduduk(Request $request, StatistikService $service): array
    {
        $service->batasiWilayah($this->rtIdDariRequest($request));

        return [
            'wilayah_label' => $this->wilayahLabel($request),
            'total_aktif' => $service->totalPendudukAktif(),
            'per_jenis_kelamin' => $service->pendudukPerJenisKelamin(),
            'per_kelompok_umur' => $service->pendudukPerKelompokUmur(),
            'per_status_domisili' => $service->pendudukPerStatusDomisili(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function hitungLaporanKartuKeluarga(Request $request, StatistikService $service): array
    {
        $service->batasiWilayah($this->rtIdDariRequest($request));

        return [
            'wilayah_label' => $this->wilayahLabel($request),
            'total_aktif' => $service->totalKartuKeluargaAktif(),
            'per_status' => $service->kartuKeluargaPerStatus(),
            'per_status_kk' => $service->kartuKeluargaPerStatusKK(),
            'rata_rata_anggota' => $service->rataRataAnggotaPerKK(),
        ];
    }

    /**
     * RT dari query string yang sudah divalidasi terhadap cakupan pengguna.
     *
     * @return array<int>|null
     */
    protected function rtIdDariRequest(Request $request): ?array
    {
        $request->validate([
            'rt_id' => ['nullable', 'integer', 'exists:rts,id'],
            'rw_id' => ['nullable', 'integer', 'exists:rws,id'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $cakupan = AksesWilayah::rtIdsCakupan($user);

        if ($request->filled('rt_id')) {
            $rtId = (int) $request->query('rt_id');
            abort_if($cakupan !== null && ! in_array($rtId, $cakupan, true), 403);

            return [$rtId];
        }

        if ($request->filled('rw_id')) {
            $rtIds = DB::table('rts')
                ->where('rw_id', (int) $request->query('rw_id'))
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            if ($cakupan !== null) {
                $rtIds = array_values(array_intersect($rtIds, $cakupan));
                abort_if($rtIds === [], 403);
            }

            return $rtIds;
        }

        return null;
    }

    protected function wilayahLabel(Request $request): string
    {
        $user = $request->user();

        if ($request->filled('rt_id')) {
            return 'RT '.DB::table('rts')->where('id', (int) $request->query('rt_id'))->value('nomor');
        }

        if ($request->filled('rw_id')) {
            return 'RW '.DB::table('rws')->where('id', (int) $request->query('rw_id'))->value('nomor');
        }

        if ($user->rt_id !== null) {
            return 'RT '.DB::table('rts')->where('id', $user->rt_id)->value('nomor');
        }

        if ($user->rw_id !== null) {
            return 'RW '.DB::table('rws')->where('id', $user->rw_id)->value('nomor');
        }

        return 'Kelurahan';
    }

    protected function catatEkspor(Request $request, string $aktivitas): void
    {
        // shortcut: audit logging deferred until spatie/laravel-activitylog installed
    }

    /**
     * @param  callable(resource): void  $callback
     */
    protected function streamCsv(string $basename, callable $callback): StreamedResponse
    {
        $filename = $basename.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($callback): void {
            $handle = fopen('php://output', 'w');
            // BOM agar Excel membaca UTF-8 dengan benar.
            fwrite($handle, "\xEF\xBB\xBF");

            $callback($handle);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
