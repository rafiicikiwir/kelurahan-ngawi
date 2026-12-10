<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Database\Factories\MutasiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jenis', 'kartu_keluarga_id', 'tanggal_mutasi', 'alamat_lama', 'alamat_baru', 'alasan', 'nomor_surat_pindah', 'dicatat_oleh', 'dibatalkan_pada', 'alasan_batal'])]
#[ScopedBy(WilayahScope::class)]
class Mutasi extends Model
{
    /** @use HasFactory<MutasiFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mutasi' => 'date',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function penduduks(): BelongsToMany
    {
        return $this->belongsToMany(Penduduk::class, 'mutasi_penduduks', 'mutasi_id', 'penduduk_id')->withTimestamps();
    }

    public function mutasiPenduduks(): HasMany
    {
        return $this->hasMany(MutasiPenduduk::class);
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
