<?php

use App\Filament\Resources\Surats\Pages\CreateSurat;
use App\Filament\Resources\Surats\Pages\EditSurat;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    $this->actingAs($this->admin);
});

test('field tambahan surat memakai input per field dari jenis surat', function () {
    $jenis = JenisSurat::factory()->create([
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
            ['key' => 'alamat', 'label' => 'Alamat Usaha', 'type' => 'textarea'],
            ['key' => 'modal', 'label' => 'Modal', 'type' => 'number'],
        ],
    ]);

    Livewire::test(CreateSurat::class)
        ->fillForm(['jenis_surat_id' => $jenis->id])
        ->assertFormFieldExists('data_tambahan.nama_usaha')
        ->assertFormFieldExists('data_tambahan.alamat')
        ->assertFormFieldExists('data_tambahan.modal')
        ->assertSee('Nama Usaha')
        ->assertSee('Alamat Usaha')
        ->assertSee('Modal');
});

test('section data tambahan tidak muncul untuk jenis surat tanpa field tambahan', function () {
    $jenis = JenisSurat::factory()->create(['field_tambahan' => null]);

    Livewire::test(CreateSurat::class)
        ->fillForm(['jenis_surat_id' => $jenis->id])
        ->assertDontSee('Data Tambahan');
});

test('data tambahan surat tersimpan dan tampil di view', function () {
    $jenis = JenisSurat::factory()->create([
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
        ],
    ]);

    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenis->id,
        'data_tambahan' => ['nama_usaha' => 'Toko Sembako'],
    ]);

    $this->get(route('filament.admin.layanan-surat.resources.surats.view', $surat))
        ->assertOk()
        ->assertSee('Nama Usaha')
        ->assertSee('Toko Sembako');
});

test('form edit surat memuat nilai data tambahan yang tersimpan', function () {
    $jenis = JenisSurat::factory()->create([
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
        ],
    ]);

    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenis->id,
        'status' => 'draft',
        'data_tambahan' => ['nama_usaha' => 'Toko Sembako'],
    ]);

    Livewire::test(EditSurat::class, ['record' => $surat->getKey()])
        ->assertFormFieldExists('data_tambahan.nama_usaha')
        ->assertFormSet(['data_tambahan.nama_usaha' => 'Toko Sembako']);
});

test('menyimpan edit surat memperbarui data tambahan', function () {
    $jenis = JenisSurat::factory()->create([
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
        ],
    ]);

    $surat = Surat::factory()->create([
        'jenis_surat_id' => $jenis->id,
        'status' => 'draft',
        'data_tambahan' => ['nama_usaha' => 'Toko Lama'],
    ]);

    Livewire::test(EditSurat::class, ['record' => $surat->getKey()])
        ->fillForm(['data_tambahan' => ['nama_usaha' => 'Toko Baru']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($surat->fresh()->data_tambahan)->toBe(['nama_usaha' => 'Toko Baru']);
});

test('menyimpan surat baru menyimpan data tambahan per field', function () {
    $jenis = JenisSurat::factory()->create([
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
        ],
    ]);

    $pemohon = Penduduk::factory()->create();

    Livewire::test(CreateSurat::class)
        ->fillForm([
            'jenis_surat_id' => $jenis->id,
            'pemohon_id' => $pemohon->id,
            'keperluan' => 'Uji coba',
            'data_tambahan' => ['nama_usaha' => 'Toko Sembako'],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $surat = Surat::query()->latest('id')->first();

    expect($surat)->not->toBeNull()
        ->and($surat->data_tambahan)->toBe(['nama_usaha' => 'Toko Sembako'])
        ->and($surat->level)->toBe($jenis->level);
});
