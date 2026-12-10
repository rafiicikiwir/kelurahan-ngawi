<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Database\Factories\PeriodeKasFactory;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ScopedBy(WilayahScope::class)]
class PeriodeKas extends Model
{
    /** @use HasFactory<PeriodeKasFactory> */
    use HasFactory;

    protected $table = 'periode_kas';

    protected $fillable = [
        'kas_id',
        'tahun',
        'bulan',
        'ditutup_pada',
        'ditutup_oleh',
        'diverifikasi_pada',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'bulan' => 'integer',
            'ditutup_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function kas(): BelongsTo
    {
        return $this->belongsTo(Kas::class, 'kas_id');
    }

    public function ditutupOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditutup_oleh');
    }

    public function diverifikasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function isDitutup(): bool
    {
        return $this->ditutup_pada !== null;
    }

    public function isDiverifikasi(): bool
    {
        return $this->diverifikasi_pada !== null;
    }
}
