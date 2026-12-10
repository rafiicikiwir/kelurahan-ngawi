<?php

namespace App\Models\Scopes;

use App\Models\Kas;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\PeriodeKas;
use App\Models\Surat;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class WilayahScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        if (! $user instanceof User || $user->hasAnyRole(['super_admin', 'admin', 'lurah'])) {
            return;
        }

        if ($user->hasRole('rt') && $user->rt_id === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        if ($user->hasRole('rw') && $user->rw_id === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        // Role lain (mis. kader) tanpa wilayah tidak boleh melihat data.
        if (! $user->hasAnyRole(['rt', 'rw']) && $user->rt_id === null && $user->rw_id === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        if ($model instanceof Kelahiran || $model instanceof Kematian || $model instanceof Mutasi) {
            if ($user->rt_id !== null) {
                $builder->whereHas('kartuKeluarga', fn (Builder $query): Builder => $query->where('rt_id', $user->rt_id));

                return;
            }

            if ($user->rw_id !== null) {
                $builder->whereHas('kartuKeluarga.rt', fn (Builder $query): Builder => $query->where('rw_id', $user->rw_id));

                return;
            }
        }

        if ($model instanceof Kas) {
            if ($user->hasRole('bendahara')) {
                $builder->where(function (Builder $query) use ($user): void {
                    $query->where('level', 'kelurahan');

                    if ($user->rt_id !== null) {
                        $query->orWhere(fn (Builder $kasQuery): Builder => $kasQuery
                            ->where('level', 'rt')
                            ->where('rt_id', $user->rt_id));
                    } elseif ($user->rw_id !== null) {
                        $query->orWhere(fn (Builder $kasQuery): Builder => $kasQuery
                            ->where('level', 'rw')
                            ->where('rw_id', $user->rw_id));
                    }
                });

                return;
            }

            if ($user->rt_id !== null) {
                $builder->where('level', 'rt')->where('rt_id', $user->rt_id);

                return;
            }

            if ($user->rw_id !== null) {
                $builder->where('level', 'rw')->where('rw_id', $user->rw_id);

                return;
            }
        }

        if ($model instanceof TransaksiKeuangan || $model instanceof PeriodeKas) {
            if ($user->rt_id !== null) {
                $builder->whereHas('kas', fn (Builder $query): Builder => $query->where('level', 'rt')->where('rt_id', $user->rt_id));

                return;
            }

            if ($user->rw_id !== null) {
                $builder->whereHas('kas', fn (Builder $query): Builder => $query->where('level', 'rw')->where('rw_id', $user->rw_id));

                return;
            }
        }

        if ($model instanceof Surat) {
            if ($user->rt_id !== null) {
                $builder->where('rt_id', $user->rt_id);

                return;
            }

            if ($user->rw_id !== null) {
                $builder->whereHas('rt', fn (Builder $query): Builder => $query->where('rw_id', $user->rw_id));

                return;
            }
        }

        if ($user->rt_id !== null) {
            $builder->where($model->qualifyColumn('rt_id'), $user->rt_id);

            return;
        }

        if ($user->rw_id !== null) {
            $builder->whereHas('rt', fn (Builder $query): Builder => $query->where('rw_id', $user->rw_id));
        }
    }
}
