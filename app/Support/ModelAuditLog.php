<?php

namespace App\Support;

use App\Models\ActivityLog;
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
use App\Observers\ModelAuditObserver;
use Illuminate\Database\Eloquent\Model;

/**
 * Daftar model inti yang auditnya dicatat otomatis (FND-05).
 */
class ModelAuditLog
{
    /**
     * @var array<int, class-string<Model>>
     */
    public const MODELS = [
        Penduduk::class,
        KartuKeluarga::class,
        AnggotaKeluarga::class,
        Kelahiran::class,
        Kematian::class,
        Mutasi::class,
        Surat::class,
        JenisSurat::class,
        Kas::class,
        KategoriKeuangan::class,
        TransaksiKeuangan::class,
        PeriodeKas::class,
        Rw::class,
        Rt::class,
        Agama::class,
        Pekerjaan::class,
        Pendidikan::class,
        KelurahanProfil::class,
        User::class,
    ];

    public static function register(): void
    {
        // ActivityLog sendiri tidak diaudit agar tidak terjadi rekursi tanpa henti.
        foreach (self::MODELS as $model) {
            if ($model === ActivityLog::class) {
                continue;
            }

            $model::observe(ModelAuditObserver::class);
        }
    }
}
