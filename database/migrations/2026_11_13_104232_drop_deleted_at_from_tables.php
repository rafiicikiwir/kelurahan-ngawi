<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('penduduks', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('surats', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('penduduks', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('surats', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};
