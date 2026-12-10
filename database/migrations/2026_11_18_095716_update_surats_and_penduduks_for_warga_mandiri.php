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
        if (! Schema::hasColumn('penduduks', 'alamat')) {
            Schema::table('penduduks', function (Blueprint $table) {
                $table->text('alamat')->nullable()->after('email');
            });
        }

        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('dibuat_oleh')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('penduduks', 'alamat')) {
            Schema::table('penduduks', function (Blueprint $table) {
                $table->dropColumn('alamat');
            });
        }

        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('dibuat_oleh')->nullable(false)->change();
        });
    }
};
