<?php

use App\Filament\Pages\LaporanKartuKeluarga;
use App\Filament\Pages\LaporanPenduduk;
use App\Models\JenisSurat;
use App\Models\Kas;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use App\Models\User;
use App\Services\StatistikService;
use App\Support\ShieldRegistrar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(RefreshDatabase::class);

beforeEach(function () {
    ShieldRegistrar::register();

    $this->rwA = Rw::factory()->create(['nomor' => '01']);
    $this->rtA = Rt::factory()->create(['rw_id' => $this->rwA->id, 'nomor' => '01']);
    $this->rtA2 = Rt::factory()->create(['rw_id' => $this->rwA->id, 'nomor' => '02']);
    $this->rwB = Rw::factory()->create(['nomor' => '02']);
    $this->rtB = Rt::factory()->create(['rw_id' => $this->rwB->id, 'nomor' => '01']);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
    $this->lurah = User::factory()->create();
    $this->lurah->assignRole('lurah');
    $this->rtUserA = User::factory()->create(['rw_id' => $this->rwA->id, 'rt_id' => $this->rtA->id]);
    $this->rtUserA->assignRole('rt');
    $this->rwUserA = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->rwUserA->assignRole('rw');
    $this->kader = User::factory()->create(['rw_id' => $this->rwA->id]);
    $this->kader->assignRole('kader');

    $this->kasRtA = Kas::factory()->rt($this->rtA)->create();
    $this->kasRtB = Kas::factory()->rt($this->rtB)->create();
    $this->kasRwA = Kas::factory()->rw($this->rwA)->create();

    $pendudukA = Penduduk::factory()->create(['rt_id' => $this->rtA->id]);
    $pendudukB = Penduduk::factory()->create(['rt_id' => $this->rtB->id]);
    $jenisSurat = JenisSurat::factory()->create(['level' => 'kelurahan']);

    $this->suratA = Surat::factory()->terbit()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $pendudukA->id,
        'dibuat_oleh' => $this->admin->id,
    ]);
    $this->suratB = Surat::factory()->terbit()->create([
        'jenis_surat_id' => $jenisSurat->id,
        'pemohon_id' => $pendudukB->id,
        'dibuat_oleh' => $this->admin->id,
    ]);
});

test('tamu diarahkan ke login pada seluruh route terproteksi', function () {
    $routes = [
        route('surat.pdf', $this->suratA),
        route('kas.laporan.cetak', $this->kasRtA),
        route('laporan.penduduk'),
        route('laporan.penduduk.excel'),
        route('laporan.kartu-keluarga'),
        route('laporan.kartu-keluarga.excel'),
    ];

    foreach ($routes as $url) {
        $this->get($url)->assertRedirect(route('filament.admin.auth.login'));
    }
});

test('akun yang dinonaktifkan ditolak pada panel laporan dan pdf', function () {
    $this->actingAs($this->rtUserA);
    $this->rtUserA->update(['is_active' => false]);

    $this->actingAs($this->rtUserA)->get('/admin')->assertForbidden();
    $this->actingAs($this->rtUserA)->get(route('laporan.penduduk'))->assertForbidden();
    $this->actingAs($this->rtUserA)->get(route('surat.pdf', $this->suratA))->assertForbidden();
});

test('cetak kas dibatasi oleh scope wilayah dan permission', function () {
    $this->actingAs($this->rtUserA)
        ->get(route('kas.laporan.cetak', $this->kasRtA))
        ->assertOk();

    $this->get(route('kas.laporan.cetak', $this->kasRtB))->assertNotFound();
    $this->get(route('kas.laporan.cetak', $this->kasRwA))->assertNotFound();

    $this->actingAs($this->kader)
        ->get(route('kas.laporan.cetak', $this->kasRwA))
        ->assertForbidden();
});

