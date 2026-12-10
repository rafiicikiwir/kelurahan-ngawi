<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\KategoriKeuangan;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Data
        $this->seedMasterData();

        // 2. Wilayah (RW & RT)
        [$rw1, $rt1, $rt2] = $this->seedWilayah();

        // 3. Users & Roles
        $this->seedUsersAndRoles($rw1, $rt1);

        // 4. Penduduk & KK
        $this->seedPendudukDanKK($rt1, $rt2);

        // 5. Jenis Surat
        $this->seedJenisSurat();

        // 6. Kategori Keuangan
        $this->seedKategoriKeuangan();

        $this->command->info('✅ Demo data seeded successfully!');
    }

    private function seedMasterData(): void
    {
        // Agama
        $agamas = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        foreach ($agamas as $nama) {
            Agama::firstOrCreate(['nama' => $nama]);
        }

        // Pendidikan
        $pendidikans = [
            'Tidak / Belum Sekolah',
            'Belum Tamat SD/Sederajat',
            'Tamat SD / Sederajat',
            'SLTP/Sederajat',
            'SLTA / Sederajat',
            'Diploma I / II',
            'Akademi/ Diploma III/S. Muda',
            'Diploma IV/ Strata I',
            'Strata II',
            'Strata III',
        ];
        foreach ($pendidikans as $nama) {
            Pendidikan::firstOrCreate(['nama' => $nama]);
        }

        // Pekerjaan
        $pekerjaans = [
            'Belum/Tidak Bekerja',
            'Pelajar/Mahasiswa',
            'Mengurus Rumah Tangga',
            'Pensiunan',
            'Pegawai Negeri Sipil',
            'Tentara Nasional Indonesia',
            'Kepolisian RI',
            'Karyawan Swasta',
            'Wiraswasta',
            'Petani/Pekebun',
            'Buruh Harian Lepas',
        ];
        foreach ($pekerjaans as $nama) {
            Pekerjaan::firstOrCreate(['nama' => $nama]);
        }

        $this->command->info('✓ Master data created');
    }

    private function seedWilayah(): array
    {
        $rw1 = Rw::firstOrCreate(
            ['nomor' => '001'],
            ['nama_ketua' => 'Bapak Suwardi', 'is_active' => true]
        );

        $rt1 = Rt::firstOrCreate(
            ['nomor' => '001', 'rw_id' => $rw1->id],
            ['nama_ketua' => 'Bapak Suparno', 'is_active' => true]
        );

        $rt2 = Rt::firstOrCreate(
            ['nomor' => '002', 'rw_id' => $rw1->id],
            ['nama_ketua' => 'Bapak Joko Susilo', 'is_active' => true]
        );

        $this->command->info('✓ Wilayah (RW & RT) created');

        return [$rw1, $rt1, $rt2];
    }

    private function seedUsersAndRoles($rw1, $rt1): void
    {
        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $lurah = Role::firstOrCreate(['name' => 'lurah', 'guard_name' => 'web']);
        $rwRole = Role::firstOrCreate(['name' => 'rw', 'guard_name' => 'web']);
        $rtRole = Role::firstOrCreate(['name' => 'rt', 'guard_name' => 'web']);

        // Super Admin
        $userAdmin = User::firstOrCreate(
            ['email' => 'admin@kelurahan-ngawi.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        $userAdmin->assignRole($superAdmin);

        // Lurah
        $userLurah = User::firstOrCreate(
            ['email' => 'lurah@kelurahan-ngawi.id'],
            [
                'name' => 'Bapak Lurah Ngawi',
                'password' => Hash::make('password'),
            ]
        );
        $userLurah->assignRole($lurah);

        // RW
        $userRw = User::firstOrCreate(
            ['email' => 'rw001@kelurahan-ngawi.id'],
            [
                'name' => 'Ketua RW 001',
                'password' => Hash::make('password'),
                'rw_id' => $rw1->id,
            ]
        );
        $userRw->assignRole($rwRole);

        // RT
        $userRt = User::firstOrCreate(
            ['email' => 'rt001@kelurahan-ngawi.id'],
            [
                'name' => 'Ketua RT 001',
                'password' => Hash::make('password'),
                'rt_id' => $rt1->id,
                'rw_id' => $rw1->id,
            ]
        );
        $userRt->assignRole($rtRole);

        $this->command->info('✓ Users & roles created');
    }

    private function seedPendudukDanKK($rt1, $rt2): void
    {
        $agamaIslam = Agama::where('nama', 'Islam')->first();
        $pendidikanSMA = Pendidikan::where('nama', 'SLTA / Sederajat')->first();
        $pekerjaanSwasta = Pekerjaan::where('nama', 'Karyawan Swasta')->first();
        $pekerjaanIRT = Pekerjaan::where('nama', 'Mengurus Rumah Tangga')->first();

        // KK 1 - RT 001
        $kk1 = KartuKeluarga::firstOrCreate(
            ['no_kk' => '3518012601240001'],
            [
                'rt_id' => $rt1->id,
                'alamat_tinggal' => 'Jl. Merdeka No. 123, Kelurahan Ngawi',
                'status_kk' => 'kelurahan',
                'is_active' => true,
            ]
        );

        // Kepala Keluarga
        $kepala = Penduduk::firstOrCreate(
            ['nik' => '3518012601800001'],
            [
                'nik_status' => 'terbit',
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Ngawi',
                'tanggal_lahir' => '1980-01-26',
                'agama_id' => $agamaIslam->id,
                'pendidikan_id' => $pendidikanSMA->id,
                'pekerjaan_id' => $pekerjaanSwasta->id,
                'status_perkawinan' => 'kawin',
                'golongan_darah' => 'A',
                'status_domisili' => 'tetap',
                'is_active' => true,
            ]
        );

        AnggotaKeluarga::firstOrCreate([
            'kartu_keluarga_id' => $kk1->id,
            'penduduk_id' => $kepala->id,
            'hubungan' => 'kepala keluarga',
        ]);

        // Istri
        $istri = Penduduk::firstOrCreate(
            ['nik' => '3518012601850002'],
            [
                'nik_status' => 'terbit',
                'nama' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Ngawi',
                'tanggal_lahir' => '1985-03-15',
                'agama_id' => $agamaIslam->id,
                'pendidikan_id' => $pendidikanSMA->id,
                'pekerjaan_id' => $pekerjaanIRT->id,
                'status_perkawinan' => 'kawin',
                'golongan_darah' => 'B',
                'status_domisili' => 'tetap',
                'is_active' => true,
            ]
        );

        AnggotaKeluarga::firstOrCreate([
            'kartu_keluarga_id' => $kk1->id,
            'penduduk_id' => $istri->id,
            'hubungan' => 'istri',
        ]);

        // Anak 1
        $anak1 = Penduduk::firstOrCreate(
            ['nik' => '3518012601100001'],
            [
                'nik_status' => 'terbit',
                'nama' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Ngawi',
                'tanggal_lahir' => '2010-05-20',
                'agama_id' => $agamaIslam->id,
                'pendidikan_id' => Pendidikan::where('nama', 'SLTP/Sederajat')->first()->id,
                'pekerjaan_id' => Pekerjaan::where('nama', 'Pelajar/Mahasiswa')->first()->id,
                'status_perkawinan' => 'belum kawin',
                'golongan_darah' => 'O',
                'status_domisili' => 'tetap',
                'is_active' => true,
            ]
        );

        AnggotaKeluarga::firstOrCreate([
            'kartu_keluarga_id' => $kk1->id,
            'penduduk_id' => $anak1->id,
            'hubungan' => 'anak',
        ]);

        // KK 2 - RT 002
        $kk2 = KartuKeluarga::firstOrCreate(
            ['no_kk' => '3518012601240002'],
            [
                'rt_id' => $rt2->id,
                'alamat_tinggal' => 'Jl. Sudirman No. 45, Kelurahan Ngawi',
                'status_kk' => 'kelurahan',
                'is_active' => true,
            ]
        );

        $kepala2 = Penduduk::firstOrCreate(
            ['nik' => '3518012601750003'],
            [
                'nik_status' => 'terbit',
                'nama' => 'Eko Prasetyo',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Ngawi',
                'tanggal_lahir' => '1975-08-10',
                'agama_id' => $agamaIslam->id,
                'pendidikan_id' => $pendidikanSMA->id,
                'pekerjaan_id' => Pekerjaan::where('nama', 'Wiraswasta')->first()->id,
                'status_perkawinan' => 'kawin',
                'golongan_darah' => 'AB',
                'status_domisili' => 'tetap',
                'is_active' => true,
            ]
        );

        AnggotaKeluarga::firstOrCreate([
            'kartu_keluarga_id' => $kk2->id,
            'penduduk_id' => $kepala2->id,
            'hubungan' => 'kepala keluarga',
        ]);

        $this->command->info('✓ Penduduk & KK created (2 KK, 4 penduduk)');
    }

    private function seedJenisSurat(): void
    {
        $jenisSurats = [
            [
                'kode' => 'SKD',
                'nama' => 'Surat Keterangan Domisili',
                'template' => 'domisili',
                'field_tambahan' => json_encode([
                    ['key' => 'keperluan', 'label' => 'Keperluan', 'type' => 'text'],
                ]),
                'is_active' => true,
            ],
            [
                'kode' => 'SKTM',
                'nama' => 'Surat Keterangan Tidak Mampu',
                'template' => 'sktm',
                'field_tambahan' => json_encode([
                    ['key' => 'penghasilan', 'label' => 'Penghasilan per Bulan', 'type' => 'text'],
                    ['key' => 'tanggungan', 'label' => 'Jumlah Tanggungan', 'type' => 'number'],
                ]),
                'is_active' => true,
            ],
            [
                'kode' => 'SKU',
                'nama' => 'Surat Keterangan Usaha',
                'template' => 'sku',
                'field_tambahan' => json_encode([
                    ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
                    ['key' => 'jenis_usaha', 'label' => 'Jenis Usaha', 'type' => 'text'],
                    ['key' => 'alamat_usaha', 'label' => 'Alamat Usaha', 'type' => 'textarea'],
                ]),
                'is_active' => true,
            ],
        ];

        foreach ($jenisSurats as $data) {
            JenisSurat::firstOrCreate(
                ['kode' => $data['kode']],
                $data
            );
        }

        $this->command->info('✓ Jenis surat created');
    }

    private function seedKategoriKeuangan(): void
    {
        $kategoris = [
            ['kode' => 'PMK', 'nama' => 'Pemasukan', 'jenis' => 'pemasukan', 'is_active' => true],
            ['kode' => 'PLR', 'nama' => 'Pengeluaran', 'jenis' => 'pengeluaran', 'is_active' => true],
        ];

        foreach ($kategoris as $data) {
            KategoriKeuangan::firstOrCreate(
                ['kode' => $data['kode']],
                $data
            );
        }

        $this->command->info('✓ Kategori keuangan created');
    }
}
