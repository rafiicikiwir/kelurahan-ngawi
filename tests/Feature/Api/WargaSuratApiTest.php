<?php

declare(strict_types=1);

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->rw = Rw::factory()->create(['nomor' => '01']);
    $this->rt = Rt::factory()->create(['rw_id' => $this->rw->id, 'nomor' => '01']);

    $this->penduduk = Penduduk::factory()->create([
        'nik' => '3201010101010001',
        'nama' => 'Budi Santoso',
        'rt_id' => $this->rt->id,
        'is_active' => true,
    ]);

    $this->jenisSuratRt = JenisSurat::factory()->create([
        'kode' => 'TEST-RT',
        'nama' => 'Surat Test RT',
        'level' => 'rt',
        'is_active' => true,
        'field_tambahan' => null,
    ]);

    $this->jenisSuratKelurahan = JenisSurat::factory()->create([
        'kode' => 'TEST-KEL',
        'nama' => 'Surat Test Kelurahan',
        'level' => 'kelurahan',
        'is_active' => true,
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
            ['key' => 'modal_usaha', 'label' => 'Modal Usaha', 'type' => 'number'],
        ],
    ]);
});

test('warga bisa mengecek NIK untuk portal mandiri', function () {
    $response = $this->postJson('/api/warga/cek-nik', [
        'nik' => '3201010101010001',
    ]);

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'nama' => 'Budi Santoso',
                'rt' => '01',
                'rw' => '01',
            ],
        ]);
});

test('cek NIK mengembalikan 404 jika tidak terdaftar', function () {
    $response = $this->postJson('/api/warga/cek-nik', [
        'nik' => '9999999999999999',
    ]);

    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
        ]);
});

test('warga bisa melihat daftar jenis surat aktif', function () {
    $response = $this->getJson('/api/warga/jenis-surat');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => ['id', 'kode', 'nama', 'level', 'level_label', 'field_tambahan'],
            ],
        ])
        ->assertJsonPath('success', true);

    expect($response->json('data'))->toHaveCount(2);
});

test('warga bisa melihat field tambahan untuk jenis surat tertentu', function () {
    $response = $this->getJson("/api/warga/jenis-surat/{$this->jenisSuratKelurahan->id}/fields");

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => ['id', 'kode', 'nama', 'level', 'field_tambahan'],
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.field_tambahan', [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
            ['key' => 'modal_usaha', 'label' => 'Modal Usaha', 'type' => 'number'],
        ]);
});

test('warga bisa mengajukan surat dengan NIK valid', function () {
    $response = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'nik' => '3201010101010001',
        'keperluan' => 'Test keperluan',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => ['id', 'nomor_surat', 'status', 'verifikasi_token', 'jenis_surat', 'pemohon', 'tanggal_pengajuan'],
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'menunggu_rt')
        ->assertJsonPath('data.pemohon', 'Budi Santoso');
});

test('warga tidak bisa mengajukan surat dengan NIK tidak valid', function () {
    $response = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'nik' => '3201010101010002',
        'keperluan' => 'Test keperluan',
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('errors.nik.0', 'NIK tidak ditemukan atau penduduk tidak aktif.');
});

test('warga tidak bisa mengajukan surat dengan NIK format salah', function () {
    $response = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'nik' => '123',
        'keperluan' => 'Test keperluan',
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('errors.nik.0', 'NIK harus 16 digit.');
});

test('warga bisa mengajukan surat dengan field tambahan yang valid', function () {
    $response = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSuratKelurahan->id,
        'nik' => '3201010101010001',
        'keperluan' => 'Test keperluan usaha',
        'data_tambahan' => [
            'nama_usaha' => 'Toko Budi',
            'modal_usaha' => 5000000,
        ],
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true);

    $surat = Surat::latest()->first();
    expect($surat->data_tambahan)->toBe([
        'nama_usaha' => 'Toko Budi',
        'modal_usaha' => 5000000,
    ]);
});

test('warga tidak bisa mengajukan surat dengan field tambahan tidak valid', function () {
    $response = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $this->jenisSuratKelurahan->id,
        'nik' => '3201010101010001',
        'keperluan' => 'Test keperluan usaha',
        'data_tambahan' => [
            'invalid_field' => 'test',
        ],
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('errors.data_tambahan.0', 'Field tambahan tidak valid: invalid_field');
});

test('warga bisa cek status surat dengan token', function () {
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'keperluan' => 'Test',
        'status' => 'menunggu_rt',
        'verifikasi_token' => 'test-token-123',
    ]);

    $response = $this->getJson('/api/warga/surat/test-token-123/status');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'id', 'nomor_surat', 'status', 'status_label', 'jenis_surat',
                'pemohon', 'keperluan', 'rt', 'rw', 'approvals', 'can_download_pdf',
            ],
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'menunggu_rt')
        ->assertJsonPath('data.status_label', 'Menunggu Persetujuan RT')
        ->assertJsonPath('data.can_download_pdf', false);
});

test('warga tidak bisa cek status surat dengan token salah', function () {
    $response = $this->getJson('/api/warga/surat/token-salah/status');

    $response->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Surat tidak ditemukan.');
});

test('warga bisa unduh pdf jika surat sudah terbit', function () {
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'keperluan' => 'Test',
        'status' => 'terbit',
        'verifikasi_token' => 'test-token-123',
        'tanggal_terbit' => now(),
    ]);

    $response = $this->get('/api/warga/surat/test-token-123/pdf');

    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('warga tidak bisa unduh pdf jika surat belum terbit', function () {
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'keperluan' => 'Test',
        'status' => 'menunggu_rt',
        'verifikasi_token' => 'test-token-123',
    ]);

    $response = $this->getJson('/api/warga/surat/test-token-123/pdf');

    $response->assertForbidden()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Surat belum terbit, tidak dapat diunduh.');
});

test('verifikasi API mengembalikan data valid untuk surat terbit', function () {
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'keperluan' => 'Test',
        'status' => 'terbit',
        'verifikasi_token' => 'verify-token-123',
        'tanggal_terbit' => now(),
    ]);

    $response = $this->getJson('/api/warga/verifikasi/verify-token-123');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.valid', true)
        ->assertJsonPath('data.nomor_surat', $surat->nomor_surat)
        ->assertJsonPath('data.jenis_surat', $this->jenisSuratRt->nama);
});

test('verifikasi API mengembalikan valid false untuk surat non-terbit', function () {
    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSuratRt->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'keperluan' => 'Test',
        'status' => 'menunggu_rt',
        'verifikasi_token' => 'verify-token-123',
    ]);

    $response = $this->getJson('/api/warga/verifikasi/verify-token-123');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.valid', false);
});
