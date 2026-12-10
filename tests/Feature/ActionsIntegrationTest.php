<?php

use App\Actions\AssignHeadOfFamily;
use App\Actions\CancelEvent;
use App\Actions\CancelSurat;
use App\Actions\CloseKasPeriod;
use App\Actions\DecideSurat;
use App\Actions\ManageAnggotaKeluarga;
use App\Actions\RecordBirth;
use App\Actions\RecordDeath;
use App\Actions\RecordMutation;
use App\Actions\RecordTransaksi;
use App\Actions\ReopenKasPeriod;
use App\Actions\ResubmitSurat;
use App\Actions\SubmitSurat;
use App\Actions\UpdateBirthNik;
use App\Actions\VerifyKasPeriod;
use App\Actions\VoidTransaksi;
use App\Filament\Resources\Surats\Tables\SuratsTable;
use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->rw = Rw::factory()->create();
    $this->rt = Rt::factory()->create(['rw_id' => $this->rw->id]);
    $this->agama = Agama::factory()->create();

    $this->admin = User::factory()->create(['rw_id' => $this->rw->id, 'rt_id' => $this->rt->id]);
    $this->admin->assignRole('admin');

    $this->rtUser = User::factory()->create(['rw_id' => $this->rw->id, 'rt_id' => $this->rt->id]);
    $this->rtUser->assignRole('rt');

    $this->rwUser = User::factory()->create(['rw_id' => $this->rw->id, 'rt_id' => $this->rt->id]);
    $this->rwUser->assignRole('rw');

    $this->lurah = User::factory()->create();
    $this->lurah->assignRole('lurah');

    // KK + kepala keluarga
    $this->kk = KartuKeluarga::factory()->create(['rt_id' => $this->rt->id, 'status_kk' => 'kelurahan']);
    $this->kepala = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->kepala->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $this->kepala->id,
    ]);
});

/*
|--------------------------------------------------------------------------
| ACTION: RecordBirth
|--------------------------------------------------------------------------
*/
test('RecordBirth: membuat bayi, anggota keluarga & catatan kelahiran', function () {
    $this->actingAs($this->rtUser);

    $kelahiran = app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'nama' => 'Bayi Uji',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => now()->subMonth()->toDateString(),
        'anak_ke' => 1,
        'ayah_id' => $this->kepala->id,
        'ibu_id' => null,
    ]);

    expect($kelahiran->id)->not->toBeNull()
        ->and($kelahiran->penduduk->nama)->toBe('Bayi Uji')
        ->and($this->kk->fresh()->anggotaAktif()->count())->toBe(2);
});

test('RecordBirth menolak NIK duplikat', function () {
    $this->actingAs($this->rtUser);

    expect(fn () => app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'nama' => 'Bayi Uji',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => now()->subMonth()->toDateString(),
        'anak_ke' => 1,
        'nik' => $this->kepala->nik,
    ]))->toThrow(ValidationException::class);
});

/*
|--------------------------------------------------------------------------
| ACTION: RecordDeath
|--------------------------------------------------------------------------
*/
test('RecordDeath: menonaktifkan penduduk & menunjuk kepala baru', function () {
    // Tambah anggota kedua agar kepala wajib diganti
    $anak = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $anak->id,
    ]);

    $this->actingAs($this->rtUser);

    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->kepala->id,
        'tanggal_meninggal' => now()->toDateString(),
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'kepala_baru_id' => $anak->id,
    ]);

    expect($kematian->id)->not->toBeNull()
        ->and($this->kepala->fresh()->is_active)->toBeFalse()
        ->and($this->kk->fresh()->anggotaAktif()->where('penduduk_id', $anak->id)->value('hubungan'))->toBe('kepala keluarga');
});

test('RecordDeath menolak bila kepala keluarga tanpa pengganti', function () {
    $anak = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $anak->id,
    ]);

    $this->actingAs($this->rtUser);

    expect(fn () => app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $this->kepala->id,
        'tanggal_meninggal' => now()->toDateString(),
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]))->toThrow(ValidationException::class);
});

