<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelahirans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluargas')->cascadeOnDelete();
            $table->foreignId('penduduk_id')->unique()->constrained('penduduks')->cascadeOnDelete();
            $table->foreignId('ayah_id')->nullable()->constrained('penduduks')->nullOnDelete();
            $table->foreignId('ibu_id')->nullable()->constrained('penduduks')->nullOnDelete();
            $table->unsignedInteger('anak_ke');
            $table->string('nomor_akta')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelahirans');
    }
};
