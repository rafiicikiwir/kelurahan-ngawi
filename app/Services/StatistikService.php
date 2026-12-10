<?php

namespace App\Services;

use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\Penduduk;
use App\Models\User;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Satu sumber angka untuk laporan dan dashboard.
 *
 * Query memakai model yang sudah dibatasi WilayahScope, sehingga angka untuk
 * user RT/RW otomatis terbatas pada wilayahnya. Admin dan Lurah tanpa batas
 * boleh mempersempit lewat batasiWilayah(). Angka laporan dan dashboard selalu
 * identik karena keduanya memanggil class ini.
 */
class StatistikService
{
    /**
     * Daftar rt_id pilihan Admin/Lurah; null berarti memakai WilayahScope saja.
     *
     * @var array<int>|null
     */
    protected ?array $rtIds = null;

    /**
     * @param  array<int>|null  $rtIds
     */
    public function batasiWilayah(?array $rtIds = null): static
    {
        $this->rtIds = $rtIds === null ? null : array_map('intval', $rtIds);

        return $this;
    }

    public function totalPendudukAktif(): int
    {
        return $this->queryPenduduk()->where('is_active', true)->count();
    }

    public function totalKartuKeluargaAktif(): int
    {
        return $this->queryKartuKeluarga()->where('is_active', true)->count();
    }

