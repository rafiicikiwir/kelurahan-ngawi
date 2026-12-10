<?php

declare(strict_types=1);

use App\Actions\DecideSurat;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('beranda publik bisa diakses', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Kelurahan Ngawi')
        ->assertSee('Ajukan Surat Sekarang');
});

test('halaman layanan surat bisa diakses', function () {
    $response = $this->get('/layanan-surat');

    $response->assertOk()
        ->assertSee('Formulir Pengajuan Surat Mandiri');
});

test('halaman cek surat bisa diakses', function () {
    $response = $this->get('/cek-surat');

    $response->assertOk()
        ->assertSee('Lacak Status Pengajuan Surat');
});

test('halaman cek surat menerima token opsional', function () {
    $response = $this->get('/cek-surat/abc123tokentest');

    $response->assertOk()
        ->assertSee('abc123tokentest');
});

test('dark mode toggle dan skip link ada di semua halaman', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('theme-toggle', false)
        ->assertSee('Lewati ke konten utama');
});

test('alur lengkap pengajuan surat mandiri oleh warga dari awal sampai terbit dan verifikasi QR', function () {
    // 1. Setup wilayah & penduduk
    $rw = Rw::factory()->create(['nomor' => '02']);
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '05']);

    $warga = Penduduk::factory()->create([
        'nik' => '3517041234560001',
        'nama' => 'Bambang Sudarsono',
        'rt_id' => $rt->id,
        'alamat' => 'Jl. Merdeka No. 45',
        'is_active' => true,
    ]);

    $jenisSurat = JenisSurat::factory()->create([
        'kode' => 'SKU',
        'nama' => 'Surat Keterangan Usaha',
        'level' => 'rt',
        'is_active' => true,
        'field_tambahan' => [
            ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
        ],
    ]);

    $userRt = User::factory()->create([
        'name' => 'Pak RT 05',
        'rt_id' => $rt->id,
    ]);
    ShieldRegistrar::register();
    $userRt->assignRole('rt');

    // 2. Warga cek NIK via API
    $cekNikResponse = $this->postJson('/api/warga/cek-nik', [
        'nik' => '3517041234560001',
    ]);

    $cekNikResponse->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'nama' => 'Bambang Sudarsono',
                'rt' => '05',
                'rw' => '02',
                'alamat' => 'Jl. Merdeka No. 45',
            ],
        ]);

    // 3. Warga kirim formulir pengajuan surat
    $submitResponse = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $jenisSurat->id,
        'nik' => '3517041234560001',
        'keperluan' => 'Pengajuan KUR Bank Jatim',
        'data_tambahan' => [
            'nama_usaha' => 'Warung Kopi Berkah',
        ],
    ]);

    $submitResponse->assertStatus(201)
        ->assertJson([
            'success' => true,
            'data' => [
                'status' => 'menunggu_rt',
                'pemohon' => 'Bambang Sudarsono',
            ],
        ]);

    $token = $submitResponse->json('data.verifikasi_token');
    expect($token)->not->toBeEmpty();

    // 4. Warga buka halaman pelacakan status
    $statusResponse = $this->getJson("/api/warga/surat/{$token}/status");
    $statusResponse->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'status' => 'menunggu_rt',
                'can_download_pdf' => false,
            ],
        ]);

    // Warga belum bisa download PDF sebelum terbit
    $this->getJson("/api/warga/surat/{$token}/pdf")
        ->assertStatus(403);

    // 5. RT menyetujui surat
    $surat = Surat::query()->where('verifikasi_token', $token)->firstOrFail();
    $this->actingAs($userRt);
    app(DecideSurat::class)->execute($surat, 'setuju', 'Disetujui RT.');

    $surat->refresh();
    expect($surat->status)->toBe('terbit');

    // 6. Warga cek status kembali setelah terbit
    $statusTerbitResponse = $this->getJson("/api/warga/surat/{$token}/status");
    $statusTerbitResponse->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'status' => 'terbit',
                'can_download_pdf' => true,
            ],
        ]);

    // 7. Warga mengunduh PDF secara publik menggunakan token
    $pdfResponse = $this->get("/api/warga/surat/{$token}/pdf");
    $pdfResponse->assertOk();
    expect($pdfResponse->headers->get('content-type'))->toBe('application/pdf');

    // 8. Pihak ketiga/warga memverifikasi dokumen publik via QR Link
    $verifikasiResponse = $this->get("/verifikasi-surat/{$token}");
    $verifikasiResponse->assertOk()
        ->assertSee('B****** S********')
        ->assertSee('Surat Keterangan Usaha');
});

test('alur ringkas surat kelurahan dari warga: RT setuju -> RW setuju -> Lurah tanda tangan langsung terbit', function () {
    $rw = Rw::factory()->create(['nomor' => '03']);
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);

    $warga = Penduduk::factory()->create([
        'nik' => '3517049876540001',
        'nama' => 'Siti Nurhaliza',
        'rt_id' => $rt->id,
        'alamat' => 'Jl. Diponegoro No. 10',
        'is_active' => true,
    ]);

    $jenisKelurahan = JenisSurat::factory()->create([
        'kode' => 'SKD',
        'nama' => 'Surat Keterangan Domisili',
        'level' => 'kelurahan',
        'is_active' => true,
    ]);

    ShieldRegistrar::register();

    $userRt = User::factory()->create(['rt_id' => $rt->id]);
    $userRt->assignRole('rt');

    $userRw = User::factory()->create(['rw_id' => $rw->id]);
    $userRw->assignRole('rw');

    $userLurah = User::factory()->create();
    $userLurah->assignRole('lurah');

    // 1. Submit
    $submitResponse = $this->postJson('/api/warga/surat', [
        'jenis_surat_id' => $jenisKelurahan->id,
        'nik' => '3517049876540001',
        'keperluan' => 'Pendaftaran Beasiswa',
    ]);
    $submitResponse->assertStatus(201);
    $token = $submitResponse->json('data.verifikasi_token');

    $surat = Surat::query()->where('verifikasi_token', $token)->firstOrFail();
    expect($surat->status)->toBe('menunggu_rt');

    // 2. RT setuju -> status langsung ke menunggu_rw
    $this->actingAs($userRt);
    app(DecideSurat::class)->execute($surat, 'setuju');
    $surat->refresh();
    expect($surat->status)->toBe('menunggu_rw');

    // 3. RW setuju -> status langsung ke menunggu_lurah (bypass verifikasi admin!)
    $this->actingAs($userRw);
    app(DecideSurat::class)->execute($surat, 'setuju');
    $surat->refresh();
    expect($surat->status)->toBe('menunggu_lurah');

    // 4. Lurah tanda tangan -> status langsung terbit!
    $this->actingAs($userLurah);
    app(DecideSurat::class)->execute($surat, 'setuju');
    $surat->refresh();
    expect($surat->status)->toBe('terbit')
        ->and($surat->nomor_surat)->not->toBeNull();

    // 5. Cek status API
    $statusResponse = $this->getJson("/api/warga/surat/{$token}/status");
    $statusResponse->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'status' => 'terbit',
                'can_download_pdf' => true,
            ],
        ]);
});
