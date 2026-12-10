<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Mendaftarkan seluruh permission Shield dan peran bawaan SIKEL beserta
 * pemetaan hak aksesnya. Dipakai oleh DatabaseSeeder dan pengujian agar
 * permission selalu konsisten.
 */
class ShieldRegistrar
{
    /**
     * Permission kustom di luar permission bawaan Shield.
     *
     * @var array<int, string>
     */
    public const CUSTOM_PERMISSIONS = [
        'peristiwa.koreksi',
        'surat.setujui_rt',
        'surat.setujui_rw',
        'surat.verifikasi_kelurahan',
        'surat.tanda_tangan_lurah',
        'surat.batalkan',
        'kas.tutup_periode',
        'kas.buka_kembali',
        'kas.verifikasi_kelurahan',
    ];

    /**
     * Daftar nama peran bawaan.
     *
     * @var array<int, string>
     */
    public const ROLES = ['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader'];

    /**
     * Membuat permission Shield beserta permission kustom dan mengaitkannya
     * ke masing-masing peran bawaan.
     */
    public static function register(): void
    {
        Artisan::call('shield:generate', [
            '--all' => true,
            '--option' => 'permissions',
            '--panel' => 'admin',
        ]);

        foreach (self::CUSTOM_PERMISSIONS as $permission) {
            Permission::findOrCreate($permission);
        }

        $roles = collect(self::ROLES)
            ->mapWithKeys(fn (string $roleName): array => [$roleName => Role::findOrCreate($roleName)]);

        $permissions = Permission::all();

        $roles['super_admin']->syncPermissions($permissions);

        $masterData = ['Agama', 'Pendidikan', 'Pekerjaan', 'Rw', 'Rt', 'KelurahanProfil', 'JenisSurat', 'KategoriKeuangan'];
        $operasional = ['Penduduk', 'KartuKeluarga', 'Kelahiran', 'Kematian', 'Mutasi', 'Surat', 'Kas', 'TransaksiKeuangan', 'PeriodeKas'];
        $laporan = ['View:LaporanPenduduk', 'View:LaporanKartuKeluarga'];
        $keuangan = self::resourcePermissions(['Kas', 'TransaksiKeuangan', 'PeriodeKas'], ['ViewAny', 'View', 'Create', 'Update']);
        $bacaOperasional = self::resourcePermissions($operasional, ['ViewAny', 'View']);
        $tulisOperasional = self::resourcePermissions($operasional, ['ViewAny', 'View', 'Create', 'Update']);

        $allowlist = [
            'admin' => [
                ...self::resourcePermissions([...$masterData, ...$operasional], ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny']),
                ...$laporan,
                'peristiwa.koreksi',
                'surat.verifikasi_kelurahan',
                'surat.batalkan',
                'kas.tutup_periode',
                'kas.buka_kembali',
            ],
            'lurah' => [
                ...$bacaOperasional,
                ...$laporan,
                'surat.tanda_tangan_lurah',
                'kas.verifikasi_kelurahan',
            ],
            'rw' => [
                ...$tulisOperasional,
                ...$laporan,
                'surat.setujui_rw',
                'kas.tutup_periode',
            ],
            'rt' => [
                ...$tulisOperasional,
                ...$laporan,
                'surat.setujui_rt',
                'kas.tutup_periode',
            ],
            'kader' => [
                ...self::resourcePermissions(['Penduduk', 'KartuKeluarga'], ['ViewAny', 'View']),
                ...$laporan,
            ],
        ];

        foreach ($allowlist as $roleName => $permissionNames) {
            $roles[$roleName]->syncPermissions($permissions->whereIn('name', $permissionNames));
        }
    }

    /**
     * @param  array<int, string>  $resources
     * @param  array<int, string>  $verbs
     * @return array<int, string>
     */
    private static function resourcePermissions(array $resources, array $verbs): array
    {
        $permissions = [];

        foreach ($resources as $resource) {
            foreach ($verbs as $verb) {
                $permissions[] = $verb.':'.$resource;
            }
        }

        return $permissions;
    }
}
