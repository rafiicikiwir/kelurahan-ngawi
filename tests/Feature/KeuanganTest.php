<?php

use App\Actions\CloseKasPeriod;
use App\Actions\RecordTransaksi;
use App\Actions\ReopenKasPeriod;
use App\Actions\VerifyKasPeriod;
use App\Actions\VoidTransaksi;
use App\Filament\Resources\Kas\Pages\ListKas;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\PeriodeKas;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\LaporanKeuanganService;
use App\Support\ShieldRegistrar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2026-10-12 10:00:00');

    ShieldRegistrar::register();
});

afterEach(function () {
    Carbon::setTestNow();
});

test('perhitungan saldo benar dan transaksi void dikeluarkan dari saldo', function () {
    $kas = Kas::factory()->create(['saldo_awal' => 100000]);

    $katMasuk = KategoriKeuangan::factory()->masuk()->create();
    $katKeluar = KategoriKeuangan::factory()->keluar()->create();

    $t1 = TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 50000,
        'status' => 'valid',
    ]);

    $t2 = TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'jenis' => 'keluar',
        'kategori_id' => $katKeluar->id,
        'nominal' => 30000,
        'status' => 'valid',
    ]);

    // 100.000 + 50.000 - 30.000 = 120.000
    expect($kas->hitungSaldo())->toBe(120000.0);

    // Saat transaksi di-void, saldo dihitung ulang dan transaksi tetap terlihat
    $t1->update(['status' => 'void', 'alasan_void' => 'Salah catat']);

    // 100.000 - 30.000 = 70.000
    expect($kas->hitungSaldo())->toBe(70000.0)
        ->and(TransaksiKeuangan::query()->find($t1->id)->status)->toBe('void')
        ->and(TransaksiKeuangan::query()->find($t1->id)->alasan_void)->toBe('Salah catat');
});

test('periode kas yang sudah ditutup memblokir tambah transaksi dan void', function () {
    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $kas = Kas::factory()->rt($rt)->create();
    $userRt = User::factory()->create(['rt_id' => $rt->id, 'rw_id' => $rw->id]);
    $userRt->assignRole('rt');

    $katMasuk = KategoriKeuangan::factory()->masuk()->create();

    // Buat transaksi di bulan Oktober 2026
    $transaksi = TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'tanggal' => '2026-10-05',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 50000,
        'status' => 'valid',
        'dibuat_oleh' => $userRt->id,
    ]);

    // Tutup periode Oktober 2026
    PeriodeKas::factory()->create([
        'kas_id' => $kas->id,
        'tahun' => 2026,
        'bulan' => 10,
        'ditutup_pada' => now(),
        'ditutup_oleh' => $userRt->id,
    ]);

    // Tambah transaksi baru pada bulan Oktober harus ditolak
    $actionRecord = app(RecordTransaksi::class);
    expect(fn () => $actionRecord->execute($kas, $userRt, [
        'tanggal' => '2026-10-10',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 25000,
        'keterangan' => 'Iuran warga',
    ]))->toThrow(ValidationException::class);

    // Void transaksi di bulan Oktober juga harus ditolak
    $actionVoid = app(VoidTransaksi::class);
    expect(fn () => $actionVoid->execute($transaksi, $userRt, 'Ingin membatalkan'))
        ->toThrow(ValidationException::class);
});

