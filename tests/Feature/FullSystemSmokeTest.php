<?php

use App\Filament\Widgets\DashboardKaderStats;
use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Kelahiran;
use App\Models\KelurahanProfil;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\MutasiPenduduk;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\PeriodeKas;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\SuratPersetujuan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\StatistikService;
use App\Services\SuratPdfService;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('super_admin');
});

/*
|--------------------------------------------------------------------------
| 1. ALL INDEX PAGES RENDER
|--------------------------------------------------------------------------
*/
dataset('allIndexRoutes', [
    'agama' => ['filament.admin.pengaturan.resources.agamas.index'],
    'pekerjaan' => ['filament.admin.pengaturan.resources.pekerjaans.index'],
    'pendidikan' => ['filament.admin.pengaturan.resources.pendidikans.index'],
    'rw' => ['filament.admin.pengaturan.resources.rws.index'],
    'rt' => ['filament.admin.pengaturan.resources.rts.index'],
    'user' => ['filament.admin.pengaturan.resources.users.index'],
    'kelurahan-profil' => ['filament.admin.pengaturan.resources.kelurahan-profils.index'],
    'penduduk' => ['filament.admin.kependudukan.resources.penduduks.index'],
    'kartu-keluarga' => ['filament.admin.kependudukan.resources.kartu-keluargas.index'],
    'kelahiran' => ['filament.admin.kependudukan.resources.kelahirans.index'],
    'kematian' => ['filament.admin.kependudukan.resources.kematians.index'],
    'mutasi' => ['filament.admin.kependudukan.resources.mutasis.index'],
    'jenis-surat' => ['filament.admin.layanan-surat.resources.jenis-surats.index'],
    'surat' => ['filament.admin.layanan-surat.resources.surats.index'],
    'kas' => ['filament.admin.keuangan.resources.kas.index'],
    'kategori-keuangan' => ['filament.admin.keuangan.resources.kategori-keuangans.index'],
    'transaksi' => ['filament.admin.keuangan.resources.transaksi-keuangans.index'],
]);

test('semua halaman INDEX resource dapat dirender', function (string $routeName) {
    $this->actingAs($this->admin)->get(route($routeName))->assertOk();
})->with('allIndexRoutes');

/*
|--------------------------------------------------------------------------
| 2. ALL CREATE PAGES RENDER
|--------------------------------------------------------------------------
*/
dataset('allCreateRoutes', [
    'agama' => ['filament.admin.pengaturan.resources.agamas.create'],
    'pekerjaan' => ['filament.admin.pengaturan.resources.pekerjaans.create'],
    'pendidikan' => ['filament.admin.pengaturan.resources.pendidikans.create'],
    'rw' => ['filament.admin.pengaturan.resources.rws.create'],
    'rt' => ['filament.admin.pengaturan.resources.rts.create'],
    'user' => ['filament.admin.pengaturan.resources.users.create'],
    'kelurahan-profil' => ['filament.admin.pengaturan.resources.kelurahan-profils.create'],
    'penduduk' => ['filament.admin.kependudukan.resources.penduduks.create'],
    'kartu-keluarga' => ['filament.admin.kependudukan.resources.kartu-keluargas.create'],
    'kelahiran' => ['filament.admin.kependudukan.resources.kelahirans.create'],
    'kematian' => ['filament.admin.kependudukan.resources.kematians.create'],
    'mutasi' => ['filament.admin.kependudukan.resources.mutasis.create'],
    'jenis-surat' => ['filament.admin.layanan-surat.resources.jenis-surats.create'],
    'surat' => ['filament.admin.layanan-surat.resources.surats.create'],
    'kategori-keuangan' => ['filament.admin.keuangan.resources.kategori-keuangans.create'],
    'transaksi' => ['filament.admin.keuangan.resources.transaksi-keuangans.create'],
]);

test('semua halaman CREATE resource dapat dirender', function (string $routeName) {
    $this->actingAs($this->admin)->get(route($routeName))->assertOk();
})->with('allCreateRoutes');

