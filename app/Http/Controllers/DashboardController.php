<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Voucher;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function notifikasi()
    {
        $isDummy = session('dummy_active', false);
        $notifications = \Illuminate\Support\Facades\Auth::user()->notifications->filter(function ($notif) use ($isDummy) {
            return ($notif->data['is_dummy'] ?? false) === $isDummy;
        });
        return view('dashboard.customer-notifikasi', compact('notifications'));
    }

    public function readAllNotifikasi()
    {
        \Illuminate\Support\Facades\Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
    /* ==============================
       CUSTOMER DASHBOARD
       ============================== */
    public function customer()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'mitra') return redirect()->route('mitra.dashboard');
        if ($user->role === 'kurir') return redirect()->route('kurir.dashboard');

        $orders = $user->ordersAsCustomer()->with(['mitra', 'kurir', 'items'])->latest()->get();

        // Mitra list for order form
        $mitraList = User::where('role', 'mitra')->where('is_active', true)->get();

        // Customer's available vouchers
        $myVouchers = $user->vouchers()
            ->wherePivot('is_used', false)
            ->wherePivot('expired_at', '>', now())
            ->get();

        // Available vouchers to redeem
        $availableVouchers = Voucher::where('is_active', true)
            ->where('berlaku_hingga', '>', now())
            ->whereColumn('terpakai', '<', DB::raw('COALESCE(kuota, terpakai + 1)'))
            ->get();

        // Cek jam operasional (07:00 - 20:00 WIB)
        $jamSekarang = (int) now()->timezone('Asia/Jakarta')->format('H');
        $dalamJamOperasional = $jamSekarang >= 7 && $jamSekarang < 20;

        $services = \App\Models\Service::orderBy('id', 'asc')->get();

        return view('dashboard.customer', compact(
            'orders', 'mitraList', 'myVouchers', 'availableVouchers', 'dalamJamOperasional', 'services'
        ));
    }

    /* ==============================
       CUSTOMER CART
       ============================== */
    public function cart()
    {
        return view('dashboard.cart');
    }

    /* ==============================
       CUSTOMER VOUCHERS
       ============================== */
    public function vouchers()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $myVouchers = $user->vouchers()
            ->wherePivot('is_used', false)
            ->wherePivot('expired_at', '>', now())
            ->get();

        $availableVouchers = \App\Models\Voucher::where('is_active', true)
            ->where('berlaku_hingga', '>', now())
            ->whereColumn('terpakai', '<', \Illuminate\Support\Facades\DB::raw('COALESCE(kuota, terpakai + 1)'))
            ->get();

        return view('dashboard.vouchers', compact('myVouchers', 'availableVouchers'));
    }

    public function pesanan(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $activeOrders = $user->ordersAsCustomer()
            ->with(['items'])
            ->whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->latest()
            ->get();
            
        $filter = $request->query('filter', 'all'); // default semua riwayat
        $customDate = $request->query('date');
        $search = $request->query('search');

        $historyQuery = $user->ordersAsCustomer()
            ->with(['items'])
            ->whereIn('status_pesanan', ['selesai', 'dibatalkan']);

        if ($search) {
            $historyQuery->where(function($q) use ($search) {
                // Search by Order ID (exact match if numeric) or service name
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('items', function($q2) use ($search) {
                      $q2->where('layanan_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($filter === 'today') {
            $historyQuery->whereDate('updated_at', \Carbon\Carbon::today());
        } elseif ($filter === 'yesterday') {
            $historyQuery->whereDate('updated_at', \Carbon\Carbon::yesterday());
        } elseif ($filter === 'this_month') {
            $historyQuery->whereMonth('updated_at', \Carbon\Carbon::now()->month)
                         ->whereYear('updated_at', \Carbon\Carbon::now()->year);
        } elseif ($filter === 'custom' && $customDate) {
            $historyQuery->whereDate('updated_at', $customDate);
        }
        // if 'all', apply no date filters

        $historyOrders = $historyQuery->latest()->get();
            
        $activeTab = $request->query('tab', 'process');
        if ($request->has('filter')) {
            $activeTab = 'history'; // maintain history tab open when filtering
        }

        return view('dashboard.pesanan', compact('activeOrders', 'historyOrders', 'filter', 'customDate', 'activeTab'));
    }

    public function customerNota($id)
    {
        $user = Auth::user();
        $order = Order::with(['items', 'mitra', 'kurir'])->where('id', $id)->where('customer_id', $user->id)->firstOrFail();
        return view('dashboard.nota', compact('order'));
    }

    public function transaksi(\App\Models\Order $order)
    {
        // View for demo UI
        $order->load(['mitra', 'customer', 'items']);
        return view('dashboard.transaksi', compact('order'));
    }

    public function finishTransaksi(\Illuminate\Http\Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'rating_mitra' => 'required|integer|min:1|max:5',
            'ulasan_mitra' => 'nullable|string',
            'ulasan_kurir' => 'nullable|string',
        ]);

        // Finish order
        $order->update(['status_pesanan' => 'selesai']);

        // Insert rating for Mitra
        \App\Models\Rating::updateOrCreate(
            [
                'order_id' => $order->id,
                'target_id' => $order->mitra_id,
                'target_role' => 'mitra',
            ],
            [
                'customer_id' => \Illuminate\Support\Facades\Auth::id(),
                'bintang' => $request->rating_mitra,
                'ulasan' => $request->ulasan_mitra,
            ]
        );

        // Insert rating for Kurir if exists
        if ($order->kurir_id && $request->has('rating_kurir')) {
            \App\Models\Rating::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'target_id' => $order->kurir_id,
                    'target_role' => 'kurir',
                ],
                [
                    'customer_id' => \Illuminate\Support\Facades\Auth::id(),
                    'bintang' => $request->rating_kurir,
                    'ulasan' => $request->ulasan_kurir,
                ]
            );
        }

        // Award points to customer dynamically based on order
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->role === 'customer') {
            $user->increment('points', $order->poin_didapat);
        }

        return redirect()->route('pesanan')->with('success', 'Pesanan selesai! Anda mendapatkan ' . $order->poin_didapat . ' poin dan ulasan telah dikirim.');
    }

    /* ==============================
       STORE NEW ORDER (Customer)
       ============================== */
    public function storeOrder(Request $request)
    {
        $user = Auth::user();

        // Cek jam operasional
        $jam = (int) now()->timezone('Asia/Jakarta')->format('H');
        if ($jam < 7 || $jam >= 20) {
            return back()->with('error', 'Maaf, pesanan hanya bisa dibuat pada jam operasional (07.00 - 20.00 WIB).');
        }

        // Cek banned
        if ($user->pelanggaran_berat_count >= 3) {
            return back()->with('error', 'Akun Anda telah dibanned karena pelanggaran berat.');
        }

        $request->validate([
            'mitra_id'       => 'required|exists:users,id',
            'kategori'       => 'required|array|min:1',
            'kategori.*'     => 'in:pakaian,setrika,bedcover,dry_clean,sepatu,helm',
            'qty'            => 'required|array',
            'qty.*'          => 'integer|min:1',
            'metode_pembayaran' => 'required|in:cod,ewallet,qris,va_bca,va_mandiri',
        ]);

        $mitra = User::findOrFail($request->mitra_id);

        // Hitung ongkir (jika customer & mitra punya koordinat)
        $ongkirData = ['jarak_km' => 0, 'ongkir' => 8000];
        if ($user->latitude && $user->longitude && $mitra->latitude && $mitra->longitude) {
            $ongkirData = Order::hitungOngkir(
                $user->latitude, $user->longitude,
                $mitra->latitude, $mitra->longitude
            );
        }

        // Hitung subtotal items dan poin didapat
        $subtotal = 0;
        $totalPoin = 0;
        $itemsData = [];
        foreach ($request->kategori as $i => $kat) {
            $qty = $request->qty[$i] ?? 1;
            $service = \App\Models\Service::where('slug', strtolower(str_replace(' ', '_', $kat)))->orWhere('slug', $kat)->first();
            $harga = $service ? $service->harga : 0;
            $poinService = $service ? $service->poin_didapat : 0;
            
            $sub = $harga * $qty;
            $subtotal += $sub;
            $totalPoin += ($poinService * $qty);
            
            $itemsData[] = [
                'kategori'     => $kat,
                'qty'          => $qty,
                'harga_satuan' => $harga,
                'subtotal'     => $sub,
            ];
        }

        // Voucher discount
        $diskon = 0;
        if ($request->filled('voucher_id')) {
            $pivot = DB::table('user_vouchers')
                ->where('user_id', $user->id)
                ->where('voucher_id', $request->voucher_id)
                ->where('is_used', false)
                ->where('expired_at', '>', now())
                ->first();
            if ($pivot) {
                $voucher = Voucher::find($request->voucher_id);
                if ($voucher) {
                    if ($voucher->tipe === 'diskon_persen') {
                        $diskon = (int) ($subtotal * ($voucher->nilai / 100));
                    } else {
                        $diskon = $voucher->nilai;
                    }
                }
                DB::table('user_vouchers')->where('id', $pivot->id)->update(['is_used' => true]);
            }
        }

        $total = max(0, $subtotal + $ongkirData['ongkir'] - $diskon);

        $order = Order::create([
            'customer_id'       => $user->id,
            'mitra_id'          => $mitra->id,
            'status_pesanan'    => 'mencari kurir',
            'tipe_order'        => 'online',
            'subtotal_laundry'  => $subtotal,
            'biaya_ongkir'      => $ongkirData['ongkir'],
            'diskon_voucher'    => $diskon,
            'poin_didapat'      => $totalPoin,
            'total_harga'       => $total,
            'status_pembayaran' => 'belum lunas',
            'metode_pembayaran' => $request->metode_pembayaran,
            'latitude'          => $user->latitude,
            'longitude'         => $user->longitude,
            'jarak_km'          => $ongkirData['jarak_km'],
            'catatan'           => $request->catatan,
        ]);

        foreach ($itemsData as $item) {
            $order->items()->create($item);
        }

        event(new \App\Events\OrderStatusUpdated($order));

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat! Menunggu kurir...');
    }

    /* ==============================
       KURIR DASHBOARD
       ============================== */
    public function toggleKurirStatus()
    {
        $user = Auth::user();
        if ($user && $user->role === 'kurir') {
            // Jika mau offline (dari on ke off), cek pesanan aktif
            if ($user->is_working) {
                $activeOrders = \App\Models\Order::where('kurir_id', $user->id)
                    ->whereIn('status_pesanan', [
                        'menunggu konfirmasi',
                        'otw jemput',
                        'tiba di lokasi jemput',
                        'menunggu pembayaran',
                        'otw mitra',
                        'otw antar'
                    ])->count();
                    
                if ($activeOrders > 0) {
                    return back()->with('error', 'Tidak bisa menonaktifkan status kerja karena Anda masih memiliki pesanan yang sedang berjalan.');
                }
            }

            $user->update(['is_working' => !$user->is_working]);
            $status = $user->is_working ? 'Online (Siap Menerima Pesanan)' : 'Offline (Sedang Istirahat)';
            return back()->with('success', 'Status kerja Anda berhasil diubah menjadi: ' . $status);
        }
        return back();
    }
    public function kurir()
    {
        $user = Auth::user();

        // Pesanan 'mencari kurir' dari mitra cabang kurir ini
        $availableOrders = Order::with(['customer', 'mitra', 'items'])
            ->where('mitra_id', $user->mitra_id)
            ->where('status_pesanan', 'mencari kurir')
            ->latest()
            ->get();

        // Pesanan yang sedang ditangani kurir ini
        $myOrders = $user->ordersAsKurir()
            ->with(['customer', 'mitra', 'items'])
            ->whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->latest()
            ->get();

        // Rating dari pelanggan untuk kurir ini
        $ratings = \App\Models\Rating::with('customer')
            ->where('target_id', $user->id)
            ->where('target_role', 'kurir')
            ->latest()
            ->take(10)
            ->get();
            
        $averageRating = $ratings->count() > 0 ? $ratings->avg('bintang') : 5.0;

        return view('dashboard.kurir', compact('availableOrders', 'myOrders', 'ratings', 'averageRating'));
    }

    public function kurirRating()
    {
        $user = Auth::user();
        $ratings = \App\Models\Rating::with(['customer', 'order'])
            ->where('target_id', $user->id)
            ->where('target_role', 'kurir')
            ->latest()
            ->get();
            
        $averageRating = $ratings->count() > 0 ? $ratings->avg('bintang') : 5.0;
        
        return view('dashboard.kurir-rating', compact('ratings', 'averageRating'));
    }

    public function kurirInsentif()
    {
        $user = Auth::user();
        $withdrawals = $user->withdrawals()->latest()->get();
        // Asumsi ada tabel khusus komisi, atau kita bisa menggunakan $user->wallet_balance
        
        return view('dashboard.kurir-insentif', compact('user', 'withdrawals'));
    }

    public function kurirRiwayat(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->ordersAsKurir()
            ->with(['customer', 'mitra', 'items'])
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
                $query->whereDate('updated_at', \Carbon\Carbon::today());
            } elseif ($date == 'yesterday') {
                $query->whereDate('updated_at', \Carbon\Carbon::yesterday());
            } elseif ($date == 'this_month') {
                $query->whereMonth('updated_at', \Carbon\Carbon::now()->month)
                      ->whereYear('updated_at', \Carbon\Carbon::now()->year);
            } elseif ($date == 'last_month') {
                $query->whereMonth('updated_at', \Carbon\Carbon::now()->subMonth()->month)
                      ->whereYear('updated_at', \Carbon\Carbon::now()->subMonth()->year);
            }
        }
        
        $orders = $query->latest()->get();
            
        return view('dashboard.kurir-riwayat', compact('orders'));
    }

    public function kurirNota($id = null)
    {
        $user = Auth::user();
        $order = null;
        if ($id) {
            $order = Order::with(['customer', 'mitra', 'items'])->find($id);
        }
        
        // If no specific order or invalid, get the latest completed order as demo
        if (!$order) {
            $order = Order::with(['customer', 'mitra', 'items'])->where('kurir_id', $user->id)->whereIn('status_pesanan', ['selesai', 'dibatalkan'])->latest('updated_at')->first();
        }
        
        $backUrl = route('kurir.riwayat');
        return view('dashboard.nota', compact('order', 'backUrl'));
    }

    public function kurirNotifikasi()
    {
        $isDummy = session('dummy_active', false);
        $notifications = \Illuminate\Support\Facades\Auth::user()->notifications->filter(function ($notif) use ($isDummy) {
            return ($notif->data['is_dummy'] ?? false) === $isDummy;
        });
        return view('dashboard.kurir-notifikasi', compact('notifications'));
    }

    public function kurirProfil()
    {
        $user = Auth::user();
        $allMitras = User::where('role', 'mitra')->where('status_approval', 'approved')->get(['id', 'name', 'city']);
        return view('dashboard.kurir-profil', compact('user', 'allMitras'));
    }

    public function kurirPengaturan()
    {
        $user = Auth::user();
        return view('dashboard.kurir-pengaturan', compact('user'));
    }

    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only(['name', 'address', 'phone']));
        
        return back()->with('success', 'Profil berhasil diperbarui!');
    }



    /* ==============================
       MITRA DASHBOARD
       ============================== */
    public function mitra()
    {
        $user = Auth::user();

        $orders = $user->ordersAsMitra()
            ->with(['customer', 'kurir', 'items'])
            ->latest()
            ->get();

        $kurirList = $user->kurirCabang()->get();

        $saldo = $user->wallet_balance;
        $withdrawals = $user->withdrawals()->latest()->take(10)->get();

        return view('dashboard.mitra', compact('orders', 'kurirList', 'saldo', 'withdrawals'));
    }

    /* ==============================
       ADMIN DASHBOARD
       ============================== */
    public function admin()
    {
        $isDummy = session('dummy_active', false);

        $orders = Order::with(['customer', 'kurir', 'mitra'])->latest()->take(50)->get();

        $metrics = [
            'total'     => Order::count(),
            'menunggu'  => Order::where('status_pesanan', 'mencari kurir')->count(),
            'proses'    => Order::whereIn('status_pesanan', ['sedang dicuci', 'sedang dilipat'])->count(),
            'selesai'   => Order::where('status_pesanan', 'selesai')->count(),
        ];

        $mitraList = User::where('role', 'mitra')->get();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->with('mitra')->latest()->get();
        $vouchers = Voucher::latest()->get();

        // Data real untuk fallback bila dummy mati
        $realStats = [
            'mitra' => User::where('role', 'mitra')->count(),
            'kurir' => User::where('role', 'kurir')->count(),
            'hari_ini' => [
                'omzet' => Order::whereDate('created_at', today())->sum('total_harga') ?? 0,
                'transaksi' => Order::whereDate('created_at', today())->count(),
                'growthOmzet' => 0 // dummy growth for real mode for now
            ],
            'minggu_ini' => [
                'omzet' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_harga') ?? 0,
                'transaksi' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'growthOmzet' => 0
            ],
            'bulan_ini' => [
                'omzet' => Order::whereMonth('created_at', now()->month)->sum('total_harga') ?? 0,
                'transaksi' => Order::whereMonth('created_at', now()->month)->count(),
                'growthOmzet' => 0
            ],
            'topMitra' => User::where('role', 'mitra')->withSum('ordersAsMitra as omzet', 'total_harga')->orderByDesc('omzet')->take(3)->get()->map(function($m){
                return ['name' => $m->name, 'city' => 'Kota ' . ($m->city ?? 'Sidoarjo'), 'omzet' => $m->omzet ?? 0];
            })->toArray(),
            'topKurir' => User::where('role', 'kurir')->withCount(['ordersAsKurir as trip' => function($q){
                $q->where('status_pesanan', 'selesai');
            }])->orderByDesc('trip')->take(4)->get()->map(function($k){
                return ['name' => $k->name, 'rating' => 5.0, 'trip' => $k->trip ?? 0];
            })->toArray()
        ];

        return view('dashboard.admin', compact('isDummy', 'realStats', 'orders', 'metrics', 'mitraList', 'pendingWithdrawals', 'vouchers'));
    }

    /* ==============================
       DUMMY FLOW (All Roles)
       ============================== */
    public function startDummy(Request $request)
    {
        $user = Auth::user();
        
        $mitra = User::where('role', 'mitra')->first();
        if (!$mitra) return back()->with('error', 'Tidak ada mitra untuk dummy.');
        
        $kurir = User::where('role', 'kurir')->first();

        // Set dummy active for all roles
        session()->put('dummy_active', true);

        if ($user->role === 'customer') {
            Order::where('customer_id', $user->id)->where('status_pesanan', '!=', 'selesai')->delete();
            \App\Models\Chat::where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
            
            // Give 500 points for testing
            $user->update(['points' => 500]);
            
            // Ensure a voucher exists
            $voucher = \App\Models\Voucher::where('is_active', true)->first();
            if (!$voucher) {
                $voucher = \App\Models\Voucher::create([
                    'kode' => 'DUMMY10K',
                    'nama' => 'Potongan Harga Rp 10.000',
                    'tipe' => 'diskon_rupiah',
                    'nilai' => 10000,
                    'biaya_poin' => 200,
                    'kuota' => 100,
                    'terpakai' => 0,
                    'berlaku_hingga' => now()->addDays(30)->toDateString(),
                    'is_active' => true,
                ]);
            }

            // Ensure user has an unused voucher to test checkout
            if ($user->vouchers()->wherePivot('is_used', false)->count() == 0) {
                $user->vouchers()->attach($voucher->id, [
                    'is_used' => false,
                    'expired_at' => now()->addDays(30),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Populate Cart for Customer Simulation (Empty as requested)
            $dummyCart = [];
            session()->put('cart', $dummyCart);
            session()->save(); // Force save to avoid race conditions
            return back()->with('success', 'Mode Dummy diaktifkan. Keranjang dikosongkan dan 1 voucher telah ditambahkan ke saku Anda.');
        } elseif ($user->role === 'mitra') {
            Order::where('mitra_id', $user->id)->where('status_pesanan', '!=', 'selesai')->delete();
            \App\Models\Chat::where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
            // Create dummy for Mitra Dashboard
            $svc1 = \App\Models\Service::first();
            $svc2 = \App\Models\Service::skip(1)->first() ?? $svc1;

            $nama1 = $svc1 ? $svc1->nama : 'Kemeja';
            $harga1 = $svc1 ? $svc1->harga : 10000;

            $nama2 = $svc2 ? $svc2->nama : 'Celana';
            $harga2 = $svc2 ? $svc2->harga : 12000;

            $orderOffline = Order::create([
                'customer_id'       => User::where('role', 'customer')->first()->id ?? 1,
                'mitra_id'          => $user->id,
                'status_pesanan'    => 'tiba di mitra',
                'tipe_order'        => 'offline',
                'metode_pembayaran' => 'cod',
                'metode_pengambilan'=> 'diambil sendiri',
                'status_pembayaran' => 'belum lunas',
                'subtotal_laundry'  => $harga1 * 2,
                'total_harga'       => $harga1 * 2,
                'catatan'           => '[DUMMY] Pisahkan luntur ya mas',
            ]);
            \App\Models\OrderItem::create([
                'order_id' => $orderOffline->id,
                'kategori' => $nama1,
                'qty' => 2,
                'harga_satuan' => $harga1,
                'subtotal' => $harga1 * 2,
            ]);

            $orderOnline = Order::create([
                'customer_id'       => User::where('role', 'customer')->first()->id ?? 1,
                'mitra_id'          => $user->id,
                'status_pesanan'    => 'mencari kurir',
                'tipe_order'        => 'online',
                'metode_pembayaran' => 'qris',
                'status_pembayaran' => 'lunas',
                'subtotal_laundry'  => $harga2,
                'biaya_ongkir'      => 8000,
                'total_harga'       => $harga2 + 8000,
                'catatan'           => '[DUMMY] Cuci wangi dan bersih',
            ]);
            \App\Models\OrderItem::create([
                'order_id' => $orderOnline->id,
                'kategori' => $nama2,
                'qty' => 1,
                'harga_satuan' => $harga2,
                'subtotal' => $harga2,
            ]);
        } elseif ($user->role === 'kurir') {
            // Bersihkan pesanan dummy lama yang belum selesai
            Order::where('kurir_id', $user->id)->where('status_pesanan', '!=', 'selesai')->delete();
            \App\Models\Chat::where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
            
            $kurirMitraId = $user->mitra_id ?? $mitra->id;
            
            // 1. Pesanan yang ditugaskan otomatis (Otw Jemput)
            Order::create([
                'customer_id'       => User::where('role', 'customer')->first()->id ?? 1,
                'mitra_id'          => $kurirMitraId,
                'kurir_id'          => $user->id,
                'status_pesanan'    => 'otw jemput',
                'tipe_order'        => 'online',
                'metode_pembayaran' => 'cod',
                'status_pembayaran' => 'belum lunas',
                'total_harga'       => 15000,
                'biaya_ongkir'      => 8000,
                'catatan'           => '[DUMMY] Pesanan assignment Kurir',
            ]);

            // 2. Pesanan yang mencari kurir (Available untuk diambil)
            Order::create([
                'customer_id'       => User::where('role', 'customer')->orderBy('id', 'desc')->first()->id ?? 2,
                'mitra_id'          => $kurirMitraId,
                'kurir_id'          => null,
                'status_pesanan'    => 'mencari kurir',
                'tipe_order'        => 'online',
                'metode_pembayaran' => 'qris',
                'status_pembayaran' => 'lunas',
                'total_harga'       => 20000,
                'biaya_ongkir'      => 10000,
                'catatan'           => '[DUMMY] Pesanan available Kurir',
            ]);

        } elseif ($user->role === 'admin') {
            // Admin generates dummy for all
            Order::where('catatan', 'LIKE', '[DUMMY]%')->delete();
            Order::create([
                'customer_id'       => User::where('role', 'customer')->first()->id ?? 1,
                'mitra_id'          => $mitra->id,
                'kurir_id'          => $kurir->id ?? null,
                'status_pesanan'    => 'mencari kurir',
                'tipe_order'        => 'online',
                'metode_pembayaran' => 'cod',
                'status_pembayaran' => 'belum lunas',
                'total_harga'       => 25000,
                'catatan'           => '[DUMMY] Pesanan percobaan Admin',
            ]);
        }

        return back()->with('success', 'Simulasi Dummy dimulai!');
    }

    public function stopDummy(Request $request)
    {
        $user = Auth::user();
        
        // Membersihkan semua pesanan (khusus demo) berdasarkan role
        if ($user->role === 'customer') {
            Order::where('customer_id', $user->id)->delete();
            session()->forget('cart');
        } elseif ($user->role === 'mitra') {
            Order::where('mitra_id', $user->id)->delete();
        } elseif ($user->role === 'kurir') {
            Order::where('kurir_id', $user->id)->where('status_pesanan', '!=', 'selesai')->delete();
            Order::where('catatan', 'LIKE', '%[DUMMY] Pesanan available Kurir%')->delete();
            \App\Models\Chat::where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
            Order::where('catatan', 'LIKE', '[DUMMY]%')->delete();
            
            // Reset kurir's wallet balance
            $user->update(['wallet_balance' => 0]);
            
            // Delete ratings targeted to this kurir generated during dummy
            \App\Models\Rating::where('target_id', $user->id)->where('target_role', 'kurir')->delete();
        }

        session()->forget('dummy_active');

        return back()->with('success', 'Simulasi Dummy dihentikan. Tampilan dibersihkan!');
    }
}
