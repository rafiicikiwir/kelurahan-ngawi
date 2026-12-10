<?php

namespace App\Actions;

use App\Models\TransaksiKeuangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VoidTransaksi
{
    public function execute(TransaksiKeuangan $transaksi, User $user, string $alasanVoid): TransaksiKeuangan
    {
        $alasanVoid = trim($alasanVoid);
        if ($alasanVoid === '') {
            throw ValidationException::withMessages([
                'alasan_void' => 'Alasan void harus diisi.',
            ]);
        }

        if ($transaksi->status === 'void') {
            throw ValidationException::withMessages([
                'status' => 'Transaksi sudah berstatus void.',
            ]);
        }

        $kas = $transaksi->kas;
        $tanggal = Carbon::parse($transaksi->tanggal);
        if ($kas->isPeriodeDitutup($tanggal->year, $tanggal->month)) {
            throw ValidationException::withMessages([
                'alasan_void' => 'Transaksi tidak dapat dibatalkan karena periode sudah ditutup.',
            ]);
        }

        if (! $user->can('void', $transaksi)) {
            throw ValidationException::withMessages([
                'kas_id' => 'Pengguna tidak memiliki izin untuk membatalkan transaksi pada kas ini.',
            ]);
        }

        return DB::transaction(function () use ($transaksi, $alasanVoid): TransaksiKeuangan {
            $transaksi->update([
                'status' => 'void',
                'alasan_void' => $alasanVoid,
            ]);

            return $transaksi->refresh();
        });
    }
}
