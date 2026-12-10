<?php

namespace App\Actions;

use App\Models\Kas;
use App\Models\KategoriKeuangan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Support\AksesWilayah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordTransaksi
{
    /**
     * @param  array{tanggal: string, jenis: string, kategori_id: int, nominal: float|int|string, keterangan: string, bukti_path?: ?string}  $data
     */
    public function execute(Kas $kas, User $user, array $data): TransaksiKeuangan
    {
        $nominal = (float) $data['nominal'];
        if ($nominal <= 0) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal transaksi harus lebih dari 0.',
            ]);
        }

        $kategori = KategoriKeuangan::query()->find($data['kategori_id']);
        if (! $kategori || $kategori->jenis !== $data['jenis']) {
            throw ValidationException::withMessages([
                'kategori_id' => 'Kategori keuangan tidak sesuai dengan jenis transaksi.',
            ]);
        }

        $tanggal = Carbon::parse($data['tanggal']);
        if ($kas->isPeriodeDitutup($tanggal->year, $tanggal->month)) {
            throw ValidationException::withMessages([
                'tanggal' => 'Periode kas untuk bulan transaksi ini sudah ditutup.',
            ]);
        }

        if (! $user->can('Create:TransaksiKeuangan') || ! AksesWilayah::dapatKelolaKas($user, $kas)) {
            throw ValidationException::withMessages([
                'kas_id' => 'Pengguna tidak berwenang mencatat transaksi pada kas ini.',
            ]);
        }

        return DB::transaction(function () use ($kas, $user, $data, $nominal): TransaksiKeuangan {
            return TransaksiKeuangan::query()->create([
                'kas_id' => $kas->id,
                'tanggal' => $data['tanggal'],
                'jenis' => $data['jenis'],
                'kategori_id' => $data['kategori_id'],
                'nominal' => $nominal,
                'keterangan' => $data['keterangan'],
                'bukti_path' => $data['bukti_path'] ?? null,
                'status' => 'valid',
                'dibuat_oleh' => $user->id,
            ]);
        });
    }
}
