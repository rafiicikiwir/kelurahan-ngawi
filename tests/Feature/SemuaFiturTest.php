<?php

declare(strict_types=1);

use App\Filament\Resources\Agamas\Pages\ListAgamas;
use App\Filament\Resources\JenisSurats\Pages\ListJenisSurats;
use App\Filament\Resources\KartuKeluargas\Pages\ListKartuKeluargas;
use App\Filament\Resources\Kas\Pages\ListKas;
use App\Filament\Resources\KategoriKeuangans\Pages\ListKategoriKeuangans;
use App\Filament\Resources\Kelahirans\Pages\CreateKelahiran;
use App\Filament\Resources\Kelahirans\Pages\ListKelahirans;
use App\Filament\Resources\Kematians\Pages\ListKematians;
use App\Filament\Resources\Mutasis\Pages\ListMutasis;
use App\Filament\Resources\Pekerjaans\Pages\ListPekerjaans;
use App\Filament\Resources\Pendidikans\Pages\ListPendidikans;
use App\Filament\Resources\Penduduks\Pages\ListPenduduks;
use App\Filament\Resources\Rts\Pages\ListRts;
use App\Filament\Resources\Rws\Pages\ListRws;
use App\Filament\Resources\Surats\Pages\CreateSurat;
use App\Filament\Resources\Surats\Pages\EditSurat;
use App\Filament\Resources\Surats\Pages\ListSurats;
use App\Filament\Resources\Surats\Tables\SuratsTable;
use App\Filament\Resources\TransaksiKeuangans\Pages\ListTransaksiKeuangans;
use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\Kelahiran;
use App\Models\KelurahanProfil;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\PeriodeKas;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Support\ShieldRegistrar;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    foreach (['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader'] as $roleName) {
        Role::findOrCreate($roleName, 'web');
    }

    $this->superAdmin = User::factory()->create(['name' => 'Super Admin']);
    $this->superAdmin->assignRole('super_admin');

    $this->rw = Rw::factory()->create(['nomor' => '01']);
    $this->rt = Rt::factory()->create(['rw_id' => $this->rw->id, 'nomor' => '01']);

    $this->kartuKeluarga = KartuKeluarga::factory()->create([
        'rt_id' => $this->rt->id,
        'is_active' => true,
    ]);

    $this->penduduk = Penduduk::factory()->create([
        'nik' => '3201010101010001',
        'rt_id' => $this->rt->id,
        'is_active' => true,
    ]);

    $this->anggota = AnggotaKeluarga::query()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $this->penduduk->id,
        'hubungan' => 'kepala keluarga',
        'tanggal_masuk' => '2026-01-01',
        'aktif_penduduk_id' => $this->penduduk->id,
    ]);

    $this->jenisSurat = JenisSurat::factory()->create([
        'kode' => 'SMK',
        'nama' => 'Surat Pengantar',
        'level' => 'rt',
    ]);

    $this->surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'level' => 'rt',
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'status' => 'menunggu_rt',
    ]);

    $this->kas = Kas::factory()->create(['level' => 'kelurahan']);
    $this->kategori = KategoriKeuangan::factory()->masuk()->create();
    $this->transaksi = TransaksiKeuangan::query()->create([
        'kas_id' => $this->kas->id,
        'tanggal' => now()->toDateString(),
        'jenis' => 'masuk',
        'kategori_id' => $this->kategori->id,
        'nominal' => 50000,
        'keterangan' => 'Iuran warga',
        'status' => 'valid',
        'dibuat_oleh' => $this->superAdmin->id,
    ]);

    $this->actas = [
        'agama' => Agama::factory()->create(),
        'pekerjaan' => Pekerjaan::factory()->create(),
        'pendidikan' => Pendidikan::factory()->create(),
        'rw' => $this->rw,
        'rt' => $this->rt,
        'user' => $this->superAdmin,
        'kelurahan_profil' => KelurahanProfil::factory()->create(),
        'penduduk' => $this->penduduk,
        'kartu_keluarga' => $this->kartuKeluarga,
        'kelahiran' => Kelahiran::factory()->create([
            'kartu_keluarga_id' => $this->kartuKeluarga->id,
            'penduduk_id' => Penduduk::factory()->create(['rt_id' => $this->rt->id])->id,
        ]),
        'kematian' => Kematian::factory()->create([
            'kartu_keluarga_id' => $this->kartuKeluarga->id,
            'penduduk_id' => Penduduk::factory()->create(['rt_id' => $this->rt->id])->id,
        ]),
        'mutasi' => Mutasi::factory()->create([
            'kartu_keluarga_id' => $this->kartuKeluarga->id,
        ]),
        'jenis_surat' => $this->jenisSurat,
        'surat' => $this->surat,
        'kas' => $this->kas,
        'kategori_keuangan' => $this->kategori,
        'transaksi_keuangan' => $this->transaksi,
    ];
});

