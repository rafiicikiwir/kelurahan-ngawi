<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penomoran_surats', function (Blueprint $table) {
            $table->id();
            $table->enum('level', ['rt', 'rw', 'kelurahan']);
            $table->integer('tahun');
            $table->integer('terakhir')->default(0);
            $table->timestamps();

            $table->unique(['level', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penomoran_surats');
    }
};
