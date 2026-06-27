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
            $table->enum('status_approval', ['pending', 'approved', 'rejected'])->default('approved')->after('role');
            $table->string('ktp_photo')->nullable()->after('status_approval');
            $table->string('sim_photo')->nullable()->after('ktp_photo');
            $table->string('stand_photo')->nullable()->after('sim_photo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status_approval', 'ktp_photo', 'sim_photo', 'stand_photo']);
        });
    }
};
