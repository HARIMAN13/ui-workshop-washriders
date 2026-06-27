<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MitraController extends Controller
{
    /** Halaman Manajemen Transaksi (Kanban Board) */
    public function transaksi(Request $request)
    {
        $mitra = Auth::user();
        $query = Order::with(['customer', 'kurir', 'items'])
            ->where('mitra_id', $mitra->id);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('date') && $request->date != '') {
            $date = $request->date;
            if ($date == 'today') {
                $query->whereDate('created_at', Carbon::today());
            } elseif ($date == 'yesterday') {
                $query->whereDate('created_at', Carbon::yesterday());
            } elseif ($date == 'this_month') {
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
            } elseif ($date == 'last_month') {
                $query->whereMonth('created_at', Carbon::now()->subMonth()->month)
                      ->whereYear('created_at', Carbon::now()->subMonth()->year);
            }
        }

        $orders = $query->latest()->get();
            
        $kurirList = User::where('role', 'kurir')
            ->where('mitra_id', $mitra->id)
            ->get();
            
        return view('dashboard.mitra-transaksi', compact('orders', 'kurirList'));
    }

    /** Halaman Kasir / POS Walk-in */
    public function kasir()
    {
        $services = \App\Models\Service::orderBy('id', 'asc')->get();
        return view('dashboard.mitra-kasir', compact('services'));
    }

    /** Halaman Monitoring Kehadiran Kurir */
    public function kurir()
    {
        $mitra = Auth::user();
        $kurirList = User::where('role', 'kurir')
            ->where('mitra_id', $mitra->id)
            ->get();
            
        return view('dashboard.mitra-kurir', compact('kurirList'));
    }

    /** Halaman Live Tracking Kurir (Radar) */
    public function radar()
    {
        $mitra = Auth::user();
        $kurirList = User::where('role', 'kurir')
            ->where('mitra_id', $mitra->id)
            ->where('is_working', true)
            ->get();
            
        return view('dashboard.mitra-radar', compact('kurirList'));
    }

    /** Halaman Laporan Penjualan */
    public function laporan(Request $request)
    {
        $mitra = Auth::user();
        $saldo = $mitra->wallet_balance ?? 0;
        
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $date = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth);

        // Data transaksi selesai berdasarkan bulan yang dipilih
        $completedOrders = Order::where('mitra_id', $mitra->id)
            ->where('status_pesanan', 'selesai')
            ->whereYear('updated_at', $date->year)
            ->whereMonth('updated_at', $date->month)
            ->get();
            
        $totalRevenue = $completedOrders->sum(function($order) {
            return $order->subtotal_laundry ?? $order->total_harga ?? 0;
        });
        
        return view('dashboard.mitra-laporan', compact('saldo', 'completedOrders', 'totalRevenue', 'selectedMonth'));
    }

    /** Halaman Ulasan & Penilaian */
    public function ulasan()
    {
        $mitra = Auth::user();
        $ratings = \App\Models\Rating::with('customer')
            ->where('target_id', $mitra->id)
            ->where('target_role', 'mitra')
            ->latest()
            ->get();
            
        $averageRating = $ratings->count() > 0 ? $ratings->avg('bintang') : 5.0;
        
        return view('dashboard.mitra-ulasan', compact('ratings', 'averageRating'));
    }

    /** Halaman Notifikasi Mitra */
    public function notifikasi()
    {
        $isDummy = session('dummy_active', false);
        $notifications = \Illuminate\Support\Facades\Auth::user()->notifications->filter(function ($notif) use ($isDummy) {
            return ($notif->data['is_dummy'] ?? false) === $isDummy;
        });
        return view('dashboard.mitra-notifikasi', compact('notifications'));
    }

    public function readAllNotifikasi()
    {
        \Illuminate\Support\Facades\Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    /** Halaman Riwayat Transaksi Mitra */
    public function riwayat(Request $request)
    {
        $mitra = Auth::user();
        
        // Ambil order yang sudah selesai atau dibatalkan beserta relasi item pelayanannya
        $query = \App\Models\Order::with(['customer', 'kurir', 'items'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('status_pesanan', ['selesai', 'dibatalkan']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('date') && $request->date != '') {
            $date = $request->date;
            if ($date == 'today') {
                $query->whereDate('updated_at', Carbon::today());
            } elseif ($date == 'yesterday') {
                $query->whereDate('updated_at', Carbon::yesterday());
            } elseif ($date == 'this_month') {
                $query->whereMonth('updated_at', Carbon::now()->month)
                      ->whereYear('updated_at', Carbon::now()->year);
            } elseif ($date == 'last_month') {
                $query->whereMonth('updated_at', Carbon::now()->subMonth()->month)
                      ->whereYear('updated_at', Carbon::now()->subMonth()->year);
            }
        }

        $orders = $query->orderBy('updated_at', 'desc')->get();
            
        return view('dashboard.mitra-riwayat', compact('orders'));
    }

    public function nota($id = null)
    {
        $mitra = Auth::user();
        $order = null;
        
        if ($id) {
            $order = \App\Models\Order::with(['customer', 'kurir', 'items'])->find($id);
        }
        
        if (!$order) {
            $order = \App\Models\Order::with(['customer', 'kurir', 'items'])
                ->where('mitra_id', $mitra->id)
                ->whereIn('status_pesanan', ['selesai', 'dibatalkan'])
                ->latest('updated_at')
                ->first();
        }
        
        $backUrl = route('mitra.riwayat');
        return view('dashboard.nota', compact('order', 'backUrl'));
    }

    /** Halaman Profil Mitra */
    public function profil()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('dashboard.mitra-profil', compact('user'));
    }

    /** Halaman Pengaturan Mitra */
    public function pengaturan()
    {
        return view('dashboard.mitra-pengaturan');
    }

    /** ACC kurir baru ke cabang mitra ini. */
    public function accKurir(Request $request, User $user)
    {
        $mitra = Auth::user();

        if ($user->role !== 'kurir') {
            return back()->with('error', 'User bukan kurir.');
        }

        $user->update([
            'mitra_id'  => $mitra->id,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kurir ' . $user->name . ' berhasil di-ACC ke cabang Anda.');
    }

    /** Hapus kurir dari cabang. */
    public function deleteKurir(User $user)
    {
        $mitra = Auth::user();

        if ($user->mitra_id !== $mitra->id) {
            return back()->with('error', 'Kurir bukan anggota cabang Anda.');
        }

        $user->update([
            'mitra_id'  => null,
            'is_active' => false,
        ]);

        return back()->with('success', 'Kurir ' . $user->name . ' berhasil dihapus dari cabang.');
    }

    /** Reset pesanan dummy untuk keperluan demo */
    public function resetDummy()
    {
        $mitra = Auth::user();
        
        // Reset offline dummy
        Order::where('mitra_id', $mitra->id)
            ->where('tipe_order', 'offline')
            ->update(['status_pesanan' => 'tiba di mitra', 'status_pembayaran' => 'belum lunas']);

        // Reset online dummy
        Order::where('mitra_id', $mitra->id)
            ->where('tipe_order', 'online')
            ->update(['status_pesanan' => 'mencari kurir', 'status_pembayaran' => 'belum lunas']);

        return back()->with('success', 'Berhasil! Semua pesanan dummy telah di-reset ke status awal. Silakan cek di Manajemen Pesanan.');
    }

    /** Update status pesanan oleh mitra (cuci -> lipat -> siap kirim). */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $mitra = Auth::user();

        if ($order->mitra_id !== $mitra->id) {
            return back()->with('error', 'Pesanan bukan milik cabang Anda.');
        }

        if ($request->has('force_status')) {
            $nextStatus = $request->force_status;
        } else {
            $nextStatus = match ($order->status_pesanan) {
                'tiba di mitra'  => 'sedang dicuci',   // mitra mulai cuci
                'sedang dicuci'  => 'sedang dilipat',
                'sedang dilipat' => 'siap dikirim',
                default          => null,
            };
        }

        if (!$nextStatus) {
            return back()->with('error', 'Status tidak bisa diperbarui dari tahap ini oleh Mitra.');
        }

        $order->update(['status_pesanan' => $nextStatus]);
        \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, "Status cucian Anda sekarang: " . strtoupper($nextStatus));
        
        if ($nextStatus === 'selesai') {
            // Distribusi uang
            if ($order->kurir_id) {
                $bonusKurir = (int) ceil($order->biaya_ongkir * 0.5);
                $bonusMitra = (int) floor($order->biaya_ongkir * 0.5);
                $order->update(['commission_amount' => $bonusKurir]);
                \App\Models\User::where('id', $order->kurir_id)->increment('wallet_balance', $bonusKurir);
                $mitra->increment('wallet_balance', ($order->subtotal_laundry ?? 0) + $bonusMitra);
            } else {
                $mitra->increment('wallet_balance', ($order->subtotal_laundry ?? $order->total_harga ?? 0));
            }

            // Customer poin
            if ($order->customer_id) {
                \App\Models\User::where('id', $order->customer_id)->increment('points', 10);
            }

            // Dummy Rating
            $randomStars = rand(4, 5);
            $randomReviews = [
                'Cucian sangat bersih dan wangi!',
                'Pengerjaan cepat dan rapi.',
                'Pelayanan ramah dan profesional.',
                'Sangat puas dengan hasilnya.',
                'Toko cuci terbaik di sekitar sini!'
            ];
            \App\Models\Rating::create([
                'order_id' => $order->id,
                'customer_id' => $order->customer_id ?? 1,
                'target_id' => $mitra->id,
                'target_role' => 'mitra',
                'bintang' => $randomStars,
                'ulasan' => $randomReviews[array_rand($randomReviews)],
            ]);
            
            return back()->with('success', 'Pesanan selesai. Pemasukan toko bertambah dan rating otomatis ditambahkan!');
        }
        if ($order->customer) {
            $order->customer->notify(new \App\Notifications\AppNotification(
                'Cucian Anda Diproses',
                "Status pesanan #{$order->id} Anda saat ini: " . strtoupper($nextStatus),
                'order',
                route('transaksi', $order->id)
            ));
        }

        return back()->with('success', 'Status pesanan diperbarui ke: ' . $nextStatus);
    }

    /** Transaksi walk-in (offline). */
    public function walkInOrder(Request $request)
    {
        $mitra = Auth::user();

        $request->validate([
            'member_code'       => 'nullable|string',
            'guest_name'        => 'nullable|string|max:255',
            'guest_phone'       => 'nullable|string|max:20',
            'guest_address'     => 'nullable|string|max:500',
            'items'             => 'required|array|min:1',
            'items.*.kategori'  => 'required|string',
            'items.*.qty'       => 'required|numeric|min:0.1',
            'items.*.harga'     => 'required|numeric|min:0',
            'metode_pengambilan'=> 'required|in:diantar kurir,diambil sendiri',
            'status_pembayaran' => 'required|in:belum lunas,lunas',
            'metode_pembayaran' => 'required|in:cod,ewallet,qris,va_bca,va_mandiri',
        ]);

        // Cari customer via member_code
        $customer = null;
        if ($request->filled('member_code')) {
            $customer = User::where('member_code', $request->member_code)
                            ->where('role', 'customer')
                            ->first();
        } elseif ($request->filled('guest_name')) {
            $phone = $request->filled('guest_phone') ? $request->guest_phone : '0000' . rand(10000, 99999);
            // Cek apakah nomor HP sudah ada
            $customer = User::where('phone', $phone)->where('role', 'customer')->first();
            
            if (!$customer) {
                // Buat akun guest baru otomatis
                $customer = User::create([
                    'name'     => $request->guest_name,
                    'email'    => 'guest_' . uniqid() . '@washriders.com',
                    'password' => bcrypt('password123'), // Default password
                    'phone'    => $phone,
                    'address'  => $request->guest_address,
                    'role'     => 'customer',
                ]);
            }
        }
        
        // Update alamat jika diantar kurir dan dia kasih alamat baru
        if ($customer && $request->metode_pengambilan === 'diantar kurir' && $request->filled('guest_address')) {
            $customer->update(['address' => $request->guest_address]);
        }

        // Validasi wajib alamat jika diantar kurir
        if ($request->metode_pengambilan === 'diantar kurir') {
            if (!$customer || empty($customer->address)) {
                return back()->with('error', 'Untuk pesanan diantar kurir, alamat pengiriman pelanggan wajib diisi!');
            }
        }

        $subtotal = 0;
        $berat_cucian = 0;

        foreach ($request->items as $item) {
            $itemSubtotal = $item['qty'] * $item['harga'];
            $subtotal += $itemSubtotal;

            if (in_array($item['kategori'], ['pakaian', 'setrika'])) {
                $berat_cucian += $item['qty'];
            }
        }

        $ongkir = ($request->metode_pengambilan === 'diantar kurir') ? 4000 : 0;
        $total = $subtotal + $ongkir;

        $order = Order::create([
            'customer_id'        => $customer?->id ?? $mitra->id, // fallback
            'mitra_id'           => $mitra->id,
            'tipe_order'         => 'offline',
            'metode_pengambilan' => $request->metode_pengambilan,
            'status_pesanan'     => 'sedang dicuci',
            'berat_cucian'       => $berat_cucian > 0 ? $berat_cucian : null,
            'subtotal_laundry'   => $subtotal,
            'biaya_ongkir'       => $ongkir,
            'total_harga'        => $total,
            'status_pembayaran'  => $request->status_pembayaran,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'catatan'            => $request->catatan,
        ]);

        // Simpan detail item layanan
        foreach ($request->items as $item) {
            \App\Models\OrderItem::create([
                'order_id'     => $order->id,
                'kategori'     => $item['kategori'],
                'qty'          => $item['qty'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $item['qty'] * $item['harga'],
            ]);
        }

        // Tambah poin jika customer terdeteksi
        if ($customer) {
            $customer->increment('points', 10);
        }

        return redirect()->route('mitra.nota', $order->id)->with('success', 'Transaksi Kasir berhasil disimpan! Silakan cetak nota.');
    }

    /** Ajukan tarik saldo. */
    public function requestWithdrawal(Request $request)
    {
        $mitra = Auth::user();

        $request->validate(['jumlah' => 'required|integer|min:10000']);

        if ($request->jumlah > $mitra->wallet_balance) {
            return back()->with('error', 'Saldo tidak mencukupi.');
        }

        Withdrawal::create([
            'mitra_id' => $mitra->id,
            'jumlah'   => $request->jumlah,
            'status'   => 'pending',
        ]);

        $mitra->decrement('wallet_balance', $request->jumlah);

        return back()->with('success', 'Permohonan tarik saldo Rp ' . number_format($request->jumlah, 0, ',', '.') . ' telah diajukan.');
    }

    /** Menugaskan kurir secara manual untuk pesanan yang timeout (menunggu penugasan). */
    public function assignKurir(Request $request, Order $order)
    {
        $mitra = Auth::user();

        if ($order->mitra_id !== $mitra->id) {
            return back()->with('error', 'Pesanan bukan milik cabang Anda.');
        }

        $request->validate([
            'kurir_id' => 'required|exists:users,id',
        ]);

        $kurir = User::where('id', $request->kurir_id)->where('role', 'kurir')->where('mitra_id', $mitra->id)->firstOrFail();

        // Tentukan status selanjutnya berdasarkan posisi pesanan saat ini
        $nextStatus = $order->status_pesanan;
        if (in_array($order->status_pesanan, ['mencari kurir', 'menunggu penugasan'])) {
            $nextStatus = 'otw jemput';
        } elseif ($order->status_pesanan == 'siap dikirim') {
            $nextStatus = 'otw antar';
        }

        $order->update([
            'kurir_id' => $kurir->id,
            'status_pesanan' => $nextStatus,
        ]);

        $message = "Kurir " . $kurir->name . " telah ditugaskan untuk pesanan Anda.";
        \App\Http\Controllers\ChatController::sendSystemMessage($order->id, $order->customer_id, $message);
        
        if ($order->customer) {
            $order->customer->notify(new \App\Notifications\AppNotification(
                'Kurir Ditugaskan',
                "Kurir {$kurir->name} telah ditugaskan untuk pesanan Anda.",
                'order',
                route('transaksi', $order->id)
            ));
        }

        $kurir->notify(new \App\Notifications\AppNotification(
            'Tugas Baru!',
            "Anda ditugaskan oleh Mitra untuk mengambil pesanan #{$order->id}.",
            'order',
            route('kurir.dashboard')
        ));

        // Notifikasi ke sistem
        event(new \App\Events\OrderStatusUpdated($order, "Kurir {$kurir->name} telah ditugaskan oleh Mitra untuk menjemput pesanan Anda."));

        return back()->with('success', "Kurir {$kurir->name} berhasil ditugaskan untuk pesanan #{$order->id}.");
    }
}
