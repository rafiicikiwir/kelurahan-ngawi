<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\KelurahanProfil;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        ShieldRegistrar::register();

        KelurahanProfil::query()->create([
            'nama' => 'Kelurahan Ngawi',
            'kode' => 'NGAWI',
            'alamat' => 'Kelurahan Ngawi, Kabupaten Ngawi',
            'nama_lurah' => 'Lurah Kelurahan Ngawi',
        ]);

        $rw01 = Rw::query()->create(['nomor' => '01']);
        $rw02 = Rw::query()->create(['nomor' => '02']);
        $rt0101 = Rt::query()->create(['rw_id' => $rw01->id, 'nomor' => '01']);
        $rt0102 = Rt::query()->create(['rw_id' => $rw01->id, 'nomor' => '02']);
        Rt::query()->create(['rw_id' => $rw02->id, 'nomor' => '01']);
        Rt::query()->create(['rw_id' => $rw02->id, 'nomor' => '02']);

        foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $nama) {
            Agama::query()->create(['nama' => $nama]);
        }

        foreach ([
            'Belum/Tidak Bekerja',
            'Mengurus Rumah Tangga',
            'Pelajar/Mahasiswa',
            'Pensiunan',
            'Pegawai Negeri Sipil',
            'TNI/Polri',
            'Karyawan Swasta',
            'Wiraswasta',
            'Petani/Pekebun',
            'Pedagang',
            'Buruh Harian Lepas',
            'Guru/Dosen',
            'Tenaga Medis/Dokter',
            'Lainnya',
        ] as $nama) {
            Pekerjaan::query()->create(['nama' => $nama]);
        }

        foreach (['Tidak/Belum Sekolah', 'SD', 'SMP', 'SMA/SMK', 'Diploma', 'S1', 'S2/S3'] as $nama) {
            Pendidikan::query()->create(['nama' => $nama]);
        }

        $accounts = [
            ['name' => 'Super Admin', 'email' => 'superadmin@ngawi.com', 'role' => 'super_admin', 'password' => 'superadmin123'],
            ['name' => 'Admin Kelurahan', 'email' => 'admin@ngawi.com', 'role' => 'admin', 'password' => 'admin123'],
            ['name' => 'Lurah', 'email' => 'lurah@ngawi.com', 'role' => 'lurah', 'password' => 'lurah123'],
            ['name' => 'Ketua RW 01', 'email' => 'rw@ngawi.com', 'role' => 'rw', 'rw_id' => $rw01->id, 'password' => 'rw123'],
            ['name' => 'Ketua RT 01', 'email' => 'rt01@ngawi.com', 'role' => 'rt', 'rw_id' => $rw01->id, 'rt_id' => $rt0101->id, 'password' => 'rt123'],
            ['name' => 'Ketua RT 02', 'email' => 'rt02@ngawi.com', 'role' => 'rt', 'rw_id' => $rw01->id, 'rt_id' => $rt0102->id, 'password' => 'rt123'],
            ['name' => 'Kader RW 01', 'email' => 'kader@ngawi.com', 'role' => 'kader', 'rw_id' => $rw01->id, 'password' => 'kader123'],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => Hash::make($account['password']),
                'rw_id' => $account['rw_id'] ?? null,
                'rt_id' => $account['rt_id'] ?? null,
            ]);

            $user->assignRole($account['role']);
        }

        $this->call(KeuanganSeeder::class);
        $this->call(JenisSuratSeeder::class);
    }
}
