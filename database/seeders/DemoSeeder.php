<?php

namespace Database\Seeders;

use App\Actions\DecideSurat;
use App\Actions\RecordBirth;
use App\Actions\RecordDeath;
use App\Actions\RecordMutation;
use App\Actions\RecordTransaksi;
use App\Actions\SubmitSurat;
use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\PeriodeKas;
use App\Models\Rt;
use App\Models\Surat;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;

/**
 * Data demo deterministik untuk UAT: 40 penduduk, 12 KK, peristiwa,
 * surat pada setiap status, dan kas tiga bulan dengan satu periode tertutup.
 */
class DemoSeeder extends Seeder
{
    private Generator $faker;

    /** @var array<int, Penduduk> */
    private array $penduduks = [];

    private int $nikCounter = 0;

    public function run(): void
    {
        if (app()->runningUnitTests() && ! $this->shouldRunInTests()) {
            $this->command?->warn('DemoSeeder dilewati saat pengujian; gunakan --force-demo untuk memaksa.');

            return;
        }

        $this->faker = FakerFactory::create('id_ID');
        $this->faker->seed(20261009);

        $admin = User::query()->where('email', 'admin@ngawi.com')->firstOrFail();
        $lurah = User::query()->where('email', 'lurah@ngawi.com')->firstOrFail();
        $rwUser = User::query()->where('email', 'rw@ngawi.com')->firstOrFail();
        $rt01User = User::query()->where('email', 'rt01@ngawi.com')->firstOrFail();

        $agamaIds = Agama::query()->pluck('id')->all();
        $pendidikanIds = Pendidikan::query()->pluck('id')->all();
        $pekerjaanIds = Pekerjaan::query()->pluck('id')->all();

        $rts = Rt::query()->with('rw')->orderBy('rw_id')->orderBy('nomor')->get();

        // 12 KK: 10 KK Kelurahan + 2 KK Luar Kelurahan, tersebar di 4 RT.
        $kkKelurahan = [];
        $umurPlan = $this->umurPlan();

        $anggotaIndex = 0;
        for ($i = 0; $i < 10; $i++) {
            $rt = $rts[$i % $rts->count()];
            $kk = KartuKeluarga::query()->create([
                'no_kk' => $this->nomorKK($i + 1),
                'status_kk' => 'kelurahan',
                'rt_id' => $rt->id,
                'alamat_tinggal' => 'Jl. '.$this->faker->streetName().' No. '.$this->faker->numberBetween(1, 80),
                'is_active' => true,
            ]);
            $kkKelurahan[] = ['kk' => $kk, 'rt' => $rt];
        }

        // Bangun penduduk dan anggota KK.
        $jumlahAnggotaPerKk = [4, 5, 3, 4, 3, 4, 3, 4, 3, 3]; // total = 36
        foreach ($kkKelurahan as $index => $data) {
            $target = $jumlahAnggotaPerKk[$index];
            $hubunganUrutan = $this->hubunganUrutan($target);

            foreach ($hubunganUrutan as $urutan => $hubungan) {
                $umur = $umurPlan[$anggotaIndex] ?? $this->faker->numberBetween(0, 80);
                $anggotaIndex++;

                $penduduk = $this->buatPenduduk(
                    rtId: $data['rt']->id,
                    umur: $umur,
                    hubungan: $hubungan,
                    agamaId: $agamaIds,
                    pendidikanId: $pendidikanIds,
                    pekerjaanId: $pekerjaanIds,
                    denganNik: true,
                );

                $this->penduduks[$penduduk->id] = $penduduk;

                AnggotaKeluarga::query()->create([
                    'kartu_keluarga_id' => $data['kk']->id,
                    'penduduk_id' => $penduduk->id,
                    'hubungan' => $hubungan,
                    'tanggal_masuk' => $this->faker->dateTimeBetween('-10 years', '-1 month')->format('Y-m-d'),
                    'aktif_penduduk_id' => $penduduk->id,
                ]);
            }

            $data['kk']->update(['is_active' => true]);
        }

        // 2 KK Luar Kelurahan (pindah datang) — penduduk domisili sementara, tanpa tanggal masuk.
        $kkLuarList = [];
        for ($i = 0; $i < 2; $i++) {
            $rt = $rts[$i];
            $kk = KartuKeluarga::query()->create([
                'no_kk' => $this->nomorKK(11 + $i),
                'status_kk' => 'luar kelurahan',
                'rt_id' => $rt->id,
                'alamat_tinggal' => 'Jl. '.$this->faker->streetName().' No. '.$this->faker->numberBetween(1, 80),
                'alamat_asal' => $this->faker->city().', '.$this->faker->state(),
                'is_active' => false,
            ]);

            $kepala = $this->buatPenduduk(
                rtId: $rt->id,
                umur: $this->faker->numberBetween(25, 55),
                hubungan: 'kepala keluarga',
                agamaId: $agamaIds,
                pendidikanId: $pendidikanIds,
                pekerjaanId: $pekerjaanIds,
                denganNik: true,
                domisili: 'sementara',
                tanggalMasuk: null,
            );
            AnggotaKeluarga::query()->create([
                'kartu_keluarga_id' => $kk->id,
                'penduduk_id' => $kepala->id,
                'hubungan' => 'kepala keluarga',
                'tanggal_masuk' => now()->toDateString(),
                'aktif_penduduk_id' => null,
            ]);

            $kkLuarList[] = ['kk' => $kk, 'rt' => $rt, 'kepala' => $kepala];
        }

        // Peristiwa kependudukan contoh.
        $this->loginSebagai($admin->id);

        try {
            $this->contohKelahiran($kkKelurahan[0]['kk'], $admin->id);
            $this->contohPindahKeluar($kkKelurahan[1]['kk'], $admin->id);
            $this->contohKematian($kkKelurahan[2]['kk'], $admin->id);
            $this->contohPindahDatang($kkLuarList[0]['kk'], $kkLuarList[0]['kepala'], $admin->id);
        } finally {
            auth()->logout();
        }

        // Surat pada setiap status.
        $this->contohSurat($admin->id, $rt01User->id, $rwUser->id, $lurah->id);

        // Kas tiga bulan + satu periode tertutup.
        $this->contohKas($admin, $rt01User);

        $this->catatAngka($kkKelurahan, $kkLuarList);
    }

