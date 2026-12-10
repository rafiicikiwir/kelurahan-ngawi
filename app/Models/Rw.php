<?php

namespace App\Models;

use Database\Factories\RwFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nomor'])]
class Rw extends Model
{
    /** @use HasFactory<RwFactory> */
    use HasFactory;

    public function rts(): HasMany
    {
        return $this->hasMany(Rt::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