/**
 * Halaman Filament yang harus dapat dirender tanpa error.
 *
 * @return array<string, string|null>
 */
function halamanFilament(): array
{
    return [
        // Cluster & halaman khusus
        'filament.admin.kependudukan' => null,
        'filament.admin.keuangan' => null,
        'filament.admin.layanan-surat' => null,
        'filament.admin.pengaturan' => null,
        'filament.admin.pages.dashboard' => null,
        'filament.admin.pages.laporan-penduduk' => null,
        'filament.admin.pages.laporan-kartu-keluarga' => null,

        // Pengaturan
        'filament.admin.pengaturan.resources.agamas.index' => null,
        'filament.admin.pengaturan.resources.agamas.create' => null,
        'filament.admin.pengaturan.resources.agamas.view' => 'agama',
        'filament.admin.pengaturan.resources.agamas.edit' => 'agama',
        'filament.admin.pengaturan.resources.pekerjaans.index' => null,
        'filament.admin.pengaturan.resources.pekerjaans.create' => null,
        'filament.admin.pengaturan.resources.pekerjaans.view' => 'pekerjaan',
        'filament.admin.pengaturan.resources.pekerjaans.edit' => 'pekerjaan',
        'filament.admin.pengaturan.resources.pendidikans.index' => null,
        'filament.admin.pengaturan.resources.pendidikans.create' => null,
        'filament.admin.pengaturan.resources.pendidikans.view' => 'pendidikan',
        'filament.admin.pengaturan.resources.pendidikans.edit' => 'pendidikan',
        'filament.admin.pengaturan.resources.rws.index' => null,
        'filament.admin.pengaturan.resources.rws.create' => null,
        'filament.admin.pengaturan.resources.rws.view' => 'rw',
        'filament.admin.pengaturan.resources.rws.edit' => 'rw',
        'filament.admin.pengaturan.resources.rts.index' => null,
        'filament.admin.pengaturan.resources.rts.create' => null,
        'filament.admin.pengaturan.resources.rts.view' => 'rt',
        'filament.admin.pengaturan.resources.rts.edit' => 'rt',
        'filament.admin.pengaturan.resources.users.index' => null,
        'filament.admin.pengaturan.resources.users.create' => null,
        'filament.admin.pengaturan.resources.users.view' => 'user',
        'filament.admin.pengaturan.resources.users.edit' => 'user',
        'filament.admin.pengaturan.resources.kelurahan-profils.index' => null,
        'filament.admin.pengaturan.resources.kelurahan-profils.create' => null,
        'filament.admin.pengaturan.resources.kelurahan-profils.view' => 'kelurahan_profil',
        'filament.admin.pengaturan.resources.kelurahan-profils.edit' => 'kelurahan_profil',

        // Kependudukan
        'filament.admin.kependudukan.resources.penduduks.index' => null,
        'filament.admin.kependudukan.resources.penduduks.create' => null,
        'filament.admin.kependudukan.resources.penduduks.view' => 'penduduk',
        'filament.admin.kependudukan.resources.penduduks.edit' => 'penduduk',
        'filament.admin.kependudukan.resources.kartu-keluargas.index' => null,
        'filament.admin.kependudukan.resources.kartu-keluargas.create' => null,
        'filament.admin.kependudukan.resources.kartu-keluargas.view' => 'kartu_keluarga',
        'filament.admin.kependudukan.resources.kartu-keluargas.edit' => 'kartu_keluarga',
        'filament.admin.kependudukan.resources.kelahirans.index' => null,
        'filament.admin.kependudukan.resources.kelahirans.create' => null,
        'filament.admin.kependudukan.resources.kelahirans.view' => 'kelahiran',
        'filament.admin.kependudukan.resources.kelahirans.edit' => 'kelahiran',
        'filament.admin.kependudukan.resources.kematians.index' => null,
        'filament.admin.kependudukan.resources.kematians.create' => null,
        'filament.admin.kependudukan.resources.kematians.view' => 'kematian',
        'filament.admin.kependudukan.resources.kematians.edit' => 'kematian',
        'filament.admin.kependudukan.resources.mutasis.index' => null,
        'filament.admin.kependudukan.resources.mutasis.create' => null,
        'filament.admin.kependudukan.resources.mutasis.view' => 'mutasi',
        'filament.admin.kependudukan.resources.mutasis.edit' => 'mutasi',

        // Layanan surat
        'filament.admin.layanan-surat.resources.jenis-surats.index' => null,
        'filament.admin.layanan-surat.resources.jenis-surats.create' => null,
        'filament.admin.layanan-surat.resources.jenis-surats.view' => 'jenis_surat',
        'filament.admin.layanan-surat.resources.jenis-surats.edit' => 'jenis_surat',
        'filament.admin.layanan-surat.resources.surats.index' => null,
        'filament.admin.layanan-surat.resources.surats.create' => null,
        'filament.admin.layanan-surat.resources.surats.view' => 'surat',
        'filament.admin.layanan-surat.resources.surats.edit' => 'surat',

        // Keuangan
        'filament.admin.keuangan.resources.kas.index' => null,
        'filament.admin.keuangan.resources.kas.view' => 'kas',
        'filament.admin.keuangan.resources.kas.edit' => 'kas',
        'filament.admin.keuangan.resources.kategori-keuangans.index' => null,
        'filament.admin.keuangan.resources.kategori-keuangans.create' => null,
        'filament.admin.keuangan.resources.kategori-keuangans.edit' => 'kategori_keuangan',
        'filament.admin.keuangan.resources.transaksi-keuangans.index' => null,
        'filament.admin.keuangan.resources.transaksi-keuangans.create' => null,
        'filament.admin.keuangan.resources.transaksi-keuangans.view' => 'transaksi_keuangan',
    ];
}

