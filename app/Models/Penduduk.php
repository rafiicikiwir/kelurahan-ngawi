<?php

namespace App\Models;

use App\Models\Scopes\WilayahScope;
use App\Support\AksesWilayah;
use Database\Factories\PendudukFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;

#[Fillable(['nik', 'nik_status', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama_id', 'status_perkawinan', 'pendidikan_id', 'pekerjaan_id', 'golongan_darah', 'no_hp', 'email', 'rt_id', 'alamat', 'status_domisili', 'tanggal_masuk', 'is_active'])]
#[ScopedBy(WilayahScope::class)]
class Penduduk extends Model
{
    /** @use HasFactory<PendudukFactory> */
    use HasFactory;

    protected $casts = [
        'is_active' => 'boolean',
        'tanggal_lahir' => 'date',
    ];

    protected $appends = ['umur'];

    /**
     * Penduduk hanya boleh dibuat atau diubah di wilayah pengguna.
     */
    protected static function booted(): void
    {
        static::saving(function (Penduduk $penduduk): void {
            AksesWilayah::pastikanRtId($penduduk->rt_id);
        });

        static::deleting(function (Penduduk $penduduk): void {
            if ($penduduk->anggotaAktif()->exists()) {
                throw ValidationException::withMessages([
                    'penduduk' => 'Penduduk masih terdaftar aktif di Kartu Keluarga. Keluarkan dari KK terlebih dahulu.',
                ]);
            }

            if ($penduduk->surats()->withoutGlobalScopes()->exists()) {
                throw ValidationException::withMessages([
                    'penduduk' => 'Penduduk memiliki riwayat permohonan surat sehingga tidak dapat dihapus.',
                ]);
            }

            $penduduk->anggotaKeluargas()->whereNull('aktif_penduduk_id')->delete();
        });
    }

    public function getUmurAttribute(): ?int
    {
        return $this->tanggal_lahir?->age;
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class);
    }

    public function pendidikan(): BelongsTo
    {
        return $this->belongsTo(Pendidikan::class);
    }

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function anggotaKeluargas(): HasMany
    {
        return $this->hasMany(AnggotaKeluarga::class);
    }

    public function anggotaAktif(): HasOne
    {
        return $this->hasOne(AnggotaKeluarga::class, 'aktif_penduduk_id');
    }

    public function kelahiran(): HasOne
    {
        return $this->hasOne(Kelahiran::class);
    }

    public function kematian(): HasOne
    {
        return $this->hasOne(Kematian::class);
    }

    public function mutasis(): BelongsToMany
    {
        return $this->belongsToMany(Mutasi::class, 'mutasi_penduduks', 'penduduk_id', 'mutasi_id')->withTimestamps();
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'pemohon_id');
    }

    /**
     * Samarkan NIK untuk tampilan daftar: tampilkan 4 digit pertama dan 4 digit terakhir.
     */
    public static function maskNik(?string $nik): ?string
    {
        if ($nik === null || strlen($nik) < 8) {
            return $nik;
        }

        return substr($nik, 0, 4).'********'.substr($nik, -4);
    }
}
