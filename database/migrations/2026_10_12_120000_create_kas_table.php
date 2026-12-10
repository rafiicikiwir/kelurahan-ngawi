<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas', function (Blueprint $table) {
            $table->id();
            $table->string('level', 20); // rt, rw, kelurahan
            $table->foreignId('rt_id')->nullable()->unique()->constrained('rts')->nullOnDelete();
            $table->foreignId('rw_id')->nullable()->constrained('rws')->nullOnDelete();
            $table->string('nama');
            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->timestamps();

            $table->index('level');
            $table->index('rw_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas');
    }
};