    /**
     * DemoSeeder dilewati pada pengujian otomatis agar suite tetap cepat dan
     * terisolasi. Paksa dengan env SIKEL_DEMO_SEED_FORCE=true bila diperlukan.
     */
    private function shouldRunInTests(): bool
    {
        return (bool) env('SIKEL_DEMO_SEED_FORCE', false);
    }

    /**
     * @return array<int, int>
     */
    private function umurPlan(): array
    {
        return [
            42, 40, 15, 10,      // KK 1
            38, 36, 12, 8, 5,    // KK 2
            65, 20, 3,           // KK 3
            50, 47, 18, 14,      // KK 4
            78, 22, 1,           // KK 5
            33, 30, 6, 0,        // KK 6
            58, 25, 16,          // KK 7
            44, 41, 9, 4,        // KK 8
            71, 28, 2,           // KK 9
            36, 34, 7,           // KK 10
        ];
    }

    /**
     * @return array<int, string>
     */
    private function hubunganUrutan(int $jumlah): array
    {
        $urutan = ['kepala keluarga', 'istri', 'anak', 'anak', 'anak', 'orang tua', 'famili lain'];

        return array_slice($urutan, 0, $jumlah);
    }

    private function nomorKK(int $urut): string
    {
        return str_pad((string) $urut, 16, '0', STR_PAD_LEFT);
    }

