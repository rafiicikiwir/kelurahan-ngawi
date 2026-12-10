<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_keluargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_keluarga_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('penduduk_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('hubungan');
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->string('alasan_keluar')->nullable();
            $table->unsignedBigInteger('aktif_penduduk_id')->nullable()->unique();
            $table->timestamps();

            $table->unique(['kartu_keluarga_id', 'penduduk_id', 'tanggal_masuk'], 'anggota_kk_masuk_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_keluargas');
    }
};
