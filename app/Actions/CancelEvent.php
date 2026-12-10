<?php

namespace App\Actions;

use App\Models\ActivityLog;
use App\Models\AnggotaKeluarga;
use App\Models\Kelahiran;
use App\Models\Kematian;
use App\Models\Mutasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CancelEvent
{
    public function execute(Model $event, string $alasan, ?User $user = null): Model
    {
        $user = $user ?? auth()->user();

        if (! $user instanceof User || ! $user->can('peristiwa.koreksi')) {
            throw ValidationException::withMessages(['user' => 'Hanya Admin yang dapat membatalkan atau mengoreksi peristiwa.']);
        }

        $alasan = trim($alasan);
        if ($alasan === '') {
            throw ValidationException::withMessages(['alasan' => 'Alasan pembatalan wajib diisi.']);
        }

        if ($event->dibatalkan_pada !== null) {
            throw ValidationException::withMessages(['event' => 'Peristiwa ini sudah dibatalkan sebelumnya.']);
        }

        $residentIds = match (true) {
            $event instanceof Kelahiran => [$event->penduduk_id],
            $event instanceof Kematian => [$event->penduduk_id],
            $event instanceof Mutasi => $event->penduduks()->pluck('penduduks.id')->all(),
            default => throw ValidationException::withMessages(['event' => 'Tipe peristiwa tidak didukung.']),
        };

        foreach ($residentIds as $residentId) {
            $hasNewerKelahiran = Kelahiran::query()
                ->where('penduduk_id', $residentId)
                ->whereKeyNot($event->id)
                ->whereNull('dibatalkan_pada')
                ->where('created_at', '>', $event->created_at)
                ->exists();

            $hasNewerKematian = Kematian::query()
                ->where('penduduk_id', $residentId)
                ->whereKeyNot($event->id)
                ->whereNull('dibatalkan_pada')
                ->where('created_at', '>', $event->created_at)
                ->exists();

            $hasNewerMutasi = Mutasi::query()
                ->whereKeyNot($event->id)
                ->whereHas('penduduks', fn ($q) => $q->where('penduduks.id', $residentId))
                ->whereNull('dibatalkan_pada')
                ->where('created_at', '>', $event->created_at)
                ->exists();

            if ($hasNewerKelahiran || $hasNewerKematian || $hasNewerMutasi) {
                throw ValidationException::withMessages(['event' => 'Terdapat peristiwa yang lebih baru pada penduduk yang bersangkutan.']);
            }
        }

        return DB::transaction(function () use ($event, $alasan, $user): Model {
            if ($event instanceof Kelahiran) {
                $bayi = $event->penduduk;
                if ($bayi) {
                    $bayi->update(['is_active' => false]);
                }

                AnggotaKeluarga::query()
                    ->where('kartu_keluarga_id', $event->kartu_keluarga_id)
                    ->where('penduduk_id', $event->penduduk_id)
                    ->delete();
            } elseif ($event instanceof Kematian) {
                $penduduk = $event->penduduk;
                if ($penduduk) {
                    $penduduk->update([
                        'is_active' => true,
                        'status_domisili' => 'tetap',
                    ]);
                }

                $event->kartuKeluarga?->aktifkanKembaliAnggota($event->penduduk_id, 'meninggal');

                $event->kartuKeluarga?->update(['is_active' => true]);
            } elseif ($event instanceof Mutasi) {
                if ($event->jenis === 'pindah_keluar') {
                    foreach ($event->penduduks as $penduduk) {
                        $penduduk->update([
                            'is_active' => true,
                            'status_domisili' => 'tetap',
                        ]);

                        $event->kartuKeluarga?->aktifkanKembaliAnggota($penduduk->id, 'pindah');
                    }

                    $event->kartuKeluarga?->update(['is_active' => true]);
                } else {
                    // pindah_datang
                    foreach ($event->penduduks as $penduduk) {
                        $penduduk->update([
                            'status_domisili' => 'sementara',
                            'tanggal_masuk' => null,
                        ]);
                    }
                }
            }

            $event->update([
                'dibatalkan_pada' => now(),
                'alasan_batal' => $alasan,
            ]);

            ActivityLog::query()->create([
                'log_name' => 'peristiwa',
                'description' => "Pembatalan peristiwa {$event->getTable()} #{$event->id}: {$alasan}",
                'subject_type' => $event->getMorphClass(),
                'subject_id' => $event->id,
                'causer_type' => $user->getMorphClass(),
                'causer_id' => $user->id,
                'properties' => ['alasan' => $alasan],
            ]);

            Log::info("Pembatalan peristiwa {$event->getTable()} #{$event->id} oleh User #{$user->id}: {$alasan}");

            return $event->refresh();
        });
    }
}
