<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_surat_id')->constrained('jenis_surats');
            $table->enum('level', ['rt', 'rw', 'kelurahan']);
            $table->foreignId('pemohon_id')->constrained('penduduks');
            $table->foreignId('rt_id')->constrained('rts');
            $table->text('keperluan');
            $table->json('data_tambahan')->nullable();
            $table->enum('status', [
                'draft',
                'menunggu_rt',
                'ditolak_rt',
                'menunggu_rw',
                'ditolak_rw',
                'menunggu_verifikasi',
                'ditolak_verifikasi',
                'menunggu_lurah',
                'ditolak_lurah',
                'terbit',
                'dibatalkan',
            ])->default('draft');
            $table->string('nomor_surat')->nullable()->unique();
            $table->date('tanggal_terbit')->nullable();
            $table->string('verifikasi_token')->unique();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users');
            $table->text('alasan_tolak')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['rt_id', 'status']);
            $table->index('verifikasi_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
