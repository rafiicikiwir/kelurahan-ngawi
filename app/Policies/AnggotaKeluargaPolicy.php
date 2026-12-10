<?php

namespace App\Policies;

use App\Models\AnggotaKeluarga;
use App\Models\User;

class AnggotaKeluargaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:KartuKeluarga');
    }

    public function view(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return $user->can('View:KartuKeluarga');
    }

    public function create(User $user): bool
    {
        return $user->can('Create:KartuKeluarga');
    }

    public function update(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return $user->can('Update:KartuKeluarga');
    }

    public function delete(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return $user->can('Update:KartuKeluarga');
    }

    public function restore(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }

    public function forceDelete(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }
}
