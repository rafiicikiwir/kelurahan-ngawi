<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\KelurahanProfil;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KelurahanProfilPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KelurahanProfil');
    }

    public function view(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('View:KelurahanProfil');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KelurahanProfil');
    }

    public function update(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('Update:KelurahanProfil');
    }

    public function delete(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('Delete:KelurahanProfil');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KelurahanProfil');
    }

    public function restore(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('Restore:KelurahanProfil');
    }

    public function forceDelete(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('ForceDelete:KelurahanProfil');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KelurahanProfil');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KelurahanProfil');
    }

    public function replicate(AuthUser $authUser, KelurahanProfil $kelurahanProfil): bool
    {
        return $authUser->can('Replicate:KelurahanProfil');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KelurahanProfil');
    }
}
