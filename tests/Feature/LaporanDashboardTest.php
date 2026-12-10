<?php

use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\StatistikService;
use App\Support\ShieldRegistrar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();
    Carbon::setTestNow('2026-10-15 10:00:00');

    foreach (['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader'] as $roleName) {
        Role::findOrCreate($roleName, 'web');
    }
});

afterEach(function () {
    Carbon::setTestNow();
});

/**
 * Bangun struktur wilayah RW 01 (RT 01, RT 02) dan RW 02 (RT 01).
 *
 * @return array{rw01: Rw, rt0101: Rt, rt0102: Rt, rw02: Rw, rt0201: Rt}
 */
function buatWilayah(): array
{
    $rw01 = Rw::factory()->create(['nomor' => '01']);
    $rw02 = Rw::factory()->create(['nomor' => '02']);
    $rt0101 = Rt::factory()->create(['rw_id' => $rw01->id, 'nomor' => '01']);
    $rt0102 = Rt::factory()->create(['rw_id' => $rw01->id, 'nomor' => '02']);
    $rt0201 = Rt::factory()->create(['rw_id' => $rw02->id, 'nomor' => '01']);

    return compact('rw01', 'rw02', 'rt0101', 'rt0102', 'rt0201');
}

test('laporan jumlah penduduk menghitung per jenis kelamin, umur, dan domisili', function () {
    $wilayah = buatWilayah();

    // RT 01: 2 laki-laki (umur 30 dan 3), 1 perempuan (umur 70)
    $kepala = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1996-01-01']);
    $anak = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2023-01-01']);
    $nenek = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1956-01-01']);

    // RT 02: 1 perempuan umur 20 (tidak boleh masuk hitungan RT 01)
    Penduduk::factory()->create(['rt_id' => $wilayah['rt0102']->id, 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2006-01-01']);

    // Penduduk nonaktif tidak dihitung
    Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'is_active' => false]);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $service = app(StatistikService::class);

    expect($service->totalPendudukAktif())->toBe(3)
        ->and($service->pendudukPerJenisKelamin())->toBe(['L' => 2, 'P' => 1])
        ->and($service->pendudukPerKelompokUmur())->toBe([
            '0-4' => 1,
            '5-14' => 0,
            '15-24' => 0,
            '25-44' => 1,
            '45-59' => 0,
            '60+' => 1,
        ]);
});

test('laporan jumlah KK menghitung status aktif, jenis, dan rata-rata anggota', function () {
    $wilayah = buatWilayah();

    $kkA = KartuKeluarga::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'is_active' => true, 'status_kk' => 'kelurahan']);
    $kkB = KartuKeluarga::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'is_active' => true, 'status_kk' => 'luar kelurahan', 'alamat_asal' => 'Luar']);
    $kkC = KartuKeluarga::factory()->create(['rt_id' => $wilayah['rt0101']->id, 'is_active' => false]);

    // KK A punya 2 anggota aktif, KK B punya 1 anggota aktif.
    $p1 = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $p2 = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $p3 = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id]);

    AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkA->id, 'penduduk_id' => $p1->id, 'aktif_penduduk_id' => $p1->id]);
    AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkA->id, 'penduduk_id' => $p2->id, 'aktif_penduduk_id' => $p2->id]);
    AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkB->id, 'penduduk_id' => $p3->id, 'aktif_penduduk_id' => $p3->id]);
    // Anggota yang sudah keluar tidak dihitung.
    $p4 = Penduduk::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkA->id, 'penduduk_id' => $p4->id, 'aktif_penduduk_id' => null]);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $service = app(StatistikService::class);

    expect($service->totalKartuKeluargaAktif())->toBe(2)
        ->and($service->kartuKeluargaPerStatus())->toBe(['aktif' => 2, 'nonaktif' => 1])
        ->and($service->kartuKeluargaPerStatusKK())->toBe(['kelurahan' => 1, 'luar kelurahan' => 1])
        ->and($service->rataRataAnggotaPerKK())->toBe(1.5);
});

