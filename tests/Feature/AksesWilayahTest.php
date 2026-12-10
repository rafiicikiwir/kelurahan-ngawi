<?php

use App\Filament\Resources\Penduduks\Pages\CreatePenduduk;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\AksesWilayah;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->rwA = Rw::factory()->create();
    $this->rtA = Rt::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rtA2 = Rt::factory()->create(['rw_id' => $this->rwA->id]);

    $this->rwB = Rw::factory()->create();
    $this->rtB = Rt::factory()->create(['rw_id' => $this->rwB->id]);

    $this->wargaA = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $this->wargaB = Penduduk::factory()->create(['rt_id' => $this->rtB->id]);

    $this->kkA = KartuKeluarga::factory()->create(['rt_id' => $this->rtA->id]);
    $this->kkB = KartuKeluarga::factory()->create(['rt_id' => $this->rtB->id]);

    $this->rtUser = User::factory()->create(['rw_id' => $this->rwA->id, 'rt_id' => $this->rtA->id]);
    $this->rtUser->assignRole('rt');

    $this->rwUser = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwUser->assignRole('rw');
});

test('rt hanya melihat warga di rt sendiri', function () {
    $this->actingAs($this->rtUser);

    expect(Penduduk::query()->pluck('id')->all())
        ->toContain($this->wargaA->id)
        ->not->toContain($this->wargaB->id);

    expect(KartuKeluarga::query()->pluck('id')->all())
        ->toContain($this->kkA->id)
        ->not->toContain($this->kkB->id);
});

test('rt tidak bisa membuka halaman warga rt lain', function () {
    $this->actingAs($this->rtUser)
        ->get(route('filament.admin.kependudukan.resources.penduduks.view', ['record' => $this->wargaB->id]))
        ->assertNotFound();
});

test('rt hanya melihat daftar warga rt sendiri di halaman resource', function () {
    $this->actingAs($this->rtUser)
        ->get(route('filament.admin.kependudukan.resources.penduduks.index'))
        ->assertOk()
        ->assertSee($this->wargaA->nama)
        ->assertDontSee($this->wargaB->nama);
});

test('rt tidak bisa membuat warga di rt lain', function () {
    $this->actingAs($this->rtUser);

    expect(fn () => Penduduk::query()->create([
        'nik' => null,
        'nik_status' => 'belum_terbit',
        'nama' => 'Warga Asing',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '1990-01-01',
        'rt_id' => $this->rtB->id,
        'status_domisili' => 'tetap',
        'status_perkawinan' => 'belum kawin',
        'is_active' => true,
    ]))->toThrow(ValidationException::class);
});

test('rt tidak bisa memindahkan warga miliknya ke rt lain', function () {
    $this->actingAs($this->rtUser);

    $this->wargaA->rt_id = $this->rtB->id;

    expect(fn () => $this->wargaA->save())->toThrow(ValidationException::class);
});

test('rt tidak bisa membuat kartu keluarga di rt lain', function () {
    $this->actingAs($this->rtUser);

    expect(fn () => KartuKeluarga::query()->create([
        'no_kk' => '1234567890123456',
        'status_kk' => 'kelurahan',
        'rt_id' => $this->rtB->id,
        'alamat_tinggal' => 'Alamat luar wilayah',
        'is_active' => true,
    ]))->toThrow(ValidationException::class);
});

test('rt hanya bisa membuat kas untuk rt sendiri', function () {
    $this->actingAs($this->rtUser);

    expect(fn () => Kas::query()->create([
        'level' => 'rt',
        'rt_id' => $this->rtB->id,
        'nama' => 'Kas RT lain',
        'saldo_awal' => 0,
    ]))->toThrow(ValidationException::class);

    $kas = Kas::query()->create([
        'level' => 'rt',
        'rt_id' => $this->rtA->id,
        'nama' => 'Kas RT sendiri',
        'saldo_awal' => 0,
    ]);

    expect($kas->rt_id)->toBe($this->rtA->id);
});

test('rw melihat warga di rw sendiri saja', function () {
    $this->actingAs($this->rwUser);

    $wargaA2 = Penduduk::factory()->create(['rt_id' => $this->rtA2->id]);

    expect(Penduduk::query()->pluck('id')->all())
        ->toContain($this->wargaA->id)
        ->toContain($wargaA2->id)
        ->not->toContain($this->wargaB->id);
});

