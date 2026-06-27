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
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('has_ukuran')->default(false);
            $table->integer('harga_kecil')->nullable();
            $table->integer('harga_sedang')->nullable();
            $table->integer('harga_besar')->nullable();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('ukuran')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['has_ukuran', 'harga_kecil', 'harga_sedang', 'harga_besar']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('ukuran');
        });
    }
};
