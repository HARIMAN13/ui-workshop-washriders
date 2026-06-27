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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('pickup_name')->nullable()->after('mitra_id');
            $table->string('pickup_phone')->nullable()->after('pickup_name');
            $table->text('pickup_address')->nullable()->after('pickup_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pickup_name', 'pickup_phone', 'pickup_address']);
        });
    }
};
