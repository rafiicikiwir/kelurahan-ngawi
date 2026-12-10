<?php

use App\Actions\AssignHeadOfFamily;
use App\Actions\CancelEvent;
use App\Actions\RecordBirth;
use App\Actions\RecordDeath;
use App\Actions\RecordMutation;
use App\Actions\UpdateBirthNik;
use App\Models\Agama;
use App\Models\AnggotaKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\seed;

uses(RefreshDatabase::class);

function setupKk(int $anggotaCount = 4): array
{
    seed();

    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $agama = Agama::factory()->create();

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    actingAs($admin);

    $kk = KartuKeluarga::factory()->create([
        'rt_id' => $rt->id,
        'status_kk' => 'kelurahan',
        'is_active' => true,
    ]);

    $kepala = Penduduk::factory()->create([
        'rt_id' => $rt->id,
        'tanggal_lahir' => '1980-01-01',
        'agama_id' => $agama->id,
        'is_active' => true,
    ]);

    AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $kk->id,
        'penduduk_id' => $kepala->id,
        'hubungan' => 'kepala keluarga',
        'aktif_penduduk_id' => $kepala->id,
    ]);

    $anggota = collect($anggotaCount > 1 ? range(1, $anggotaCount - 1) : [])->map(function () use ($kk, $rt, $agama) {
        $penduduk = Penduduk::factory()->create([
            'rt_id' => $rt->id,
            'tanggal_lahir' => '2000-01-01',
            'agama_id' => $agama->id,
            'is_active' => true,
        ]);

        AnggotaKeluarga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'penduduk_id' => $penduduk->id,
            'hubungan' => 'anak',
            'aktif_penduduk_id' => $penduduk->id,
        ]);

        return $penduduk;
    });

    return [
        'rw' => $rw,
        'rt' => $rt,
        'agama' => $agama,
        'admin' => $admin,
        'kk' => $kk,
        'kepala' => $kepala,
        'anggota' => $anggota,
    ];
}

test('KLH: kelahiran membuat bayi sebagai penduduk dan anggota KK', function () {
    $s = setupKk(2);
    $ayah = $s['anggota'][0];
    $ibu = $s['anggota'][0];

    $kelahiran = app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'ayah_id' => $ayah->id,
        'ibu_id' => $ibu->id,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect($kelahiran)->toBeInstanceOf(Kelahiran::class)
        ->and($kelahiran->penduduk->nama)->toBe('Thomas')
        ->and($kelahiran->penduduk->nik_status)->toBe('belum_terbit')
        ->and($kelahiran->penduduk->nik)->toBeNull()
        ->and($kelahiran->penduduk->is_active)->toBeTrue()
        ->and($kelahiran->penduduk->status_domisili)->toBe('tetap')
        ->and($kelahiran->penduduk->rt_id)->toBe($s['kk']->rt_id)
        ->and($kelahiran->penduduk->tanggal_masuk)->toBe('2026-09-01');

    $anggota = AnggotaKeluarga::query()
        ->where('penduduk_id', $kelahiran->penduduk_id)
        ->where('hubungan', 'anak')
        ->first();

    expect($anggota)->not->toBeNull()
        ->and($anggota->kartu_keluarga_id)->toBe($s['kk']->id);
});

test('KLH: NIK 16 digit dapat diisi setelah kelahiran', function () {
    $s = setupKk(2);
    $kelahiran = app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    $penduduk = app(UpdateBirthNik::class)->execute($kelahiran->penduduk, '1234567890123456');

    expect($penduduk->nik)->toBe('1234567890123456')
        ->and($penduduk->nik_status)->toBe('terbit');
});

