<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Kematian;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KematianPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Kematian');
    }

    public function view(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('View:Kematian');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Kematian');
    }

    public function update(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('Update:Kematian');
    }

    public function delete(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('Delete:Kematian');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Kematian');
    }

    public function restore(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('Restore:Kematian');
    }

    public function forceDelete(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('ForceDelete:Kematian');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Kematian');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Kematian');
    }

    public function replicate(AuthUser $authUser, Kematian $kematian): bool
    {
        return $authUser->can('Replicate:Kematian');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Kematian');
    }
}
