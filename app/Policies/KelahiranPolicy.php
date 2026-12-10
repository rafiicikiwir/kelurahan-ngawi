<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Kelahiran;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KelahiranPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Kelahiran');
    }

    public function view(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('View:Kelahiran');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Kelahiran');
    }

    public function update(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('Update:Kelahiran');
    }

    public function delete(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('Delete:Kelahiran');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Kelahiran');
    }

    public function restore(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('Restore:Kelahiran');
    }

    public function forceDelete(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('ForceDelete:Kelahiran');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Kelahiran');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Kelahiran');
    }

    public function replicate(AuthUser $authUser, Kelahiran $kelahiran): bool
    {
        return $authUser->can('Replicate:Kelahiran');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Kelahiran');
    }
}
