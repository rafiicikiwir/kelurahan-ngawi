<?php

namespace App\Support;

use App\Models\Kas;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

/**
 * Batas wilayah untuk penulisan data oleh RT, RW, dan Kader.
 *
 * Pembacaan data sudah dibatasi oleh WilayahScope. Kelas ini menutup sisi
 * penulisan supaya pengguna tidak bisa membuat atau memindahkan data ke
 * wilayah orang lain.
 */
final class AksesWilayah
{
    /**
     * Apakah pengguna boleh mengakses RT tertentu.
     */
    public static function dapatAksesRt(User $user, int|string|null $rtId): bool
    {
        if (self::bebas($user)) {
            return true;
        }

        if ($user->rt_id !== null) {
            return (int) $rtId === $user->rt_id;
        }

        if ($user->rw_id !== null) {
            return Rt::query()->where('rw_id', $user->rw_id)->whereKey($rtId)->exists();
        }

        return false;
    }

    /**
     * Apakah pengguna boleh mengelola kas tertentu.
     */
    public static function dapatKelolaKas(User $user, Kas $kas): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            return true;
        }

        if ($user->hasRole('bendahara') && $kas->level === 'kelurahan') {
            return true;
        }

        if ($user->rt_id !== null) {
            return $kas->level === 'rt' && (int) $kas->rt_id === $user->rt_id;
        }

        if ($user->rw_id !== null) {
            return $kas->level === 'rw' && (int) $kas->rw_id === $user->rw_id;
        }

        return false;
    }

    /**
     * Daftar ID RT yang boleh diakses pengguna, null berarti seluruh wilayah.
     *
     * @return array<int, int>|null
     */
    public static function rtIdsCakupan(User $user): ?array
    {
        if (self::bebas($user)) {
            return null;
        }

        if ($user->rt_id !== null) {
            return [$user->rt_id];
        }

        if ($user->rw_id !== null) {
            return Rt::query()->where('rw_id', $user->rw_id)->orderBy('id')->pluck('id')->all();
        }

        return [];
    }

    /**
     * Pastikan rt_id berada di wilayah pengguna.
     */
    public static function pastikanRtId(int|string|null $rtId, string $field = 'rt_id'): void
    {
        $user = auth()->user();

        if (! $user instanceof User || self::bebas($user)) {
            return;
        }

        if (! self::dapatAksesRt($user, $rtId)) {
            $message = $user->rt_id === null && $user->rw_id === null
                ? 'Akun Anda belum memiliki wilayah.'
                : 'Data di luar wilayah Anda.';

            throw ValidationException::withMessages([$field => $message]);
        }
    }

    /**
     * Pastikan kas berada pada tingkat dan wilayah pengguna.
     */
    public static function pastikanKas(string $level, int|string|null $rtId, int|string|null $rwId): void
    {
        $user = auth()->user();

        if (! $user instanceof User || self::bebas($user)) {
            return;
        }

        if ($user->rt_id !== null) {
            if ($level !== 'rt' || (int) $rtId !== $user->rt_id) {
                throw ValidationException::withMessages(['level' => 'Kas RT hanya dapat dikelola pada wilayah RT Anda.']);
            }

            return;
        }

        if ($user->rw_id !== null) {
            if ($level !== 'rw' || (int) $rwId !== $user->rw_id) {
                throw ValidationException::withMessages(['level' => 'Kas RW hanya dapat dikelola pada wilayah RW Anda.']);
            }

            return;
        }

        throw ValidationException::withMessages(['level' => 'Akun Anda belum memiliki wilayah.']);
    }

    /**
     * Batasi daftar RT ke wilayah RW pengguna.
     */
    public static function batasiRt(Builder $query): Builder
    {
        $user = auth()->user();

        if ($user instanceof User && $user->hasRole('rw') && $user->rw_id !== null) {
            return $query->where('rw_id', $user->rw_id);
        }

        return $query;
    }

    /**
     * Role yang boleh mengelola seluruh wilayah kelurahan.
     */
    private static function bebas(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin', 'lurah']);
    }
}
