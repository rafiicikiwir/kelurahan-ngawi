<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use App\Support\AksesWilayah;
use Database\Factories\KartuKeluargaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['no_kk', 'status_kk', 'rt_id', 'alamat_tinggal', 'alamat_asal', 'is_active'])]
#[ScopedBy(WilayahScope::class)]
class KartuKeluarga extends Model
{
    /** @use HasFactory<KartuKeluargaFactory> */
    use HasFactory;

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Kartu keluarga hanya boleh dibuat atau diubah di wilayah pengguna.
     */
    protected static function booted(): void
    {
        static::saving(function (KartuKeluarga $kartuKeluarga): void {
            AksesWilayah::pastikanRtId($kartuKeluarga->rt_id);
        });
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function anggotaKeluargas(): HasMany
    {
        return $this->hasMany(AnggotaKeluarga::class);
    }

    public function anggotaAktif(): HasMany
    {
        return $this->anggotaKeluargas()->whereNotNull('aktif_penduduk_id');
    }

    /**
     * Aktifkan kembali satu keanggotaan-resident yang berstatus keluar.
     *
     * Hanya satu baris yang boleh diaktifkan untuk satu penduduk karena
     * kolom aktif_penduduk_id punya unique index.
     */
    public function aktifkanKembaliAnggota(int $pendudukId, ?string $alasanKeluar = null): void
    {
        // Sudah ada baris lain yang masih aktif untuk penduduk ini.
        if ($this->anggotaKeluargas()->where('aktif_penduduk_id', $pendudukId)->exists()) {
            return;
        }

        $anggota = $this->anggotaKeluargas()
            ->where('penduduk_id', $pendudukId)
            ->when($alasanKeluar !== null, fn ($query) => $query->where('alasan_keluar', $alasanKeluar))
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->first();

        if (! $anggota || $anggota->aktif_penduduk_id !== null) {
            return;
        }

        $anggota->update([
            'aktif_penduduk_id' => $pendudukId,
            'tanggal_keluar' => null,
            'alasan_keluar' => null,
        ]);
    }

    public function kelahirans(): HasMany
    {
        return $this->hasMany(Kelahiran::class);
    }

    public function kematians(): HasMany
    {
        return $this->hasMany(Kematian::class);
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(Mutasi::class);
    }
}