    private function nomorNik(int $urut): string
    {
        return '3518'.str_pad((string) $urut, 12, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<int, int>  $agamaId
     * @param  array<int, int>  $pendidikanId
     * @param  array<int, int>  $pekerjaanId
     */
    private function buatPenduduk(
        int $rtId,
        int $umur,
        string $hubungan,
        array $agamaId,
        array $pendidikanId,
        array $pekerjaanId,
        bool $denganNik = true,
        string $domisili = 'tetap',
        ?string $tanggalMasuk = 'auto',
    ): Penduduk {
        $tanggalLahir = now()->subYears($umur)->subDays($this->faker->numberBetween(0, 364));

        $this->nikCounter++;
        $nik = $denganNik ? $this->nomorNik($this->nikCounter) : null;

        return Penduduk::query()->create([
            'nik' => $nik,
            'nik_status' => $denganNik ? 'terbit' : 'belum_terbit',
            'nama' => $this->faker->name($hubungan === 'kepala keluarga' ? 'male' : null),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $tanggalLahir->toDateString(),
            'agama_id' => $this->faker->randomElement($agamaId),
            'status_perkawinan' => $umur >= 25 ? $this->faker->randomElement(['kawin', 'belum kawin']) : 'belum kawin',
            'pendidikan_id' => $this->faker->randomElement($pendidikanId),
            'pekerjaan_id' => $this->faker->randomElement($pekerjaanId),
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
            'no_hp' => '08'.$this->faker->numerify('##########'),
            'rt_id' => $rtId,
            'status_domisili' => $domisili,
            'tanggal_masuk' => $tanggalMasuk === 'auto' ? $this->faker->dateTimeBetween('-10 years', '-1 day')->format('Y-m-d') : $tanggalMasuk,
            'is_active' => true,
        ]);
    }

    private function contohKelahiran(KartuKeluarga $kk, int $olehId): void
    {
        $anggota = $kk->anggotaAktif()->with('penduduk')->get();
        $ayah = $anggota->firstWhere('penduduk.jenis_kelamin', 'L') ?? $anggota->first();
        $ibu = $anggota->firstWhere('penduduk.jenis_kelamin', 'P') ?? $anggota->last();

        app(RecordBirth::class)->execute([
            'kartu_keluarga_id' => $kk->id,
            'nama' => 'Bayi '.$this->faker->firstName(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => now()->subMonths(3)->toDateString(),
            'anak_ke' => 3,
            'ayah_id' => $ayah?->penduduk_id,
            'ibu_id' => $ibu?->penduduk_id,
            'nomor_akta' => 'AKTA-'.$this->faker->numerify('#####'),
            'dicatat_oleh' => $olehId,
        ]);
    }

    private function contohKematian(KartuKeluarga $kk, int $olehId): void
    {
        // Orang tua (bukan kepala keluarga) yang meninggal agar KK tetap aktif.
        $anggota = $kk->anggotaAktif()->where('hubungan', '!=', 'kepala keluarga')->with('penduduk')->first();

        if (! $anggota) {
            return;
        }

        app(RecordDeath::class)->execute([
            'kartu_keluarga_id' => $kk->id,
            'penduduk_id' => $anggota->penduduk_id,
            'tanggal_meninggal' => now()->subMonth()->toDateString(),
            'tempat_meninggal' => $this->faker->city(),
            'penyebab' => $this->faker->randomElement(['Sakit', 'Usia lanjut', 'Kecelakaan']),
            'nomor_akta' => 'AKTA-MTI-'.$this->faker->numerify('####'),
            'dicatat_oleh' => $olehId,
        ]);
    }

    private function contohPindahKeluar(KartuKeluarga $kk, int $olehId): void
    {
        $anggota = $kk->anggotaAktif()->where('hubungan', 'anak')->with('penduduk')->first();

        if (! $anggota) {
            return;
        }

        app(RecordMutation::class)->execute([
            'jenis' => 'pindah_keluar',
            'kartu_keluarga_id' => $kk->id,
            'penduduk_ids' => [$anggota->penduduk_id],
            'tanggal_mutasi' => now()->subWeeks(3)->toDateString(),
            'alamat_baru' => $this->faker->city().', '.$this->faker->state(),
            'alasan' => 'Pekerjaan',
            'nomor_surat_pindah' => 'PND-'.$this->faker->numerify('###'),
            'dicatat_oleh' => $olehId,
        ]);
    }

    private function contohPindahDatang(KartuKeluarga $kk, Penduduk $kepala, int $olehId): void
    {
        app(RecordMutation::class)->execute([
            'jenis' => 'pindah_datang',
            'kartu_keluarga_id' => $kk->id,
            'penduduk_ids' => [$kepala->id],
            'tanggal_mutasi' => now()->subDays(10)->toDateString(),
            'dicatat_oleh' => $olehId,
        ]);
    }

    private function contohSurat(int $adminId, int $rtIdUser, int $rwIdUser, int $lurahId): void
    {
        $rt = Rt::query()->whereRelation('rw', 'nomor', '01')->where('nomor', '01')->first();
        $pemohon = Penduduk::query()->where('rt_id', $rt?->id)->where('is_active', true)->first()
            ?? array_values($this->penduduks)[0];
        $pemohon2 = Penduduk::query()->where('rt_id', $rt?->id)->where('is_active', true)->skip(1)->first() ?? $pemohon;

        $jenisDom = JenisSurat::query()->where('kode', 'DOM')->first();
        $jenisRt = JenisSurat::query()->where('kode', 'SRT-RT')->first();
        $jenisSktm = JenisSurat::query()->where('kode', 'SKTM')->first();

        if (! $pemohon || ! $jenisDom || ! $jenisRt) {
            return;
        }

        // Surat dibuat oleh user RT di wilayah pemohon.
        $this->loginSebagai($rtIdUser);

        try {
            // Surat menunggu RT.
            app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisDom->id,
                'pemohon_id' => $pemohon->id,
                'keperluan' => 'Pembuatan rekening bank',
            ]);

            // Surat menunggu RW (RT sudah setuju).
            $suratRw = app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisDom->id,
                'pemohon_id' => $pemohon2->id,
                'keperluan' => 'Pendaftaran sekolah',
            ]);
            $this->decideSebagai($suratRw, 'rt', $rtIdUser, 'setuju');

            // Surat menunggu tanda tangan Lurah (RT + RW setuju).
            $suratLurah = app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisDom->id,
                'pemohon_id' => $pemohon2->id,
                'keperluan' => 'Pengurusan izin usaha',
            ]);
            $this->decideSebagai($suratLurah, 'rt', $rtIdUser, 'setuju');
            $this->decideSebagai($suratLurah, 'rw', $rwIdUser, 'setuju');

            // Surat terbit (semua tahap termasuk Lurah).
            $suratTerbit = app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisDom->id,
                'pemohon_id' => $pemohon->id,
                'keperluan' => 'Melamar pekerjaan',
            ]);
            $this->decideSebagai($suratTerbit, 'rt', $rtIdUser, 'setuju');
            $this->decideSebagai($suratTerbit, 'rw', $rwIdUser, 'setuju');
            $this->decideSebagai($suratTerbit, 'lurah', $lurahId, 'setuju');

            // Surat ditolak di tahap RW.
            $suratTolak = app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisDom->id,
                'pemohon_id' => $pemohon2->id,
                'keperluan' => 'Beasiswa',
            ]);
            $this->decideSebagai($suratTolak, 'rt', $rtIdUser, 'setuju');
            $this->decideSebagai($suratTolak, 'rw', $rwIdUser, 'tolak', 'Data belum lengkap.');

            // Surat level RT yang langsung terbit.
            $suratRt = app(SubmitSurat::class)->execute([
                'jenis_surat_id' => $jenisRt->id,
                'pemohon_id' => $pemohon->id,
                'keperluan' => 'Pengantar umum',
            ]);
            $this->decideSebagai($suratRt, 'rt', $rtIdUser, 'setuju');
        } finally {
            auth()->logout();
        }
    }

    private function loginSebagai(int $userId): void
    {
        auth()->loginUsingId($userId);
    }

    private function decideSebagai(Surat $surat, string $tahap, int $userId, string $keputusan, ?string $catatan = null): void
    {
        $previous = auth()->user();
        auth()->loginUsingId($userId);

        try {
            app(DecideSurat::class)->execute($surat, $keputusan, $catatan);
        } catch (\Throwable $exception) {
            $this->command?->warn("Gagal memproses tahap {$tahap} surat #{$surat->id}: {$exception->getMessage()}");
        } finally {
            if ($previous) {
                auth()->login($previous);
            } else {
                auth()->logout();
            }
        }
    }

    private function contohKas(User $admin, User $rt01User): void
    {
        $kasKelurahan = Kas::query()->where('level', 'kelurahan')->first();
        $kasRt = Kas::query()->where('level', 'rt')->whereHas('rt', fn ($q) => $q->where('id', $rt01User->rt_id))->first()
            ?? Kas::query()->where('level', 'rt')->first();

        $katMasuk = KategoriKeuangan::query()->where('jenis', 'masuk')->pluck('id')->all();
        $katKeluar = KategoriKeuangan::query()->where('jenis', 'keluar')->pluck('id')->all();

        if (! $kasKelurahan || empty($katMasuk) || empty($katKeluar)) {
            return;
        }

        $action = app(RecordTransaksi::class);

        // Tiga bulan transaksi kas kelurahan (deterministik, saldo selalu positif).
        $nominalMasuk = [2_500_000, 3_000_000, 1_750_000];
        $nominalKeluar = [850_000, 1_200_000, 600_000];

        for ($bulanMundur = 3; $bulanMundur >= 1; $bulanMundur--) {
            $tanggal = now()->subMonths($bulanMundur)->startOfMonth();

            for ($i = 0; $i < 4; $i++) {
                $masuk = $i % 2 === 0;

                $action->execute($kasKelurahan, $admin, [
                    'tanggal' => $tanggal->copy()->addDays($i * 5)->toDateString(),
                    'jenis' => $masuk ? 'masuk' : 'keluar',
                    'kategori_id' => $masuk
                        ? $katMasuk[$i % count($katMasuk)]
                        : $katKeluar[$i % count($katKeluar)],
                    'nominal' => $masuk
                        ? $nominalMasuk[$bulanMundur - 1]
                        : $nominalKeluar[$bulanMundur - 1],
                    'keterangan' => $masuk
                        ? ['Penerimaan iuran warga', 'Kas sosial bulanan', 'Donasi kegiatan'][$i % 3]
                        : ['Biaya operasional kantor', 'Pengeluaran kegiatan RT', 'Pemeliharaan sarana'][$i % 3],
                ]);
            }
        }

        // Tukar ke kas RT01 untuk transaksi RT (deterministik).
        if ($kasRt) {
            $nominalRtMasuk = [1_200_000, 900_000];
            $nominalRtKeluar = [450_000, 300_000];

            for ($i = 0; $i < 3; $i++) {
                $masuk = $i % 2 === 0;

                $action->execute($kasRt, $rt01User, [
                    'tanggal' => now()->subMonth()->addDays($i * 7)->toDateString(),
                    'jenis' => $masuk ? 'masuk' : 'keluar',
                    'kategori_id' => $masuk
                        ? $katMasuk[$i % count($katMasuk)]
                        : $katKeluar[$i % count($katKeluar)],
                    'nominal' => $masuk
                        ? $nominalRtMasuk[(int) floor($i / 2)]
                        : $nominalRtKeluar[(int) floor($i / 2)],
                    'keterangan' => 'Transaksi kas RT 01',
                ]);
            }
        }

        // Satu periode kas kelurahan yang sudah ditutup (2 bulan lalu).
        $tutupBulan = now()->subMonths(2);
        PeriodeKas::query()->create([
            'kas_id' => $kasKelurahan->id,
            'tahun' => $tutupBulan->year,
            'bulan' => $tutupBulan->month,
            'ditutup_pada' => $tutupBulan->copy()->endOfMonth(),
            'ditutup_oleh' => $admin->id,
            'diverifikasi_pada' => $tutupBulan->copy()->endOfMonth()->addDay(),
            'diverifikasi_oleh' => User::query()->where('email', 'lurah@ngawi.com')->value('id'),
        ]);
    }

    /**
     * Catat angka hasil seed agar uji dashboard dan laporan dapat mengacu.
     *
     * @param  array<int, array{kk: KartuKeluarga, rt: Rt}>  $kkKelurahan
     * @param  array<int, array{kk: KartuKeluarga, rt: Rt, kepala: Penduduk}>  $kkLuarList
     */
    private function catatAngka(array $kkKelurahan, array $kkLuarList): void
    {
        $angka = [
            'penduduk_total' => Penduduk::query()->count(),
            'penduduk_aktif' => Penduduk::query()->where('is_active', true)->count(),
            'kk_total' => KartuKeluarga::query()->count(),
            'kk_aktif' => KartuKeluarga::query()->where('is_active', true)->count(),
            'kk_kelurahan' => KartuKeluarga::query()->where('status_kk', 'kelurahan')->count(),
            'kk_luar_kelurahan' => KartuKeluarga::query()->where('status_kk', 'luar kelurahan')->count(),
            'kelahiran' => Kelahiran::query()->count(),
            'kematian' => Kematian::query()->count(),
            'mutasi' => Mutasi::query()->count(),
            'surat_total' => Surat::query()->count(),
            'surat_terbit' => Surat::query()->where('status', 'terbit')->count(),
            'transaksi_keuangan' => TransaksiKeuangan::query()->count(),
            'periode_ditutup' => PeriodeKas::query()->whereNotNull('ditutup_pada')->count(),
        ];

        $content = "<?php\n\n// Angka hasil DemoSeeder (deterministik). Diperbarui otomatis oleh seeder.\nreturn [\n";

        foreach ($angka as $kunci => $nilai) {
            $content .= "    '".$kunci."' => ".(is_int($nilai) ? $nilai : var_export($nilai, true)).",\n";
        }

        $content .= "];\n";

        $path = base_path('tests/Feature/demo-seed-counts.php');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, $content);
    }
}
