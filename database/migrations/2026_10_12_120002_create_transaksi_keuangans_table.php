<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_id')->constrained('kas')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis', 20); // masuk, keluar
            $table->foreignId('kategori_id')->constrained('kategori_keuangan')->restrictOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan');
            $table->string('bukti_path')->nullable();
            $table->string('status', 20)->default('valid'); // valid, void
            $table->text('alasan_void')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['kas_id', 'tanggal']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangan');
    }
};