test('RT hanya dapat melihat dan mengelola kas miliknya sendiri', function () {
    $rw = Rw::factory()->create(['nomor' => '01']);
    $rtSatu = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);
    $rtDua = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '02']);

    $kasSatu = Kas::factory()->rt($rtSatu)->create();
    $kasDua = Kas::factory()->rt($rtDua)->create();
    $kasRw = Kas::factory()->rw($rw)->create();

    $userRtSatu = User::factory()->create(['rt_id' => $rtSatu->id, 'rw_id' => $rw->id]);
    $userRtSatu->assignRole('rt');

    // Scoping query: RT 01 hanya melihat kas RT 01
    $this->actingAs($userRtSatu);
    expect(Kas::query()->pluck('id')->all())->toBe([$kasSatu->id]);

    // Menambah transaksi pada kas milik RT 02 harus ditolak
    $katMasuk = KategoriKeuangan::factory()->masuk()->create();
    $actionRecord = app(RecordTransaksi::class);

    expect(fn () => $actionRecord->execute($kasDua, $userRtSatu, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 10000,
        'keterangan' => 'Uji',
    ]))->toThrow(ValidationException::class);

    // Menambah transaksi pada kas RW juga harus ditolak untuk user RT
    expect(fn () => $actionRecord->execute($kasRw, $userRtSatu, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 10000,
        'keterangan' => 'Uji',
    ]))->toThrow(ValidationException::class);

    // Menambah transaksi pada kas miliknya sendiri berhasil
    $trx = $actionRecord->execute($kasSatu, $userRtSatu, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 15000,
        'keterangan' => 'Kas RT 01',
    ]);

    expect($trx->exists)->toBeTrue()
        ->and((float) $trx->nominal)->toBe(15000.0);
});

test('RW hanya melihat dan mengelola kas RW miliknya', function () {
    $rwSatu = Rw::factory()->create(['nomor' => '01']);
    $rwDua = Rw::factory()->create(['nomor' => '02']);

    $kasRwSatu = Kas::factory()->rw($rwSatu)->create();
    $kasRwDua = Kas::factory()->rw($rwDua)->create();

    $userRwSatu = User::factory()->create(['rw_id' => $rwSatu->id]);
    $userRwSatu->assignRole('rw');

    $this->actingAs($userRwSatu);
    expect(Kas::query()->pluck('id')->all())->toBe([$kasRwSatu->id]);

    $kat = KategoriKeuangan::factory()->masuk()->create();
    $action = app(RecordTransaksi::class);

    expect(fn () => $action->execute($kasRwDua, $userRwSatu, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $kat->id,
        'nominal' => 10000,
        'keterangan' => 'Kas RW 02',
    ]))->toThrow(ValidationException::class);
});

test('tutup periode menolak bulan di masa depan dan bukan pemilik', function () {
    $rt = Rt::factory()->create();
    $kas = Kas::factory()->rt($rt)->create();
    $userRt = User::factory()->create(['rt_id' => $rt->id]);
    $userRt->assignRole('rt');
    $userLain = User::factory()->create();
    $userLain->assignRole('rt');

    $actionClose = app(CloseKasPeriod::class);

    // Masa depan (November 2026 ditolak karena sekarang Oktober 2026)
    expect(fn () => $actionClose->execute($kas, $userRt, 2026, 11))
        ->toThrow(ValidationException::class);

    // Tahun depan (2027 ditolak)
    expect(fn () => $actionClose->execute($kas, $userRt, 2027, 1))
        ->toThrow(ValidationException::class);

    // Bukan pemilik kas
    expect(fn () => $actionClose->execute($kas, $userLain, 2026, 10))
        ->toThrow(ValidationException::class);

    // Pemilik menutup bulan saat ini (Oktober 2026) berhasil
    $periode = $actionClose->execute($kas, $userRt, 2026, 10);
    expect($periode->ditutup_pada)->not->toBeNull()
        ->and($periode->ditutup_oleh)->toBe($userRt->id);
});

test('admin dapat membuka kembali periode dan non-admin ditolak', function () {
    $kas = Kas::factory()->create();
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $rtUser = User::factory()->create();
    $rtUser->assignRole('rt');

    $periode = PeriodeKas::factory()->ditutup()->create([
        'kas_id' => $kas->id,
        'tahun' => 2026,
        'bulan' => 9,
    ]);

    $actionReopen = app(ReopenKasPeriod::class);

    // User RT ditolak membuka periode
    expect(fn () => $actionReopen->execute($periode, $rtUser, 'Buka kembali'))
        ->toThrow(ValidationException::class);

    // Alasan kosong ditolak
    expect(fn () => $actionReopen->execute($periode, $admin, '   '))
        ->toThrow(ValidationException::class);

    // Admin dengan alasan berhasil
    $actionReopen->execute($periode, $admin, 'Ada koreksi pembukuan');
    expect($periode->refresh()->ditutup_pada)->toBeNull();
});

