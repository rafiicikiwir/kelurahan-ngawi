<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nomor', 3);
            $table->unsignedBigInteger('ketua_penduduk_id')->nullable();
            $table->timestamps();

            $table->unique(['rw_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rts');
    }
};
