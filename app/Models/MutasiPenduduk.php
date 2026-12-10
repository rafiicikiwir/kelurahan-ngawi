<?php

namespace App\Models;

use Database\Factories\MutasiPendudukFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mutasi_id', 'penduduk_id'])]
class MutasiPenduduk extends Model
{
    /** @use HasFactory<MutasiPendudukFactory> */
    use HasFactory;

    public function mutasi(): BelongsTo
    {
        return $this->belongsTo(Mutasi::class);
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class);
    }
}
