<?php

use App\Actions\CancelSurat;
use App\Actions\DecideSurat;
use App\Actions\ResubmitSurat;
use App\Actions\SubmitSurat;
use App\Filament\Resources\Surats\Tables\SuratsTable;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->rwA = Rw::factory()->create();
    $this->rtA = Rt::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwB = Rw::factory()->create();
    $this->rtB = Rt::factory()->create(['rw_id' => $this->rwB->id]);

    $this->pendudukA = Penduduk::factory()->create(['rt_id' => $this->rtA->id, 'nik' => '3509010101900001']);
    $this->pendudukB = Penduduk::factory()->create(['rt_id' => $this->rtB->id, 'nik' => '3509010101900002']);
    $this->jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan', 'is_active' => true]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
    $this->lurah = User::factory()->create();
    $this->lurah->assignRole('lurah');
    $this->rtUserA = User::factory()->create(['rw_id' => $this->rwA->id, 'rt_id' => $this->rtA->id]);
    $this->rtUserA->assignRole('rt');
    $this->rwUserA = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwUserA->assignRole('rw');
    $this->kader = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->kader->assignRole('kader');

    $this->suratA = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->pendudukA->id,
        'rt_id' => $this->rtA->id,
        'status' => 'menunggu_rt',
    ]);
    $this->suratDitolakA = Surat::factory()->ditolak()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->pendudukA->id,
        'rt_id' => $this->rtA->id,
    ]);
    $this->suratDitolakB = Surat::factory()->ditolak()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->pendudukB->id,
        'rt_id' => $this->rtB->id,
    ]);
});

test('lurah dan tamu tidak dapat mengajukan ulang surat ditolak', function () {
    $this->actingAs($this->lurah);

    expect(fn () => app(ResubmitSurat::class)->execute($this->suratDitolakA))
        ->toThrow(ValidationException::class)
        ->and($this->suratDitolakA->refresh()->status)->toBe('ditolak_rt');

    auth()->logout();

    expect(fn () => app(ResubmitSurat::class)->execute($this->suratDitolakA))
        ->toThrow(ValidationException::class);
});

test('rt tidak dapat mengajukan ulang surat wilayah lain', function () {
    $this->actingAs($this->rtUserA);

    expect(fn () => app(ResubmitSurat::class)->execute($this->suratDitolakB))
        ->toThrow(ValidationException::class)
        ->and($this->suratDitolakB->refresh()->status)->toBe('ditolak_rt');
});

test('rt pemilik wilayah dapat mengajukan ulang suratnya', function () {
    $this->actingAs($this->rtUserA);

    $surat = app(ResubmitSurat::class)->execute($this->suratDitolakA, ['keperluan' => 'Diperbaiki']);

    expect($surat->status)->toBe('menunggu_rt')
        ->and($surat->keperluan)->toBe('Diperbaiki');
});

test('kader dan lurah tidak dapat membuat surat dari panel', function () {
    foreach ([$this->kader, $this->lurah] as $user) {
        $this->actingAs($user);

        expect(fn () => app(SubmitSurat::class)->execute([
            'jenis_surat_id' => $this->jenisSurat->id,
            'pemohon_id' => $this->pendudukA->id,
            'keperluan' => 'Tidak berwenang',
        ], $user))->toThrow(ValidationException::class);
    }
});

test('permission tahap rt yang dicabut menghentikan keputusan dan tombol', function () {
    Role::findByName('rt')->revokePermissionTo('surat.setujui_rt');
    $this->rtUserA->unsetRelation('roles');
    $this->actingAs($this->rtUserA);

    expect(SuratsTable::bolehSetujui($this->suratA))->toBeFalse()
        ->and(fn () => app(DecideSurat::class)->execute($this->suratA, 'setuju'))
        ->toThrow(ValidationException::class)
        ->and($this->suratA->refresh()->status)->toBe('menunggu_rt');
});

test('admin hanya dapat memutuskan tahap verifikasi kelurahan', function () {
    $this->actingAs($this->admin);

    expect(fn () => app(DecideSurat::class)->execute($this->suratA, 'setuju'))
        ->toThrow(ValidationException::class);

    $suratVerifikasi = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->pendudukA->id,
        'rt_id' => $this->rtA->id,
        'status' => 'menunggu_verifikasi',
    ]);

    $surat = app(DecideSurat::class)->execute($suratVerifikasi, 'setuju');

    expect($surat->status)->toBe('menunggu_lurah');
});

test('pembatalan surat terbit hanya untuk admin', function () {
    $suratTerbit = Surat::factory()->terbit()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->pendudukA->id,
        'rt_id' => $this->rtA->id,
    ]);

    $this->actingAs($this->rwUserA);
    expect(fn () => app(CancelSurat::class)->execute($suratTerbit, 'Tidak berwenang'))
        ->toThrow(ValidationException::class);

    $this->actingAs($this->admin);
    $surat = app(CancelSurat::class)->execute($suratTerbit, 'Kesalahan penerbitan');

    expect($surat->status)->toBe('dibatalkan');
});

test('api publik tetap dapat mengajukan surat tanpa autentikasi', function () {
    $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSurat->id,
        'nik' => $this->pendudukA->nik,
        'keperluan' => 'Pengajuan dari portal warga',
    ])->assertCreated()
        ->assertJsonPath('data.status', 'menunggu_rt');
});
