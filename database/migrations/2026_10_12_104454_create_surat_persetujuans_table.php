<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_persetujuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_id')->constrained('surats')->cascadeOnDelete();
            $table->enum('tahap', ['rt', 'rw', 'verifikasi_admin', 'lurah']);
            $table->foreignId('user_id')->constrained('users');
            $table->enum('keputusan', ['setuju', 'tolak']);
            $table->text('catatan')->nullable();
            $table->timestamp('diputuskan_pada');
            $table->timestamps();

            $table->index(['surat_id', 'tahap']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_persetujuans');
    }
};