/*
|--------------------------------------------------------------------------
| ACTION: RecordMutation
|--------------------------------------------------------------------------
*/
test('RecordMutation pindah keluar: menonaktifkan penduduk & anggota KK', function () {
    $anak = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $anak->id,
    ]);

    $this->actingAs($this->rtUser);

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_ids' => [$anak->id],
        'tanggal_mutasi' => now()->toDateString(),
        'alamat_baru' => 'Surabaya',
    ]);

    expect($mutasi->jenis)->toBe('pindah_keluar')
        ->and($mutasi->penduduks()->count())->toBe(1)
        ->and($anak->fresh()->is_active)->toBeFalse()
        ->and($anak->fresh()->status_domisili)->toBe('pindah');
});

test('RecordMutation pindah datang: mengaktifkan penduduk kembali', function () {
    $anggota = Penduduk::factory()->create([
        'rt_id' => $this->rt->id,
        'agama_id' => $this->agama->id,
        'is_active' => false,
        'tanggal_masuk' => null,
    ]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anggota->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => null,
        'tanggal_keluar' => now()->toDateString(),
        'alasan_keluar' => 'pindah',
    ]);

    $this->actingAs($this->rtUser);

    $this->kk->update(['status_kk' => 'luar kelurahan']);

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_datang',
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_ids' => [$anggota->id],
        'tanggal_mutasi' => now()->toDateString(),
    ]);

    expect($mutasi->jenis)->toBe('pindah_datang')
        ->and($anggota->fresh()->is_active)->toBeTrue()
        ->and($anggota->fresh()->tanggal_masuk)->not->toBeNull();
});

/*
|--------------------------------------------------------------------------
| ACTION: ManageAnggotaKeluarga
|--------------------------------------------------------------------------
*/
test('ManageAnggotaKeluarga: add & remove berjalan', function () {
    $this->actingAs($this->rtUser);

    $baru = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);

    $anggota = app(ManageAnggotaKeluarga::class)->add($this->kk, $baru, 'anak', now()->toDateString());
    expect($anggota->hubungan)->toBe('anak')
        ->and($this->kk->fresh()->anggotaAktif()->count())->toBe(2);

    app(ManageAnggotaKeluarga::class)->remove($anggota, now()->toDateString(), 'pindah');
    expect($anggota->fresh()->aktif_penduduk_id)->toBeNull();
});

/*
|--------------------------------------------------------------------------
| ACTION: Surat workflow (Submit -> RT -> RW -> Admin -> Lurah -> terbit)
|--------------------------------------------------------------------------
*/
test('alur surat lengkap sampai terbit & nomor surat terisi', function () {
    $jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan', 'is_active' => true, 'kode' => 'DOM']);
    $pemohon = $this->kepala;

    // 1. Submit (sebagai RT user di wilayah yang sama)
    $this->actingAs($this->rtUser);
    $surat = app(SubmitSurat::class)->execute([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $pemohon->id,
        'keperluan' => 'Melamar pekerjaan',
    ]);
    expect($surat->status)->toBe('menunggu_rt');

    // 2. RT setuju
    $this->actingAs($this->rtUser);
    $surat = app(DecideSurat::class)->execute($surat, 'setuju');
    expect($surat->status)->toBe('menunggu_rw');

    // 3. RW setuju
    $this->actingAs($this->rwUser);
    $surat = app(DecideSurat::class)->execute($surat->fresh(), 'setuju');
    expect($surat->status)->toBe('menunggu_lurah');

    // 4. Lurah tanda tangan -> terbit
    $this->actingAs($this->lurah);
    $surat = app(DecideSurat::class)->execute($surat->fresh(), 'setuju');

    expect($surat->status)->toBe('terbit')
        ->and($surat->nomor_surat)->not->toBeNull()
        ->and($surat->tanggal_terbit)->not->toBeNull()
        ->and($surat->persetujuans()->count())->toBe(3);
});

test('surat dapat ditolak & dibatalkan', function () {
    $jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan', 'is_active' => true]);
    $this->actingAs($this->rtUser);
    $surat = app(SubmitSurat::class)->execute([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $this->kepala->id,
        'keperluan' => 'Uji',
    ]);

    $this->actingAs($this->rtUser);
    $surat = app(DecideSurat::class)->execute($surat, 'tolak', 'Berkas tidak lengkap');
    expect($surat->status)->toBe('ditolak_rt')
        ->and($surat->alasan_tolak)->toBe('Berkas tidak lengkap');
});

