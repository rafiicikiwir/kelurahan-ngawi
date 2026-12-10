<?php

use App\Actions\ManageAnggotaKeluarga;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
});

test('NIK dan nomor KK unik serta memiliki enam belas digit', function () {
    $rt = Rt::factory()->create();
    Penduduk::factory()->create(['rt_id' => $rt->id, 'nik' => '1234567890123456']);

    expect(fn () => Penduduk::factory()->create(['rt_id' => $rt->id, 'nik' => '1234567890123456']))
        ->toThrow(UniqueConstraintViolationException::class);

    KartuKeluarga::factory()->create(['rt_id' => $rt->id, 'no_kk' => '1234567890123456']);

    expect(fn () => KartuKeluarga::factory()->create(['rt_id' => $rt->id, 'no_kk' => '1234567890123456']))
        ->toThrow(UniqueConstraintViolationException::class);
});

test('penduduk hanya dapat menjadi anggota aktif dalam satu KK', function () {
    $rt = Rt::factory()->create();
    $penduduk = Penduduk::factory()->create(['rt_id' => $rt->id]);
    $kkA = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $kkB = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);

    AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkA->id, 'penduduk_id' => $penduduk->id, 'aktif_penduduk_id' => $penduduk->id]);

    expect(fn () => AnggotaKeluarga::factory()->create(['kartu_keluarga_id' => $kkB->id, 'penduduk_id' => $penduduk->id, 'aktif_penduduk_id' => $penduduk->id]))
        ->toThrow(UniqueConstraintViolationException::class);
});

test('mengeluarkan kepala membutuhkan pengganti dan menonaktifkan KK kosong', function () {
    $rt = Rt::factory()->create();
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $kepala = Penduduk::factory()->create(['rt_id' => $rt->id]);
    $anggota = Penduduk::factory()->create(['rt_id' => $rt->id]);
    $action = app(ManageAnggotaKeluarga::class);
    $kepalaAnggota = $action->add($kk, $kepala, 'kepala keluarga', '2026-01-01');
    $action->add($kk, $anggota, 'anak', '2026-01-01');

    expect(fn () => $action->remove($kepalaAnggota, '2026-02-01'))->toThrow(ValidationException::class);

    $action->remove($kepalaAnggota, '2026-02-01', kepalaBaru: $anggota);
    expect($kk->refresh()->anggotaAktif()->where('hubungan', 'kepala keluarga')->value('penduduk_id'))->toBe($anggota->id);

    $action->remove($kk->anggotaAktif()->first(), '2026-03-01');
    expect($kk->refresh()->is_active)->toBeFalsy();
});

test('scope wilayah membatasi penduduk untuk pengguna RT', function () {
    $rw = Rw::factory()->create();
    $rtSatu = Rt::factory()->create(['rw_id' => $rw->id]);
    $rtDua = Rt::factory()->create();
    $user = User::factory()->create(['rt_id' => $rtSatu->id]);
    $milikSendiri = Penduduk::factory()->create(['rt_id' => $rtSatu->id]);
    Penduduk::factory()->create(['rt_id' => $rtDua->id]);

    $this->actingAs($user);

    expect(Penduduk::query()->pluck('id')->all())->toBe([$milikSendiri->id]);
});

test('penduduk yang sudah keluar dari KK dapat dihapus sedangkan yang masih aktif atau punya surat ditolak', function () {
    $rt = Rt::factory()->create();
    $kk = KartuKeluarga::factory()->create(['rt_id' => $rt->id]);
    $penduduk = Penduduk::factory()->create(['rt_id' => $rt->id]);
    $action = app(ManageAnggotaKeluarga::class);
    $anggota = $action->add($kk, $penduduk, 'kepala keluarga', '2026-01-01');

    expect(fn () => $penduduk->delete())->toThrow(ValidationException::class);

    $action->remove($anggota, '2026-02-01');
    expect($penduduk->delete())->toBeTrue();
    expect(Penduduk::query()->whereKey($penduduk->id)->exists())->toBeFalse();
    expect(AnggotaKeluarga::query()->where('penduduk_id', $penduduk->id)->exists())->toBeFalse();

    $pemohon = Penduduk::factory()->create(['rt_id' => $rt->id]);
    Surat::factory()->create(['pemohon_id' => $pemohon->id, 'rt_id' => $rt->id]);

    expect(fn () => $pemohon->delete())->toThrow(ValidationException::class);
});
