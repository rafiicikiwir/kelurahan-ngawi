<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Penduduk;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PendudukPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Penduduk');
    }

    public function view(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('View:Penduduk');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Penduduk');
    }

    public function update(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('Update:Penduduk');
    }

    public function delete(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('Delete:Penduduk');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Penduduk');
    }

    public function restore(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('Restore:Penduduk');
    }

    public function forceDelete(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('ForceDelete:Penduduk');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Penduduk');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Penduduk');
    }

    public function replicate(AuthUser $authUser, Penduduk $penduduk): bool
    {
        return $authUser->can('Replicate:Penduduk');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Penduduk');
    }
}