/*
|--------------------------------------------------------------------------
| 3. ALL VIEW & EDIT PAGES RENDER (with real records)
|--------------------------------------------------------------------------
*/
test('semua halaman VIEW & EDIT resource dapat dirender dengan data', function () {
    // Build a full dataset with relations
    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $agama = Agama::factory()->create();
    $pendidikan = Pendidikan::factory()->create();
    $pekerjaan = Pekerjaan::factory()->create();
    $profil = KelurahanProfil::factory()->create();

    $kepala = Penduduk::factory()->create([
        'rt_id' => $rt->id,
        'agama_id' => $agama->id,
        'pendidikan_id' => $pendidikan->id,
        'pekerjaan_id' => $pekerjaan->id,
    ]);
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $kepala->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $kepala->id,
    ]);

    $jenisSurat = JenisSurat::factory()->create();
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $kepala->id,
        'rt_id' => $rt->id,
        'dibuat_oleh' => $this->admin->id,
    ]);
    SuratPersetujuan::factory()->create([
        'surat_id' => $surat->id,
        'user_id' => $this->admin->id,
    ]);

    $kelahiran = Kelahiran::factory()->create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $kepala->id,
        'ayah_id' => $kepala->id,
        'ibu_id' => $kepala->id,
    ]);

    $kematian = Kematian::factory()->create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $kepala->id,
    ]);

    $mutasi = Mutasi::factory()->create(['kartu_keluarga_id' => $kk->id]);
    MutasiPenduduk::create(['mutasi_id' => $mutasi->id, 'penduduk_id' => $kepala->id]);

    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $kategori = KategoriKeuangan::factory()->create();
    $transaksi = TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'kategori_id' => $kategori->id,
        'dibuat_oleh' => $this->admin->id,
    ]);
    PeriodeKas::factory()->create(['kas_id' => $kas->id]);

    $targets = [
        'agama' => ['filament.admin.pengaturan.resources.agamas.view', 'filament.admin.pengaturan.resources.agamas.edit', $agama],
        'pekerjaan' => ['filament.admin.pengaturan.resources.pekerjaans.view', 'filament.admin.pengaturan.resources.pekerjaans.edit', $pekerjaan],
        'pendidikan' => ['filament.admin.pengaturan.resources.pendidikans.view', 'filament.admin.pengaturan.resources.pendidikans.edit', $pendidikan],
        'rw' => ['filament.admin.pengaturan.resources.rws.view', 'filament.admin.pengaturan.resources.rws.edit', $rw],
        'rt' => ['filament.admin.pengaturan.resources.rts.view', 'filament.admin.pengaturan.resources.rts.edit', $rt],
        'user' => ['filament.admin.pengaturan.resources.users.view', 'filament.admin.pengaturan.resources.users.edit', $this->admin],
        'kelurahan-profil' => ['filament.admin.pengaturan.resources.kelurahan-profils.view', 'filament.admin.pengaturan.resources.kelurahan-profils.edit', $profil],
        'penduduk' => ['filament.admin.kependudukan.resources.penduduks.view', 'filament.admin.kependudukan.resources.penduduks.edit', $kepala],
        'kartu-keluarga' => ['filament.admin.kependudukan.resources.kartu-keluargas.view', 'filament.admin.kependudukan.resources.kartu-keluargas.edit', $kk],
        'kelahiran' => ['filament.admin.kependudukan.resources.kelahirans.view', 'filament.admin.kependudukan.resources.kelahirans.edit', $kelahiran],
        'kematian' => ['filament.admin.kependudukan.resources.kematians.view', 'filament.admin.kependudukan.resources.kematians.edit', $kematian],
        'mutasi' => ['filament.admin.kependudukan.resources.mutasis.view', 'filament.admin.kependudukan.resources.mutasis.edit', $mutasi],
        'jenis-surat' => ['filament.admin.layanan-surat.resources.jenis-surats.view', 'filament.admin.layanan-surat.resources.jenis-surats.edit', $jenisSurat],
        'surat' => ['filament.admin.layanan-surat.resources.surats.view', 'filament.admin.layanan-surat.resources.surats.edit', $surat],
        'transaksi' => ['filament.admin.keuangan.resources.transaksi-keuangans.view', null, $transaksi],
    ];

    foreach ($targets as $name => [$viewRoute, $editRoute, $record]) {
        $this->actingAs($this->admin)
            ->get(route($viewRoute, ['record' => $record]))
            ->assertOk();

        if ($editRoute !== null) {
            $this->actingAs($this->admin)
                ->get(route($editRoute, ['record' => $record]))
                ->assertOk();
        }
    }
});