test('seluruh halaman Filament dapat dirender tanpa error', function () {
    $this->actingAs($this->superAdmin);

    $gagal = [];

    foreach (halamanFilament() as $route => $recordKey) {
        $params = $recordKey === null ? [] : ['record' => $this->actas[$recordKey]->getRouteKey()];

        $url = route($route, $params);
        $response = $this->get($url);

        // Halaman cluster pada Filament mengarahkan ke resource pertama di dalamnya.
        $status = $response->status() === 302 && str_contains($route, 'filament.admin.')
            && ! str_contains($route, '.resources.')
            && ! str_contains($route, '.pages.')
            ? 200
            : $response->status();

        if ($status !== 200) {
            $gagal[$route] = $response->status();
        }
    }

    expect($gagal)->toBe([]);
});

test('halaman cluster mengarah ke resource pertama di dalamnya', function () {
    $this->actingAs($this->superAdmin);

    foreach ([
        'filament.admin.kependudukan' => 'filament.admin.kependudukan.resources.penduduks.index',
        'filament.admin.keuangan' => 'filament.admin.keuangan.resources.kas.index',
        'filament.admin.layanan-surat' => 'filament.admin.layanan-surat.resources.surats.index',
        'filament.admin.pengaturan' => 'filament.admin.pengaturan.resources.rws.index',
    ] as $cluster => $tujuan) {
        $this->get(route($cluster))
            ->assertRedirect(route($tujuan));
    }
});

