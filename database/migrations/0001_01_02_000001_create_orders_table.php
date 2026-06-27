<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kurir_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('mitra_id')->constrained('users')->onDelete('cascade');

            $table->enum('status_pesanan', [
                'mencari kurir',
                'menunggu konfirmasi',
                'menunggu penugasan',
                'otw jemput',
                'tiba di lokasi jemput',
                'menunggu pembayaran',
                'otw mitra',
                'tiba di mitra',
                'sedang dicuci',
                'sedang dilipat',
                'siap dikirim',
                'otw antar',
                'selesai',
                'dibatalkan',
            ])->default('mencari kurir');

            $table->enum('tipe_order', ['online', 'offline'])->default('online');
            $table->enum('metode_pengambilan', ['diantar kurir', 'diambil sendiri'])->nullable();

            $table->decimal('berat_cucian', 8, 2)->nullable();
            $table->integer('subtotal_laundry')->nullable();
            $table->integer('biaya_ongkir')->default(0);
            $table->integer('diskon_voucher')->default(0);
            $table->integer('denda')->default(0);
            $table->integer('total_harga')->nullable();

            $table->enum('status_pembayaran', ['belum lunas', 'lunas'])->default('belum lunas');
            $table->enum('metode_pembayaran', ['cod', 'ewallet', 'qris', 'va_bca', 'va_mandiri'])->nullable();

            // Geolokasi penjemputan
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('jarak_km', 8, 2)->nullable();

            $table->text('catatan')->nullable();
            $table->string('alasan_batal')->nullable();

            // Anti-timeout kurir
            $table->timestamp('kurir_accepted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
