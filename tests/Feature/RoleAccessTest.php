<?php

use App\Filament\Pages\Dashboard;
use App\Models\Kas;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\AksesWilayah;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();
});

test('matriks izin enforce allowlist per role secara ketat', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $lurah = User::factory()->create();
    $lurah->assignRole('lurah');

    $rw = User::factory()->create();
    $rw->assignRole('rw');

    $rt = User::factory()->create();
    $rt->assignRole('rt');

    $kader = User::factory()->create();
    $kader->assignRole('kader');

    // Super Admin
    expect($superAdmin->can('Create:User'))->toBeTrue()
        ->and($superAdmin->can('ViewAny:Role'))->toBeTrue()
        ->and($superAdmin->can('kas.verifikasi_kelurahan'))->toBeTrue()
        ->and($superAdmin->can('kas.buka_kembali'))->toBeTrue();

    // Admin operasional: tidak boleh mengelola User dan Role
    expect($admin->can('Create:Penduduk'))->toBeTrue()
        ->and($admin->can('Create:Agama'))->toBeTrue()
        ->and($admin->can('surat.verifikasi_kelurahan'))->toBeTrue()
        ->and($admin->can('surat.batalkan'))->toBeTrue()
        ->and($admin->can('peristiwa.koreksi'))->toBeTrue()
        ->and($admin->can('kas.tutup_periode'))->toBeTrue()
        ->and($admin->can('kas.buka_kembali'))->toBeTrue()
        ->and($admin->can('ViewAny:User'))->toBeFalse()
        ->and($admin->can('Create:User'))->toBeFalse()
        ->and($admin->can('Update:User'))->toBeFalse()
        ->and($admin->can('Delete:User'))->toBeFalse()
        ->and($admin->can('ViewAny:Role'))->toBeFalse()
        ->and($admin->can('Create:Role'))->toBeFalse()
        ->and($admin->can('Update:Role'))->toBeFalse()
        ->and($admin->can('surat.setujui_rt'))->toBeFalse()
        ->and($admin->can('surat.setujui_rw'))->toBeFalse()
        ->and($admin->can('surat.tanda_tangan_lurah'))->toBeFalse()
        ->and($admin->can('kas.verifikasi_kelurahan'))->toBeFalse();

    // Lurah: baca semua data operasional + ttd + verifikasi kas kelurahan, tanpa tulis
    expect($lurah->can('ViewAny:Penduduk'))->toBeTrue()
        ->and($lurah->can('View:Kas'))->toBeTrue()
        ->and($lurah->can('ViewAny:KartuKeluarga'))->toBeTrue()
        ->and($lurah->can('View:LaporanPenduduk'))->toBeTrue()
        ->and($lurah->can('surat.tanda_tangan_lurah'))->toBeTrue()
        ->and($lurah->can('kas.verifikasi_kelurahan'))->toBeTrue()
        ->and($lurah->can('Create:Penduduk'))->toBeFalse()
        ->and($lurah->can('Update:Penduduk'))->toBeFalse()
        ->and($lurah->can('Delete:Penduduk'))->toBeFalse()
        ->and($lurah->can('Create:Kas'))->toBeFalse()
        ->and($lurah->can('Update:Surat'))->toBeFalse()
        ->and($lurah->can('surat.verifikasi_kelurahan'))->toBeFalse()
        ->and($lurah->can('surat.batalkan'))->toBeFalse()
        ->and($lurah->can('kas.tutup_periode'))->toBeFalse()
        ->and($lurah->can('kas.buka_kembali'))->toBeFalse()
        ->and($lurah->can('Create:User'))->toBeFalse();

    // RW: operasional wilayah, persetujuan RW, kas tutup periode, laporan penduduk
    expect($rw->can('Create:Penduduk'))->toBeTrue()
        ->and($rw->can('Update:Penduduk'))->toBeTrue()
        ->and($rw->can('Create:Surat'))->toBeTrue()
        ->and($rw->can('surat.setujui_rw'))->toBeTrue()
        ->and($rw->can('kas.tutup_periode'))->toBeTrue()
        ->and($rw->can('View:LaporanPenduduk'))->toBeTrue()
        ->and($rw->can('surat.setujui_rt'))->toBeFalse()
        ->and($rw->can('surat.verifikasi_kelurahan'))->toBeFalse()
        ->and($rw->can('surat.batalkan'))->toBeFalse()
        ->and($rw->can('kas.buka_kembali'))->toBeFalse()
        ->and($rw->can('Delete:Penduduk'))->toBeFalse()
        ->and($rw->can('Create:Agama'))->toBeFalse()
        ->and($rw->can('ViewAny:User'))->toBeFalse();

    // RT: sama seperti RW kecuali persetujuan tahap RT
    expect($rt->can('Create:Penduduk'))->toBeTrue()
        ->and($rt->can('Update:Penduduk'))->toBeTrue()
        ->and($rt->can('Create:Surat'))->toBeTrue()
        ->and($rt->can('surat.setujui_rt'))->toBeTrue()
        ->and($rt->can('kas.tutup_periode'))->toBeTrue()
        ->and($rt->can('View:LaporanPenduduk'))->toBeTrue()
        ->and($rt->can('surat.setujui_rw'))->toBeFalse()
        ->and($rt->can('surat.verifikasi_kelurahan'))->toBeFalse()
        ->and($rt->can('surat.batalkan'))->toBeFalse()
        ->and($rt->can('kas.buka_kembali'))->toBeFalse()
        ->and($rt->can('Delete:Penduduk'))->toBeFalse()
        ->and($rt->can('Create:Agama'))->toBeFalse()
        ->and($rt->can('ViewAny:User'))->toBeFalse();

    // Kader: hanya baca penduduk & kartu keluarga & laporan
    expect($kader->can('ViewAny:Penduduk'))->toBeTrue()
        ->and($kader->can('View:Penduduk'))->toBeTrue()
        ->and($kader->can('ViewAny:KartuKeluarga'))->toBeTrue()
        ->and($kader->can('View:KartuKeluarga'))->toBeTrue()
        ->and($kader->can('View:LaporanPenduduk'))->toBeTrue()
        ->and($kader->can('View:LaporanKartuKeluarga'))->toBeTrue()
        ->and($kader->can('Create:Penduduk'))->toBeFalse()
        ->and($kader->can('Update:KartuKeluarga'))->toBeFalse()
        ->and($kader->can('ViewAny:Surat'))->toBeFalse()
        ->and($kader->can('ViewAny:Kas'))->toBeFalse()
        ->and($kader->can('ViewAny:Kelahiran'))->toBeFalse()
        ->and($kader->can('ViewAny:User'))->toBeFalse();
});

