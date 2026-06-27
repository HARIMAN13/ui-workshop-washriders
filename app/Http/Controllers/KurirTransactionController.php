<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KurirTransactionController extends Controller
{
    /**
     * Menampilkan halaman eksekusi transaksi Kurir (State 1: Daftar aktif & State 2: Tracking)
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil maksimal 2 pesanan aktif yang sedang ditangani kurir ini
        $activeOrders = Order::with(['customer', 'mitra'])
            ->where('kurir_id', $user->id)
            ->whereIn('status_pesanan', ['otw jemput', 'tiba di lokasi', 'otw antar'])
            ->orderBy('updated_at', 'desc')
            ->take(2)
            ->get();

        return view('dashboard.kurir-transaksi', compact('activeOrders'));
    }

    /**
     * Memperbarui status eksekusi pesanan dari sisi Kurir (Alpine.js Action)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        // Keamanan: pastikan ini pesanan kurir ybs
        if ($order->kurir_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $action = $request->input('action');
        $weight = $request->input('weight');

        try {
            DB::beginTransaction();

            if ($action === 'tiba_di_lokasi') {
                $order->update(['status_pesanan' => 'tiba di lokasi']);
                \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Kurir telah tiba di lokasi Anda untuk penjemputan/pengantaran.");
                if ($order->customer) {
                    $order->customer->notify(new \App\Notifications\AppNotification('Kurir Tiba', "Kurir telah tiba di lokasi Anda.", 'order', route('transaksi', $order->id)));
                }
            }
            elseif ($action === 'submit_weight') {
                $request->validate(['weight' => 'required|numeric|min:0.1']);
                $order->update([
                    'weight_actual' => $weight,
                    'berat_cucian'  => $weight
                ]);
            }
            elseif ($action === 'serahkan_ke_mitra') {
                $order->update(['status_pesanan' => 'sedang dicuci']);
                \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Cucian Anda telah diserahkan ke Mitra Laundry dan sedang mulai dicuci.");
                if ($order->customer) {
                    $order->customer->notify(new \App\Notifications\AppNotification('Cucian Diproses', "Cucian Anda telah diserahkan ke Mitra Laundry.", 'order', route('transaksi', $order->id)));
                }
            }
            elseif ($action === 'selesaikan_pesanan') {
                $order->update(['status_pesanan' => 'selesai']);
                \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Pesanan Anda telah selesai dan diantarkan! Terima kasih telah menggunakan WashRiders.");
                if ($order->customer) {
                    $order->customer->notify(new \App\Notifications\AppNotification('Pesanan Selesai', "Pesanan Anda telah selesai dan diantarkan!", 'order', route('transaksi', $order->id)));
                }
                
                // Bagi komisi 50:50
                $bonusKurir = (int) ceil($order->biaya_ongkir * 0.5);
                $bonusMitra = (int) floor($order->biaya_ongkir * 0.5);
                
                $order->update(['commission_amount' => $bonusKurir]);
                $user->increment('wallet_balance', $bonusKurir);
                
                if ($order->mitra) {
                    $order->mitra->increment('wallet_balance', ($order->subtotal_laundry ?? 0) + $bonusMitra);
                }
                
                $order->customer->increment('points', 10);
            }

            DB::commit();

            // Fire event untuk update UI real-time
            event(new \App\Events\OrderStatusUpdated($order));

            return response()->json([
                'success' => true, 
                'message' => 'Status berhasil diupdate',
                'new_status' => $order->status_pesanan,
                'order' => $order->fresh(['customer', 'mitra'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
