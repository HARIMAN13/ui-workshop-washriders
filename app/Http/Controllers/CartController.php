<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $myVouchers = auth()->user()->vouchers()
            ->wherePivot('is_used', false)
            ->wherePivot('expired_at', '>', now())
            ->get();
            
        return view('dashboard.cart', compact('cart', 'myVouchers'));
    }

    public function add(Request $request)
    {
        $cart = session()->get('cart', []);
        
        $ukuran = $request->ukuran;
        $id = $request->id ?? uniqid(); // Or use a proper service/product ID
        
        if ($ukuran) {
            $id .= '-' . $ukuran;
        }
        
        $qty = max((int) ($request->qty ?? 1), 1);

        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                "name" => $request->name ?? "Layanan",
                "quantity" => $qty,
                "price" => $request->price ?? 15000,
                "type" => $request->type ?? "kg",
                "poin" => $request->poin ?? 0,
                "ukuran" => $ukuran,
                "img" => $request->img ?? "pakaian.png",
            ];
        }
        
        session()->put('cart', $cart);

        if ($request->redirect_to_cart == '1') {
            return redirect()->route('cart')->with('success', 'Layanan berhasil ditambahkan, silakan checkout.');
        }

        return redirect()->back()->with('success', 'Layanan ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Layanan dihapus dari keranjang!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang dibersihkan!');
    }

    public function checkoutView()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang masih kosong!');
        }

        $user = auth()->user();
        
        $myVouchers = $user->vouchers()
            ->wherePivot('is_used', false)
            ->wherePivot('expired_at', '>', now())
            ->get();
            
        $mitras = User::where('role', 'mitra')->where('is_active', true)->get();
        $selectedVoucher = session('selected_voucher');
        $addresses = $user->addresses;

        return view('dashboard.checkout', compact('cart', 'myVouchers', 'mitras', 'user', 'selectedVoucher', 'addresses'));
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $items = json_decode($request->items, true);
        
        if ($items && is_array($items)) {
            foreach ($items as $id => $qty) {
                if (isset($cart[$id])) {
                    $cart[$id]['quantity'] = max(1, (int) $qty);
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('checkout')->with('selected_voucher', $request->voucher_id);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang masih kosong!');
        }

        $user = auth()->user();
        $mitraId = $request->input('mitra_id');
        $mitra = User::where('role', 'mitra')->find($mitraId) ?? User::where('role', 'mitra')->first();

        if (!$mitra) {
            return redirect()->back()->with('error', 'Tidak ada mitra yang tersedia.');
        }

        $totalHarga = 0;
        $totalPoin = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['price'] * $item['quantity'];
            $totalPoin += ($item['poin'] ?? 0) * $item['quantity'];
        }

        $diskonVoucher = 0;
        if ($request->filled('voucher_id')) {
            // voucher_id coming from frontend is actually the pivot_id
            $pivotId = $request->voucher_id;
            
            $userVoucher = $user->vouchers()
                ->wherePivot('id', $pivotId)
                ->wherePivot('is_used', false)
                ->wherePivot('expired_at', '>', now())
                ->first();

            if ($userVoucher) {
                $totalSebelumDiskon = $totalHarga + 5000 + 1000; // subtotal + ongkir + penanganan
                if ($userVoucher->tipe === 'diskon_persen') {
                    $diskonVoucher = (int) ($totalSebelumDiskon * ($userVoucher->nilai / 100));
                } else {
                    $diskonVoucher = $userVoucher->nilai;
                }
                // Mark exactly this pivot row as used
                \Illuminate\Support\Facades\DB::table('user_vouchers')
                    ->where('id', $pivotId)
                    ->update(['is_used' => true]);
            }
        }

        $grandTotal = max(0, $totalHarga + 8000 - $diskonVoucher); // + ongkir - diskon

        $paymentMethod = $request->input('payment_method', 'cod');
        
        // Map specific e-wallets to the allowed 'ewallet' enum to satisfy database CHECK constraints
        $ewallets = ['shopeepay', 'gopay', 'dana', 'ovo', 'linkaja'];
        if (in_array(strtolower($paymentMethod), $ewallets)) {
            $paymentMethod = 'ewallet';
        }

        $catatan = $request->input('catatan', 'Checkout dari Keranjang');

        // Handle Pickup Address
        $selectedAddressId = $request->input('address_id');
        $pickupName = $user->name;
        $pickupPhone = $user->phone;
        $pickupAddressText = $user->address;

        if ($selectedAddressId) {
            $userAddress = $user->addresses()->find($selectedAddressId);
            if ($userAddress) {
                $pickupName = $userAddress->contact_name;
                $pickupPhone = $userAddress->phone;
                $pickupAddressText = $userAddress->full_address;
            }
        }

        // Create the order
        $order = Order::create([
            'customer_id'       => $user->id,
            'mitra_id'          => $mitra->id,
            'status_pesanan'    => 'mencari kurir',
            'tipe_order'        => 'online',
            'metode_pembayaran' => $paymentMethod,
            'status_pembayaran' => 'belum lunas',
            'subtotal_laundry'  => $totalHarga,
            'diskon_voucher'    => $diskonVoucher,
            'total_harga'       => $grandTotal,
            'biaya_ongkir'      => 8000,
            'poin_didapat'      => $totalPoin,
            'catatan'           => $catatan,
            'pickup_name'       => $pickupName,
            'pickup_phone'      => $pickupPhone,
            'pickup_address'    => $pickupAddressText,
        ]);

        // Create Order Items
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'kategori' => $item['name'] ?? explode('-', $id)[0],
                'qty' => $item['quantity'],
                'harga_satuan' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
                'ukuran' => $item['ukuran'] ?? null,
            ]);
        }

        // Clear cart
        session()->forget('cart');

        // Send notification to Mitra
        if ($mitra) {
            $mitra->notify(new \App\Notifications\AppNotification(
                'Pesanan Baru Masuk! 📦',
                "Pesanan #{$order->id} baru saja dibuat oleh {$user->name}.",
                'order',
                route('mitra.transaksi')
            ));
        }

        return redirect()->route('pesanan')->with('success', 'Pesanan berhasil dibuat!');
    }
}
