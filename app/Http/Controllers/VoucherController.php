<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    /** Customer redeem voucher with points. */
    public function redeem(Voucher $voucher)
    {
        $user = Auth::user();

        if ($user->points < $voucher->biaya_poin) {
            return back()->with('error', 'Poin Anda tidak mencukupi. Butuh ' . $voucher->biaya_poin . ' poin.');
        }

        if (!$voucher->isAvailable()) {
            return back()->with('error', 'Voucher sudah tidak tersedia.');
        }

        DB::transaction(function () use ($user, $voucher) {
            $user->decrement('points', $voucher->biaya_poin);
            $voucher->increment('terpakai');

            $user->vouchers()->attach($voucher->id, [
                'is_used'     => false,
                'redeemed_at' => now(),
                'expired_at'  => now()->addMonths(6),
            ]);
        });

        return back()->with('success', 'Voucher "' . $voucher->nama . '" berhasil ditukarkan!');
    }

    /* Admin CRUD */
    public function adminIndex()
    {
        $vouchers = Voucher::latest()->get();
        return view('dashboard.admin-voucher', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'           => 'required|unique:vouchers,kode',
            'nama'           => 'required|string',
            'tipe'           => 'required|in:diskon_rupiah,cuci_gratis,diskon_persen',
            'nilai'          => 'required|integer|min:0',
            'biaya_poin'     => 'required|integer|min:0',
            'kuota'          => 'nullable|integer|min:1',
            'berlaku_hingga' => 'required|date|after:today',
        ]);

        Voucher::create($request->all());

        return back()->with('success', 'Voucher berhasil dibuat.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }
}
