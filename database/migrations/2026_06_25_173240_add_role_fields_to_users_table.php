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
        Schema::table('users', function (Blueprint $table) {
            $table->string('sim_number')->nullable();
            $table->string('stnk_number')->nullable();
            $table->string('kendaraan_type')->nullable();
            $table->string('kendaraan_plate')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'sim_number',
                'stnk_number',
                'kendaraan_type',
                'kendaraan_plate'
            ]);
        });
    }
};
