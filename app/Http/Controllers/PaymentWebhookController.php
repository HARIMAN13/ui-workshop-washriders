<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    /**
     * Dummy webhook untuk simulasi payment gateway (Midtrans/Xendit).
     * Menerima order_id dan mengubah status_pembayaran ke 'lunas'.
     */
    public function handleSettlement(Request $request)
    {
        // Simulasi validasi signature dari payment gateway
        $request->validate([
            'order_id'           => 'required|exists:orders,id',
            'transaction_status' => 'required|in:settlement,capture',
        ]);

        $order = Order::findOrFail($request->order_id);

        if ($request->transaction_status === 'settlement' || $request->transaction_status === 'capture') {
            $order->update(['status_pembayaran' => 'lunas']);
        }

        return response()->json([
            'status'  => 'ok',
            'message' => 'Payment status updated to lunas for order #' . $order->id,
        ]);
    }
}