test('matriks hak akses enam role terdokumentasi dan fail-closed', function () {
    $expected = [
        'super_admin' => [
            'allow' => ['Create:User', 'Create:Role', 'Delete:Penduduk'],
            'deny' => [],
        ],
        'admin' => [
            'allow' => ['Create:Penduduk', 'Update:Mutasi', 'kas.buka_kembali'],
            'deny' => ['ViewAny:User', 'ViewAny:Role', 'surat.setujui_rt', 'kas.verifikasi_kelurahan'],
        ],
        'lurah' => [
            'allow' => ['ViewAny:Penduduk', 'ViewAny:Mutasi', 'surat.tanda_tangan_lurah', 'kas.verifikasi_kelurahan'],
            'deny' => ['Create:Penduduk', 'Update:Surat', 'Delete:Mutasi', 'surat.batalkan'],
        ],
        'rw' => [
            'allow' => ['Create:Penduduk', 'Update:KartuKeluarga', 'surat.setujui_rw', 'kas.tutup_periode'],
            'deny' => ['Create:Agama', 'Delete:Penduduk', 'surat.setujui_rt', 'ViewAny:User'],
        ],
        'rt' => [
            'allow' => ['Create:Penduduk', 'Update:KartuKeluarga', 'surat.setujui_rt', 'kas.tutup_periode'],
            'deny' => ['Create:Agama', 'Delete:Penduduk', 'surat.setujui_rw', 'ViewAny:User'],
        ],
        'kader' => [
            'allow' => ['ViewAny:Penduduk', 'View:KartuKeluarga', 'View:LaporanPenduduk'],
            'deny' => ['Create:Penduduk', 'Update:KartuKeluarga', 'ViewAny:Surat', 'ViewAny:Kas'],
        ],
    ];

    foreach ($expected as $roleName => $permissions) {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        foreach ($permissions['allow'] as $permission) {
            expect($user->can($permission))->toBeTrue("{$roleName} harus memiliki {$permission}");
        }

        foreach ($permissions['deny'] as $permission) {
            expect($user->can($permission))->toBeFalse("{$roleName} tidak boleh memiliki {$permission}");
        }
    }
});

