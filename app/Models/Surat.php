<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jenis_surat_id', 'level', 'pemohon_id', 'rt_id', 'keperluan', 'data_tambahan', 'status', 'nomor_surat', 'tanggal_terbit', 'verifikasi_token', 'dibuat_oleh', 'alasan_tolak'])]
#[ScopedBy(WilayahScope::class)]
class Surat extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'data_tambahan' => 'array',
            'tanggal_terbit' => 'date',
        ];
    }

    /**
     * Level dan RT selalu mengikuti jenis surat dan pemohon yang dipilih,
     * supaya rantai persetujuan tidak memakai data lama.
     */
    protected static function booted(): void
    {
        static::saving(function (Surat $surat): void {
            if ($surat->isDirty('jenis_surat_id')) {
                $surat->level = JenisSurat::query()->find($surat->jenis_surat_id)?->level ?? $surat->level;
            }

            if ($surat->isDirty('pemohon_id')) {
                $surat->rt_id = Penduduk::query()->find($surat->pemohon_id)?->rt_id ?? $surat->rt_id;
            }
        });
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'pemohon_id');
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function persetujuans(): HasMany
    {
        return $this->hasMany(SuratPersetujuan::class);
    }
}
