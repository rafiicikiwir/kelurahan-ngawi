<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Rt;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class RtPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Rt');
    }

    public function view(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('View:Rt');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Rt');
    }

    public function update(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('Update:Rt');
    }

    public function delete(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('Delete:Rt');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Rt');
    }

    public function restore(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('Restore:Rt');
    }

    public function forceDelete(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('ForceDelete:Rt');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Rt');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Rt');
    }

    public function replicate(AuthUser $authUser, Rt $rt): bool
    {
        return $authUser->can('Replicate:Rt');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Rt');
    }
}
