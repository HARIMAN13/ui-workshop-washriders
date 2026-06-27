@extends('layouts.dashboard')
@section('title', 'Insentif & Saldo Kurir')

@section('content')
<div class="p-6 w-full pb-24 h-[calc(100vh-64px)] overflow-y-auto">
    <!-- Header Page -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Insentif & Saldo</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Kelola pendapatan dan komisi harian Anda</p>
        </div>
    </div>

    <!-- Error/Success Alerts -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl text-sm font-bold flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 text-red-600 border border-red-100 rounded-xl text-sm font-bold flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Saldo Card -->
        <div class="md:col-span-2 bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-lg shadow-slate-900/20">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-white opacity-5 rounded-full blur-2xl"></div>
            <div class="absolute right-0 bottom-0 w-32 h-32 bg-teal-500 opacity-20 rounded-tl-full blur-2xl"></div>
            
            <p class="text-slate-400 font-bold text-sm tracking-widest uppercase mb-2 relative z-10 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Total Saldo Tersedia
            </p>
            <h2 class="text-4xl sm:text-5xl font-black tracking-tight mb-8 relative z-10">Rp {{ number_format($user->wallet_balance ?? 0, 0, ',', '.') }}</h2>
            
            <div class="flex gap-3 relative z-10">
                <button class="bg-emerald-500 hover:bg-emerald-400 text-white font-bold py-2.5 px-6 rounded-xl transition-colors shadow-lg shadow-emerald-500/30 text-sm">Tarik Saldo</button>
                <button class="bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold py-2.5 px-6 rounded-xl transition-colors border border-white/10 text-sm">Riwayat Mutasi</button>
            </div>
        </div>

        <!-- Info Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 flex flex-col justify-center shadow-sm">
            <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-slate-800 font-bold text-base mb-1">Skema Insentif</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Anda mendapatkan komisi sebesar <strong>50%</strong> dari setiap biaya ongkos kirim pesanan yang berhasil diselesaikan.</p>
        </div>
    </div>

    <!-- Withdrawal History -->
    <h3 class="text-base font-black text-slate-800 mb-4">Riwayat Penarikan Dana</h3>
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        @if($withdrawals->isEmpty())
            <div class="text-center p-10">
                <div class="w-16 h-16 mx-auto bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-3 border border-slate-100">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <p class="text-sm font-bold text-slate-500">Belum ada riwayat penarikan.</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($withdrawals as $w)
                    <div class="p-5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-800">Penarikan Saldo</p>
                                <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $w->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-800">- Rp {{ number_format($w->jumlah, 0, ',', '.') }}</p>
                            @if($w->status === 'pending')
                                <span class="inline-block mt-1 px-2 py-0.5 bg-amber-50 text-amber-600 rounded text-[10px] font-bold uppercase tracking-wider border border-amber-100">Menunggu</span>
                            @elseif($w->status === 'sukses')
                                <span class="inline-block mt-1 px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[10px] font-bold uppercase tracking-wider border border-emerald-100">Sukses</span>
                            @else
                                <span class="inline-block mt-1 px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold uppercase tracking-wider border border-red-100">{{ $w->status }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
