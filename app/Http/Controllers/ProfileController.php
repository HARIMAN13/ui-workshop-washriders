<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserAddress;

class ProfileController extends Controller
{
    public function updateCustomer(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        if ($request->filled('phone')) $user->phone = $request->phone;
        if ($request->filled('address')) $user->address = $request->address;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil dan pengaturan berhasil diperbarui!');
    }

    public function updateAdmin(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        if ($request->filled('phone')) $user->phone = $request->phone;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil admin berhasil diperbarui!');
    }

    public function updateMitra(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        if ($request->filled('phone')) $user->phone = $request->phone;
        if ($request->filled('city')) $user->city = $request->city;
        if ($request->filled('address')) $user->address = $request->address;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil toko mitra berhasil diperbarui!');
    }

    public function updateKurir(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'mitra_id' => 'nullable|exists:users,id',
            'sim_number' => 'nullable|string|max:50',
            'stnk_number' => 'nullable|string|max:50',
            'kendaraan_type' => 'nullable|string|max:50',
            'kendaraan_plate' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        if ($request->filled('phone')) $user->phone = $request->phone;
        if ($request->has('mitra_id')) $user->mitra_id = $request->mitra_id;
        if ($request->filled('sim_number')) $user->sim_number = $request->sim_number;
        if ($request->filled('stnk_number')) $user->stnk_number = $request->stnk_number;
        if ($request->filled('kendaraan_type')) $user->kendaraan_type = $request->kendaraan_type;
        if ($request->filled('kendaraan_plate')) $user->kendaraan_plate = $request->kendaraan_plate;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Informasi kurir berhasil diperbarui!');
    }

    /* ============================================
       CUSTOMER ADDRESSES
       ============================================ */

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label' => 'nullable|string|max:100',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
        ]);

        $user = Auth::user();
        
        $isFirst = $user->addresses()->count() === 0;

        $user->addresses()->create([
            'label' => $request->label,
            'contact_name' => $request->contact_name,
            'phone' => $request->phone,
            'full_address' => $request->full_address,
            'is_primary' => $isFirst ? true : false,
        ]);

        return back()->with('success', 'Alamat baru berhasil ditambahkan!');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'label' => 'nullable|string|max:100',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
        ]);

        $address->update($request->only(['label', 'contact_name', 'phone', 'full_address']));

        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    public function deleteAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        // If no primary address exists anymore, set the first one as primary
        $user = Auth::user();
        if (!$user->addresses()->where('is_primary', true)->exists()) {
            $first = $user->addresses()->first();
            if ($first) {
                $first->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Alamat berhasil dihapus!');
    }

    public function setPrimaryAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $user = Auth::user();
        $user->addresses()->update(['is_primary' => false]);
        
        $address->update(['is_primary' => true]);

        return back()->with('success', 'Alamat utama berhasil diubah!');
    }
}