test('halaman non-Filament bekerja', function () {
    $this->actingAs($this->superAdmin);

    // PDF surat terbit
    $suratTerbit = Surat::factory()->terbit()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
    ]);

    $this->get(route('surat.pdf', ['surat' => $suratTerbit->id]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    // Halaman verifikasi publik
    $this->get(route('surat.verifikasi', ['token' => $suratTerbit->verifikasi_token]))
        ->assertOk()
        ->assertSee($suratTerbit->nomor_surat);

    // Cetak + excel laporan
    $this->get(route('kas.laporan.cetak', ['kas' => $this->kas->id, 'tahun' => now()->year, 'bulan' => now()->month]))
        ->assertOk();

    $this->get(route('laporan.penduduk'))->assertOk();
    $this->get(route('laporan.penduduk.excel'))->assertOk();
    $this->get(route('laporan.kartu-keluarga'))->assertOk();
    $this->get(route('laporan.kartu-keluarga.excel'))->assertOk();
});

test('action void transaksi membatalkan transaksi tanpa menghapusnya', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->callAction(TestAction::make('void')->table($this->transaksi), data: [
            'alasan_void' => 'Salah catat nominal',
        ]);

    $this->transaksi->refresh();

    expect($this->transaksi->status)->toBe('void')
        ->and($this->transaksi->alasan_void)->toBe('Salah catat nominal');
});

test('action isi NIK untuk kelahiran menyimpan NIK', function () {
    $this->actingAs($this->superAdmin);

    $bayi = Penduduk::factory()->create([
        'nik' => null,
        'nik_status' => 'belum_terbit',
        'rt_id' => $this->rt->id,
    ]);

    $kelahiran = Kelahiran::factory()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $bayi->id,
    ]);

    Livewire::test(ListKelahirans::class)
        ->callAction(TestAction::make('isi_nik')->table($kelahiran), data: [
            'nik' => '3201010101010009',
            'nama' => 'Anak Baru',
        ]);

    $bayi->refresh();

    expect($bayi->nik)->toBe('3201010101010009')
        ->and($bayi->nik_status)->toBe('terbit');
});

test('action batalkan untuk kelahiran, kematian, dan mutasi berjalan', function () {
    $this->actingAs($this->superAdmin);

    // Kelahiran
    $bayi = Penduduk::factory()->create(['nik' => null, 'nik_status' => 'belum_terbit', 'rt_id' => $this->rt->id]);
    $kelahiran = Kelahiran::factory()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $bayi->id,
    ]);

    Livewire::test(ListKelahirans::class)
        ->callAction(TestAction::make('batalkan')->table($kelahiran), data: ['alasan' => 'Salah input']);

    expect($kelahiran->refresh()->dibatalkan_pada)->not->toBeNull();

    // Kematian
    $meninggal = Penduduk::factory()->create(['rt_id' => $this->rt->id]);
    $kematian = Kematian::factory()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $meninggal->id,
    ]);

    Livewire::test(ListKematians::class)
        ->callAction(TestAction::make('batalkan')->table($kematian), data: ['alasan' => 'Salah input']);

    expect($kematian->refresh()->dibatalkan_pada)->not->toBeNull();

    // Mutasi
    $mutasi = Mutasi::factory()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'dicatat_oleh' => $this->superAdmin->id,
    ]);

    Livewire::test(ListMutasis::class)
        ->callAction(TestAction::make('batalkan')->table($mutasi), data: ['alasan' => 'Salah input']);

    expect($mutasi->refresh()->dibatalkan_pada)->not->toBeNull();
});

test('siklus buku kas: tutup, verifikasi lurah, buka kunci', function () {
    $this->actingAs($this->superAdmin);

    // Tutup buku
    Livewire::test(ListKas::class)
        ->callAction(TestAction::make('tutupBulanIni')->table($this->kas));

    $periode = PeriodeKas::query()
        ->where('kas_id', $this->kas->id)
        ->where('tahun', now()->year)
        ->where('bulan', now()->month)
        ->first();

    expect($periode)->not->toBeNull()
        ->and($periode->ditutup_pada)->not->toBeNull();

    // Verifikasi Lurah
    Livewire::test(ListKas::class)
        ->callAction(TestAction::make('verifikasiLurah')->table($this->kas));

    $periode->refresh();

    expect($periode->diverifikasi_pada)->not->toBeNull()
        ->and($periode->diverifikasi_oleh)->toBe($this->superAdmin->id);

    // Buka kunci
    Livewire::test(ListKas::class)
        ->callAction(TestAction::make('bukaKembali')->table($this->kas), data: [
            'alasan' => 'Ada koreksi pembukuan',
        ]);

    $periode->refresh();

    expect($periode->ditutup_pada)->toBeNull()
        ->and($periode->diverifikasi_pada)->toBeNull();
});

