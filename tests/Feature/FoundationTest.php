<?php

use App\Models\KelurahanProfil;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('seed menyediakan akun dan struktur wilayah SIKEL', function () {
    $this->seed();

    expect(User::query()->whereIn('email', [
        'superadmin@ngawi.com',
        'admin@ngawi.com',
        'lurah@ngawi.com',
        'rw@ngawi.com',
        'rt01@ngawi.com',
        'rt02@ngawi.com',
        'kader@ngawi.com',
    ])->count())->toBe(7)
        ->and(KelurahanProfil::query()->count())->toBe(1)
        ->and(Rw::query()->count())->toBe(2)
        ->and(Rt::query()->count())->toBe(4);
});

test('RT terikat pada tepat satu RW dan nomornya unik dalam RW', function () {
    $rw = Rw::factory()->create();

    Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);

    // Nomor RT ganda dalam satu RW ditolak dengan pesan validasi, bukan error database mentah.
    expect(fn () => Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']))
        ->toThrow(ValidationException::class);

    expect(Rt::query()->where('rw_id', $rw->id)->where('nomor', '01')->count())->toBe(1);
});

test('pengguna tidak aktif tidak dapat mengakses panel', function () {
    $user = User::factory()->create(['is_active' => false]);

    expect($user->canAccessPanel(filament()->getDefaultPanel()))->toBeFalse();
});
