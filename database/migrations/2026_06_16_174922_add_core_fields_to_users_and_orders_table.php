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
        // 1. Tambah is_working di tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_working')->default(false)->after('is_active');
        });

        // 2. Tambah timbangan & komisi di tabel orders
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('weight_actual', 8, 2)->nullable()->after('status');
            $table->decimal('commission_amount', 10, 2)->nullable()->after('grand_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_working');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['weight_actual', 'commission_amount']);
        });
    }
};
