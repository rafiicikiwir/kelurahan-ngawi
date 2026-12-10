<?php

namespace App\Models;

use Database\Factories\KategoriKeuanganFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKeuangan extends Model
{
    /** @use HasFactory<KategoriKeuanganFactory> */
    use HasFactory;

    protected $table = 'kategori_keuangan';

    protected $fillable = [
        'jenis',
        'nama',
    ];

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'kategori_id');
    }
}