test('lurah memverifikasi kas kelurahan yang sudah ditutup', function () {
    $kasKelurahan = Kas::factory()->create(['level' => 'kelurahan']);
    $kasRt = Kas::factory()->rt()->create();

    $lurah = User::factory()->create();
    $lurah->assignRole('lurah');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $periodeKelurahan = PeriodeKas::factory()->ditutup($admin)->create([
        'kas_id' => $kasKelurahan->id,
        'tahun' => 2026,
        'bulan' => 9,
    ]);

    $actionVerify = app(VerifyKasPeriod::class);

    // Lurah berhasil memverifikasi kas kelurahan
    $actionVerify->execute($periodeKelurahan, $lurah);
    expect($periodeKelurahan->refresh()->diverifikasi_pada)->not->toBeNull()
        ->and($periodeKelurahan->diverifikasi_oleh)->toBe($lurah->id);

    // Kas non-kelurahan tidak dapat diverifikasi oleh Lurah
    $periodeRt = PeriodeKas::factory()->ditutup()->create([
        'kas_id' => $kasRt->id,
        'tahun' => 2026,
        'bulan' => 9,
    ]);

    expect(fn () => $actionVerify->execute($periodeRt, $lurah))
        ->toThrow(ValidationException::class);

    // Periode kelurahan yang belum ditutup tidak dapat diverifikasi
    $periodeBelumTutup = PeriodeKas::factory()->create([
        'kas_id' => $kasKelurahan->id,
        'tahun' => 2026,
        'bulan' => 8,
        'ditutup_pada' => null,
    ]);

    expect(fn () => $actionVerify->execute($periodeBelumTutup, $lurah))
        ->toThrow(ValidationException::class);
});

test('validasi nominal positif dan kesesuaian kategori jenis', function () {
    $kas = Kas::factory()->create(['level' => 'kelurahan']);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $katMasuk = KategoriKeuangan::factory()->masuk()->create();
    $action = app(RecordTransaksi::class);

    // Nominal 0 ditolak
    expect(fn () => $action->execute($kas, $admin, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 0,
        'keterangan' => 'Nol',
    ]))->toThrow(ValidationException::class);

    // Nominal negatif ditolak
    expect(fn () => $action->execute($kas, $admin, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => -5000,
        'keterangan' => 'Minus',
    ]))->toThrow(ValidationException::class);

    // Kategori masuk untuk transaksi keluar ditolak
    expect(fn () => $action->execute($kas, $admin, [
        'tanggal' => '2026-10-01',
        'jenis' => 'keluar',
        'kategori_id' => $katMasuk->id,
        'nominal' => 10000,
        'keterangan' => 'Mismatch',
    ]))->toThrow(ValidationException::class);
});

test('laporan keuangan bulanan dan tahunan menghitung saldo awal dan saldo akhir dengan benar', function () {
    $kas = Kas::factory()->create(['saldo_awal' => 100000]);

    $katMasuk = KategoriKeuangan::factory()->masuk()->create();
    $katKeluar = KategoriKeuangan::factory()->keluar()->create();

    // Transaksi di bulan September 2026
    TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'tanggal' => '2026-09-15',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 50000,
        'status' => 'valid',
    ]);

    // Transaksi di bulan Oktober 2026
    TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'tanggal' => '2026-10-05',
        'jenis' => 'masuk',
        'kategori_id' => $katMasuk->id,
        'nominal' => 20000,
        'status' => 'valid',
    ]);

    TransaksiKeuangan::factory()->create([
        'kas_id' => $kas->id,
        'tanggal' => '2026-10-10',
        'jenis' => 'keluar',
        'kategori_id' => $katKeluar->id,
        'nominal' => 30000,
        'status' => 'valid',
    ]);

    $service = app(LaporanKeuanganService::class);

    // Laporan Oktober: Saldo awal harus 150.000 (100.000 + 50.000 Sept)
    $laporanOkt = $service->getLaporan($kas, 2026, 10);
    expect($laporanOkt['saldo_awal'])->toBe(150000.0)
        ->and($laporanOkt['total_masuk'])->toBe(20000.0)
        ->and($laporanOkt['total_keluar'])->toBe(30000.0)
        ->and($laporanOkt['saldo_akhir'])->toBe(140000.0);

    // Laporan Tahunan 2026: Saldo awal 100.000, masuk 70.000, keluar 30.000, akhir 140.000
    $laporanThn = $service->getLaporan($kas, 2026, null);
    expect($laporanThn['saldo_awal'])->toBe(100000.0)
        ->and($laporanThn['total_masuk'])->toBe(70000.0)
        ->and($laporanThn['total_keluar'])->toBe(30000.0)
        ->and($laporanThn['saldo_akhir'])->toBe(140000.0);
});

