<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('tipe', ['diskon_rupiah', 'cuci_gratis']);
            $table->integer('nilai');
            $table->integer('biaya_poin')->default(0);
            $table->integer('kuota')->nullable();
            $table->integer('terpakai')->default(0);
            $table->date('berlaku_hingga');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
