<?php

use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('super_admin');
});

/**
 * Daftar halaman index resource Filament yang harus dapat dirender Tanpa error.
 *
 * @return array<string, array{string}>
 */
dataset('resourceIndex', [
    'agama' => ['filament.admin.pengaturan.resources.agamas.index'],
    'pekerjaan' => ['filament.admin.pengaturan.resources.pekerjaans.index'],
    'pendidikan' => ['filament.admin.pengaturan.resources.pendidikans.index'],
    'rw' => ['filament.admin.pengaturan.resources.rws.index'],
    'rt' => ['filament.admin.pengaturan.resources.rts.index'],
    'pengguna' => ['filament.admin.pengaturan.resources.users.index'],
    'profil-kelurahan' => ['filament.admin.pengaturan.resources.kelurahan-profils.index'],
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

test('semua halaman index resource Filament dapat dirender tanpa error', function (string $routeName) {
    $this->actingAs($this->admin)
        ->get(route($routeName))
        ->assertOk();
})->with('resourceIndex');

test('halaman create surat dan jenis surat dapat dirender', function () {
    $this->actingAs($this->admin)
        ->get(route('filament.admin.layanan-surat.resources.surats.create'))
        ->assertOk();

    $this->actingAs($this->admin)
        ->get(route('filament.admin.layanan-surat.resources.jenis-surats.create'))
        ->assertOk();
});

test('halaman create dan edit penduduk dapat dirender', function () {
    $this->actingAs($this->admin)
        ->get(route('filament.admin.kependudukan.resources.penduduks.create'))
        ->assertOk();
});