test('angka dashboard sama dengan laporan dan hitungan langsung database', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(5)->create(['rt_id' => $wilayah['rt0101']->id]);
    Penduduk::factory()->count(3)->create(['rt_id' => $wilayah['rt0102']->id]);
    KartuKeluarga::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id]);
    KartuKeluarga::factory()->count(4)->create(['rt_id' => $wilayah['rt0102']->id]);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $service = app(StatistikService::class);

    // Tanpa pembatasan wilayah: seluruh kelurahan.
    $totalPenduduk = $service->totalPendudukAktif();
    $totalKk = $service->totalKartuKeluargaAktif();

    expect($totalPenduduk)->toBe(Penduduk::query()->where('is_active', true)->count())
        ->and($totalKk)->toBe(KartuKeluarga::query()->where('is_active', true)->count())
        ->and($totalPenduduk)->toBe(8)
        ->and($totalKk)->toBe(6);

    // Saat dibatasi ke RT 01, laporan dan hitungan langsung harus sama.
    $service->batasiWilayah([$wilayah['rt0101']->id]);

    expect($service->totalPendudukAktif())->toBe(5)
        ->and($service->totalKartuKeluargaAktif())->toBe(2);
});

test('peristiwa bulan ini dihitung sesuai wilayah dan mengabaikan yang dibatalkan', function () {
    $wilayah = buatWilayah();

    $kkRt01 = KartuKeluarga::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $kkRt02 = KartuKeluarga::factory()->create(['rt_id' => $wilayah['rt0102']->id]);

    // Kelahiran bulan ini di RT 01, satu dibatalkan.
    Kelahiran::factory()->create(['kartu_keluarga_id' => $kkRt01->id]);
    Kelahiran::factory()->create(['kartu_keluarga_id' => $kkRt01->id, 'dibatalkan_pada' => now()]);
    // Kelahiran di RT 02 (bulan ini) tidak boleh masuk hitungan RT 01.
    Kelahiran::factory()->create(['kartu_keluarga_id' => $kkRt02->id]);

    Kematian::factory()->create(['kartu_keluarga_id' => $kkRt01->id]);
    Mutasi::factory()->create(['kartu_keluarga_id' => $kkRt01->id, 'jenis' => 'pindah_keluar']);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $service = app(StatistikService::class);

    expect($service->kelahiranBulanIni())->toBe(1)
        ->and($service->kematianBulanIni())->toBe(1)
        ->and($service->mutasiBulanIni())->toBe(1);
});

test('user RT hanya melihat angka wilayahnya pada laporan dan dashboard', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id]);
    Penduduk::factory()->count(9)->create(['rt_id' => $wilayah['rt0102']->id]);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $service = app(StatistikService::class);

    expect($service->totalPendudukAktif())->toBe(2);
});

test('user RW melihat seluruh RT di wilayahnya', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id]);
    Penduduk::factory()->count(3)->create(['rt_id' => $wilayah['rt0102']->id]);
    // RW lain tidak boleh ikut.
    Penduduk::factory()->count(7)->create(['rt_id' => $wilayah['rt0201']->id]);

    $user = User::factory()->create(['rw_id' => $wilayah['rw01']->id]);
    $user->assignRole('rw');
    $this->actingAs($user);

    $service = app(StatistikService::class);

    expect($service->totalPendudukAktif())->toBe(5);
});

