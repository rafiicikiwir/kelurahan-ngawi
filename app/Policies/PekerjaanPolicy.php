<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pekerjaan;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PekerjaanPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Pekerjaan');
    }

    public function view(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('View:Pekerjaan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Pekerjaan');
    }

    public function update(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('Update:Pekerjaan');
    }

    public function delete(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('Delete:Pekerjaan');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Pekerjaan');
    }

    public function restore(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('Restore:Pekerjaan');
    }

    public function forceDelete(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('ForceDelete:Pekerjaan');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Pekerjaan');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Pekerjaan');
    }

    public function replicate(AuthUser $authUser, Pekerjaan $pekerjaan): bool
    {
        return $authUser->can('Replicate:Pekerjaan');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Pekerjaan');
    }
}
