@extends('layouts.dashboard')
@section('title', 'Beranda Mitra')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-7xl mx-auto space-y-6">

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-sm font-bold shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm font-bold shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Welcome Banner --}}
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6 overflow-hidden relative">
            <div class="relative z-10">
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Halo, <span class="text-teal-600">{{ Auth::user()->name }}</span>! 👋</h1>
                <p class="text-sm md:text-base font-medium text-slate-500 mt-2">Selamat datang di Pusat Kendali Mitra. Pastikan layanan cucian hari ini berjalan lancar dan cepat.</p>
                <div class="mt-4 flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
                    <div class="flex items-center gap-2">
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Sistem Operasional Aktif</span>
                    </div>
                    
                    <div class="flex items-center gap-1.5 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-100">
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-xs font-black text-amber-600">{{ number_format(Auth::user()->avg_rating, 1) }}</span>
                        <span class="text-xs font-medium text-amber-600/70">/ 5.0 Rating Pelanggan</span>
                    </div>
                </div>
                
                <div class="mt-6 flex flex-wrap gap-3">
                    @if(in_array(Auth::id(), [1, 2, 3, 4]))
                        @if(session('dummy_active'))
                            <form action="{{ route('dummy.stop') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs uppercase font-black py-2 px-4 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                                    Hentikan Simulasi Dummy
                                </button>
                            </form>
                        @else
                            <form action="{{ route('dummy.start') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs uppercase font-black py-2 px-4 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Mulai Simulasi Transaksi (Dummy)
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
            <div class="hidden md:block relative z-10">
                <div class="w-24 h-24 bg-teal-50 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
            <!-- Decorative gradient -->
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-teal-400/10 rounded-full blur-3xl pointer-events-none"></div>
        </div>

        {{-- Shortcuts --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('chat') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-2xl shadow-sm flex items-center justify-center gap-2 font-bold transition-all group">
                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Pusat Pesan (Chat)
            </a>
            <a href="{{ route('mitra.kasir') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white p-4 rounded-2xl shadow-sm flex items-center justify-center gap-2 font-bold transition-all group">
                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Buka Kasir (POS)
            </a>
        </div>

        {{-- Quick Stats --}}
        @php
            $incomingOrdersCount = \App\Models\Order::where('mitra_id', Auth::id())->whereIn('status_pesanan', ['mencari kurir', 'otw jemput', 'tiba di lokasi'])->count();
            $washingOrdersCount = \App\Models\Order::where('mitra_id', Auth::id())->whereIn('status_pesanan', ['sedang dicuci', 'sedang dilipat'])->count();
            $waitingPickupCount = \App\Models\Order::where('mitra_id', Auth::id())->whereIn('status_pesanan', ['siap dikirim', 'otw antar'])->count();
        @endphp
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Incoming -->
            <a href="{{ route('mitra.transaksi') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md hover:border-indigo-200 transition-all group cursor-pointer">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest group-hover:text-indigo-500 transition-colors">Cucian Baru Masuk</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">{{ $incomingOrdersCount }} <span class="text-base font-medium text-slate-400">pesanan</span></p>
                </div>
            </a>
            
            <!-- In Progress -->
            <a href="{{ route('mitra.transaksi') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md hover:border-sky-200 transition-all group cursor-pointer">
                <div class="w-16 h-16 rounded-2xl bg-sky-50 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-sky-500 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest group-hover:text-sky-500 transition-colors">Sedang Diproses</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">{{ $washingOrdersCount }} <span class="text-base font-medium text-slate-400">pesanan</span></p>
                </div>
            </a>

            <!-- Waiting Pickup -->
            <a href="{{ route('mitra.transaksi') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md hover:border-amber-200 transition-all group cursor-pointer">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest group-hover:text-amber-500 transition-colors">Siap Dijemput</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">{{ $waitingPickupCount }} <span class="text-base font-medium text-slate-400">pesanan</span></p>
                </div>
            </a>
        </div>

        {{-- Alarm Darurat (Fallback Order) --}}
        @php
            // Ambil pesanan yang sudah 5 menit tidak ada kurir yang ambil (status: menunggu penugasan)
            $fallbackOrders = \App\Models\Order::with('customer')->where('mitra_id', Auth::id())->where('status_pesanan', 'menunggu penugasan')->get();
            $kurirAktif = \App\Models\User::where('role', 'kurir')->where('mitra_id', Auth::id())->where('is_working', true)->get();
        @endphp

        @if($fallbackOrders->count() > 0)
        <div class="bg-rose-50 border-2 border-rose-200 rounded-3xl p-6 md:p-8 shadow-lg shadow-rose-500/10 relative overflow-hidden animate-pulse-slow">
            <!-- Background Alert effect -->
            <div class="absolute inset-0 bg-rose-500/5 mix-blend-multiply"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row gap-6 md:items-start justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center animate-bounce">
                            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h2 class="text-xl font-black text-rose-700">Peringatan: Pesanan Gagal Bidding!</h2>
                    </div>
                    <p class="text-sm font-medium text-rose-600 mb-6 max-w-2xl">Ada pesanan yang telah melewati batas waktu 5 menit tanpa ada kurir yang mengambil. Segera tugaskan pesanan ini secara manual kepada kurir yang sedang aktif di lapangan.</p>
                    
                    <div class="space-y-4 w-full">
                        @foreach($fallbackOrders as $order)
                        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-rose-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-black text-slate-800">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} — {{ $order->pickup_name ?? $order->customer->name ?? 'Pelanggan' }}</p>
                                <p class="text-xs font-medium text-slate-500 mt-1 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    {{ $order->pickup_address ?? $order->customer->address ?? 'Alamat tidak terdata' }}
                                </p>
                            </div>
                            
                            <form action="{{ route('mitra.orders.assign', $order) }}" method="POST" class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                                @csrf
                                <select name="kurir_id" class="w-full sm:w-64 border-2 border-slate-100 rounded-xl px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-2 focus:ring-rose-200 outline-none font-bold text-slate-700 transition-colors" required>
                                    <option value="">-- Pilih Kurir Online --</option>
                                    @foreach($kurirAktif as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }} (Standby)</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-extrabold px-6 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg text-sm whitespace-nowrap">
                                    Pilihkan Kurir
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
