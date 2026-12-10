<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\Rt;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data skala besar untuk uji performa: kurang lebih 10.000 penduduk.
 *
 * Seeder ini TIDAK dipanggil otomatis oleh DatabaseSeeder. Jalankan manual:
 *
 *     php artisan db:seed --class=LargeDatasetSeeder
 *
 * Seeder mengasumsikan master data (wilayah, agama, pekerjaan, pendidikan)
 * sudah terisi oleh DatabaseSeeder.
 */
class LargeDatasetSeeder extends Seeder
{
    private const JUMLAH_PENDUDUK = 10_000;

    private const ANGGOTA_PER_KK = 4;

    public function run(): void
    {
        $rts = Rt::query()->orderBy('id')->pluck('id')->all();
        $agamaIds = Agama::query()->pluck('id')->all();
        $pendidikanIds = Pendidikan::query()->pluck('id')->all();
        $pekerjaanIds = Pekerjaan::query()->pluck('id')->all();

        if (empty($rts) || empty($agamaIds) || empty($pendidikanIds) || empty($pekerjaanIds)) {
            $this->command?->error('Jalankan DatabaseSeeder terlebih dahulu agar master data tersedia.');

            return;
        }

        $faker = Factory::create('id_ID');
        $faker->seed(20261010);

        $jumlahKk = (int) ceil(self::JUMLAH_PENDUDUK / self::ANGGOTA_PER_KK);

        // Bersihkan data penduduk/KK skala besar sebelumnya (tanpa menyentuh master
        // data). Dilakukan hati-hati: dilewati bila masih ada surat/peristiwa yang
        // merujuk ke penduduk agar tidak melanggar foreign key.
        try {
            AnggotaKeluarga::query()->delete();
            KartuKeluarga::query()->forceDelete();
            Penduduk::query()->forceDelete();
        } catch (\Throwable $exception) {
            $this->command?->warn('Pembersihan data lama dilewati: '.$exception->getMessage());
        }

        $now = now()->toDateTimeString();

        $this->command?->info("Membuat {$jumlahKk} KK dan ".self::JUMLAH_PENDUDUK.' penduduk...');

        $rtCount = count($rts);
        $nikCounter = 0;
        $pendudukBatch = [];
        $anggotaBatch = [];
        $kkBatch = [];

        $kkIdSeed = (int) (DB::table('kartu_keluargas')->max('id') ?? 0);
        $pendudukIdSeed = (int) (DB::table('penduduks')->max('id') ?? 0);

        for ($kkIndex = 0; $kkIndex < $jumlahKk; $kkIndex++) {
            $kkId = ++$kkIdSeed;
            $rtId = $rts[$kkIndex % $rtCount];

            $kkBatch[] = [
                'id' => $kkId,
                'no_kk' => str_pad((string) (9_000_000_000_000 + $kkIndex), 16, '0', STR_PAD_LEFT),
                'status_kk' => 'kelurahan',
                'rt_id' => $rtId,
                'alamat_tinggal' => 'Jl. '.$faker->streetName().' No. '.$faker->numberBetween(1, 200),
                'alamat_asal' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            for ($anggota = 0; $anggota < self::ANGGOTA_PER_KK; $anggota++) {
                if ($nikCounter >= self::JUMLAH_PENDUDUK) {
                    break;
                }

                $pendudukId = ++$pendudukIdSeed;
                $umur = $faker->numberBetween(0, 80);
                $tanggalLahir = now()->subYears($umur)->subDays($faker->numberBetween(0, 364));

                $hubungan = match ($anggota) {
                    0 => 'kepala keluarga',
                    1 => 'istri',
                    default => 'anak',
                };

                $pendudukBatch[] = [
                    'id' => $pendudukId,
                    'nik' => '3519'.str_pad((string) $nikCounter, 12, '0', STR_PAD_LEFT),
                    'nik_status' => 'terbit',
                    'nama' => $faker->name($hubungan === 'kepala keluarga' ? 'male' : null),
                    'jenis_kelamin' => $hubungan === 'kepala keluarga' ? 'L' : $faker->randomElement(['L', 'P']),
                    'tempat_lahir' => $faker->city(),
                    'tanggal_lahir' => $tanggalLahir->toDateString(),
                    'agama_id' => $faker->randomElement($agamaIds),
                    'status_perkawinan' => $umur >= 25 ? $faker->randomElement(['kawin', 'belum kawin']) : 'belum kawin',
                    'pendidikan_id' => $faker->randomElement($pendidikanIds),
                    'pekerjaan_id' => $faker->randomElement($pekerjaanIds),
                    'golongan_darah' => $faker->randomElement(['A', 'B', 'AB', 'O']),
                    'no_hp' => '08'.$faker->numerify('##########'),
                    'email' => null,
                    'rt_id' => $rtId,
                    'status_domisili' => 'tetap',
                    'tanggal_masuk' => $faker->dateTimeBetween('-10 years', '-1 day')->format('Y-m-d'),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $anggotaBatch[] = [
                    'kartu_keluarga_id' => $kkId,
                    'penduduk_id' => $pendudukId,
                    'hubungan' => $hubungan,
                    'tanggal_masuk' => $faker->dateTimeBetween('-10 years', '-1 month')->format('Y-m-d'),
                    'tanggal_keluar' => null,
                    'alasan_keluar' => null,
                    'aktif_penduduk_id' => $pendudukId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $nikCounter++;

                if (count($pendudukBatch) >= 1000) {
                    DB::table('penduduks')->insert($pendudukBatch);
                    $pendudukBatch = [];
                }

                if (count($anggotaBatch) >= 1000) {
                    // Pastikan penduduk dan KK terkait sudah tersimpan sebelum
                    // anggota (foreign key).
                    if (! empty($pendudukBatch)) {
                        DB::table('penduduks')->insert($pendudukBatch);
                        $pendudukBatch = [];
                    }

                    if (! empty($kkBatch)) {
                        DB::table('kartu_keluargas')->insert($kkBatch);
                        $kkBatch = [];
                    }

                    DB::table('anggota_keluargas')->insert($anggotaBatch);
                    $anggotaBatch = [];
                }
            }

            if (count($kkBatch) >= 1000) {
                DB::table('kartu_keluargas')->insert($kkBatch);
                $kkBatch = [];
            }
        }

        if (! empty($kkBatch)) {
            DB::table('kartu_keluargas')->insert($kkBatch);
        }

        if (! empty($pendudukBatch)) {
            DB::table('penduduks')->insert($pendudukBatch);
        }

        if (! empty($anggotaBatch)) {
            DB::table('anggota_keluargas')->insert($anggotaBatch);
        }

        $this->command?->info('Selesai: '.Penduduk::query()->count().' penduduk, '.KartuKeluarga::query()->count().' KK.');
    }
}