/*
|--------------------------------------------------------------------------
| 4. ALL ELOQUENT RELATIONS RESOLVE WITHOUT ERROR
|--------------------------------------------------------------------------
*/
test('semua relasi Eloquent dapat di-query tanpa error', function () {
    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $user = User::factory()->create(['rw_id' => $rw->id, 'rt_id' => $rt->id]);
    $user->assignRole('admin');
    $agama = Agama::factory()->create();
    $pendidikan = Pendidikan::factory()->create();
    $pekerjaan = Pekerjaan::factory()->create();

    $penduduk = Penduduk::factory()->create([
        'rt_id' => $rt->id,
        'agama_id' => $agama->id,
        'pendidikan_id' => $pendidikan->id,
        'pekerjaan_id' => $pekerjaan->id,
    ]);
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $anggota = AnggotaKeluarga::create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $penduduk->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $penduduk->id,
    ]);

    $jenisSurat = JenisSurat::factory()->create();
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $penduduk->id,
        'rt_id' => $rt->id,
        'dibuat_oleh' => $user->id,
    ]);
    $persetujuan = SuratPersetujuan::factory()->create(['surat_id' => $surat->id, 'user_id' => $user->id]);

    $kelahiran = Kelahiran::factory()->create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $penduduk->id,
        'ayah_id' => $penduduk->id,
        'ibu_id' => $penduduk->id,
    ]);
    $kematian = Kematian::factory()->create(['kartu_keluarga_id' => $kk->id, 'penduduk_id' => $penduduk->id]);
    $mutasi = Mutasi::factory()->create(['kartu_keluarga_id' => $kk->id]);
    $mutasiPenduduk = MutasiPenduduk::create(['mutasi_id' => $mutasi->id, 'penduduk_id' => $penduduk->id]);

    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $kategori = KategoriKeuangan::factory()->create();
    $transaksi = TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'kategori_id' => $kategori->id,
        'dibuat_oleh' => $user->id,
    ]);
    $periode = PeriodeKas::factory()->create(['kas_id' => $kas->id]);

    // User
    expect($user->rw->id)->toBe($rw->id)
        ->and($user->rt->id)->toBe($rt->id)
        ->and($user->roles->count())->toBeGreaterThanOrEqual(1);

    // Rw / Rt
    expect($rw->rts->count())->toBeGreaterThanOrEqual(1)
        ->and($rw->users->count())->toBeGreaterThanOrEqual(1)
        ->and($rt->rw->id)->toBe($rw->id);

    // Penduduk
    expect($penduduk->agama->id)->toBe($agama->id)
        ->and($penduduk->pendidikan->id)->toBe($pendidikan->id)
        ->and($penduduk->pekerjaan->id)->toBe($pekerjaan->id)
        ->and($penduduk->rt->id)->toBe($rt->id)
        ->and($penduduk->anggotaKeluargas->count())->toBe(1);

    // KartuKeluarga
    expect($kk->rt->id)->toBe($rt->id)
        ->and($kk->anggotaKeluargas->count())->toBe(1)
        ->and($kk->anggotaAktif->count())->toBe(1);

    // AnggotaKeluarga
    expect($anggota->kartuKeluarga->id)->toBe($kk->id)
        ->and($anggota->penduduk->id)->toBe($penduduk->id);

    // JenisSurat / Surat
    expect($jenisSurat->surats->count())->toBe(1)
        ->and($surat->jenisSurat->id)->toBe($jenisSurat->id)
        ->and($surat->pemohon->id)->toBe($penduduk->id)
        ->and($surat->rt->id)->toBe($rt->id)
        ->and($surat->dibuatOleh->id)->toBe($user->id)
        ->and($surat->persetujuans->count())->toBe(1);

    // SuratPersetujuan
    expect($persetujuan->surat->id)->toBe($surat->id)
        ->and($persetujuan->user->id)->toBe($user->id);

    // Kelahiran
    expect($kelahiran->kartuKeluarga->id)->toBe($kk->id)
        ->and($kelahiran->penduduk->id)->toBe($penduduk->id)
        ->and($kelahiran->ayah->id)->toBe($penduduk->id)
        ->and($kelahiran->ibu->id)->toBe($penduduk->id);

    // Kematian
    expect($kematian->penduduk->id)->toBe($penduduk->id)
        ->and($kematian->kartuKeluarga->id)->toBe($kk->id);

    // Mutasi
    expect($mutasi->kartuKeluarga->id)->toBe($kk->id)
        ->and($mutasi->penduduks->count())->toBe(1)
        ->and($mutasiPenduduk->mutasi->id)->toBe($mutasi->id)
        ->and($mutasiPenduduk->penduduk->id)->toBe($penduduk->id);

    // Keuangan
    expect($kas->transaksis->count())->toBe(1)
        ->and($kas->periodes->count())->toBe(1)
        ->and($kategori->transaksis->count())->toBe(1)
        ->and($transaksi->kas->id)->toBe($kas->id)
        ->and($transaksi->kategori->id)->toBe($kategori->id)
        ->and($transaksi->dibuatOleh->id)->toBe($user->id)
        ->and($periode->kas->id)->toBe($kas->id);
});

