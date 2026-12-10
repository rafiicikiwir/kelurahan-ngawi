<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Kas;
use App\Support\AksesWilayah;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KasPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Kas');
    }

    public function view(AuthUser $authUser, Kas $kas): bool
    {
        return $authUser->can('View:Kas')
            && ($authUser->hasAnyRole(['super_admin', 'admin', 'lurah']) || AksesWilayah::dapatKelolaKas($authUser, $kas));
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Kas');
    }

    public function update(AuthUser $authUser, Kas $kas): bool
    {
        return $authUser->can('Update:Kas') && AksesWilayah::dapatKelolaKas($authUser, $kas);
    }

    public function delete(AuthUser $authUser, Kas $kas): bool
    {
        return false;
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return false;
    }

    public function closePeriod(AuthUser $authUser, Kas $kas): bool
    {
        return $authUser->can('kas.tutup_periode') && AksesWilayah::dapatKelolaKas($authUser, $kas);
    }

    public function reopenPeriod(AuthUser $authUser, Kas $kas): bool
    {
        return $authUser->can('kas.buka_kembali');
    }

    public function verifyPeriod(AuthUser $authUser, Kas $kas): bool
    {
        return $kas->level === 'kelurahan' && $authUser->can('kas.verifikasi_kelurahan');
    }
}
