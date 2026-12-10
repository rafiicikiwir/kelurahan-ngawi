<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\KartuKeluarga;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KartuKeluargaPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KartuKeluarga');
    }

    public function view(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('View:KartuKeluarga');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KartuKeluarga');
    }

    public function update(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('Update:KartuKeluarga');
    }

    public function delete(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('Delete:KartuKeluarga');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KartuKeluarga');
    }

    public function restore(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('Restore:KartuKeluarga');
    }

    public function forceDelete(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('ForceDelete:KartuKeluarga');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KartuKeluarga');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KartuKeluarga');
    }

    public function replicate(AuthUser $authUser, KartuKeluarga $kartuKeluarga): bool
    {
        return $authUser->can('Replicate:KartuKeluarga');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KartuKeluarga');
    }
}
