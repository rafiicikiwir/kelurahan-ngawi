<?php

use App\Actions\AssignHeadOfFamily;
use App\Actions\CancelEvent;
use App\Actions\ManageAnggotaKeluarga;
use App\Actions\RecordBirth;
use App\Actions\RecordDeath;
use App\Actions\RecordMutation;
use App\Actions\UpdateBirthNik;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->rwA = Rw::factory()->create();
    $this->rtA = Rt::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwB = Rw::factory()->create();
    $this->rtB = Rt::factory()->create(['rw_id' => $this->rwB->id]);

    $this->kkA = KartuKeluarga::factory()->create(['rt_id' => $this->rtA->id]);
    $this->kkB = KartuKeluarga::factory()->create(['rt_id' => $this->rtB->id]);
    $this->pendudukA = Penduduk::factory()->create(['rt_id' => $this->rtA->id, 'tanggal_lahir' => '2000-01-01']);
    $this->pendudukB = Penduduk::factory()->create(['rt_id' => $this->rtB->id, 'tanggal_lahir' => '2000-01-01']);
    $this->anggotaA = AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $this->kkA->id,
        'penduduk_id' => $this->pendudukA->id,
        'aktif_penduduk_id' => $this->pendudukA->id,
    ]);
    AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $this->kkB->id,
        'penduduk_id' => $this->pendudukB->id,
        'aktif_penduduk_id' => $this->pendudukB->id,
    ]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
    $this->lurah = User::factory()->create();
    $this->lurah->assignRole('lurah');
    $this->kader = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->kader->assignRole('kader');
    $this->rtUserA = User::factory()->create(['rw_id' => $this->rwA->id, 'rt_id' => $this->rtA->id]);
    $this->rtUserA->assignRole('rt');
    $this->rtUserB = User::factory()->create(['rw_id' => $this->rwB->id, 'rt_id' => $this->rtB->id]);
    $this->rtUserB->assignRole('rt');
    $this->rwUserA = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwUserA->assignRole('rw');
});

function dataKelahiranAkses(KartuKeluarga $kk): array
{
    return [
        'kartu_keluarga_id' => $kk,
        'nama' => 'Bayi Uji Akses',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-01-01',
        'anak_ke' => 1,
    ];
}

function dataKematianAkses(KartuKeluarga $kk, Penduduk $penduduk): array
{
    return [
        'kartu_keluarga_id' => $kk,
        'penduduk_id' => $penduduk,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ];
}

function dataMutasiAkses(KartuKeluarga $kk, Penduduk $penduduk): array
{
    return [
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $kk,
        'penduduk_ids' => [$penduduk->id],
        'tanggal_mutasi' => '2026-10-01',
        'alamat_baru' => 'Luar Ngawi',
    ];
}

test('pindah datang menolak KK yang sudah berada di kelurahan', function () {
    $this->actingAs($this->rtUserA);

    expect(fn () => app(RecordMutation::class)->execute([
        'jenis' => 'pindah_datang',
        'kartu_keluarga_id' => $this->kkA,
        'penduduk_ids' => [$this->pendudukA->id],
        'tanggal_mutasi' => '2026-10-01',
    ]))->toThrow(ValidationException::class, 'Pindah datang hanya untuk KK dari luar kelurahan.');
});