test('role baru dengan permission Shield dapat masuk tanpa allowlist nama role', function () {
    $role = Role::create(['name' => 'bendahara', 'guard_name' => 'web']);
    $role->givePermissionTo('ViewAny:Kas');

    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole($role);

    $this->actingAs($user);

    expect($user->can('ViewAny:Kas'))->toBeTrue()
        ->and(Dashboard::canAccess())->toBeTrue();
});

test('akun aktif tanpa role tetap ditolak dari dashboard', function () {
    $user = User::factory()->create(['is_active' => true]);

    $this->actingAs($user);

    expect(Dashboard::canAccess())->toBeFalse();
});

test('role baru dengan permission kas mengikuti penugasan wilayah', function () {
    $rw = Rw::factory()->create();
    $role = Role::create(['name' => 'bendahara', 'guard_name' => 'web']);
    $role->givePermissionTo(['ViewAny:Kas', 'View:Kas', 'Create:Kas', 'Update:Kas']);
    $user = User::factory()->create(['rw_id' => $rw->id]);
    $user->assignRole($role);
    $this->actingAs($user);

    expect(Dashboard::canAccess())->toBeTrue()
        ->and($user->can('Create:Kas'))->toBeTrue()
        ->and(AksesWilayah::dapatKelolaKas($user, new Kas(['level' => 'rw', 'rw_id' => $rw->id])))->toBeTrue()
        ->and(AksesWilayah::dapatKelolaKas($user, new Kas(['level' => 'kelurahan'])))->toBeTrue();
});

test('permission kustom kas terdaftar setelah ShieldRegistrar::register', function () {
    expect(Permission::query()
        ->whereIn('name', ['kas.buka_kembali', 'kas.verifikasi_kelurahan'])
        ->count()
    )->toBe(2);
});

test('admin tidak dapat mengakses halaman manajemen pengguna', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin);

    $this->get(route('filament.admin.pengaturan.resources.users.index'))->assertForbidden();
    $this->get(route('filament.admin.pengaturan.resources.users.create'))->assertForbidden();
});

test('rt and rw can write operational wilayah data including surat for their wilayah', function () {
    $rt = User::factory()->create();
    $rt->assignRole('rt');
    $rw = User::factory()->create();
    $rw->assignRole('rw');

    expect($rt->can('Create:Penduduk'))->toBeTrue()
        ->and($rt->can('Update:Penduduk'))->toBeTrue()
        ->and($rw->can('Create:Penduduk'))->toBeTrue()
        ->and($rw->can('Update:Penduduk'))->toBeTrue()
        ->and($rt->can('ViewAny:Agama'))->toBeFalse()
        ->and($rt->can('ViewAny:User'))->toBeFalse()
        ->and($rt->can('Create:Surat'))->toBeTrue()
        ->and($rw->can('Create:Surat'))->toBeTrue()
        ->and($rt->can('surat.setujui_rt'))->toBeTrue()
        ->and($rt->can('kas.tutup_periode'))->toBeTrue()
        ->and($rt->can('Create:User'))->toBeFalse()
        ->and($rw->can('Create:User'))->toBeFalse()
        ->and($rw->can('surat.setujui_rw'))->toBeTrue();
});

test('rt without assigned wilayah cannot see penduduk records', function () {
    $rtWilayah = Rt::factory()->create();
    Penduduk::factory()->create(['rt_id' => $rtWilayah->id]);
    $rt = User::factory()->create(['rt_id' => null, 'rw_id' => null]);
    $rt->assignRole('rt');
    $this->actingAs($rt);

    expect(Penduduk::query()->count())->toBe(0);
});

test('assigned operational roles can access the dashboard page', function () {
    foreach (['rt', 'rw', 'lurah', 'kader'] as $roleName) {
        $user = User::factory()->create();
        $user->assignRole($roleName);
        $this->actingAs($user);

        expect(Dashboard::canAccess())->toBeTrue();
    }

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    expect(Dashboard::canAccess())->toBeTrue();
});