test('action persetujuan surat: setujui, tolak, dan ajukan ulang', function () {
    $this->actingAs($this->superAdmin);

    // Setujui
    Livewire::test(ListSurats::class)
        ->callAction(TestAction::make('setujui')->table($this->surat), data: ['catatan' => 'Sesuai']);

    expect($this->surat->refresh()->status)->not->toBe('menunggu_rt');

    // Tolak
    $suratTolak = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'status' => 'menunggu_rt',
    ]);

    Livewire::test(ListSurats::class)
        ->callAction(TestAction::make('tolak')->table($suratTolak), data: ['catatan' => 'Data belum lengkap']);

    expect($suratTolak->refresh()->status)->toBe('ditolak_rt')
        ->and($suratTolak->alasan_tolak)->toBe('Data belum lengkap');

    // Ajukan ulang
    Livewire::test(ListSurats::class)
        ->callAction(TestAction::make('ajukanUlang')->table($suratTolak));

    expect($suratTolak->refresh()->status)->toBe('menunggu_rt');
});

test('action batalkan surat yang sudah terbit', function () {
    $this->actingAs($this->superAdmin);

    $surat = Surat::factory()->terbit()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
    ]);

    Livewire::test(ListSurats::class)
        ->callAction(TestAction::make('batalkan')->table($surat), data: ['alasan' => 'Salah cetak']);

    expect($surat->refresh()->status)->toBe('dibatalkan');
});

test('form create intrigued: seluruh resource bisa menyimpan data baru', function () {
    $this->actingAs($this->superAdmin);

    // Agama, pekerjaan, pendidikan, RW, RT, kategori keuangan
    Livewire::test(ListAgamas::class)->callAction('create', data: [
        'nama' => 'Hindu',
    ])->assertHasNoFormErrors();
    expect(Agama::query()->where('nama', 'Hindu')->exists())->toBeTrue();

    Livewire::test(ListPekerjaans::class)->callAction('create', data: [
        'nama' => 'Nelayan',
    ])->assertHasNoFormErrors();
    expect(Pekerjaan::query()->where('nama', 'Nelayan')->exists())->toBeTrue();

    Livewire::test(ListPendidikans::class)->callAction('create', data: [
        'nama' => 'SMA',
    ])->assertHasNoFormErrors();
    expect(Pendidikan::query()->where('nama', 'SMA')->exists())->toBeTrue();

    Livewire::test(ListRws::class)->callAction('create', data: [
        'nomor' => '09',
    ])->assertHasNoFormErrors();
    expect(Rw::query()->where('nomor', '09')->exists())->toBeTrue();

    Livewire::test(ListRts::class)->callAction('create', data: [
        'rw_id' => $this->rw->id,
        'nomor' => '09',
    ])->assertHasNoFormErrors();
    expect(Rt::query()->where('nomor', '09')->exists())->toBeTrue();

    Livewire::test(ListKategoriKeuangans::class)->callAction('create', data: [
        'nama' => 'Iuran-theory',
        'jenis' => 'masuk',
    ])->assertHasNoFormErrors();
    expect(KategoriKeuangan::query()->where('nama', 'Iuran-theory')->exists())->toBeTrue();

    // Penduduk
    Livewire::test(ListPenduduks::class)->callAction('create', data: [
        'nik_status' => 'terbit',
        'nik' => '3201010101010099',
        'nama' => 'Warga Baru',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '1990-01-01',
        'status_perkawinan' => 'belum kawin',
        'status_domisili' => 'tetap',
        'rt_id' => $this->rt->id,
    ])->assertHasNoFormErrors();
    expect(Penduduk::query()->where('nik', '3201010101010099')->exists())->toBeTrue();

    // Kartu keluarga
    Livewire::test(ListKartuKeluargas::class)->callAction('create', data: [
        'no_kk' => '3201010101010098',
        'status_kk' => 'kelurahan',
        'rt_id' => $this->rt->id,
        'alamat_tinggal' => 'Jl. Test No. 1',
    ])->assertHasNoFormErrors();
    expect(KartuKeluarga::query()->where('no_kk', '3201010101010098')->exists())->toBeTrue();

    // Jenis surat
    Livewire::test(ListJenisSurats::class)->callAction('create', data: [
        'kode' => 'XYZ',
        'nama' => 'Surat XYZ',
        'level' => 'rt',
        'format_ttd' => 'pejabat_penerbit',
        'is_active' => true,
        'template' => 'Surat untuk {{nama}} (NIK: {{nik}}).',
    ])->assertHasNoFormErrors();
    expect(JenisSurat::query()->where('kode', 'XYZ')->exists())->toBeTrue();

    // Kategori + transaksi keuangan
    Livewire::test(ListTransaksiKeuangans::class)->callAction('create', data: [
        'kas_id' => $this->kas->id,
        'tanggal' => now()->toDateString(),
        'jenis' => 'masuk',
        'kategori_id' => $this->kategori->id,
        'nominal' => 25000,
        'keterangan' => 'Iuran bulan ini',
    ])->assertHasNoFormErrors();
    expect(TransaksiKeuangan::query()->where('nominal', 25000)->exists())->toBeTrue();
});

