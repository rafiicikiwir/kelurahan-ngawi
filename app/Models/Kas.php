<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use App\Support\AksesWilayah;
use Carbon\CarbonInterface;
use Database\Factories\KasFactory;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy(WilayahScope::class)]
class Kas extends Model
{
    /** @use HasFactory<KasFactory> */
    use HasFactory;

    protected $table = 'kas';

    protected $fillable = [
        'level',
        'rt_id',
        'rw_id',
        'nama',
        'saldo_awal',
    ];

    protected function casts(): array
    {
        return [
            'saldo_awal' => 'decimal:2',
        ];
    }

    /**
     * Jaga konsistensi wilayah kas sesuai tingkatnya:
     * kas kelurahan tidak punya RT/RW, kas RW tidak punya RT, kas RT mengikuti RW dari RT-nya.
     */
    protected static function booted(): void
    {
        static::saving(function (Kas $kas): void {
            if ($kas->level === 'kelurahan') {
                $kas->rt_id = null;
                $kas->rw_id = null;
            } elseif ($kas->level === 'rw') {
                $kas->rt_id = null;
            } elseif ($kas->level === 'rt' && $kas->rt_id) {
                $kas->rw_id = Rt::query()->find($kas->rt_id)?->rw_id;
            }

            AksesWilayah::pastikanKas($kas->level, $kas->rt_id, $kas->rw_id);
        });
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'kas_id');
    }

    public function periodes(): HasMany
    {
        return $this->hasMany(PeriodeKas::class, 'kas_id');
    }

    public function hitungSaldo(?CarbonInterface $sampaiTanggal = null): float
    {
        $query = $this->transaksis()->where('status', 'valid');

        if ($sampaiTanggal !== null) {
            $query->where('tanggal', '<=', $sampaiTanggal->toDateString());
        }

        $masuk = (float) (clone $query)->where('jenis', 'masuk')->sum('nominal');
        $keluar = (float) (clone $query)->where('jenis', 'keluar')->sum('nominal');

        return (float) ($this->saldo_awal + $masuk - $keluar);
    }

    public function isPeriodeDitutup(int $tahun, int $bulan): bool
    {
        return $this->periodes()
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNotNull('ditutup_pada')
            ->exists();
    }
}
