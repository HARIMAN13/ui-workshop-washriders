<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function notifikasi()
    {
        $isDummy = session('dummy_active', false);
        $notifications = \Illuminate\Support\Facades\Auth::user()->notifications->filter(function ($notif) use ($isDummy) {
            return ($notif->data['is_dummy'] ?? false) === $isDummy;
        });
        return view('dashboard.admin-notifikasi', compact('notifications'));
    }

    public function readAllNotifikasi()
    {
        \Illuminate\Support\Facades\Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function mitra()
    {
        $isDummy = session('dummy_active', false);
        
        // Data real dari database (jika dummy mati maka ini yang dipakai)
        $realMitras = User::where('role', 'mitra')
            ->withCount(['ordersAsMitra as total_orders'])
            ->withSum('ordersAsMitra as total_omzet', 'total_harga')
            ->get()
            ->map(function ($mitra) {
                // Menghitung jumlah kurir yang terikat dengan mitra (jika ada relasi)
                // Sementara kurir mungkin tidak terikat langsung di table users, tapi kita bisa hitung dari order jika perlu.
                // Atau anggap jumlah kurir global untuk contoh ini, karena kurir_id di order.
                $kurirCount = User::where('role', 'kurir')->count(); // Disederhanakan untuk contoh nyata, atau mitra tidak punya bawahan kurir langsung

                return [
                    'id' => $mitra->id,
                    'name' => $mitra->name,
                    'owner' => explode(' ', $mitra->name)[0],
                    'city' => $mitra->city ?? 'Belum Diatur',
                    'address' => $mitra->address ?? '-',
                    'ktp_photo' => $mitra->ktp_photo,
                    'stand_photo' => $mitra->stand_photo,
                    'phone' => $mitra->phone,
                    'kurir' => $kurirCount,
                    'omzet' => $mitra->total_omzet ?? 0,
                    'rating' => 5.0,
                    'status' => $mitra->status_approval === 'pending' ? 'menunggu_acc' : ($mitra->is_active ? 'aktif' : 'suspend'),
                ];
            });

        return view('dashboard.admin-mitra', compact('isDummy', 'realMitras'));
    }

    public function kurir()
    {
        $isDummy = session('dummy_active', false);

        $allMitras = User::where('role', 'mitra')->where('status_approval', 'approved')->get(['id', 'name', 'city']);

        $realKurirs = User::where('role', 'kurir')
            ->with(['mitraCabangOwner'])
            ->withCount(['ordersAsKurir as total_trips' => function($q) {
                $q->where('status_pesanan', 'selesai');
            }])
            ->get()
            ->map(function ($kurir) {
                return [
                    'id' => $kurir->id,
                    'name' => $kurir->name,
                    'nik' => 'NIK: ' . rand(1000000000000000, 9999999999999999),
                    'mitra_id' => $kurir->mitra_id,
                    'cabang' => $kurir->mitraCabangOwner ? $kurir->mitraCabangOwner->name : 'Cabang Tidak Diketahui',
                    'sim_number' => $kurir->sim_number ?? '-',
                    'stnk_number' => $kurir->stnk_number ?? '-',
                    'kendaraan_type' => $kurir->kendaraan_type ?? '-',
                    'kendaraan_plate' => $kurir->kendaraan_plate ?? '-',
                    'ktp_photo' => $kurir->ktp_photo,
                    'sim_photo' => $kurir->sim_photo,
                    'phone' => $kurir->phone,
                    'trip' => $kurir->total_trips ?? 0,
                    'rating' => 5.0,
                    'status' => $kurir->status_approval === 'pending' ? 'menunggu_acc' : ($kurir->is_active ? 'aktif' : 'suspend'),
                ];
            });

        return view('dashboard.admin-kurir', compact('isDummy', 'realKurirs', 'allMitras'));
    }

    public function pelanggan()
    {
        $isDummy = session('dummy_active', false);

        $realPelanggans = User::where('role', 'customer')
            ->withCount('ordersAsCustomer as total_orders')
            ->withSum('ordersAsCustomer as total_spend', 'total_harga')
            ->get()
            ->map(function ($pelanggan) {
                return [
                    'id' => $pelanggan->id,
                    'name' => $pelanggan->name,
                    'email' => $pelanggan->email,
                    'phone' => $pelanggan->phone ?? '-',
                    'total_orders' => $pelanggan->total_orders ?? 0,
                    'total_spend' => $pelanggan->total_spend ?? 0,
                    'status' => $pelanggan->pelanggaran_berat_count >= 3 ? 'suspend' : 'aktif',
                    'join_date' => $pelanggan->created_at->format('d M Y')
                ];
            });

        return view('dashboard.admin-pelanggan', compact('isDummy', 'realPelanggans'));
    }

    public function laporan()
    {
        $isDummy = session('dummy_active', false);

        // Calculate real stats
        $realLabaBersih = Order::where('status_pesanan', 'selesai')->sum(DB::raw('total_harga * 0.10')); // Contoh: 10% laba untuk admin dari total order
        
        // Fee aplikasi kurir: 1000 per trip (berdasarkan order online dg kurir yang selesai)
        $realFeeKurir = Order::where('status_pesanan', 'selesai')->whereNotNull('kurir_id')->count() * 1000;
        
        $totalLaba = $realLabaBersih + $realFeeKurir;

        $realStats = [
            'total_laba' => (int) $totalLaba,
            'potongan_mitra' => (int) $realLabaBersih,
            'fee_kurir' => (int) $realFeeKurir,
        ];

        return view('dashboard.admin-laporan', compact('isDummy', 'realStats'));
    }

    public function approveUser(User $user)
    {
        $user->update([
            'status_approval' => 'approved',
            'is_active' => true
        ]);
        return response()->json(['success' => true]);
    }

    public function toggleSuspendUser(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);
        return response()->json(['success' => true, 'is_active' => $user->is_active]);
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return response()->json(['success' => true]);
    }

    public function updateCabang(Request $request, $id)
    {
        $kurir = User::findOrFail($id);
        if ($kurir->role !== 'kurir') {
            return response()->json(['success' => false, 'message' => 'User is not a kurir'], 400);
        }

        $request->validate([
            'mitra_id' => 'nullable|exists:users,id'
        ]);

        $kurir->mitra_id = $request->mitra_id;
        $kurir->save();

        return response()->json(['success' => true]);
    }
}
