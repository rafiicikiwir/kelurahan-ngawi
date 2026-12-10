<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use Database\Factories\TransaksiKeuanganFactory;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ScopedBy(WilayahScope::class)]
class TransaksiKeuangan extends Model
{
    /** @use HasFactory<TransaksiKeuanganFactory> */
    use HasFactory;

    protected $table = 'transaksi_keuangan';

    protected $fillable = [
        'kas_id',
        'tanggal',
        'jenis',
        'kategori_id',
        'nominal',
        'keterangan',
        'bukti_path',
        'status',
        'alasan_void',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function kas(): BelongsTo
    {
        return $this->belongsTo(Kas::class, 'kas_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKeuangan::class, 'kategori_id');
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