test('form create KEJADIAN: kelahiran, kematian, mutasi, dan surat tersimpan', function () {
    $this->actingAs($this->superAdmin);

    // Kelahiran
    Livewire::test(ListKelahirans::class)->callAction('create', data: [
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'anak_ke' => 1,
        'nama' => 'Bayi Lahir',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-01-01',
    ])->assertHasNoFormErrors();

    // RecordBirth juga membuat Penduduk + keanggotaan KK.
    expect(Kelahiran::query()->count())->toBe(2)
        ->and(Penduduk::query()->where('nama', 'Bayi Lahir')->exists())->toBeTrue()
        ->and(AnggotaKeluarga::query()->where('hubungan', 'anak')->where('tanggal_masuk', '2026-01-01')->exists())->toBeTrue();

    // Kematian — kepala keluarga yang meninggal wajib punya kepala keluarga pengganti
    $pengganti = Penduduk::factory()->create(['rt_id' => $this->rt->id]);
    AnggotaKeluarga::query()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $pengganti->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => '2026-01-01',
        'aktif_penduduk_id' => $pengganti->id,
    ]);

    Livewire::test(ListKematians::class)->callAction('create', data: [
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $this->penduduk->id,
        'tanggal_meninggal' => now()->subMonth()->toDateString(),
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'kepala_baru_id' => $pengganti->id,
    ])->assertHasNoFormErrors();
    expect(Kematian::query()->count())->toBe(2);

    // Mutasi
    $mutasiPenduduk = Penduduk::factory()->create(['rt_id' => $this->rt->id]);
    AnggotaKeluarga::query()->create([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_id' => $mutasiPenduduk->id,
        'hubungan' => 'anak',
        'tanggal_masuk' => '2026-01-01',
        'aktif_penduduk_id' => $mutasiPenduduk->id,
    ]);

    Livewire::test(ListMutasis::class)->callAction('create', data: [
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'penduduk_ids' => [$mutasiPenduduk->id],
        'tanggal_mutasi' => now()->subWeek()->toDateString(),
        'alamat_baru' => 'Jl. Pindah No. 2',
    ])->assertHasNoFormErrors();
    expect(Mutasi::query()->count())->toBe(2);

    // Surat — pemohon harus berstatus aktif
    Livewire::test(ListSurats::class)->callAction('create', data: [
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $pengganti->id,
        'keperluan' => 'Keperluan uji',
    ])->assertHasNoFormErrors();
    expect(Surat::query()->count())->toBe(2);
});

