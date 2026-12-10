<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();
            $table->char('nik', 16)->nullable()->unique();
            $table->string('nik_status', 20);
            $table->string('nama');
            $table->string('jenis_kelamin', 1);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->foreignId('agama_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status_perkawinan');
            $table->foreignId('pendidikan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pekerjaan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('golongan_darah', 3)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email')->nullable();
            $table->foreignId('rt_id')->constrained()->restrictOnDelete();
            $table->string('status_domisili', 20)->default('tetap');
            $table->date('tanggal_masuk')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('rt_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};