test('super_admin dapat menyetujui surat di tahap mana pun (override)', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');

    $jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan', 'is_active' => true, 'kode' => 'DOM']);
    $this->actingAs($this->rtUser);
    $surat = app(SubmitSurat::class)->execute([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $this->kepala->id,
        'keperluan' => 'Uji override super admin',
    ]);
    expect($surat->status)->toBe('menunggu_rt');

    // Super admin langsung menyetujui di tahap RT tanpa perlu akun RT
    $this->actingAs($superAdmin);
    expect(SuratsTable::bolehSetujui($surat))->toBeTrue();

    $surat = app(DecideSurat::class)->execute($surat, 'setuju', 'Disetujui langsung oleh super admin');
    expect($surat->status)->toBe('menunggu_rw');

    // Super admin juga bisa menyetujui di tahap RW
    $surat = app(DecideSurat::class)->execute($surat->fresh(), 'setuju');
    expect($surat->status)->toBe('menunggu_lurah');
});

/*
|--------------------------------------------------------------------------
| ACTION: Keuangan (RecordTransaksi, VoidTransaksi, Close/Reopen Periode)
|--------------------------------------------------------------------------
*/
test('RecordTransaksi menambah saldo & VoidTransaksi mengembalikannya', function () {
    $kas = Kas::factory()->create(['level' => 'kelurahan', 'saldo_awal' => 1_000_000]);
    $kategoriMasuk = KategoriKeuangan::factory()->create(['jenis' => 'masuk']);

    $this->actingAs($this->admin);

    $tx = app(RecordTransaksi::class)->execute($kas, $this->admin, [
        'tanggal' => now()->toDateString(),
        'jenis' => 'masuk',
        'kategori_id' => $kategoriMasuk->id,
        'nominal' => 500_000,
        'keterangan' => 'Iuran',
    ]);

    expect($kas->fresh()->hitungSaldo())->toBe(1_500_000.0);
    expect($tx->status)->toBe('valid');

    app(VoidTransaksi::class)->execute($tx, $this->admin, 'Salah input');

    expect($tx->fresh()->status)->toBe('void')
        ->and($kas->fresh()->hitungSaldo())->toBe(1_000_000.0);
});

test('CloseKasPeriod & ReopenKasPeriod berjalan', function () {
    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $this->actingAs($this->admin);

    $periode = app(CloseKasPeriod::class)->execute($kas, $this->admin, now()->year, now()->month);
    expect($kas->fresh()->isPeriodeDitutup(now()->year, now()->month))->toBeTrue();

    app(ReopenKasPeriod::class)->execute($periode, $this->admin, 'Revisi transaksi');
    expect($kas->fresh()->isPeriodeDitutup(now()->year, now()->month))->toBeFalse();
});

test('RecordTransaksi menolak nominal nol/kategori tak sesuai', function () {
    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $kategoriMasuk = KategoriKeuangan::factory()->create(['jenis' => 'masuk']);
    $this->actingAs($this->admin);

    expect(fn () => app(RecordTransaksi::class)->execute($kas, $this->admin, [
        'tanggal' => now()->toDateString(),
        'jenis' => 'masuk',
        'kategori_id' => $kategoriMasuk->id,
        'nominal' => 0,
        'keterangan' => 'X',
    ]))->toThrow(ValidationException::class);

    expect(fn () => app(RecordTransaksi::class)->execute($kas, $this->admin, [
        'tanggal' => now()->toDateString(),
        'jenis' => 'keluar', // tidak cocok dgn kategori masuk
        'kategori_id' => $kategoriMasuk->id,
        'nominal' => 1000,
        'keterangan' => 'X',
    ]))->toThrow(ValidationException::class);
});

/*
|--------------------------------------------------------------------------
| ACTION: AssignHeadOfFamily
|--------------------------------------------------------------------------
*/
test('AssignHeadOfFamily mengganti kepala keluarga aktif', function () {
    $this->actingAs($this->rtUser);
    $anak = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    $anggotaAnak = AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $anak->id,
    ]);

    app(AssignHeadOfFamily::class)->execute($this->kk, $anak);

    expect($anggotaAnak->fresh()->hubungan)->toBe('kepala keluarga')
        ->and($this->kk->anggotaAktif()->where('penduduk_id', $this->kepala->id)->value('hubungan'))->toBe('famili lain');
});