test('halaman create khusus tetap memakai logika pembuatan yang sama', function () {
    $this->actingAs($this->superAdmin);

    // Halaman create kelahiran membuat Penduduk + keanggotaan KK.
    Livewire::test(CreateKelahiran::class)->fillForm([
        'kartu_keluarga_id' => $this->kartuKeluarga->id,
        'anak_ke' => 1,
        'nama' => 'Bayi Dari Halaman Create',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-01-01',
    ])->call('create')->assertHasNoFormErrors();

    expect(Penduduk::query()->where('nama', 'Bayi Dari Halaman Create')->exists())->toBeTrue();

    // Halaman create surat memakai SubmitSurat (level, status, token terisi).
    Livewire::test(CreateSurat::class)->fillForm([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->penduduk->id,
        'keperluan' => 'Keperluan dari halaman create',
    ])->call('create')->assertHasNoFormErrors();

    $surat = Surat::query()->latest('id')->first();

    expect($surat->level)->toBe('rt')
        ->and($surat->status)->toBe('menunggu_rt')
        ->and($surat->verifikasi_token)->not->toBeEmpty()
        ->and($surat->rt_id)->toBe($this->rt->id);
});

test('edit surat memperbarui level dan RT sesuai jenis surat dan pemohon baru', function () {
    $this->actingAs($this->superAdmin);

    $jenisKelurahan = JenisSurat::factory()->create([
        'kode' => 'KEL',
        'nama' => 'Surat Kelurahan',
        'level' => 'kelurahan',
    ]);

    $rtLain = Rt::factory()->create(['rw_id' => $this->rw->id, 'nomor' => '02']);
    $pemohonLain = Penduduk::factory()->create(['rt_id' => $rtLain->id]);

    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'level' => 'rt',
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'status' => 'menunggu_rt',
    ]);

    Livewire::test(EditSurat::class, ['record' => $surat->getRouteKey()])
        ->fillForm([
            'jenis_surat_id' => $jenisKelurahan->id,
            'pemohon_id' => $pemohonLain->id,
            'keperluan' => 'Diubah',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $surat->refresh();

    expect($surat->level)->toBe('kelurahan')
        ->and($surat->rt_id)->toBe($rtLain->id);
});

test('pembatasan wilayah: RT hanya melihat dan mengelola wilayahnya sendiri', function () {
    $this->rtUser = User::factory()->create(['rt_id' => $this->rt->id, 'rw_id' => $this->rw->id]);
    $this->rtUser->assignRole('rt');

    $rtLain = Rt::factory()->create(['rw_id' => $this->rw->id, 'nomor' => '02']);
    $pendudukLain = Penduduk::factory()->create(['rt_id' => $rtLain->id]);

    $this->actingAs($this->rtUser);

    // Data RT lain tidak terlihat
    expect(Penduduk::query()->pluck('id')->all())
        ->toContain($this->penduduk->id)
        ->not->toContain($pendudukLain->id);

    // Mengaju surat untuk penduduk di luar wilayah ditolak
    Livewire::test(ListSurats::class)
        ->callAction('create', data: [
            'jenis_surat_id' => $this->jenisSurat->id,
            'pemohon_id' => $pendudukLain->id,
            'keperluan' => 'Di luar wilayah',
        ])
        ->assertHasFormErrors(['pemohon_id']);
});

test('RT tidak boleh menyetujui tahap RW danAdmin', function () {
    $this->rtUser = User::factory()->create(['rt_id' => $this->rt->id, 'rw_id' => $this->rw->id]);
    $this->rtUser->assignRole('rt');

    $surat = Surat::factory()->create([
        'jenis_surat_id' => $this->jenisSurat->id,
        'pemohon_id' => $this->penduduk->id,
        'rt_id' => $this->rt->id,
        'status' => 'menunggu_rw',
    ]);

    $this->actingAs($this->rtUser);

    expect(SuratsTable::bolehSetujui($surat))->toBeFalse();
});
