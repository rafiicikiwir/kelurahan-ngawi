<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\KategoriKeuangan;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KategoriKeuanganPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KategoriKeuangan');
    }

    public function view(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('View:KategoriKeuangan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KategoriKeuangan');
    }

    public function update(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('Update:KategoriKeuangan');
    }

    public function delete(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('Delete:KategoriKeuangan');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KategoriKeuangan');
    }

    public function restore(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('Restore:KategoriKeuangan');
    }

    public function forceDelete(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('ForceDelete:KategoriKeuangan');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KategoriKeuangan');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KategoriKeuangan');
    }

    public function replicate(AuthUser $authUser, KategoriKeuangan $kategoriKeuangan): bool
    {
        return $authUser->can('Replicate:KategoriKeuangan');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KategoriKeuangan');
    }
}
