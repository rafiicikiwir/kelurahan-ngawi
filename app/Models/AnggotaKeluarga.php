<?php

namespace App\Models;

use Database\Factories\AnggotaKeluargaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kartu_keluarga_id', 'penduduk_id', 'hubungan', 'tanggal_masuk', 'tanggal_keluar', 'alasan_keluar', 'aktif_penduduk_id'])]
class AnggotaKeluarga extends Model
{
    /** @use HasFactory<AnggotaKeluargaFactory> */
    use HasFactory;

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }
}
