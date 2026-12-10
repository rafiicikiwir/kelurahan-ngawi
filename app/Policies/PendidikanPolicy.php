<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pendidikan;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PendidikanPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Pendidikan');
    }

    public function view(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('View:Pendidikan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Pendidikan');
    }

    public function update(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('Update:Pendidikan');
    }

    public function delete(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('Delete:Pendidikan');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Pendidikan');
    }

    public function restore(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('Restore:Pendidikan');
    }

    public function forceDelete(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('ForceDelete:Pendidikan');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Pendidikan');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Pendidikan');
    }

    public function replicate(AuthUser $authUser, Pendidikan $pendidikan): bool
    {
        return $authUser->can('Replicate:Pendidikan');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Pendidikan');
    }
}