test('ekspor CSV dan halaman cetak laporan berjalan dengan sukses', function () {
    $kas = Kas::factory()->create();
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $service = app(LaporanKeuanganService::class);
    $response = $service->downloadCsv($kas, 2026, 10);

    expect($response->getStatusCode())->toBe(200)
        ->and($response->headers->get('content-type'))->toContain('text/csv');

    $this->actingAs($admin)
        ->get(route('kas.laporan.cetak', ['kas' => $kas->id, 'tahun' => 2026, 'bulan' => 10]))
        ->assertOk()
        ->assertSee('Laporan Keuangan Kas');
});

test('kas memaksa wilayah sesuai tingkatnya', function () {
    $rw = Rw::factory()->create(['nomor' => '01']);
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);

    // Kas kelurahan mengabaikan rt_id & rw_id yang dikirim
    $kasKelurahan = Kas::query()->create([
        'level' => 'kelurahan',
        'nama' => 'Kas Barrio',
        'rt_id' => $rt->id,
        'rw_id' => $rw->id,
        'saldo_awal' => 90000,
    ]);

    expect($kasKelurahan->rt_id)->toBeNull()
        ->and($kasKelurahan->rw_id)->toBeNull();

    // Kas RW mengabaikan rt_id
    $kasRw = Kas::query()->create([
        'level' => 'rw',
        'nama' => 'Kas RW 01',
        'rt_id' => $rt->id,
        'rw_id' => $rw->id,
    ]);

    expect($kasRw->rt_id)->toBeNull()
        ->and($kasRw->rw_id)->toBe($rw->id);

    // Kas RT menurunkan rw_id dari RT-nya
    $kasRt = Kas::query()->create([
        'level' => 'rt',
        'nama' => 'Kas RT 01',
        'rt_id' => $rt->id,
    ]);

    expect($kasRt->rw_id)->toBe($rw->id);
});

test('form kas menolak RT yang sudah punya kas', function () {
    ShieldRegistrar::register();

    $rw = Rw::factory()->create(['nomor' => '01']);
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);
    Kas::factory()->rt($rt)->create();

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(ListKas::class)
        ->callAction('create', data: [
            'level' => 'rt',
            'nama' => 'Kas RT 01 Lagi',
            'rt_id' => $rt->id,
            'saldo_awal' => 1000,
        ])
        ->assertHasFormErrors(['rt_id']);

    expect(Kas::query()->where('nama', 'Kas RT 01 Lagi')->exists())->toBeFalse();

    // RT yang belum punya kas tetap bisa dibuat, rw_id otomatis dari RT
    $rtBaru = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '02']);

    Livewire::test(ListKas::class)
        ->callAction('create', data: [
            'level' => 'rt',
            'nama' => 'Kas RT 02',
            'rt_id' => $rtBaru->id,
            'saldo_awal' => 1000,
        ])
        ->assertHasNoFormErrors();

    $kasBaru = Kas::query()->where('nama', 'Kas RT 02')->first();

    expect($kasBaru)->not->toBeNull()
        ->and($kasBaru->rt_id)->toBe($rtBaru->id)
        ->and($kasBaru->rw_id)->toBe($rw->id);
});

