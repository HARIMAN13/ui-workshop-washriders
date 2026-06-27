<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Order;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Fase 6: Bidding Timeout Scheduler (Job 3 Menit)
Schedule::call(function () {
    $expiredOrders = Order::where('status_pesanan', 'mencari kurir')
        ->where('created_at', '<=', Carbon::now()->subMinutes(3))
        ->get();

    foreach ($expiredOrders as $order) {
        $order->update(['status_pesanan' => 'menunggu penugasan']);

        event(new \App\Events\OrderStatusUpdated($order, 'Tidak ada kurir yang mengambil pesanan. Menunggu penugasan manual oleh Mitra.'));
    }
})->everyMinute();
