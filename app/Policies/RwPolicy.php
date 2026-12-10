<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Rw;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class RwPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Rw');
    }

    public function view(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('View:Rw');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Rw');
    }

    public function update(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('Update:Rw');
    }

    public function delete(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('Delete:Rw');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Rw');
    }

    public function restore(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('Restore:Rw');
    }

    public function forceDelete(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('ForceDelete:Rw');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Rw');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Rw');
    }

    public function replicate(AuthUser $authUser, Rw $rw): bool
    {
        return $authUser->can('Replicate:Rw');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Rw');
    }
}
