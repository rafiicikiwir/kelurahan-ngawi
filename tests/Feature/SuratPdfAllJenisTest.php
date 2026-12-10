<?php

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Services\SuratPdfService;
use Database\Seeders\JenisSuratSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('semua jenis surat terdaftar dapat di-render ke PDF tanpa error', function () {
    $this->seed(JenisSuratSeeder::class);

    $rw = Rw::factory()->create(['nomor' => '01']);
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);
    $user = User::factory()->create();

    $penduduk = Penduduk::factory()->create([
        'rt_id' => $rt->id,
        'nama' => 'Budi Santoso',
        'nik' => '3521010101900001',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '1995-05-10',
    ]);

    $service = app(SuratPdfService::class);
    $jenisList = JenisSurat::all();

    expect($jenisList->count())->toBe(10);

    foreach ($jenisList as $jenis) {
        $surat = Surat::create([
            'jenis_surat_id' => $jenis->id,
            'level' => $jenis->level,
            'pemohon_id' => $penduduk->id,
            'rt_id' => $rt->id,
            'nomor_surat' => '470/123/'.$jenis->kode.'/2026',
            'keperluan' => 'Untuk keperluan administrasi pengujian sistem',
            'status' => 'terbit',
            'tanggal_terbit' => now(),
            'verifikasi_token' => 'VERIF-'.strtoupper($jenis->kode).'-'.uniqid(),
            'data_tambahan' => [
                'nama_usaha' => 'Toko Kelontong Berkah',
                'bidang_usaha' => 'Perdagangan',
                'alamat_usaha' => 'Jl. Merdeka No. 10',
                'alamat_tujuan' => 'Jl. Sudirman No. 5 Surabaya',
                'alasan_pindah' => 'Pekerjaan',
                'jumlah_keluarga_pindah' => 1,
            ],
            'dibuat_oleh' => $user->id,
        ]);

        $pdfBinary = $service->render($surat)->output();

        expect($pdfBinary)->not->toBeEmpty()
            ->and(str_starts_with($pdfBinary, '%PDF-'))->toBeTrue();
    }
});
