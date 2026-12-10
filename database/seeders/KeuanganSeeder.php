<?php

namespace Database\Seeders;

use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class KeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriMasuk = ['Iuran', 'Kas Sosial', 'Donasi', 'Lain-lain'];
        foreach ($kategoriMasuk as $nama) {
            KategoriKeuangan::query()->firstOrCreate(
                ['jenis' => 'masuk', 'nama' => $nama]
            );
        }

        $kategoriKeluar = ['Operasional', 'Kegiatan', 'Sosial', 'Lain-lain'];
        foreach ($kategoriKeluar as $nama) {
            KategoriKeuangan::query()->firstOrCreate(
                ['jenis' => 'keluar', 'nama' => $nama]
            );
        }

        Kas::query()->firstOrCreate(
            ['level' => 'kelurahan'],
            ['nama' => 'Kas Kelurahan', 'saldo_awal' => 0]
        );

        foreach (Rw::all() as $rw) {
            Kas::query()->firstOrCreate(
                ['level' => 'rw', 'rw_id' => $rw->id],
                ['nama' => 'Kas RW '.$rw->nomor, 'saldo_awal' => 0]
            );
        }

        foreach (Rt::with('rw')->get() as $rt) {
            Kas::query()->firstOrCreate(
                ['level' => 'rt', 'rt_id' => $rt->id],
                [
                    'rw_id' => $rt->rw_id,
                    'nama' => 'Kas RT '.$rt->nomor.' / RW '.($rt->rw ? $rt->rw->nomor : ''),
                    'saldo_awal' => 0,
                ]
            );
        }

        // Custom permissions
        foreach (['kas.tutup_periode', 'kas.buka_periode', 'kas.verifikasi_kelurahan'] as $perm) {
            Permission::findOrCreate($perm);
        }

        $adminRole = Role::findByName('admin');
        $lurahRole = Role::findByName('lurah');
        $rwRole = Role::findByName('rw');
        $rtRole = Role::findByName('rt');

        $adminRole->givePermissionTo(['kas.tutup_periode', 'kas.buka_periode']);
        $lurahRole->givePermissionTo('kas.verifikasi_kelurahan');
        $rwRole->givePermissionTo('kas.tutup_periode');
        $rtRole->givePermissionTo('kas.tutup_periode');
    }
}