test('pdf surat dibatasi wilayah tetapi lurah dapat membaca semua', function () {
    $this->actingAs($this->rtUserA)
        ->get(route('surat.pdf', $this->suratA))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->get(route('surat.pdf', $this->suratB))->assertNotFound();

    $this->actingAs($this->lurah)
        ->get(route('surat.pdf', $this->suratB))
        ->assertOk();
});

test('laporan memakai permission halaman bukan kepemilikan role saja', function () {
    $this->actingAs($this->kader)->get(route('laporan.penduduk'))->assertOk();

    foreach ([$this->rtUserA, $this->rwUserA] as $user) {
        $this->actingAs($user);
        $this->get(route('laporan.penduduk'))->assertOk();
        $this->get(route('laporan.penduduk.excel'))->assertOk();
        $this->get(route('laporan.kartu-keluarga'))->assertOk();
        $this->get(route('laporan.kartu-keluarga.excel'))->assertOk();
    }

    $tanpaIzin = User::factory()->create();
    $this->actingAs($tanpaIzin)->get(route('laporan.penduduk'))->assertForbidden();
    $this->get(route('laporan.kartu-keluarga'))->assertForbidden();
});

test('filter wilayah di luar cakupan ditolak pada cetak dan ekspor', function () {
    $this->actingAs($this->rtUserA)
        ->get(route('laporan.penduduk', ['rt_id' => $this->rtB->id]))
        ->assertForbidden();

    $this->actingAs($this->rwUserA)
        ->get(route('laporan.penduduk.excel', ['rw_id' => $this->rwB->id]))
        ->assertForbidden();
});

test('filter wilayah sendiri menghasilkan angka yang benar', function () {
    Penduduk::factory()->count(2)->create(['rt_id' => $this->rtA->id]);
    Penduduk::factory()->count(5)->create(['rt_id' => $this->rtA2->id]);
    Penduduk::factory()->count(9)->create(['rt_id' => $this->rtB->id]);

    $response = $this->actingAs($this->rtUserA)
        ->get(route('laporan.penduduk', ['rt_id' => $this->rtA->id]));

    $response->assertOk();
    expect($response->viewData('total_aktif'))->toBe(3);

    $response = $this->actingAs($this->rwUserA)
        ->get(route('laporan.penduduk.excel', ['rw_id' => $this->rwA->id]));

    $response->assertOk();
    expect($response->streamedContent())->toContain('"Total Penduduk Aktif",8');
});

test('filter rw kosong tidak menghitung penduduk wilayah lain', function () {
    $rwKosong = Rw::factory()->create();

    $response = $this->actingAs($this->admin)
        ->get(route('laporan.penduduk', ['rw_id' => $rwKosong->id]));

    $response->assertOk();
    expect($response->viewData('total_aktif'))->toBe(0);
});

test('filter halaman laporan di luar cakupan ditolak', function (string $pageClass) {
    $this->actingAs($this->rwUserA);
    $page = new $pageClass;
    $page->rw_id = $this->rwB->id;

    expect(fn () => $page->getStatistik())->toThrow(HttpException::class);
})->with([LaporanPenduduk::class, LaporanKartuKeluarga::class]);

test('statistik per rt tidak membocorkan rw di luar cakupan', function () {
    Penduduk::factory()->create(['rt_id' => $this->rtB->id]);

    $this->actingAs($this->rwUserA);

    expect(app(StatistikService::class)->statistikPerRT($this->rwB->id))->toBe([])
        ->and(app(StatistikService::class)->statistikPerRT($this->rwA->id))->toHaveCount(2);
});

test('opsi wilayah laporan hanya memuat cakupan pengguna', function (string $pageClass) {
    $this->actingAs($this->rwUserA);
    $page = new $pageClass;

    expect(array_keys($page->getRwOptions()))->toBe([$this->rwA->id])
        ->and(array_keys($page->getRtOptions()))->toBe([$this->rtA->id, $this->rtA2->id]);
})->with([LaporanPenduduk::class, LaporanKartuKeluarga::class]);