test('form kas menolak RW yang sudah punya kas', function () {
    ShieldRegistrar::register();

    $rw = Rw::factory()->create(['nomor' => '01']);
    Kas::factory()->rw($rw)->create();

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(ListKas::class)
        ->callAction('create', data: [
            'level' => 'rw',
            'nama' => 'Kas RW 01 Lagi',
            'rw_id' => $rw->id,
            'saldo_awal' => 1000,
        ])
        ->assertHasFormErrors(['rw_id']);

    expect(Kas::query()->where('nama', 'Kas RW 01 Lagi')->exists())->toBeFalse();

    // Kas kas RT milik RW yang sama tidak dianggap duplikat
    $rt = Rt::factory()->create(['rw_id' => $rw->id, 'nomor' => '01']);

    Livewire::test(ListKas::class)
        ->callAction('create', data: [
            'level' => 'rt',
            'nama' => 'Kas RT 01',
            'rt_id' => $rt->id,
            'saldo_awal' => 1000,
        ])
        ->assertHasNoFormErrors();
});

test('tutup periode dan tambah transaksi mematuhi permission yang dicabut', function () {
    $rt = Rt::factory()->create();
    $kas = Kas::factory()->rt($rt)->create();
    $user = User::factory()->create(['rt_id' => $rt->id, 'rw_id' => $rt->rw_id]);
    $user->assignRole('rt');

    Role::findByName('rt')->revokePermissionTo('kas.tutup_periode');
    $user->unsetRelation('roles');

    expect(fn () => app(CloseKasPeriod::class)->execute($kas, $user, 2026, 10))
        ->toThrow(ValidationException::class);

    Role::findByName('rt')->revokePermissionTo('Create:TransaksiKeuangan');
    $user->unsetRelation('roles');
    $kategori = KategoriKeuangan::factory()->masuk()->create();

    expect(fn () => app(RecordTransaksi::class)->execute($kas, $user, [
        'tanggal' => '2026-10-01',
        'jenis' => 'masuk',
        'kategori_id' => $kategori->id,
        'nominal' => 10000,
        'keterangan' => 'Iuran',
    ]))->toThrow(ValidationException::class);
});

test('verifikasi lurah mematuhi permission yang dicabut', function () {
    $kas = Kas::factory()->create();
    $lurah = User::factory()->create();
    $lurah->assignRole('lurah');
    $periode = PeriodeKas::factory()->ditutup()->create(['kas_id' => $kas->id]);

    Role::findByName('lurah')->revokePermissionTo('kas.verifikasi_kelurahan');
    $lurah->unsetRelation('roles');

    expect(fn () => app(VerifyKasPeriod::class)->execute($periode, $lurah))
        ->toThrow(ValidationException::class)
        ->and($periode->refresh()->diverifikasi_pada)->toBeNull();
});

test('buka kembali periode mematuhi permission yang dicabut', function () {
    $kas = Kas::factory()->create();
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $periode = PeriodeKas::factory()->ditutup()->create(['kas_id' => $kas->id]);

    Role::findByName('admin')->revokePermissionTo('kas.buka_kembali');
    $admin->unsetRelation('roles');

    expect(fn () => app(ReopenKasPeriod::class)->execute($periode, $admin, 'Koreksi'))
        ->toThrow(ValidationException::class)
        ->and($periode->refresh()->ditutup_pada)->not->toBeNull();
});

test('void transaksi mematuhi permission yang dicabut', function () {
    $rt = Rt::factory()->create();
    $kas = Kas::factory()->rt($rt)->create();
    $user = User::factory()->create(['rt_id' => $rt->id, 'rw_id' => $rt->rw_id]);
    $user->assignRole('rt');
    $transaksi = TransaksiKeuangan::factory()->create(['kas_id' => $kas->id, 'tanggal' => '2026-10-01']);

    Role::findByName('rt')->revokePermissionTo('Update:TransaksiKeuangan');
    $user->unsetRelation('roles');

    expect(fn () => app(VoidTransaksi::class)->execute($transaksi, $user, 'Salah catat'))
        ->toThrow(ValidationException::class)
        ->and($transaksi->refresh()->status)->toBe('valid');
});
