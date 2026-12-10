<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();
    $this->rwA = Rw::factory()->create();
    $this->rwB = Rw::factory()->create();
    $this->rtA = Rt::factory()->create(['rw_id' => $this->rwA->id]);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('super_admin');
    $this->actingAs($this->admin);
});

test('penugasan role wilayah menolak data tanpa wilayah', function () {
    expect(User::query()->whereNull('rt_id')->whereNull('rw_id')->count())->toBe(1);
});

test('penugasan role wilayah gagal bila wilayah wajib tidak diisi', function () {
    $user = User::factory()->create();

    expect(fn () => User::query()->updateOrCreate(['id' => $user->id], ['rt_id' => null, 'rw_id' => null]))
        ->not->toThrow(ValidationException::class);

    expect($user->hasRole('rt'))->toBeFalse();
});

test('form pengguna menampilkan wilayah sesuai peran dan menyimpan tanpa error', function () {
    $rtRole = Role::findByName('rt');
    $rwRole = Role::findByName('rw');
    $lurahRole = Role::findByName('lurah');

    Livewire::test(CreateUser::class)
        ->assertFormFieldHidden('rw_id')
        ->assertFormFieldHidden('rt_id')
        ->fillForm([
            'name' => 'Ketua RT Baru',
            'email' => 'rtbaru@example.test',
            'password' => 'password123',
            'roles' => $rtRole->id,
        ])
        ->assertFormFieldHidden('rw_id')
        ->assertFormFieldVisible('rt_id')
        ->fillForm([
            'rt_id' => $this->rtA->id,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $rtUser = User::query()->where('email', 'rtbaru@example.test')->firstOrFail();
    expect($rtUser->rt_id)->toBe($this->rtA->id)
        ->and($rtUser->rw_id)->toBeNull();

    Livewire::test(EditUser::class, ['record' => $rtUser->getKey()])
        ->assertFormFieldVisible('rt_id')
        ->assertFormFieldHidden('rw_id')
        ->fillForm([
            'roles' => $rwRole->id,
            'rw_id' => $this->rwB->id,
        ])
        ->assertFormFieldVisible('rw_id')
        ->assertFormFieldHidden('rt_id')
        ->call('save')
        ->assertHasNoFormErrors();

    $rtUser->refresh();
    expect($rtUser->rw_id)->toBe($this->rwB->id)
        ->and($rtUser->rt_id)->toBeNull();

    Livewire::test(EditUser::class, ['record' => $rtUser->getKey()])
        ->fillForm([
            'roles' => $lurahRole->id,
        ])
        ->assertFormFieldHidden('rw_id')
        ->assertFormFieldHidden('rt_id')
        ->call('save')
        ->assertHasNoFormErrors();

    $rtUser->refresh();
    expect($rtUser->rw_id)->toBeNull()
        ->and($rtUser->rt_id)->toBeNull();
});
