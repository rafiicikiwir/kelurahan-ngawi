<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['surat_id', 'tahap', 'user_id', 'keputusan', 'catatan', 'diputuskan_pada'])]
class SuratPersetujuan extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'diputuskan_pada' => 'datetime',
        ];
    }

    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
