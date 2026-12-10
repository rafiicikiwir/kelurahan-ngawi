<?php

namespace App\Models;

use Database\Factories\RtFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

#[Fillable(['rw_id', 'nomor'])]
class Rt extends Model
{
    /** @use HasFactory<RtFactory> */
    use HasFactory;

    /**
     * Nomor RT unik per RW (unique index rts_rw_id_nomor_unique).
     */
    protected static function booted(): void
    {
        static::saving(function (Rt $rt): void {
            $duplikat = Rt::query()
                ->where('rw_id', $rt->rw_id)
                ->where('nomor', $rt->nomor)
                ->whereKeyNot($rt->id)
                ->exists();

            if ($duplikat) {
                throw ValidationException::withMessages([
                    'nomor' => 'Nomor RT sudah dipakai pada RW ini.',
                ]);
            }
        });
    }

    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
