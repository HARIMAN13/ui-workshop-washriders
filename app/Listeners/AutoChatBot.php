<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AutoChatBot implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;

        // Tentukan sistem user ID (biasanya admin, atau user khusus "Sistem")
        // Kita bisa ambil admin pertama
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            return;
        }

        $message = match ($order->status_pesanan) {
            'mencari kurir'    => "Pesanan Anda sedang mencarikan kurir terdekat. Mohon tunggu.",
            'otw jemput'       => "Kurir sedang menuju lokasi Anda untuk menjemput pakaian.",
            'tiba di lokasi'   => "Kurir telah tiba di lokasi. Silakan serahkan pakaian Anda dan lakukan validasi timbangan.",
            'sedang dicuci'    => "Pakaian Anda sedang dicuci oleh Mitra Laundry.",
            'sedang dilipat'   => "Pakaian Anda telah bersih dan sedang dalam proses pelipatan.",
            'siap dikirim'     => "Pakaian Anda siap untuk dikirim kembali.",
            'otw antar'        => "Kurir sedang dalam perjalanan untuk mengantarkan pakaian bersih Anda.",
            'selesai'          => "Pesanan selesai! Terima kasih telah menggunakan WashRiders.",
            'dibatalkan'       => "Pesanan telah dibatalkan.",
            default            => null,
        };

        if ($message) {
            Chat::create([
                'order_id'   => $order->id,
                'sender_id'  => $admin->id,
                'message'    => "🤖 [Sistem] " . $message,
                'is_read'    => false,
            ]);
        }
    }
}