    /**
     * @return array<string, int>
     */
    public function pendudukPerJenisKelamin(): array
    {
        return $this->queryPenduduk()
            ->where('is_active', true)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * @return array<string, int>
     */
    public function pendudukPerKelompokUmur(): array
    {
        $kelompok = [
            '0-4' => 0,
            '5-14' => 0,
            '15-24' => 0,
            '25-44' => 0,
            '45-59' => 0,
            '60+' => 0,
        ];

        $this->queryPenduduk()
            ->where('is_active', true)
            ->select('tanggal_lahir')
            ->get()
            ->each(function (Penduduk $penduduk) use (&$kelompok): void {
                $umur = Carbon::parse($penduduk->tanggal_lahir)->age;

                match (true) {
                    $umur <= 4 => $kelompok['0-4']++,
                    $umur <= 14 => $kelompok['5-14']++,
                    $umur <= 24 => $kelompok['15-24']++,
                    $umur <= 44 => $kelompok['25-44']++,
                    $umur <= 59 => $kelompok['45-59']++,
                    default => $kelompok['60+']++,
                };
            });

        return $kelompok;
    }

    /**
     * @return array<string, int>
     */
    public function pendudukPerStatusDomisili(): array
    {
        return $this->queryPenduduk()
            ->where('is_active', true)
            ->select('status_domisili', DB::raw('count(*) as total'))
            ->groupBy('status_domisili')
            ->pluck('total', 'status_domisili')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * @return array{aktif: int, nonaktif: int}
     */
    public function kartuKeluargaPerStatus(): array
    {
        return [
            'aktif' => $this->queryKartuKeluarga()->where('is_active', true)->count(),
            'nonaktif' => $this->queryKartuKeluarga()->where('is_active', false)->count(),
        ];
    }

    /**
     * @return array<string, int>
     */
    public function kartuKeluargaPerStatusKK(): array
    {
        return $this->queryKartuKeluarga()
            ->where('is_active', true)
            ->select('status_kk', DB::raw('count(*) as total'))
            ->groupBy('status_kk')
            ->pluck('total', 'status_kk')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    public function rataRataAnggotaPerKK(): float
    {
        $totalKK = $this->totalKartuKeluargaAktif();

        if ($totalKK === 0) {
            return 0;
        }

        $kkAktif = $this->queryKartuKeluarga()->where('is_active', true)->pluck('id');

        $totalAnggota = DB::table('anggota_keluargas')
            ->whereIn('kartu_keluarga_id', $kkAktif)
            ->whereNotNull('aktif_penduduk_id')
            ->count();

        return round($totalAnggota / $totalKK, 2);
    }

    public function kelahiranBulanIni(): int
    {
        return $this->queryPeristiwaBulanIni(Kelahiran::query())->count();
    }

    public function kematianBulanIni(): int
    {
        return $this->queryPeristiwaBulanIni(Kematian::query())->count();
    }

    public function mutasiBulanIni(): int
    {
        return $this->queryPeristiwaBulanIni(Mutasi::query())->count();
    }

    /**
     * Jumlah RW dan RT untuk dashboard Lurah.
     *
     * @return array{rw: int, rt: int, rata_rata_rt_per_rw: float}
     */
    public function statistikWilayah(): array
    {
        $totalRw = DB::table('rws')->count();
        $totalRt = DB::table('rts')->count();

        return [
            'rw' => $totalRw,
            'rt' => $totalRt,
            'rata_rata_rt_per_rw' => $totalRw > 0 ? round($totalRt / $totalRw, 2) : 0,
        ];
    }

    /**
     * Perbandingan penduduk dan KK antar RT dalam satu RW (dashboard RW).
     *
     * @return array<int, array{rt: string, penduduk: int, kk: int}>
     */
    public function statistikPerRT(int $rwId): array
    {
        $user = auth()->user();
        $cakupan = $user instanceof User ? AksesWilayah::rtIdsCakupan($user) : null;

        $rtIds = DB::table('rts')
            ->where('rw_id', $rwId)
            ->when($cakupan !== null, fn ($query) => $query->whereIn('id', $cakupan))
            ->pluck('id');

        $pendudukPerRt = Penduduk::withoutGlobalScopes()
            ->where('is_active', true)
            ->whereIn('rt_id', $rtIds)
            ->select('rt_id', DB::raw('count(*) as total'))
            ->groupBy('rt_id')
            ->pluck('total', 'rt_id');

        $kkPerRt = KartuKeluarga::withoutGlobalScopes()
            ->where('is_active', true)
            ->whereIn('rt_id', $rtIds)
            ->select('rt_id', DB::raw('count(*) as total'))
            ->groupBy('rt_id')
            ->pluck('total', 'rt_id');

        return DB::table('rts')
            ->whereIn('id', $rtIds)
            ->orderBy('nomor')
            ->get()
            ->map(fn ($rt) => [
                'rt' => $rt->nomor,
                'penduduk' => (int) ($pendudukPerRt[$rt->id] ?? 0),
                'kk' => (int) ($kkPerRt[$rt->id] ?? 0),
            ])
            ->all();
    }

    public function saldoKas(?string $level = null): float
    {
        $query = Kas::query()->when($level, fn ($q) => $q->where('level', $level));

        return (float) $query->get()->sum(fn (Kas $kas) => $kas->hitungSaldo());
    }

    /**
     * @return Builder<Penduduk>
     */
    protected function queryPenduduk(): Builder
    {
        return Penduduk::query()->when(
            $this->rtIds !== null,
            fn (Builder $query): Builder => $query->whereIn('rt_id', $this->rtIds)
        );
    }

    /**
     * @return Builder<KartuKeluarga>
     */
    protected function queryKartuKeluarga(): Builder
    {
        return KartuKeluarga::query()->when(
            $this->rtIds !== null,
            fn (Builder $query): Builder => $query->whereIn('rt_id', $this->rtIds)
        );
    }

    /**
     * @template TModel of Kelahiran|Kematian|Mutasi
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    protected function queryPeristiwaBulanIni(Builder $query): Builder
    {
        $hariIni = Carbon::now();

        return $query
            ->when(
                $this->rtIds !== null,
                fn (Builder $q): Builder => $q->whereHas('kartuKeluarga', fn (Builder $kk): Builder => $kk->whereIn('rt_id', $this->rtIds))
            )
            ->whereNull('dibatalkan_pada')
            ->whereYear('created_at', $hariIni->year)
            ->whereMonth('created_at', $hariIni->month);
    }
}