/*
|--------------------------------------------------------------------------
| ACTION: UpdateBirthNik
|--------------------------------------------------------------------------
*/
test('UpdateBirthNik memperbarui NIK dan status_nik bayi', function () {
    $this->actingAs($this->rtUser);
    $bayi = Penduduk::factory()->tanpaNik()->create(['rt_id' => $this->rt->id]);
    expect($bayi->nik_status)->toBe('belum terbit');

    $nikBaru = '3521010101260001';
    app(UpdateBirthNik::class)->execute($bayi, $nikBaru, 'Nama Diperbarui');

    expect($bayi->fresh()->nik)->toBe($nikBaru)
        ->and($bayi->fresh()->nik_status)->toBe('terbit')
        ->and($bayi->fresh()->nama)->toBe('Nama Diperbarui');
});

/*
|--------------------------------------------------------------------------
| ACTION: VerifyKasPeriod
|--------------------------------------------------------------------------
*/
test('VerifyKasPeriod: Lurah memverifikasi periode kas kelurahan yang ditutup', function () {
    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $periode = app(CloseKasPeriod::class)->execute($kas, $this->admin, now()->year, now()->month);

    app(VerifyKasPeriod::class)->execute($periode, $this->lurah);

    expect($periode->fresh()->diverifikasi_pada)->not->toBeNull()
        ->and($periode->fresh()->diverifikasi_oleh)->toBe($this->lurah->id);
});

/*
|--------------------------------------------------------------------------
| ACTION: CancelEvent (Kelahiran, Kematian, Mutasi)
|--------------------------------------------------------------------------
*/
test('CancelEvent membatalkan catatan kelahiran, kematian, atau mutasi', function () {
    $this->actingAs($this->admin);

    // 1. Kelahiran
    $kelahiran = app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'nama' => 'Bayi Batal',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => now()->subMonth()->toDateString(),
        'anak_ke' => 2,
    ]);

    app(CancelEvent::class)->execute($kelahiran, 'Salah input data kelahiran');
    expect($kelahiran->fresh()->dibatalkan_pada)->not->toBeNull()
        ->and($kelahiran->fresh()->alasan_batal)->toBe('Salah input data kelahiran');

    // 2. Kematian
    $anak = Penduduk::factory()->create(['rt_id' => $this->rt->id, 'agama_id' => $this->agama->id]);
    AnggotaKeluarga::create([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => now()->toDateString(),
        'aktif_penduduk_id' => $anak->id,
    ]);
    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $this->kk->id,
        'penduduk_id' => $anak->id,
        'tanggal_meninggal' => now()->toDateString(),
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
    ]);
    expect($anak->fresh()->is_active)->toBeFalse();

    app(CancelEvent::class)->execute($kematian, 'Koreksi: warga masih hidup');
    expect($kematian->fresh()->dibatalkan_pada)->not->toBeNull()
        ->and($anak->fresh()->is_active)->toBeTrue();
});

/*
|--------------------------------------------------------------------------
| ACTION: ResubmitSurat & CancelSurat
|--------------------------------------------------------------------------
*/
test('ResubmitSurat dan CancelSurat alur lengkap', function () {
    $jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan', 'is_active' => true, 'kode' => 'KET']);
    $this->actingAs($this->rtUser);
    $surat = app(SubmitSurat::class)->execute([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $this->kepala->id,
        'keperluan' => 'Permohonan awal',
    ]);

    // Tolak di RT
    $surat = app(DecideSurat::class)->execute($surat, 'tolak', 'Lengkapi data');
    expect($surat->status)->toBe('ditolak_rt');

    // Ajukan ulang
    $surat = app(ResubmitSurat::class)->execute($surat, ['keperluan' => 'Permohonan diperbaiki']);
    expect($surat->status)->toBe('menunggu_rt')
        ->and($surat->keperluan)->toBe('Permohonan diperbaiki')
        ->and($surat->alasan_tolak)->toBeNull();

    // Super admin setujui semua sampai terbit (RT -> RW -> Lurah)
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');
    $this->actingAs($superAdmin);

    $surat = app(DecideSurat::class)->execute($surat, 'setuju'); // ke rw
    $surat = app(DecideSurat::class)->execute($surat->fresh(), 'setuju'); // ke lurah
    $surat = app(DecideSurat::class)->execute($surat->fresh(), 'setuju'); // terbit
    expect($surat->status)->toBe('terbit');

    // Batalkan surat terbit oleh admin
    $this->actingAs($this->admin);
    $suratBatal = app(CancelSurat::class)->execute($surat->fresh(), 'Dibatalkan atas permintaan pemohon');
    expect($suratBatal->status)->toBe('dibatalkan');
});