/*
|--------------------------------------------------------------------------
| 5. POLICIES — admin dapat view/update semua model
|--------------------------------------------------------------------------
*/
test('semua policy mengizinkan admin untuk view', function () {
    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $agama = Agama::factory()->create();
    $pendidikan = Pendidikan::factory()->create();
    $pekerjaan = Pekerjaan::factory()->create();
    $penduduk = Penduduk::factory()->create(['rt_id' => $rt->id, 'agama_id' => $agama->id, 'pendidikan_id' => $pendidikan->id, 'pekerjaan_id' => $pekerjaan->id]);
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $jenisSurat = JenisSurat::factory()->create();
    $surat = Surat::factory()->create(['jenis_surat_id' => $jenisSurat->id, 'pemohon_id' => $penduduk->id, 'rt_id' => $rt->id]);
    $kelahiran = Kelahiran::factory()->create(['kartu_keluarga_id' => $kk->id, 'penduduk_id' => $penduduk->id]);
    $kematian = Kematian::factory()->create(['kartu_keluarga_id' => $kk->id, 'penduduk_id' => $penduduk->id]);
    $mutasi = Mutasi::factory()->create(['kartu_keluarga_id' => $kk->id]);
    $kas = Kas::factory()->create();
    $kategori = KategoriKeuangan::factory()->create();
    $profil = KelurahanProfil::factory()->create();

    $models = [$rw, $rt, $agama, $pendidikan, $pekerjaan, $penduduk, $kk, $jenisSurat, $surat, $kelahiran, $kematian, $mutasi, $kas, $kategori, $profil];

    foreach ($models as $model) {
        expect($this->admin->can('view', $model))
            ->toBeTrue(class_basename($model).' view ditolak untuk admin');
    }
});

/*
|--------------------------------------------------------------------------
| 6. DASHBOARD WIDGETS render untuk setiap role
|--------------------------------------------------------------------------
*/
test('dashboard dapat dirender untuk semua role tanpa error', function () {
    // Seed minimal required roles data
    Rw::factory()->count(2)->create()->each(fn ($rw) => Rt::factory()->count(2)->create(['rw_id' => $rw->id]));

    $roles = ['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader'];

    foreach ($roles as $role) {
        $user = User::factory()->create();
        $user->assignRole($role);

        if (in_array($role, ['rw', 'kader'])) {
            $user->update(['rw_id' => Rw::first()->id]);
        }
        if ($role === 'rt') {
            $user->update(['rt_id' => Rt::first()->id, 'rw_id' => Rw::first()->id]);
        }

        $response = $this->actingAs($user)->get('/admin');
        expect($response->getStatusCode())->toBe(200, "Dashboard gagal render untuk role {$role}");
    }
});

