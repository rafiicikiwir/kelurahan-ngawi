<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Database\Factories\KelahiranFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kartu_keluarga_id', 'penduduk_id', 'ayah_id', 'ibu_id', 'anak_ke', 'nomor_akta', 'dicatat_oleh', 'dibatalkan_pada', 'alasan_batal'])]
#[ScopedBy(WilayahScope::class)]
class Kelahiran extends Model
{
    /** @use HasFactory<KelahiranFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function ayah(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'ayah_id');
    }

    public function ibu(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'ibu_id');
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
