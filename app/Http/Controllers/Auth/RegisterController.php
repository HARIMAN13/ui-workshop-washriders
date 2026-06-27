<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $mitras = User::where('role', 'mitra')
                      ->where('status_approval', 'approved')
                      ->get(['id', 'name', 'city']);
        return view('auth.register', compact('mitras'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:customer,mitra,kurir'],
            'ktp_photo' => ['required_if:role,mitra,kurir', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'stand_photo' => ['required_if:role,mitra', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'sim_photo' => ['required_if:role,kurir', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'mitra_id' => ['required_if:role,kurir', 'nullable', 'exists:users,id'],
            'city' => ['required_if:role,mitra', 'nullable', 'string', 'max:255'],
            'address' => ['required_if:role,mitra', 'nullable', 'string'],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ];

        if ($request->role === 'kurir') {
            $userData['mitra_id'] = $request->mitra_id;
        }

        if ($request->role === 'mitra') {
            $userData['city'] = $request->city;
            $userData['address'] = $request->address;
        }

        // Status for customer is 'approved' by default, and they are immediately logged in.
        // For 'mitra' and 'kurir', status is 'pending' and they need admin approval.
        if ($request->role === 'customer') {
            $userData['status_approval'] = 'approved';
            
            // For customers, generate a random member_code if needed
            $userData['member_code'] = 'WR-' . strtoupper(substr(uniqid(), -6));
            $userData['points'] = 500;
        } else {
            $userData['status_approval'] = 'pending';
        }

        // Handle file uploads
        if ($request->hasFile('ktp_photo')) {
            $userData['ktp_photo'] = $request->file('ktp_photo')->store('registrations/ktp', 'public');
        }

        if ($request->hasFile('stand_photo') && $request->role === 'mitra') {
            $userData['stand_photo'] = $request->file('stand_photo')->store('registrations/stand', 'public');
        }

        if ($request->hasFile('sim_photo') && $request->role === 'kurir') {
            $userData['sim_photo'] = $request->file('sim_photo')->store('registrations/sim', 'public');
        }

        $user = User::create($userData);

        if ($request->role === 'customer') {
            Auth::login($user);
            return redirect(route('dashboard'));
        }

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil! Akun Anda sedang ditinjau oleh Admin. Silakan tunggu pemberitahuan selanjutnya.');
    }
}