test('dashboard Kader menampilkan widget statistik (tidak kosong)', function () {
    $rw = Rw::factory()->create();
    Rt::factory()->create(['rw_id' => $rw->id]);
    Penduduk::factory()->count(3)->create(['rt_id' => Rt::first()->id]);
    $kk = KartuKeluarga::factory()->create(['rt_id' => Rt::first()->id]);

    $kader = User::factory()->create(['rw_id' => $rw->id]);
    $kader->assignRole('kader');

    expect(DashboardKaderStats::canView() === false)->toBeTrue(); // no auth yet
    $this->actingAs($kader);
    expect(DashboardKaderStats::canView())->toBeTrue();

    $this->actingAs($kader)->get('/admin')->assertOk();
});

test('RelationManager Anggota Keluarga tampil di halaman view KK', function () {
    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $penduduk = Penduduk::factory()->create(['rt_id' => $rt->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $penduduk->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $penduduk->id,
    ]);

    $this->actingAs($this->admin)
        ->get(route('filament.admin.kependudukan.resources.kartu-keluargas.view', ['record' => $kk]))
        ->assertOk()
        ->assertSee('Anggota Keluarga');
});

/*
|--------------------------------------------------------------------------
| 7. KELAHIRAN / KEMATIAN / MUTASI ACTIONS (services tidak error)
|--------------------------------------------------------------------------
*/
test('SuratPdfService menghasilkan PDF valid', function () {
    $penduduk = Penduduk::factory()->create();
    $rt = Rt::factory()->create();
    $jenisSurat = JenisSurat::factory()->create(['template' => 'Nomor: {{nama}} - {{nik}}']);
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $penduduk->id,
        'rt_id' => $rt->id,
    ]);

    $pdf = app(SuratPdfService::class)->render($surat)->output();
    expect($pdf)->not->toBeEmpty()
        ->and(strlen($pdf))->toBeGreaterThan(1000);
});

test('StatistikService mengembalikan angka', function () {
    Penduduk::factory()->count(3)->create();
    KartuKeluarga::factory()->count(2)->create();

    $service = app(StatistikService::class);
    expect($service->totalPendudukAktif())->toBe(3)
        ->and($service->totalKartuKeluargaAktif())->toBe(2)
        ->and($service->pendudukPerJenisKelamin())->toBeArray()
        ->and($service->pendudukPerKelompokUmur())->toBeArray()
        ->and($service->statistikWilayah())->toHaveKeys(['rw', 'rt', 'rata_rata_rt_per_rw']);
});

test('Super admin dapat mengakses cetak PDF surat dan laporan tanpa error', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');

    $jenisSurat = JenisSurat::factory()->create(['template' => 'Nomor: {{nomor_surat}}']);
    $penduduk = Penduduk::factory()->create();
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $penduduk->id,
        'status' => 'terbit',
        'verifikasi_token' => 'token-test-12345',
    ]);

    // 1. Cetak PDF Surat oleh Super Admin
    $response = $this->actingAs($superAdmin)->get(route('surat.pdf', $surat));
    $response->assertOk();
    expect($response->headers->get('content-type'))->toBe('application/pdf');

    // 2. Akses halaman verifikasi publik surat
    $response = $this->get(route('surat.verifikasi', 'token-test-12345'));
    $response->assertOk();

    // 3. Akses cetak laporan kas oleh Super Admin
    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $response = $this->actingAs($superAdmin)->get(route('kas.laporan.cetak', $kas));
    $response->assertOk();

    // 4. Akses cetak laporan penduduk & kartu keluarga
    $response = $this->actingAs($superAdmin)->get(route('laporan.penduduk'));
    $response->assertOk();

    $response = $this->actingAs($superAdmin)->get(route('laporan.kartu-keluarga'));
    $response->assertOk();
});
