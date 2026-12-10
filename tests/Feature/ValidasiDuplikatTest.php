<?php

declare(strict_types=1);

use App\Actions\CancelEvent;
use App\Actions\ManageAnggotaKeluarga;
use App\Actions\RecordDeath;
use App\Filament\Resources\Kelahirans\Pages\ListKelahirans;
use App\Filament\Resources\Kematians\Pages\ListKematians;
use App\Filament\Resources\Rts\Pages\ListRts;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Kematian;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    foreach (['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader'] as $roleName) {
        Role::findOrCreate($roleName, 'web');
    }

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
    $this->actingAs($this->admin);

    $this->rw = Rw::factory()->create(['nomor' => '01']);
    $this->rt = Rt::factory()->create(['rw_id' => $this->rw->id, 'nomor' => '01']);
    $this->kk = KartuKeluarga::factory()->create(['rt_id' => $this->rt->id]);
    $this->penduduk = Penduduk::factory()->create([
        'nik' => '3201010101010001',
        'nama' => 'Budi Santoso',
        'rt_id' => $this->rt->id,
        'is_active' => true,
    ]);
});

test('nomor RT unik per RW', function () {
    // Domain guard: apa pun jalurnya, tidak boleh ada nomor RT ganda dalam satu RW.
    expect(fn () => Rt::query()->create(['rw_id' => $this->rw->id, 'nomor' => '01']))
        ->toThrow(ValidationException::class);

    // Nomor yang sama di RW lain tetap boleh.
    $rwLain = Rw::factory()->create(['nomor' => '02']);
    $rtLain = Rt::query()->create(['rw_id' => $rwLain->id, 'nomor' => '01']);

    expect($rtLain->id)->not->toBeNull();
});

test('form RT menolak nomor yang sudah dipakai pada RW yang sama', function () {
    Livewire::test(ListRts::class)
        ->callAction('create', data: [
            'rw_id' => $this->rw->id,
            'nomor' => '01',
        ])
        ->assertHasFormErrors(['nomor']);

    expect(Rt::query()->where('rw_id', $this->rw->id)->count())->toBe(1);
});

test('satu penduduk hanya boleh punya satu catatan kematian aktif', function () {
    $kematian = Kematian::query()->create([
        'penduduk_id' => $this->penduduk->id,
        'kartu_keluarga_id' => $this->kk->id,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]);

    // Catatan kedua yang masih aktif ditolak oleh unique index.
    expect(fn () => Kematian::query()->create([
        'penduduk_id' => $this->penduduk->id,
        'kartu_keluarga_id' => $this->kk->id,
        'tanggal_meninggal' => '2026-10-02',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]))->toThrow(UniqueConstraintViolationException::class);

    // Setelah dibatalkan, penduduk boleh dicatat ulang.
    $kematian->update(['dibatalkan_pada' => now()]);

    $kematianBaru = Kematian::query()->create([
        'penduduk_id' => $this->penduduk->id,
        'kartu_keluarga_id' => $this->kk->id,
        'tanggal_meninggal' => '2026-10-02',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]);

    expect($kematianBaru->dibatalkan_pada)->toBeNull();
});

test('form kematian menolak penduduk yang sudah punya catatan kematian aktif', function () {
    // Penduduk harus anggota aktif KK supaya muncul di pilihan form.
    AnggotaKeluarga::query()->create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->penduduk->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => '2026-01-01',
        'aktif_penduduk_id' => $this->penduduk->id,
    ]);

    Kematian::query()->create([
        'penduduk_id' => $this->penduduk->id,
        'kartu_keluarga_id' => $this->kk->id,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]);

    Livewire::test(ListKematians::class)
        ->callAction('create', data: [
            'kartu_keluarga_id' => $this->kk->id,
            'penduduk_id' => $this->penduduk->id,
            'tanggal_meninggal' => '2026-10-02',
            'tempat_meninggal' => 'Ngawi',
            'penyebab' => 'Sakit',
        ])
        ->assertHasFormErrors(['penduduk_id']);

    // Pesan harus berasal dari aturan validasi form, bukan dari action.
    expect(Kematian::query()->count())->toBe(1);
});

test('NIK bayi tidak boleh sama dengan NIK penduduk lain', function () {
    $bayi = Penduduk::factory()->create([
        'nik' => '3201010101010002',
        'rt_id' => $this->rt->id,
        'is_active' => true,
    ]);

    $kkLain = KartuKeluarga::factory()->create(['rt_id' => $this->rt->id]);

    Livewire::test(ListKelahirans::class)
        ->callAction('create', data: [
            'kartu_keluarga_id' => $kkLain->id,
            'anak_ke' => 1,
            'nama' => 'Anak Budi',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Ngawi',
            'tanggal_lahir' => '2026-10-01',
            'nik' => $this->penduduk->nik,
        ])
        ->assertHasFormErrors(['nik']);

    expect($bayi->id)->not->toBeNull();
});

test('anggota KK tidak boleh masuk dua kali pada tanggal yang sama', function () {
    $action = app(ManageAnggotaKeluarga::class);

    $anggota = $action->add($this->kk, $this->penduduk, 'anak', '2026-10-01');

    // dikeluarkan, tapi riwayat baris tetap ada
    $action->remove($anggota, '2026-10-05', 'Pindah');

    // masuk lagi pada tanggal yang sama -> bentrok unique index
    expect(fn () => $action->add($this->kk, $this->penduduk, 'anak', '2026-10-01'))
        ->toThrow(ValidationException::class);

    // tanggal berbeda tetap boleh
    $anggotaBaru = $action->add($this->kk, $this->penduduk, 'anak', '2026-10-06');
    expect($anggotaBaru->id)->not->toBeNull();
});

test('pembatalan kematian berulang tetap aman', function () {
    AnggotaKeluarga::query()->create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->penduduk->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => '2026-01-01',
        'aktif_penduduk_id' => $this->penduduk->id,
    ]);

    $dataKematian = [
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->penduduk->id,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ];

    $recordDeath = app(RecordDeath::class);
    $cancelEvent = app(CancelEvent::class);

    $pertama = $recordDeath->execute($dataKematian);
    $cancelEvent->execute($pertama, 'Salah input', $this->admin);

    $kedua = $recordDeath->execute([...$dataKematian, 'tanggal_meninggal' => '2026-10-02']);
    $cancelEvent->execute($kedua, 'Salah input lagi', $this->admin);

    // Dua catatan dibatalkan, tidak bentrok dengan unique index.
    expect(Kematian::query()->where('penduduk_id', $this->penduduk->id)->count())->toBe(2)
        ->and(Kematian::query()->whereNotNull('dibatalkan_pada')->count())->toBe(2);
});

test('pembatalan tidak bentrok saat satu penduduk punya dua riwayat keanggotaan', function () {
    $action = app(ManageAnggotaKeluarga::class);

    $anggotaLama = $action->add($this->kk, $this->penduduk, 'anak', '2026-01-01');
    $action->remove($anggotaLama, '2026-03-01', 'Keluar sementara');
    $action->add($this->kk, $this->penduduk, 'anak', '2026-06-01');

    expect(AnggotaKeluarga::query()->where('penduduk_id', $this->penduduk->id)->count())->toBe(2);

    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->penduduk->id,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]);

    // Membatalkan kematian hanya boleh mengaktifkan satu baris keanggotaan.
    app(CancelEvent::class)->execute($kematian, 'Salah input', $this->admin);

    expect(AnggotaKeluarga::query()->where('aktif_penduduk_id', $this->penduduk->id)->count())->toBe(1);
});
