<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{


    /**
     * Kurir update status ke tahap selanjutnya.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $kurir = Auth::user();

        if ($order->kurir_id !== $kurir->id) {
            // Izinkan jika statusnya mencari kurir dan kurir_id kosong (Kurir menerima pesanan)
            if ($order->status_pesanan !== 'mencari kurir' || $order->kurir_id !== null) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Anda bukan kurir yang menangani pesanan ini.'], 403);
                }
                return back()->with('error', 'Anda bukan kurir yang menangani pesanan ini.');
            }
        }

        $nextStatus = match ($order->status_pesanan) {
            'mencari kurir'         => 'otw jemput',
            'otw jemput'            => 'tiba di lokasi jemput',
            'tiba di lokasi jemput' => 'menunggu pembayaran',
            'menunggu pembayaran'   => 'otw mitra',
            'otw mitra'             => 'tiba di mitra', // Serahkan ke mitra
            'tiba di mitra'         => 'siap dikirim', // Bypass mitra untuk demo flow
            'siap dikirim'          => 'otw antar',
            'otw antar'             => 'selesai',
            default                 => null,
        };

        if (!$nextStatus) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Status tidak bisa diperbarui dari tahap ini.'], 400);
            }
            return back()->with('error', 'Status tidak bisa diperbarui dari tahap ini.');
        }

        $updateData = ['status_pesanan' => $nextStatus];

        if ($order->status_pesanan === 'mencari kurir' && $nextStatus === 'otw jemput') {
            $updateData['kurir_id'] = $kurir->id;
            $updateData['kurir_accepted_at'] = now();
        }

        if ($order->status_pesanan === 'menunggu pembayaran' && $nextStatus === 'otw mitra') {
            $updateData['status_pembayaran'] = 'lunas';
        }

        if ($request->has('pickup_photo')) {
            $updateData['pickup_photo'] = $request->pickup_photo;
        }
        if ($request->has('delivery_photo')) {
            $updateData['delivery_photo'] = $request->delivery_photo;
        }

        $order->update($updateData);
        \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Status pesanan Anda (by Kurir): " . strtoupper($nextStatus));
        if ($order->customer) {
            $order->customer->notify(new \App\Notifications\AppNotification(
                'Status Pesanan Diperbarui',
                "Status pesanan #{$order->id} Anda saat ini: " . strtoupper($nextStatus),
                'order',
                route('transaksi', $order->id)
            ));
        }

        // Jika selesai, bagi ongkir 50:50 dan tambah poin customer
        if ($nextStatus === 'selesai') {
            $bonusKurir = (int) ceil($order->biaya_ongkir * 0.5);
            $bonusMitra = (int) floor($order->biaya_ongkir * 0.5);

            // Save Commission
            $order->update(['commission_amount' => $bonusKurir]);
            
            // Kurir gets 50% ongkir
            $kurir->increment('wallet_balance', $bonusKurir);

            // Mitra gets laundry income + 50% ongkir
            $mitra = $order->mitra;
            if ($mitra) {
                $mitra->increment('wallet_balance', ($order->subtotal_laundry ?? 0) + $bonusMitra);
            }

            // Customer earns points (10 poin per order)
            $order->customer()->increment('points', 10);

            // Generate dummy rating for kurir
            $randomStars = rand(4, 5);
            $randomReviews = [
                'Kurir sangat ramah dan cepat!',
                'Pengiriman tepat waktu, mantap!',
                'Barang sampai dengan aman, terima kasih.',
                'Pelayanan sangat memuaskan.',
                'Sangat direkomendasikan, bintang 5!'
            ];
            \App\Models\Rating::create([
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'target_id' => $kurir->id,
                'target_role' => 'kurir',
                'bintang' => $randomStars,
                'ulasan' => $randomReviews[array_rand($randomReviews)],
            ]);
        }

        event(new \App\Events\OrderStatusUpdated($order));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui ke: ' . $nextStatus,
                'new_status' => $nextStatus
            ]);
        }

        return back()->with('success', 'Status berhasil diperbarui ke: ' . $nextStatus);
    }

    /**
     * Kurir validasi berat aktual saat tiba di lokasi.
     */
    public function validateWeight(Request $request, Order $order)
    {
        $request->validate(['berat_cucian' => 'required|numeric|min:0.1']);

        $order->update([
            'berat_cucian' => $request->berat_cucian,
            'weight_actual' => $request->berat_cucian,
        ]);

        return back()->with('success', 'Berat cucian diperbarui: ' . $request->berat_cucian . ' kg');
    }

    /**
     * Cancel pesanan.
     */
    public function cancelOrder(Request $request, Order $order)
    {
        $user = Auth::user();

        // Customer hanya bisa cancel saat "mencari kurir"
        if ($user->isCustomer()) {
            if ($order->status_pesanan !== 'mencari kurir') {
                return back()->with('error', 'Pesanan tidak bisa dibatalkan karena sudah diproses.');
            }
        }

        // Kurir bisa cancel sebelum dibayar
        if ($user->isKurir()) {
            if ($order->status_pembayaran !== 'belum lunas') {
                return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dibayar oleh pelanggan.');
            }
        }

        // Mitra bisa cancel saat penjemputan & sebelum dibayar
        if ($user->isMitra()) {
            if (!in_array($order->status_pesanan, ['mencari kurir', 'otw jemput'])) {
                return back()->with('error', 'Pesanan hanya dapat dibatalkan saat proses penjemputan.');
            }
            if ($order->status_pembayaran !== 'belum lunas') {
                return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dibayar oleh pelanggan.');
            }
        }

        $request->validate([
            'alasan_batal' => 'required|string|max:255',
        ]);

        $order->update([
            'status_pesanan' => 'dibatalkan',
            'alasan_batal'   => $request->alasan_batal,
        ]);

        // Refund voucher if used
        if ($order->diskon_voucher > 0) {
            $latestUsedVoucher = \Illuminate\Support\Facades\DB::table('user_vouchers')
                ->where('user_id', $order->customer_id)
                ->where('is_used', true)
                ->orderByDesc('updated_at')
                ->first();
                
            if ($latestUsedVoucher) {
                \Illuminate\Support\Facades\DB::table('user_vouchers')
                    ->where('id', $latestUsedVoucher->id)
                    ->update([
                        'is_used' => false,
                        'updated_at' => now(),
                    ]);
            }
        }
        
        \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Pesanan Anda telah dibatalkan. Alasan: " . $request->alasan_batal);
        if ($order->customer) {
            $order->customer->notify(new \App\Notifications\AppNotification(
                'Pesanan Dibatalkan',
                "Pesanan #{$order->id} telah dibatalkan. Alasan: {$request->alasan_batal}",
                'system',
                route('pesanan')
            ));
        }

        if ($order->mitra_id) {
            \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->mitra_id, "Pesanan #{$order->id} telah dibatalkan. Alasan: " . $request->alasan_batal);
            if ($order->mitra) {
                $order->mitra->notify(new \App\Notifications\AppNotification(
                    'Pesanan Dibatalkan',
                    "Pesanan #{$order->id} telah dibatalkan. Alasan: {$request->alasan_batal}",
                    'system',
                    route('mitra.riwayat')
                ));
            }
        }

        if ($order->kurir_id) {
            \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->kurir_id, "Pesanan #{$order->id} telah dibatalkan. Alasan: " . $request->alasan_batal);
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Berikan rating untuk kurir dan mitra.
     */
    public function rate(Request $request, Order $order)
    {
        $user = Auth::user();

        if ($order->customer_id !== $user->id) {
            return back()->with('error', 'Ini bukan pesanan Anda.');
        }

        if ($order->status_pesanan !== 'selesai') {
            return back()->with('error', 'Anda hanya bisa menilai pesanan yang sudah selesai.');
        }

        if ($order->ratings()->count() > 0) {
            return back()->with('error', 'Anda sudah memberikan penilaian untuk pesanan ini.');
        }

        $request->validate([
            'rating_kurir' => 'required|integer|min:1|max:5',
            'ulasan_kurir' => 'nullable|string|max:500',
            'rating_mitra' => 'required|integer|min:1|max:5',
            'ulasan_mitra' => 'nullable|string|max:500',
        ]);

        if ($order->kurir_id) {
            \App\Models\Rating::create([
                'order_id'    => $order->id,
                'customer_id' => $user->id,
                'target_id'   => $order->kurir_id,
                'target_role' => 'kurir',
                'bintang'     => $request->rating_kurir,
                'ulasan'      => $request->ulasan_kurir,
            ]);
        }

        \App\Models\Rating::create([
            'order_id'    => $order->id,
            'customer_id' => $user->id,
            'target_id'   => $order->mitra_id,
            'target_role' => 'mitra',
            'bintang'     => $request->rating_mitra,
            'ulasan'      => $request->ulasan_mitra,
        ]);

        return back()->with('success', 'Terima kasih atas penilaian Anda!');
    }
}