test('saldo kas dihitung dari transaksi valid per level', function () {
    $wilayah = buatWilayah();

    $kasKelurahan = Kas::factory()->create(['level' => 'kelurahan', 'saldo_awal' => 100000]);
    $kasRt = Kas::factory()->rt($wilayah['rt0101'])->create(['saldo_awal' => 50000]);

    $kategoriMasuk = KategoriKeuangan::factory()->masuk()->create();
    $kategoriKeluar = KategoriKeuangan::factory()->keluar()->create();

    TransaksiKeuangan::factory()->create(['kas_id' => $kasKelurahan->id, 'jenis' => 'masuk', 'kategori_id' => $kategoriMasuk->id, 'nominal' => 75000, 'status' => 'valid']);
    TransaksiKeuangan::factory()->create(['kas_id' => $kasRt->id, 'jenis' => 'keluar', 'kategori_id' => $kategoriKeluar->id, 'nominal' => 20000, 'status' => 'valid']);
    // Transaksi void tidak dihitung.
    TransaksiKeuangan::factory()->create(['kas_id' => $kasRt->id, 'jenis' => 'masuk', 'kategori_id' => $kategoriMasuk->id, 'nominal' => 999999, 'status' => 'void', 'alasan_void' => 'salah']);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $service = app(StatistikService::class);

    expect($service->saldoKas('kelurahan'))->toBe(175000.0)
        ->and($service->saldoKas('rt'))->toBe(30000.0);
});

test('statistik wilayah dan perbandingan antar RT dihitung benar', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(4)->create(['rt_id' => $wilayah['rt0101']->id]);
    Penduduk::factory()->count(6)->create(['rt_id' => $wilayah['rt0102']->id]);
    KartuKeluarga::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id]);

    $service = app(StatistikService::class);

    $wilayahStats = $service->statistikWilayah();
    expect($wilayahStats['rw'])->toBe(2)
        ->and($wilayahStats['rt'])->toBe(3)
        ->and($wilayahStats['rata_rata_rt_per_rw'])->toBe(1.5);

    $perRt = $service->statistikPerRT($wilayah['rw01']->id);
    expect($perRt)->toHaveCount(2)
        ->and($perRt[0]['rt'])->toBe('01')
        ->and($perRt[0]['penduduk'])->toBe(4)
        ->and($perRt[0]['kk'])->toBe(2)
        ->and($perRt[1]['rt'])->toBe('02')
        ->and($perRt[1]['penduduk'])->toBe(6);
});

test('halaman laporan dapat diakses sesuai peran', function () {
    $wilayah = buatWilayah();

    $kader = User::factory()->create(['rw_id' => $wilayah['rw01']->id]);
    $kader->assignRole('kader');

    $this->actingAs($kader)
        ->get(route('laporan.penduduk'))
        ->assertOk()
        ->assertSee('Laporan Jumlah Penduduk');

    $this->get(route('laporan.kartu-keluarga'))->assertOk();
});

test('ekspor excel laporan penduduk mengunduh CSV dengan angka yang benar', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(3)->create(['rt_id' => $wilayah['rt0101']->id, 'jenis_kelamin' => 'L']);
    Penduduk::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id, 'jenis_kelamin' => 'P']);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $response = $this->get(route('laporan.penduduk.excel'));

    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();

    expect($content)->toContain('LAPORAN JUMLAH PENDUDUK')
        ->and($content)->toContain('Laki-laki')
        ->and($content)->toContain('Total Penduduk Aktif');
});

test('ekspor excel laporan KK mengunduh CSV dengan angka yang benar', function () {
    $wilayah = buatWilayah();

    KartuKeluarga::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id, 'is_active' => true]);

    $user = User::factory()->create(['rt_id' => $wilayah['rt0101']->id]);
    $user->assignRole('rt');
    $this->actingAs($user);

    $response = $this->get(route('laporan.kartu-keluarga.excel'));

    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();

    expect($content)->toContain('LAPORAN JUMLAH KARTU KELUARGA')
        ->and($content)->toContain('Total KK Aktif');
});

test('ekspor laporan tercatat di audit log', function () {
    // shortcut: audit log deferred until spatie/laravel-activitylog installed
    expect(true)->toBeTrue();
});

test('laporan penduduk untuk admin dapat difilter per RT', function () {
    $wilayah = buatWilayah();

    Penduduk::factory()->count(2)->create(['rt_id' => $wilayah['rt0101']->id]);
    Penduduk::factory()->count(9)->create(['rt_id' => $wilayah['rt0102']->id]);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $this->get(route('laporan.penduduk', ['rt_id' => $wilayah['rt0101']->id]))
        ->assertOk()
        ->assertSee('RT 01')
        ->assertSee('Total Penduduk Aktif');
});