test('lurah dan kader tidak dapat menulis peristiwa atau anggota keluarga', function (string $role) {
    $this->actingAs($this->{$role});
    $pendudukBaru = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);

    expect(fn () => app(RecordBirth::class)->execute(dataKelahiranAkses($this->kkA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(RecordDeath::class)->execute(dataKematianAkses($this->kkA, $this->pendudukA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(RecordMutation::class)->execute(dataMutasiAkses($this->kkA, $this->pendudukA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->add($this->kkA, $pendudukBaru, 'anak', '2026-01-01'))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->remove($this->anggotaA, '2026-10-01'))
        ->toThrow(ValidationException::class);
})->with(['lurah', 'kader']);

test('rt lain tidak dapat mengolah kartu keluarga di luar wilayah', function () {
    $pendudukBaru = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $this->actingAs($this->rtUserB);

    expect(fn () => app(RecordBirth::class)->execute(dataKelahiranAkses($this->kkA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(RecordDeath::class)->execute(dataKematianAkses($this->kkA, $this->pendudukA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(RecordMutation::class)->execute(dataMutasiAkses($this->kkA, $this->pendudukA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->add($this->kkA, $pendudukBaru, 'anak', '2026-01-01'))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->remove($this->anggotaA, '2026-10-01'))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(AssignHeadOfFamily::class)->execute($this->kkA, $this->pendudukA))
        ->toThrow(ValidationException::class);
});

test('rw hanya dapat menambah anggota pada kartu keluarga di rw sendiri', function () {
    $pendudukBaruA = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $pendudukBaruB = Penduduk::factory()->create(['rt_id' => $this->rtB->id]);
    $this->actingAs($this->rwUserA);

    $anggota = app(ManageAnggotaKeluarga::class)->add($this->kkA, $pendudukBaruA, 'anak', '2026-01-01');

    expect($anggota->penduduk_id)->toBe($pendudukBaruA->id)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->add($this->kkB, $pendudukBaruB, 'anak', '2026-01-01'))
        ->toThrow(ValidationException::class);
});

test('update nik menolak lurah dan rt di luar wilayah', function () {
    $bayi = Penduduk::factory()->tanpaNik()->create(['rt_id' => $this->rtA->id]);

    $this->actingAs($this->lurah);
    expect(fn () => app(UpdateBirthNik::class)->execute($bayi, '3509010101260001'))
        ->toThrow(ValidationException::class);

    $this->actingAs($this->rtUserB);
    expect(fn () => app(UpdateBirthNik::class)->execute($bayi, '3509010101260001'))
        ->toThrow(ValidationException::class)
        ->and($bayi->refresh()->nik)->toBeNull();
});

test('cancel event menolak rt dan berhasil untuk admin', function () {
    $bayi = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $kelahiran = Kelahiran::factory()->create([
        'kartu_keluarga_id' => $this->kkA->id,
        'penduduk_id' => $bayi->id,
    ]);

    $this->actingAs($this->rtUserA);
    expect(fn () => app(CancelEvent::class)->execute($kelahiran, 'Tidak berwenang'))
        ->toThrow(ValidationException::class);

    $this->actingAs($this->admin);
    $hasil = app(CancelEvent::class)->execute($kelahiran, 'Koreksi pencatatan');

    expect($hasil->dibatalkan_pada)->not->toBeNull();
});

test('pindah rt memindahkan penduduk aktif ke kk tujuan tanpa menonaktifkannya', function () {
    $this->actingAs($this->rtUserA);
    $kkTujuan = KartuKeluarga::factory()->create(['rt_id' => $this->rtA->id]);
    $penduduk = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $anggotaAsal = AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $this->kkA->id,
        'penduduk_id' => $penduduk->id,
        'aktif_penduduk_id' => $penduduk->id,
    ]);

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_rt',
        'kartu_keluarga_id' => $this->kkA,
        'kartu_keluarga_tujuan_id' => $kkTujuan->id,
        'penduduk_ids' => [$penduduk->id],
        'tanggal_mutasi' => '2026-10-01',
        'alasan' => 'Pindah rumah',
    ]);

    expect($mutasi->jenis)->toBe('pindah_rt')
        ->and($penduduk->refresh()->is_active)->toBeTrue()
        ->and($penduduk->rt_id)->toBe($this->rtA->id)
        ->and($anggotaAsal->refresh()->aktif_penduduk_id)->toBeNull()
        ->and($kkTujuan->anggotaAktif()->where('penduduk_id', $penduduk->id)->exists())->toBeTrue();
});

test('action kependudukan menolak pengguna tanpa autentikasi', function () {
    $pendudukBaru = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);

    expect(fn () => app(RecordBirth::class)->execute(dataKelahiranAkses($this->kkA)))
        ->toThrow(ValidationException::class)
        ->and(fn () => app(ManageAnggotaKeluarga::class)->add($this->kkA, $pendudukBaru, 'anak', '2026-01-01'))
        ->toThrow(ValidationException::class);
});
