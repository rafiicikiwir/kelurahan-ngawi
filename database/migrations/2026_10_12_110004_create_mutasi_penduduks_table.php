<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_penduduks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mutasi_id')->constrained('mutasis')->cascadeOnDelete();
            $table->foreignId('penduduk_id')->constrained('penduduks')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_penduduks');
    }
};