test('rw hanya bisa membuat kas rw di rw sendiri', function () {
    $this->actingAs($this->rwUser);

    expect(fn () => Kas::query()->create([
        'level' => 'rw',
        'rw_id' => $this->rwB->id,
        'nama' => 'Kas RW lain',
        'saldo_awal' => 0,
    ]))->toThrow(ValidationException::class);

    $kas = Kas::query()->create([
        'level' => 'rw',
        'rw_id' => $this->rwA->id,
        'nama' => 'Kas RW sendiri',
        'saldo_awal' => 0,
    ]);

    expect($kas->rw_id)->toBe($this->rwA->id);
});

test('kader tanpa wilayah tidak melihat data warga', function () {
    $kader = User::factory()->create(['rw_id' => null, 'rt_id' => null]);
    $kader->assignRole('kader');

    $this->actingAs($kader);

    expect(Penduduk::query()->count())->toBe(0)
        ->and(KartuKeluarga::query()->count())->toBe(0);
});

test('form penduduk RT terkunci ke wilayahnya', function () {
    $this->actingAs($this->rtUser);

    Livewire::test(CreatePenduduk::class)
        ->fillForm([
            'nik_status' => 'belum terbit',
            'nik' => null,
            'nama' => 'Warga RT',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Ngawi',
            'tanggal_lahir' => '1990-01-01',
            'rt_id' => $this->rtB->id,
            'status_domisili' => 'tetap',
            'status_perkawinan' => 'belum kawin',
        ])
        ->call('create')
        ->assertHasErrors(['rt_id']);

    expect(Penduduk::query()->where('nama', 'Warga RT')->exists())->toBeFalse();
});

test('halaman create sumber daya dapat dirender untuk rt', function () {
    $this->actingAs($this->rtUser);

    $this->get(route('filament.admin.kependudukan.resources.penduduks.create'))->assertOk();
    $this->get(route('filament.admin.kependudukan.resources.kartu-keluargas.create'))->assertOk();
    $this->get(route('filament.admin.keuangan.resources.kas.create'))->assertOk();
});

test('helper cakupan wilayah menolak akses dan kas di luar wilayah', function () {
    $kasRwA = Kas::factory()->rw($this->rwA)->create();
    $kasRtA = Kas::factory()->rt($this->rtA)->create();

    expect(AksesWilayah::dapatAksesRt($this->rtUser, $this->rtA->id))->toBeTrue()
        ->and(AksesWilayah::dapatAksesRt($this->rtUser, $this->rtA2->id))->toBeFalse()
        ->and(AksesWilayah::dapatAksesRt($this->rtUser, $this->rtB->id))->toBeFalse()
        ->and(AksesWilayah::dapatAksesRt($this->rwUser, $this->rtA2->id))->toBeTrue()
        ->and(AksesWilayah::dapatAksesRt($this->rwUser, $this->rtB->id))->toBeFalse()
        ->and(AksesWilayah::dapatKelolaKas($this->rtUser, $kasRwA))->toBeFalse()
        ->and(AksesWilayah::dapatKelolaKas($this->rtUser, $kasRtA))->toBeTrue()
        ->and(AksesWilayah::dapatKelolaKas($this->rwUser, $kasRwA))->toBeTrue()
        ->and(AksesWilayah::dapatKelolaKas($this->rwUser, $kasRtA))->toBeFalse();
});

test('daftar rt cakupan fail closed untuk role wilayah tanpa penugasan', function () {
    $rtTanpaWilayah = User::factory()->create(['rw_id' => null, 'rt_id' => null]);
    $rtTanpaWilayah->assignRole('rt');

    $kader = User::factory()->create(['rw_id' => $this->rwA->id, 'rt_id' => null]);
    $kader->assignRole('kader');

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    expect(AksesWilayah::rtIdsCakupan($rtTanpaWilayah))->toBe([])
        ->and(AksesWilayah::rtIdsCakupan($this->rtUser))->toBe([$this->rtA->id])
        ->and(AksesWilayah::rtIdsCakupan($kader))->toBe([$this->rtA->id, $this->rtA2->id])
        ->and(AksesWilayah::rtIdsCakupan($admin))->toBeNull();
});

test('admin tetap dapat mengelola seluruh wilayah', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin);

    $penduduk = Penduduk::query()->create([
        'nik' => null,
        'nik_status' => 'belum_terbit',
        'nama' => 'Warga Admin',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '1992-02-02',
        'rt_id' => $this->rtB->id,
        'status_domisili' => 'tetap',
        'status_perkawinan' => 'belum kawin',
        'is_active' => true,
    ]);

    expect($penduduk->rt_id)->toBe($this->rtB->id)
        ->and(Penduduk::query()->count())->toBe(3);
});
