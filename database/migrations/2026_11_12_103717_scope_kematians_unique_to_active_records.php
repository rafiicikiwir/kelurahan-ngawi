<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Batasan lama (unique pada penduduk_id) melarang pencatatan ulang wafat
        // setelah catatan sebelumnya dibatalkan. Batasan baru hanya berlaku pada
        // catatan yang masih aktif, sehingga satu penduduk maksimal punya satu
        // catatan kematian aktif. Catatan yang dibatalkan bernilai NULL sehingga
        // tidak ikut terikat unique index (NULL dianggap berbeda oleh MySQL/SQLite).
        Schema::table('kematians', function (Blueprint $table): void {
            $table->unsignedTinyInteger('aktif')
                ->nullable()
                ->storedAs('CASE WHEN dibatalkan_pada IS NULL THEN 1 ELSE NULL END');
        });

        Schema::table('kematians', function (Blueprint $table): void {
            $table->unique(['penduduk_id', 'aktif'], 'kematians_penduduk_aktif_unique');
        });

        // Dit terpisah: MySQL menolak drop index unique yang masih dipakai foreign key.
        Schema::table('kematians', function (Blueprint $table): void {
            $table->dropUnique('kematians_penduduk_id_unique');
        });
    }

    public function down(): void
    {
        // Catatan yang dibatalkan lalu digantikan catatan baru tidak bisa kembali
        // ke batasan lama, jadi catatan void tersebut dibuang saat rollback.
        $pendudukIds = DB::table('kematians')->whereNull('dibatalkan_pada')->pluck('penduduk_id');

        if ($pendudukIds->isNotEmpty()) {
            $terhapus = DB::table('kematians')
                ->whereNotNull('dibatalkan_pada')
                ->whereIn('penduduk_id', $pendudukIds)
                ->delete();

            Log::warning('Rollback kematians: menghapus '.$terhapus.' catatan kematian yang dibatalkan agar batasan unique lama bisa dipulihkan.');
        }

        Schema::table('kematians', function (Blueprint $table): void {
            $table->unique('penduduk_id', 'kematians_penduduk_id_unique');
        });

        Schema::table('kematians', function (Blueprint $table): void {
            $table->dropUnique('kematians_penduduk_aktif_unique');
        });

        Schema::table('kematians', function (Blueprint $table): void {
            $table->dropColumn('aktif');
        });
    }
};
