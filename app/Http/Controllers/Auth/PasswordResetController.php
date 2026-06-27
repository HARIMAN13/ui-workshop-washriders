<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // 1. Tampilkan form untuk memasukkan email
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Proses email dan buat token reset
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Email ini tidak terdaftar di sistem kami.'
        ]);

        $token = Str::random(64);

        // Simpan token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );

        // Simulasi pengiriman email (karena tidak ada layanan email sungguhan saat ini)
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);
        
        return back()->with('simulated_reset_link', $resetUrl)
                     ->with('success', 'Simulasi: Link reset password berhasil dibuat!');
    }

    // 3. Tampilkan form reset password
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    // 4. Proses update password
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Cek token di database
        $record = DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->token)
                    ->first();

        if (!$record) {
            return back()->withInput($request->only('email'))
                         ->withErrors(['email' => 'Token reset password tidak valid atau sudah digunakan.']);
        }

        // Cek kedaluwarsa (misal 60 menit)
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->diffInMinutes(Carbon::now()) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withInput($request->only('email'))
                         ->withErrors(['email' => 'Token reset password sudah kedaluwarsa.']);
        }

        // Update password pengguna
        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password Anda telah berhasil diubah! Silakan masuk dengan password baru.');
    }
}
