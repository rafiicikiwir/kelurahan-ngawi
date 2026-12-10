<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TransaksiKeuangan;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TransaksiKeuanganPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TransaksiKeuangan');
    }

    public function view(AuthUser $authUser, TransaksiKeuangan $transaksi): bool
    {
        return $authUser->can('View:TransaksiKeuangan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TransaksiKeuangan');
    }

    public function update(AuthUser $authUser, TransaksiKeuangan $transaksi): bool
    {
        $tanggal = Carbon::parse($transaksi->tanggal);
        if ($transaksi->kas->isPeriodeDitutup($tanggal->year, $tanggal->month)) {
            return false;
        }

        if ($transaksi->status === 'void') {
            return false;
        }

        return $authUser->can('Update:TransaksiKeuangan');
    }

    public function delete(AuthUser $authUser, TransaksiKeuangan $transaksi): bool
    {
        return false;
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return false;
    }

    public function void(AuthUser $authUser, TransaksiKeuangan $transaksi): bool
    {
        if ($transaksi->status === 'void') {
            return false;
        }

        $tanggal = Carbon::parse($transaksi->tanggal);
        if ($transaksi->kas->isPeriodeDitutup($tanggal->year, $tanggal->month)) {
            return false;
        }

        return $authUser->can('Update:TransaksiKeuangan')
            && AksesWilayah::dapatKelolaKas($authUser, $transaksi->kas);
    }
}
