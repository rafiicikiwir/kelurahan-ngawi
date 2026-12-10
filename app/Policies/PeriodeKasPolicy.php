<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PeriodeKas;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PeriodeKasPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PeriodeKas');
    }

    public function view(AuthUser $authUser, PeriodeKas $periodeKas): bool
    {
        return $authUser->can('View:PeriodeKas');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PeriodeKas');
    }

    public function update(AuthUser $authUser, PeriodeKas $periodeKas): bool
    {
        return $authUser->can('Update:PeriodeKas');
    }

    public function delete(AuthUser $authUser, PeriodeKas $periodeKas): bool
    {
        return false;
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return false;
    }
}
