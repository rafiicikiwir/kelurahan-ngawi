<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Database\Factories\KematianFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['penduduk_id', 'kartu_keluarga_id', 'tanggal_meninggal', 'tempat_meninggal', 'penyebab', 'nomor_akta', 'keterangan', 'dicatat_oleh', 'dibatalkan_pada', 'alasan_batal'])]
#[ScopedBy(WilayahScope::class)]
class Kematian extends Model
{
    /** @use HasFactory<KematianFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_meninggal' => 'date',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
