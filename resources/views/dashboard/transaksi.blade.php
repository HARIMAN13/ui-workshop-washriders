@extends('layouts.dashboard')
@section('title', 'Detail Transaksi')

@section('content')
<div class="flex-1 overflow-y-auto bg-slate-50 relative pb-28" x-data="transaksiApp()" x-cloak>
    
    <!-- HEADER -->
    <div class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm flex items-center justify-between p-4">
        <div class="flex items-center">
            <a href="{{ url('/dashboard') }}" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 ml-2">Detail Transaksi</h1>
        </div>
        
        <!-- DEMO BYPASS TOGGLE -->
        @if(in_array(Auth::user()->email, ['customer@washriders.com', 'admin@washriders.com']))
        <button @click="state = 'tracking'; simulateTracking();" class="bg-violet-100 hover:bg-violet-200 text-violet-700 px-3 py-1.5 rounded-full text-[10px] font-black tracking-widest uppercase flex items-center gap-1 transition-colors border border-violet-200">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Simulasi Demo
        </button>
        @endif
    </div>

    <!-- ===== 1. MENCARI KURIR ===== -->
    <div x-show="state === 'mencari'" x-transition class="flex flex-col items-center justify-center min-h-[80vh] p-6 text-center">
        <!-- Maskot Loading -->
        <div class="relative w-48 h-48 mb-8">
            <img src="{{ asset('images/hero-rider.png') }}" onerror="this.src='{{ asset('images/layanan/helm.png') }}'" class="w-full h-full object-contain relative z-10 drop-shadow-xl animate-bounce" style="animation-duration: 2s;" alt="Mencari">
            <!-- Pulsing Circle -->
            <div class="absolute inset-0 bg-teal-500/20 rounded-full animate-ping" style="animation-duration: 1.5s;"></div>
            <div class="absolute inset-4 bg-teal-500/30 rounded-full animate-ping" style="animation-duration: 2s; animation-delay: 0.5s;"></div>
        </div>
        
        <div class="bg-slate-800 text-white p-6 rounded-3xl w-full max-w-sm shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="font-extrabold text-lg mb-2 flex items-center justify-center gap-2">
                    <div class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    Berhasil membuat pesanan.
                </h3>
                <p class="text-slate-300 text-sm mb-6 flex items-center justify-center gap-2">
                    Menunggu mendapatkan kurir 
                    <svg class="w-4 h-4 animate-spin text-teal-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                </p>
                <form action="{{ route('orders.cancel', $order->id ?? 0) }}" method="POST" id="cancelForm">
                    @csrf
                    <input type="hidden" name="alasan_batal" id="alasan_batal_input" value="">
                    <button type="button" onclick="cancelOrderPrompt()" class="w-full py-3.5 bg-rose-500 hover:bg-rose-600 font-bold rounded-xl transition-colors shadow-lg">
                        Batalkan Pesanan
                    </button>
                </form>
                <script>
                function cancelOrderPrompt() {
                    let reason = prompt('Tuliskan alasan pembatalan (wajib diisi):');
                    if (reason && reason.trim() !== '') {
                        document.getElementById('alasan_batal_input').value = reason.trim();
                        document.getElementById('cancelForm').submit();
                    } else if (reason !== null) {
                        alert('Alasan pembatalan wajib diisi!');
                    }
                }
                </script>
            </div>
            <!-- Glow background -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/20 rounded-full blur-2xl"></div>
        </div>

        <!-- SIMULASI TOMBOL (HANYA UNTUK DEV) -->
        @if(in_array(Auth::user()->email, ['customer@washriders.com', 'admin@washriders.com']))
        <button @click="state = 'tracking'; simulateTracking();" class="mt-8 text-xs font-bold text-slate-400 underline decoration-dashed hover:text-teal-600">Simulasi: Kurir Ditemukan</button>
        @endif
    </div>


    <!-- ===== 2. TRACKING & SELESAI ===== -->
    <div x-show="state === 'tracking' || state === 'selesai'" x-transition class="relative">
        
        <!-- MAP AREA -->
        <div class="relative h-[35vh] min-h-[280px] bg-slate-200 overflow-hidden w-full" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M54.627 0l.83.83v58.34h-58.34v-58.34h57.51zm-51.51 6.83l.83-.83h48.34l-.83.83v48.34l-.83.83h-48.34l.83-.83v-48.34z\' fill=\'%2394a3b8\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'/%3E%3C/svg%3E'); background-color: #f1f5f9;">
            <!-- Dummy Roads (SVG lines) -->
            <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" preserveAspectRatio="none"><path d="M0 50 Q 150 150 400 100 T 800 200" stroke="#0f172a" stroke-width="8" fill="none"/><path d="M200 0 L 200 800" stroke="#0f172a" stroke-width="6" fill="none"/></svg>
            
            <div class="absolute inset-0 pointer-events-none w-full max-w-2xl mx-auto">
                <!-- Lokasi Anda Pin -->
                <div class="absolute bottom-12 left-10 sm:left-20 flex flex-col items-center">
                    <div class="bg-slate-800 text-white text-[10px] font-bold px-2 py-1 rounded shadow-md mb-1">Lokasi Anda</div>
                    <div class="w-4 h-4 bg-emerald-500 border-2 border-white rounded-full shadow-lg"></div>
                </div>

                <!-- Lokasi Kurir Pin (Animated) -->
                <div class="absolute flex flex-col items-center transition-all duration-[2000ms] ease-linear" 
                     :class="driverPosition">
                    <div class="bg-teal-600 text-white text-[10px] font-bold px-2 py-1 rounded shadow-md mb-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Kurir
                    </div>
                    <div class="relative">
                        <div class="w-6 h-6 bg-blue-500 border-2 border-white rounded-full shadow-lg relative z-10 flex items-center justify-center">
                            <div class="w-2 h-2 bg-white rounded-full"></div>
                        </div>
                        <!-- Radar wave -->
                        <div class="absolute inset-0 bg-blue-500 rounded-full animate-ping opacity-75"></div>
                    </div>
                </div>
            </div>
            
            <div class="absolute bottom-16 right-0 left-0 text-center pointer-events-none z-10">
                <div class="bg-white px-5 py-2 rounded-full shadow-lg border border-slate-200 text-sm font-bold text-slate-700 inline-flex items-center gap-2 pointer-events-auto">
                    <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                    Est. 12 menit lagi tiba
                </div>
            </div>

            <div class="absolute bottom-5 right-0 left-0 text-center pointer-events-none">
                <span class="bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full text-xs font-bold text-slate-600 shadow-sm border border-slate-200 inline-block pointer-events-auto shadow-lg">
                    📍 {{ $order->customer->addresses->where('is_primary', true)->first()->full_address ?? ($order->customer->addresses->first()->full_address ?? 'Lokasi Anda') }}
                </span>
            </div>
        </div>

        <!-- CONTENT DETAIL -->
        <div class="relative z-20 -mt-6 max-w-2xl mx-auto px-4 sm:px-6 space-y-4">
            
            <!-- KURIR CARD -->
            <div class="bg-white rounded-2xl p-5 shadow-[0_-8px_30px_rgba(0,0,0,0.08)] border border-slate-100 flex items-center gap-4 relative">
                <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center border border-slate-200 overflow-hidden shrink-0 relative">
                    <img src="{{ asset('images/hero-rider.png') }}" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/layanan/helm.png') }}'">
                    <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>
                @php
                    $fallbackKurir = \App\Models\User::where('role', 'kurir')->first();
                    $kurirUser = $order->kurir ?? $fallbackKurir;
                    $kurirName = $kurirUser->name ?? 'Kurir';
                    $kurirId = $kurirUser->id ?? 'null';
                    $kurirAvgRating = $kurirUser ? number_format($kurirUser->avg_rating, 1) : '0.0';
                    $yearsOfWork = $kurirUser ? max(1, $kurirUser->created_at->diffInYears(now())) : 1;
                    $customersCount = $kurirUser ? $kurirUser->ordersAsKurir()->distinct('customer_id')->count() : 0;
                @endphp
                <div class="flex-1 min-w-0">
                    <h3 class="font-extrabold text-slate-800 leading-tight">{{ explode(' ', $kurirName)[0] }}</h3>
                    <p class="text-xs text-slate-500">WashRiders Kurir</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="tel:08123456789" class="w-10 h-10 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-100 hover:text-teal-600 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1.02 1.02 0 00-1.02.24l-2.2 2.2a15.045 15.045 0 01-6.59-6.59l2.2-2.21a.96.96 0 00.25-1A11.36 11.36 0 018.5 4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.5c0-.55-.45-1-1-1zM19 12h2a9 9 0 00-9-9v2c3.87 0 7 3.13 7 7zm-4 0h2c0-2.76-2.24-5-5-5v2c1.66 0 3 1.34 3 3z"/></svg>
                    </a>
                    <button @click="openChat('kurir', '{{ $kurirName }}', {{ $kurirId }})" class="w-10 h-10 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 hover:bg-teal-100 transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </button>
                </div>
            </div>
            
            <!-- KURIR STATS (Below card) -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 grid grid-cols-3 divide-x divide-slate-100 text-center">
                <div>
                    <div class="flex items-center justify-center gap-1.5 text-slate-800 font-extrabold text-sm"><svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> {{ $yearsOfWork }}+</div>
                    <p class="text-[10px] text-slate-500 font-bold mt-1 uppercase tracking-wider">Year of Work</p>
                </div>
                <div>
                    <div class="flex items-center justify-center gap-1.5 text-slate-800 font-extrabold text-sm"><svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg> {{ $customersCount > 0 ? $customersCount : 0 }}</div>
                    <p class="text-[10px] text-slate-500 font-bold mt-1 uppercase tracking-wider">Customers</p>
                </div>
                <div>
                    <div class="flex items-center justify-center gap-1.5 text-slate-800 font-extrabold text-sm"><svg class="w-4 h-4 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> {{ $kurirAvgRating }}</div>
                    <p class="text-[10px] text-slate-500 font-bold mt-1 uppercase tracking-wider">Rating</p>
                </div>
            </div>

            <!-- STATUS PESANAN -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 space-y-4">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs text-slate-500 font-bold mb-0.5">Status Pesanan</p>
                        <p class="text-[10px] text-slate-400">Kode Pesanan</p>
                    </div>
                    <div class="text-right flex flex-col items-end">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold max-w-[200px] truncate transition-colors duration-500" 
                              :class="state === 'selesai' ? 'bg-blue-100 text-blue-600' : 'bg-teal-50 text-teal-700'" x-text="trackingStatus"></span>
                        <p class="text-xs text-slate-800 font-bold mt-1.5">#{{ $order->id }}</p>
                    </div>
                </div>

                <!-- Alamat Penjemputan -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0 border border-slate-100 mt-0.5">
                        <span class="text-sm">📍</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800">{{ $order->customer->name ?? 'Customer' }} | {{ $order->customer->phone ?? '-' }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $order->customer->addresses->where('is_primary', true)->first()->full_address ?? ($order->customer->addresses->first()->full_address ?? 'Alamat tidak ditemukan') }}</p>
                        <button class="text-[10px] text-teal-600 font-bold mt-1 hover:underline">(detail)</button>
                    </div>
                </div>

                <!-- Mitra -->
                <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="flex-1">
                        <h4 class="font-bold text-sm text-slate-800">{{ $order->mitra->name ?? 'Mitra Laundry' }} <span class="text-xs font-normal text-slate-500">{{ number_format($order->jarak_km ?? 0, 1, ',', '.') }} km</span></h4>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:text-teal-600 transition-colors shadow-sm"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1.02 1.02 0 00-1.02.24l-2.2 2.2a15.045 15.045 0 01-6.59-6.59l2.2-2.21a.96.96 0 00.25-1A11.36 11.36 0 018.5 4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.5c0-.55-.45-1-1-1zM19 12h2a9 9 0 00-9-9v2c3.87 0 7 3.13 7 7zm-4 0h2c0-2.76-2.24-5-5-5v2c1.66 0 3 1.34 3 3z"/></svg></button>
                        <button @click="openChat('mitra', '{{ $order->mitra->name ?? 'Mitra' }}', {{ $order->mitra_id ?? 'null' }})" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:text-teal-600 transition-colors shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></button>
                    </div>
                </div>

                <!-- Items -->
                <div class="space-y-4 pt-2">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center shrink-0 p-1.5">
                            <img src="{{ asset('images/layanan/pakaian.png') }}" class="w-full h-full object-contain" alt="{{ $item->kategori }}">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-sm text-slate-800">{{ ucwords(str_replace('_', ' ', $item->kategori)) }}</h4>
                                @if($item->ukuran)
                                    <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded uppercase tracking-wider">{{ $item->ukuran }}</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-800 font-bold mt-1">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-sm font-black text-slate-600">{{ $item->qty }}x</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- RINCIAN PEMBAYARAN -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 space-y-3 text-sm">
                <h3 class="font-bold text-slate-800 mb-2 border-b border-slate-100 pb-3">Rincian Pembayaran</h3>
                
                <div class="flex justify-between text-slate-500">
                    <span>Metode Pembayaran</span><span class="font-bold text-slate-700 uppercase">{{ str_replace('_', ' ', $order->metode_pembayaran ?? 'CASH') }}</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Subtotal Pesanan</span><span class="font-bold text-slate-700">Rp {{ number_format($order->subtotal_laundry ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Biaya Pengiriman</span><span class="font-bold text-slate-700">Rp {{ number_format($order->biaya_ongkir ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-emerald-600">
                    <span>Voucher</span><span class="font-bold">-Rp {{ number_format($order->diskon_voucher ?? 0, 0, ',', '.') }}</span>
                </div>
                
                <div class="border-t border-slate-100 pt-3 mt-3 flex justify-between items-center">
                    <span class="font-extrabold text-slate-800">Total Pembayaran</span>
                    <span class="font-black text-teal-600 text-lg">Rp {{ number_format($order->total_harga ?? 0, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between items-center mt-2 bg-orange-50 px-3 py-2 rounded-lg border border-orange-100">
                    <span class="font-bold text-orange-600 text-xs flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Poin Didapat
                    </span>
                    <span class="font-black text-orange-600 text-sm">+{{ $order->poin_didapat ?? 50 }} Poin</span>
                </div>

                <!-- Timestamps appear only when done -->
                <div x-show="state === 'selesai'" class="border-t border-slate-100 pt-4 mt-4 space-y-2 text-[10px] text-slate-500 font-medium">
                    <div class="flex justify-between"><span>Waktu Pemesanan</span><span class="text-slate-700">16-06-2026 14:35</span></div>
                    <div class="flex justify-between"><span>Waktu Pembayaran</span><span class="text-slate-700">16-06-2026 14:40</span></div>
                    <div class="flex justify-between"><span>Waktu Pengambilan</span><span class="text-slate-700">16-06-2026 14:55</span></div>
                    <div class="flex justify-between"><span>Waktu Pesanan Selesai</span><span class="text-slate-700">16-06-2026 18:00</span></div>
                </div>
            </div>

        </div>
    </div>

    <!-- ==========================================
         STICKY FOOTER ACTIONS
         ========================================== -->
    <!-- Action for 'tracking' but NOT paid -->
    <div x-show="state === 'tracking' && !isPaid" x-transition class="fixed bottom-0 left-0 lg:left-64 right-0 bg-white border-t border-slate-200 px-6 py-4 z-40 shadow-[0_-4px_10px_rgba(0,0,0,0.02)] flex justify-center">
        <div class="max-w-2xl w-full flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Total</p>
                <p class="font-black text-xl text-slate-900 leading-none">Rp {{ number_format($order->total_harga ?? 0, 0, ',', '.') }}</p>
            </div>
            <button @click="prosesBayar()" class="px-10 py-3.5 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-extrabold rounded-xl shadow-lg shadow-teal-500/30 transition-all hover:-translate-y-0.5">
                Bayar
            </button>
        </div>
    </div>

    <!-- Action for 'selesai' -->
    <div x-show="state === 'selesai'" x-transition class="fixed bottom-0 left-0 lg:left-64 right-0 bg-white border-t border-slate-200 px-6 py-4 z-40 shadow-[0_-4px_10px_rgba(0,0,0,0.02)] flex justify-center">
        <div class="max-w-2xl w-full flex items-center gap-4">
            @if(in_array($order->status_pesanan ?? '', ['dibatalkan']))
                <a href="{{ route('pesanan') }}" class="w-full py-3.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold rounded-xl text-center shadow-sm transition-all text-sm block">
                    Pesanan Dibatalkan - Kembali ke Riwayat
                </a>
            @else
                <button @click="showRatingModal = true" class="w-full py-3.5 bg-blue-500 hover:bg-blue-600 text-white font-extrabold rounded-xl text-center shadow-lg shadow-blue-500/30 transition-all text-sm">
                    Selesaikan Pesanan & Beri Ulasan
                </button>
            @endif
        </div>
    </div>


    <!-- ==========================================
         MODALS & OVERLAYS
         ========================================== -->
    
    <!-- Payment Overlay Modal -->
    <div x-show="showPaymentModal" class="fixed inset-0 z-[100] flex items-center justify-center p-6" style="display: none;">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" x-show="showPaymentModal" x-transition.opacity></div>
        
        <!-- Loading State -->
        <div x-show="paymentStatus === 'loading'" class="bg-slate-800 text-white rounded-3xl p-8 max-w-sm w-full text-center relative z-10 shadow-2xl"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="scale-90 opacity-0" x-transition:enter-end="scale-100 opacity-100">
            <h3 class="font-extrabold text-lg mb-2 leading-snug">Menunggu Kurir Mengkonfirmasi Laundry Anda</h3>
            <div class="my-10 flex justify-center relative">
                <!-- Spinner -->
                <svg class="w-16 h-16 text-teal-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
            </div>
            <button @click="showPaymentModal = false; paymentStatus = 'none'" class="w-full py-3 border border-slate-600 rounded-xl font-bold hover:bg-slate-700 transition-colors">
                Kembali
            </button>
        </div>

        <!-- Success State -->
        <div x-show="paymentStatus === 'success'" class="bg-white text-slate-800 rounded-3xl p-8 pb-10 max-w-sm w-full text-center relative z-10 shadow-2xl"
             x-transition:enter="ease-out duration-500 delay-100" x-transition:enter-start="scale-50 opacity-0" x-transition:enter-end="scale-100 opacity-100">
            <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
            <h3 class="font-extrabold text-2xl mb-1">Payment Successful</h3>
            <p class="font-black text-slate-800 text-3xl mb-8">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
            <button @click="tutupPaymentSukses()" class="w-full py-3.5 bg-blue-500 hover:bg-blue-600 text-white font-extrabold rounded-xl shadow-md transition-colors">
                Selesai
            </button>
        </div>
    </div>

    <!-- RATING MODAL -->
        <div x-show="showRatingModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showRatingModal = false"></div>
            
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm relative z-10 overflow-hidden transform transition-all border border-slate-100" @click.stop>
                <div class="px-5 py-6 text-center relative">
                    <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-amber-50 to-white/0 pointer-events-none"></div>
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3 relative shadow-sm border border-amber-200">
                        <span class="text-4xl relative z-10 leading-none">⭐</span>
                    </div>
                    <h3 class="font-black text-slate-800 text-xl mb-1">Nilai Pengalamanmu!</h3>
                    <p class="text-sm text-slate-500 font-medium leading-tight">Seberapa puas Anda dengan pelayanan WashRiders?</p>
                    
                    <div class="mt-4 mb-3">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kualitas Cucian (Mitra)</p>
                        <div class="flex justify-center gap-2 mb-2">
                            <template x-for="i in 5">
                                <button type="button" @click="ratingMitra = i" class="text-3xl transition-all hover:scale-110 focus:outline-none" :class="ratingMitra >= i ? 'grayscale-0' : 'grayscale opacity-30'">⭐</button>
                            </template>
                        </div>
                        <textarea x-model="ulasanMitra" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all resize-none placeholder:text-slate-400 font-medium" rows="1" placeholder="Ulasan untuk mitra..."></textarea>
                    </div>

                    <div class="mb-4">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Pelayanan Kurir</p>
                        <div class="flex justify-center gap-2 mb-2">
                            <template x-for="i in 5">
                                <button type="button" @click="ratingKurir = i" class="text-3xl transition-all hover:scale-110 focus:outline-none" :class="ratingKurir >= i ? 'grayscale-0' : 'grayscale opacity-30'">⭐</button>
                            </template>
                        </div>
                        <textarea x-model="ulasanKurir" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all resize-none placeholder:text-slate-400 font-medium" rows="1" placeholder="Ulasan untuk kurir..."></textarea>
                    </div>

                    <form action="{{ route('transaksi.finish', $order->id ?? 0) }}" method="POST">
                        @csrf
                        <input type="hidden" name="rating_mitra" :value="ratingMitra">
                        <input type="hidden" name="rating_kurir" :value="ratingKurir">
                        <input type="hidden" name="ulasan_mitra" :value="ulasanMitra">
                        <input type="hidden" name="ulasan_kurir" :value="ulasanKurir">
                        
                        <button type="submit" 
                                class="w-full mt-4 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-amber-950 font-extrabold py-3.5 rounded-xl shadow-lg shadow-amber-500/30 transition-all active:scale-[0.98]" 
                                :disabled="ratingMitra === 0 || ratingKurir === 0" 
                                :class="(ratingMitra === 0 || ratingKurir === 0) ? 'opacity-50 cursor-not-allowed' : ''">
                            SELESAI & KIRIM PENILAIAN
                        </button>
                        <p x-show="ratingMitra === 0 || ratingKurir === 0" class="text-xs text-red-500 mt-2 font-bold text-center">Silakan beri bintang minimal 1 untuk Mitra dan Kurir terlebih dahulu.</p>
                    </form>
                </div>
            </div>
        </div>

        <!-- CONTEXTUAL CHAT MODAL -->
        <div x-show="chatModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center sm:p-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="chatModal = false"></div>
            
            <div class="bg-slate-50 sm:rounded-3xl shadow-2xl w-full h-full sm:h-auto sm:max-h-[85vh] sm:max-w-md relative z-10 flex flex-col transform transition-all border border-slate-100 overflow-hidden" @click.stop>
                 
                <!-- Chat Header -->
                <div class="px-4 py-3 border-b border-slate-200 flex items-center gap-3 bg-white shrink-0 shadow-sm relative z-20">
                    <button @click="chatModal = false" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-white shrink-0 shadow-inner" 
                         :class="chatType === 'kurir' ? 'bg-blue-500' : 'bg-emerald-500'" x-text="chatTargetName.substring(0, 2).toUpperCase()"></div>
                    <div class="flex-1 min-w-0">
                        <p class="font-extrabold text-sm text-slate-800 truncate leading-tight" x-text="chatTargetName"></p>
                        <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider mt-0.5">Online</p>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-4 py-5 space-y-4" id="modalChatMessages">
                    <div class="flex justify-center mb-4">
                        <span class="bg-white border border-slate-200 px-3 py-1 rounded-full text-[10px] font-bold text-slate-500 uppercase shadow-sm">Konteks: Pesanan #{{ $order->id ?? '' }}</span>
                    </div>

                    <template x-for="msg in modalMessages" :key="msg.id">
                        <div>
                            <!-- Incoming Message -->
                            <div x-show="!msg.is_mine" class="flex items-end gap-2 max-w-[85%] mb-4">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center text-[8px] font-black text-white shrink-0 shadow-sm" :class="chatType === 'kurir' ? 'bg-blue-500' : 'bg-emerald-500'" x-text="chatTargetName.substring(0,2).toUpperCase()"></div>
                                <div>
                                    <div class="bg-white rounded-2xl rounded-bl-md px-4 py-2.5 shadow-sm border border-slate-100" :class="msg.pesan.startsWith('🤖') ? 'border-amber-200 bg-amber-50' : ''">
                                        <p class="text-sm font-medium" :class="msg.pesan.startsWith('🤖') ? 'text-amber-700 italic' : 'text-slate-700'" x-text="msg.pesan"></p>
                                    </div>
                                    <p class="text-[10px] font-bold text-slate-400 mt-1 ml-1" x-text="msg.time"></p>
                                </div>
                            </div>
                            <!-- Outgoing Message -->
                            <div x-show="msg.is_mine" class="flex items-end gap-2 max-w-[85%] ml-auto flex-row-reverse mb-4">
                                <div>
                                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl rounded-br-md px-4 py-2.5 shadow-sm text-white">
                                        <p class="text-sm font-medium" x-text="msg.pesan"></p>
                                    </div>
                                    <p class="text-[10px] font-bold text-slate-400 mt-1 mr-1 text-right" x-text="msg.time"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Chat Input -->
                <div class="bg-white border-t border-slate-200 p-3 shrink-0 relative z-20">
                    <form @submit.prevent="sendModalMessage()" class="flex items-end gap-2">
                        <div class="flex-1 bg-slate-100 rounded-xl border border-slate-200 flex items-center focus-within:ring-2 focus-within:ring-teal-500 transition-all px-3 py-2">
                            <input type="text" x-model="modalMessage" placeholder="Ketik pesan..." class="w-full bg-transparent border-none focus:ring-0 text-sm font-medium text-slate-800 placeholder:text-slate-400 p-0">
                        </div>
                        <button type="submit" class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm transition-all" :class="modalMessage.trim() === '' ? 'bg-slate-300' : 'bg-teal-500 hover:bg-teal-600'">
                            <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

</div>

@push('scripts')
<script>
function transaksiApp() {
    const backendStatus = "{{ $order->status_pesanan ?? 'mencari kurir' }}";
    const paymentStatus = "{{ $order->status_pembayaran ?? 'belum lunas' }}";
    
    let initialState = 'mencari';
    if (backendStatus === 'selesai' || backendStatus === 'dibatalkan') {
        initialState = 'selesai';
    } else if (backendStatus !== 'mencari kurir') {
        initialState = 'tracking';
    }

    return {
        isSimulating: false,
        state: initialState,
        driverPosition: 'top-8 right-[10%]',
        trackingStatus: backendStatus === 'mencari kurir' ? 'Mencari Kurir...' : backendStatus.toUpperCase(),
        
        isPaid: paymentStatus === 'lunas',
        showPaymentModal: false,
        paymentStatus: 'none',

        showRatingModal: false,
        ratingMitra: 0,
        ratingKurir: 0,
        ulasanMitra: '',
        ulasanKurir: '',
        
        // Chat Modal logic
        chatModal: false,
        chatType: '', // 'kurir' or 'mitra'
        chatTargetName: '',
        chatPartnerId: null,
        modalMessage: '',
        modalMessages: [],
        modalPollInterval: null,

        openChat(type, name, partnerId) {
            if (!partnerId) {
                alert('Partner tidak tersedia.');
                return;
            }
            this.chatType = type;
            this.chatTargetName = name;
            this.chatPartnerId = partnerId;
            this.chatModal = true;
            this.modalMessage = '';
            this.modalMessages = [];
            
            this.fetchModalMessages();
            if (this.modalPollInterval) clearInterval(this.modalPollInterval);
            this.modalPollInterval = setInterval(() => {
                if (this.chatModal) this.fetchModalMessages(false);
            }, 5000);
        },

        async fetchModalMessages(scrollToBottom = true) {
            if (!this.chatPartnerId) return;
            try {
                const res = await fetch(`/chat/messages?partner_id=${this.chatPartnerId}&order_id={{ $order->id ?? '' }}`);
                const data = await res.json();
                
                if (this.modalMessages.length !== data.length) {
                    this.modalMessages = data;
                    if (scrollToBottom) {
                        setTimeout(() => {
                            const container = document.getElementById('modalChatMessages');
                            if(container) container.scrollTop = container.scrollHeight;
                        }, 50);
                    }
                }
            } catch(e) {}
        },

        async sendModalMessage() {
            if(this.modalMessage.trim() === '') return;
            const msgText = this.modalMessage;
            this.modalMessage = '';
            
            this.modalMessages.push({
                id: Date.now(),
                pesan: msgText,
                is_mine: true,
                time: 'Baru Saja'
            });
            
            setTimeout(() => {
                const container = document.getElementById('modalChatMessages');
                if(container) container.scrollTop = container.scrollHeight;
            }, 50);

            try {
                await fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        receiver_id: this.chatPartnerId,
                        pesan: msgText,
                        order_id: '{{ $order->id ?? '' }}'
                    })
                });
                this.fetchModalMessages(true);
            } catch(e) {}
        },
        
        escapeHtml(unsafe) {
            return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        },

        init() {
            // Poller status dari server setiap 3 detik
            setInterval(async () => {
                if (this.isSimulating) return; // Hentikan poller jika sedang simulasi demo
                try {
                    const res = await fetch(`/api/orders/{{ $order->id ?? 0 }}/status`);
                    if (!res.ok) return;
                    const data = await res.json();
                    
                    const st = data.status_pesanan;
                    const sp = data.status_pembayaran;

                    if (st === 'mencari kurir') {
                        this.state = 'mencari';
                        this.trackingStatus = 'Mencari Kurir...';
                    } else if (st === 'selesai' || st === 'dibatalkan') {
                        this.state = 'selesai';
                        this.trackingStatus = 'Selesai';
                        if (this.paymentStatus === 'loading') this.paymentStatus = 'success';
                    } else {
                        this.state = 'tracking';
                        if (st === 'otw jemput') {
                            this.driverPosition = 'top-20 right-[25%]';
                            this.trackingStatus = 'Kurir menuju lokasi Anda';
                        } else if (st === 'tiba di lokasi jemput') {
                            this.driverPosition = 'bottom-16 left-16';
                            this.trackingStatus = 'Kurir tiba di lokasi pengambilan';
                        } else if (st === 'menunggu pembayaran') {
                            this.trackingStatus = 'Menunggu Pembayaran';
                        } else if (st === 'otw mitra') {
                            this.driverPosition = 'bottom-[40%] left-[30%]';
                            this.trackingStatus = 'Pesanan dikirim ke Mitra Laundry';
                            if (this.paymentStatus === 'loading') this.paymentStatus = 'success';
                        } else if (st === 'tiba di mitra' || st === 'menunggu dicuci' || st === 'sedang dicuci') {
                            this.driverPosition = 'top-4 left-4';
                            this.trackingStatus = 'Laundry sedang memproses pesanan';
                        } else if (st === 'siap dikirim') {
                            this.trackingStatus = 'Pesanan siap diantar kembali';
                        } else if (st === 'otw antar') {
                            this.driverPosition = 'bottom-[20%] left-[20%]';
                            this.trackingStatus = 'Kurir mengantar kembali pesanan Anda';
                        }
                    }

                    if (sp === 'lunas') {
                        this.isPaid = true;
                        if (this.paymentStatus === 'loading') this.paymentStatus = 'success';
                    }
                } catch(e) {}
            }, 3000);
        },

        autoPlayDemo() {
            this.isSimulating = true;
            // Bypass mode: Instant auto-complete the flow for demo purposes
            this.state = 'tracking';
            this.isPaid = true;
            this.driverPosition = 'top-20 right-[25%]';
            this.trackingStatus = 'Kurir menemukan pesanan Anda';
            
            // Fast-forward simulation
            setTimeout(() => {
                this.driverPosition = 'bottom-[40%] left-[30%]';
                this.trackingStatus = 'Laundry sedang memproses pesanan';
                
                setTimeout(() => {
                    this.driverPosition = 'bottom-12 left-10';
                    this.trackingStatus = 'Selesai';
                    this.state = 'selesai';
                }, 1500);
            }, 1500);
        },

        simulateTracking() {
            this.isSimulating = true;
            this.state = 'tracking';
            this.trackingStatus = 'Kurir menuju lokasi anda';
            
            // Wait for Vue/Alpine to render
            setTimeout(() => {
                this.driverPosition = 'top-20 right-[25%]';
                
                setTimeout(() => {
                    this.driverPosition = 'bottom-16 left-16';
                    this.trackingStatus = 'Kurir telah tiba di lokasi pengambilan';
                }, 2000);
            }, 100);
        },

        prosesBayar() {
            this.showPaymentModal = true;
            this.paymentStatus = 'loading';

            if (this.isSimulating) {
                setTimeout(() => {
                    this.paymentStatus = 'success';
                }, 1500);
            }
        },

        tutupPaymentSukses() {
            this.showPaymentModal = false;
            this.paymentStatus = 'none';

            if (this.isSimulating) {
                this.isPaid = true;
                this.mulaiSimulasiStatus();
            }
        },

        mulaiSimulasiStatus() {
            this.driverPosition = 'bottom-[40%] left-[30%]';
            this.trackingStatus = 'Kurir menuju lokasi laundry';

            setTimeout(() => {
                this.driverPosition = 'top-4 left-4';
                this.trackingStatus = 'Laundry sedang memproses pesanan';
                
                setTimeout(() => {
                    this.driverPosition = 'bottom-[20%] left-[20%]'; 
                    this.trackingStatus = 'Kurir mengantar kembali pesanan Anda';
                    
                    setTimeout(() => {
                        this.driverPosition = 'bottom-12 left-10';
                        this.trackingStatus = 'Selesai';
                        this.state = 'selesai';
                    }, 2000);
                }, 2000);
            }, 2000);
        }
    }
}
</script>
@endpush
@endsection
