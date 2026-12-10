<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'level', 'format_ttd', 'template', 'field_tambahan', 'is_active'])]
class JenisSurat extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'field_tambahan' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class);
    }
}