test('KLH: tanggal lahir di masa depan ditolak', function () {
    $s = setupKk(2);

    expect(fn () => app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => now()->addDay()->toDateString(),
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('KLH: NIK bukan 16 digit ditolak', function () {
    $s = setupKk(2);

    expect(fn () => app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'nik' => '12345',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('KLH: NIK ganda ditolak', function () {
    $s = setupKk(2);
    Penduduk::factory()->create(['nik' => '1234567890123456', 'rt_id' => $s['rt']->id]);

    expect(fn () => app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'nik' => '1234567890123456',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('KLH: KK tidak aktif ditolak', function () {
    $s = setupKk(2);
    $s['kk']->update(['is_active' => false]);

    expect(fn () => app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('KMT: kematian menonaktifkan penduduk dan menutup keanggotaan KK', function () {
    $s = setupKk(2);
    $target = $s['anggota'][0];

    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $target->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    $target->refresh();
    expect($kematian)->toBeInstanceOf(Kematian::class)
        ->and($target->is_active)->toBeFalse()
        ->and($target->status_domisili)->toBe('meninggal')
        ->and(AnggotaKeluarga::query()->where('penduduk_id', $target->id)->whereNull('aktif_penduduk_id')->exists())->toBeTrue();
});

test('KMT: kematian kepala keluarga dengan sisa anggota wajib pilih kepala baru', function () {
    $s = setupKk(3);
    $kepala = $s['kepala'];

    expect(fn () => app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $kepala->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);

    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $kepala->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'kepala_baru_id' => $s['anggota'][0]->id,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect($kematian)->toBeInstanceOf(Kematian::class)
        ->and(AnggotaKeluarga::query()->where('kartu_keluarga_id', $s['kk']->id)->where('hubungan', 'kepala keluarga')->where('penduduk_id', $s['anggota'][0]->id)->exists())->toBeTrue();
});

test('KMT: kematian satu-satunya anggota menonaktifkan KK', function () {
    $s = setupKk(1);

    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $s['kepala']->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect($s['kk']->refresh()->is_active)->toBeFalse();
});

test('KMT: tanggal meninggal di masa depan ditolak', function () {
    $s = setupKk(2);

    expect(fn () => app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $s['anggota'][0]->id,
        'tanggal_meninggal' => now()->addDay()->toDateString(),
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('KMT: satu penduduk hanya satu catatan kematian aktif', function () {
    $s = setupKk(2);
    $target = $s['anggota'][0];

    app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $target->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect(fn () => app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $target->id,
        'tanggal_meninggal' => '2026-10-01',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('MUT: pindah keluar dua anggota sekaligus menonaktifkan keduanya', function () {
    $s = setupKk(4);
    $a = $s['anggota'][0];
    $b = $s['anggota'][1];

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_ids' => [$a->id, $b->id],
        'tanggal_mutasi' => '2026-09-20',
        'alamat_baru' => 'Pedalarang',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect($mutasi)->toBeInstanceOf(Mutasi::class)
        ->and($a->refresh()->is_active)->toBeFalse()
        ->and($b->refresh()->is_active)->toBeFalse()
        ->and($a->status_domisili)->toBe('pindah')
        ->and($s['kk']->refresh()->anggotaAktif()->count())->toBe(2);
});

test('MUT: pindah datang mengisi tanggal masuk dan mengaktifkan KK', function () {
    seed();

    $rw = Rw::factory()->create();
    $rt = Rt::factory()->create(['rw_id' => $rw->id]);
    $agama = Agama::factory()->create();

    $kkLuar = KartuKeluarga::factory()->create([
        'rt_id' => $rt->id,
        'status_kk' => 'luar kelurahan',
        'alamat_asal' => 'Luar Negeri',
        'is_active' => false,
    ]);

    $penduduk = Penduduk::factory()->create([
        'rt_id' => $rt->id,
        'status_domisili' => 'sementara',
        'tanggal_masuk' => null,
        'is_active' => false,
        'agama_id' => $agama->id,
    ]);

    AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $kkLuar->id,
        'penduduk_id' => $penduduk->id,
        'hubungan' => 'kepala keluarga',
        'aktif_penduduk_id' => null,
    ]);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    actingAs($admin);

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_datang',
        'kartu_keluarga_id' => $kkLuar->id,
        'penduduk_ids' => [$penduduk->id],
        'tanggal_mutasi' => '2026-09-20',
        'dicatat_oleh' => $admin->id,
    ]);

    expect($mutasi)->toBeInstanceOf(Mutasi::class)
        ->and($penduduk->refresh()->tanggal_masuk)->toBe('2026-09-20')
        ->and($penduduk->status_domisili)->toBe('tetap')
        ->and($kkLuar->refresh()->is_active)->toBeTrue();
});

test('MUT: pindah keluar kepala keluarga wajib pilih kepala baru', function () {
    $s = setupKk(3);

    expect(fn () => app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_ids' => [$s['kepala']->id],
        'tanggal_mutasi' => '2026-09-20',
        'alamat_baru' => 'Pedalarang',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);

    $mutasi = app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_ids' => [$s['kepala']->id],
        'tanggal_mutasi' => '2026-09-20',
        'alamat_baru' => 'Pedalarang',
        'kepala_baru_id' => $s['anggota'][0]->id,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect($mutasi)->toBeInstanceOf(Mutasi::class);
});

test('MUT: tanggal mutasi di masa depan ditolak', function () {
    $s = setupKk(2);

    expect(fn () => app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_ids' => [$s['anggota'][0]->id],
        'tanggal_mutasi' => now()->addDay()->toDateString(),
        'alamat_baru' => 'Pedalarang',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('MUT: pindah keluar tanpa alamat baru ditolak', function () {
    $s = setupKk(2);

    expect(fn () => app(RecordMutation::class)->execute([
        'jenis' => 'pindah_keluar',
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_ids' => [$s['anggota'][0]->id],
        'tanggal_mutasi' => '2026-09-20',
        'alamat_baru' => '',
        'dicatat_oleh' => $s['admin']->id,
    ]))->toThrow(ValidationException::class);
});

test('CancelEvent: pembatalan kelahiran membalik efek dan tercatat di audit', function () {
    $s = setupKk(2);
    $kelahiran = app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Thomas',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    $bayiId = $kelahiran->penduduk_id;
    actingAs($s['admin']);

    app(CancelEvent::class)->execute($kelahiran, 'Salah input tanggal');

    $kelahiran->refresh();
    expect($kelahiran->dibatalkan_pada)->not->toBeNull()
        ->and(Penduduk::find($bayiId)->is_active)->toBeFalse()
        ->and(AnggotaKeluarga::query()->where('penduduk_id', $bayiId)->exists())->toBeFalse()
        ->and(DB::table('activity_log')->where('subject_type', Kelahiran::class)->count())->toBeGreaterThan(0);
});

test('CancelEvent: pembatalan kematian memulihkan penduduk dan KK', function () {
    $s = setupKk(2);
    $target = $s['anggota'][0];
    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $target->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    actingAs($s['admin']);
    app(CancelEvent::class)->execute($kematian, 'Salah catat');

    $target->refresh();
    expect($target->is_active)->toBeTrue()
        ->and($target->status_domisili)->toBe('tetap')
        ->and(AnggotaKeluarga::query()->where('penduduk_id', $target->id)->whereNotNull('aktif_penduduk_id')->exists())->toBeTrue();
});

test('CancelEvent: pembatalan oleh non-Admin ditolak', function () {
    $s = setupKk(2);
    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $s['anggota'][0]->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    $nonAdmin = User::factory()->create();
    $nonAdmin->assignRole('rt');

    expect(fn () => app(CancelEvent::class)->execute($kematian, 'alasan', $nonAdmin))
        ->toThrow(ValidationException::class);
});

test('CancelEvent: alasan kosong ditolak', function () {
    $s = setupKk(2);
    $kematian = app(RecordDeath::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'penduduk_id' => $s['anggota'][0]->id,
        'tanggal_meninggal' => '2026-09-15',
        'tempat_meninggal' => 'Ngawi',
        'penyebab' => 'Sakit',
        'dicatat_oleh' => $s['admin']->id,
    ]);

    expect(fn () => app(CancelEvent::class)->execute($kematian, '', $s['admin']))
        ->toThrow(ValidationException::class);
});

test('AssignHeadOfFamily: mengganti kepala keluarga', function () {
    $s = setupKk(3);

    app(AssignHeadOfFamily::class)->execute($s['kk'], $s['anggota'][0]);

    expect(AnggotaKeluarga::query()->where('kartu_keluarga_id', $s['kk']->id)->where('penduduk_id', $s['anggota'][0]->id)->where('hubungan', 'kepala keluarga')->exists())->toBeTrue()
        ->and(AnggotaKeluarga::query()->where('kartu_keluarga_id', $s['kk']->id)->where('penduduk_id', $s['kepala']->id)->where('hubungan', 'kepala keluarga')->exists())->toBeFalse();
});

test('AssignHeadOfFamily: penduduk bukan anggota aktif ditolak', function () {
    $s = setupKk(3);
    $asing = Penduduk::factory()->create(['rt_id' => $s['rt']->id]);

    expect(fn () => app(AssignHeadOfFamily::class)->execute($s['kk'], $asing))
        ->toThrow(ValidationException::class);
});

test('WilayahScope: user RT tidak melihat kelahiran RT lain', function () {
    $s = setupKk(2);
    $rtLain = Rt::factory()->create(['rw_id' => $s['rw']->id, 'nomor' => '99']);
    $kkLain = KartuKeluarga::factory()->create(['rt_id' => $rtLain->id, 'is_active' => true]);
    $pendudukLain = Penduduk::factory()->create(['rt_id' => $rtLain->id, 'tanggal_lahir' => '2000-01-01']);
    AnggotaKeluarga::factory()->create([
        'kartu_keluarga_id' => $kkLain->id,
        'penduduk_id' => $pendudukLain->id,
        'hubungan' => 'kepala keluarga',
        'aktif_penduduk_id' => $pendudukLain->id,
    ]);

    app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $s['kk']->id,
        'nama' => 'Bayi A',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    app(RecordBirth::class)->execute([
        'kartu_keluarga_id' => $kkLain->id,
        'nama' => 'Bayi B',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Ngawi',
        'tanggal_lahir' => '2026-09-01',
        'anak_ke' => 1,
        'dicatat_oleh' => $s['admin']->id,
    ]);

    $userRt = User::factory()->create(['rt_id' => $s['rt']->id]);
    $userRt->assignRole('rt');
    actingAs($userRt);

    expect(Kelahiran::query()->with('penduduk')->get()->pluck('penduduk.nama')->all())->toBe(['Bayi A']);
});
