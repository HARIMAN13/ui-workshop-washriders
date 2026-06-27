@extends('layouts.dashboard')
@section('title', 'Beranda')

@push('head')
<style>
    @keyframes floatHero {
        0%, 100% { transform: translateY(0px) rotate(-1deg); }
        50% { transform: translateY(-10px) rotate(1deg); }
    }
    @keyframes floatElement {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    .animate-float-hero {
        animation: floatHero 6s ease-in-out infinite;
    }
    .animate-float-element {
        animation: floatElement 5s ease-in-out infinite;
    }
    .animate-float-element-slow {
        animation: floatElement 7s ease-in-out infinite reverse;
    }
</style>
@endpush

@section('content')

        <div class="p-6 md:p-8 flex-1 overflow-y-auto">
            
            <!-- HERO BANNER (Light Teal Premium Design) -->
            <div class="relative bg-gradient-to-br from-teal-50 via-teal-100/50 to-emerald-50 rounded-3xl overflow-hidden mb-6 md:mb-8 shadow-sm border border-teal-100 flex flex-row items-center min-h-[160px] sm:min-h-[220px] md:min-h-[300px] group">
                
                <!-- Background Decorative Elements -->
                <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
                    <div class="absolute w-[300px] h-[300px] md:w-[600px] md:h-[600px] bg-white/60 rounded-full blur-2xl md:blur-3xl -top-16 -left-16 md:-top-32 md:-left-32"></div>
                    <div class="absolute w-[200px] h-[200px] md:w-[600px] md:h-[600px] bg-teal-200/50 rounded-full blur-xl md:blur-2xl right-[-50px] md:right-[-150px] top-1/2 transform -translate-y-1/2"></div>
                </div>

                <!-- Left Text Content -->
                <div class="relative z-20 w-[55%] md:w-1/2 p-4 sm:p-6 md:p-12 text-left">
                    <div class="inline-flex items-center gap-1 md:gap-2 px-2 md:px-4 py-1 md:py-2 rounded-full bg-white/70 border border-teal-100 backdrop-blur-md mb-2 md:mb-6 shadow-sm">
                        <span class="text-amber-500 text-[8px] md:text-sm">👋</span>
                        <span class="text-teal-900 text-[7px] sm:text-[10px] md:text-xs font-black tracking-widest uppercase truncate">Selamat Datang</span>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 mb-2 md:mb-5">
                        <h1 class="text-xl sm:text-3xl md:text-5xl font-black text-slate-800 tracking-tight drop-shadow-sm leading-none">
                            Halo, <br class="md:hidden"><span class="text-teal-600">{{ explode(' ', Auth::user()->name ?? 'Rafi')[0] }}!</span>
                        </h1>
                        <div class="mt-1 md:mt-0">
                            @if(in_array(Auth::id(), [1, 2, 3, 4]))
                                @if(session('dummy_active'))
                                    <form action="{{ route('dummy.stop') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="group flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white text-xs sm:text-sm md:text-base font-bold py-2 px-4 md:py-2 md:px-5 rounded-full transition-all duration-300 shadow-md hover:shadow-lg whitespace-nowrap">
                                            <div class="w-2 h-2 md:w-2.5 md:h-2.5 rounded-full bg-white group-hover:scale-110 animate-pulse"></div>
                                            Stop Dummy
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('dummy.start') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="group flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm md:text-base font-bold py-2 px-4 md:py-2 md:px-5 rounded-full transition-all duration-300 shadow-md hover:shadow-lg whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            Mulai Dummy
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>

                    <p class="text-slate-600 text-[8px] sm:text-xs md:text-base mb-3 md:mb-8 leading-tight md:leading-relaxed font-medium">
                        Serahkan urusan laundry pada <strong class="text-teal-700">WashRiders</strong>, biar kami yang antar-jemput!
                    </p>

                    <a href="{{ route('cart') }}" class="inline-flex items-center gap-1 md:gap-3 bg-teal-600 text-white hover:bg-teal-700 font-black py-1.5 px-3 md:py-3.5 md:px-8 rounded-lg md:rounded-2xl transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 md:hover:-translate-y-1 group">
                        <span class="text-[9px] sm:text-xs md:text-base">Pesan <span class="hidden sm:inline">Laundry</span></span>
                        <svg class="w-3 h-3 md:w-5 md:h-5 text-teal-200 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- Right Visual Area -->
                <div class="relative z-20 w-[45%] md:w-1/2 p-2 md:p-0 flex justify-end md:pr-6 h-[160px] sm:h-[220px] md:h-[320px]">
                    
                    <!-- Floating Card: Reward -->
                    <div class="absolute top-2 md:top-6 right-0 md:right-2 bg-white/95 backdrop-blur-md rounded-lg md:rounded-2xl p-1.5 md:p-3.5 shadow-md border border-white flex items-center gap-1.5 md:gap-3 z-30 animate-float-element scale-75 md:scale-100 origin-top-right">
                        <div class="w-6 h-6 md:w-10 md:h-10 bg-amber-100 rounded-md md:rounded-xl flex items-center justify-center text-amber-500">
                            <svg class="w-4 h-4 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <div class="pr-1 md:pr-2">
                            <p class="text-[7px] md:text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-0 md:mb-0.5">Reward</p>
                            <p class="text-[9px] md:text-sm font-black text-slate-800">+50 Poin</p>
                        </div>
                    </div>

                    <!-- Floating Card: Status -->
                    <div class="absolute bottom-2 md:bottom-2 left-2 md:-left-8 bg-white/95 backdrop-blur-md rounded-lg md:rounded-2xl p-1.5 md:p-3.5 shadow-md border border-white flex items-center gap-1.5 md:gap-3 z-30 animate-float-element-slow scale-75 md:scale-100 origin-bottom-left">
                        <div class="w-6 h-6 md:w-10 md:h-10 bg-emerald-100 rounded-md md:rounded-xl flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pr-1 md:pr-2">
                            <p class="text-[7px] md:text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-0 md:mb-0.5">Status</p>
                            <p class="text-[9px] md:text-sm font-black text-slate-800 whitespace-nowrap">Pesanan Selesai!</p>
                        </div>
                    </div>

                    <!-- Main Hero Image Area -->
                    <div class="relative w-full h-full flex justify-center items-center">
                        <!-- Circular Image Container to mask square background -->
                        <div class="relative w-28 h-28 sm:w-40 sm:h-40 md:w-72 md:h-72 rounded-full overflow-hidden shadow-xl md:shadow-2xl border-[3px] md:border-[6px] border-white/80 z-10 bg-gradient-to-tr from-teal-300 to-teal-100 animate-float-hero">
                            <!-- Hero Image -->
                            <img src="{{ asset('images/hero-rider.png') }}" onerror="this.style.display='none'" alt="WashRiders Courier" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3 KARTU INFORMASI -->
            <div class="grid grid-cols-3 gap-2 sm:gap-4 md:gap-6 mb-8">
                <!-- E-Wallet -->
                @if(session('dummy_active'))
                    <!-- Premium Dark Card (Connected) -->
                    <div class="relative rounded-[1rem] md:rounded-3xl p-3 sm:p-4 md:p-6 shadow-xl hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 flex flex-col h-full overflow-hidden group bg-gradient-to-br from-slate-800 via-slate-900 to-slate-800 border border-slate-700">
                        <div class="absolute -top-12 -right-12 w-24 md:w-32 h-24 md:h-32 bg-orange-500/20 rounded-full blur-2xl group-hover:bg-orange-500/30 transition-all"></div>
                        
                        <div class="absolute top-0 right-0 p-2 md:p-4 z-10">
                            <span class="text-[5px] sm:text-[7px] md:text-[10px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-extrabold px-1.5 md:px-3 py-0.5 md:py-1.5 rounded-full uppercase flex items-center gap-1 md:gap-1.5 backdrop-blur-sm"><span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-emerald-400 animate-pulse"></span><span class="hidden sm:inline">Tersambung</span><span class="sm:hidden">ON</span></span>
                        </div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-2 md:gap-4 mb-2 md:mb-4 mt-1 md:mt-2">
                            <div class="w-6 h-6 sm:w-8 sm:h-8 md:w-12 md:h-12 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-md md:rounded-xl flex items-center justify-center font-black text-xs sm:text-sm md:text-xl shadow-lg shadow-orange-500/30">
                                S
                            </div>
                            <div>
                                <h3 class="font-black text-white text-[9px] sm:text-xs md:text-lg tracking-wide leading-tight">Shopee<span class="hidden sm:inline">Pay</span></h3>
                                <p class="text-[6px] sm:text-[8px] md:text-xs text-slate-400 font-mono tracking-widest mt-0 md:mt-0.5">•••7890</p>
                            </div>
                        </div>
                        <p class="text-[6px] sm:text-[8px] md:text-[11px] text-slate-400 mb-0.5 md:mb-1 font-bold tracking-widest uppercase relative z-10 truncate">Saldo</p>
                        <p class="text-[10px] sm:text-sm md:text-3xl font-black text-white mb-2 md:mb-6 flex-1 relative z-10 tracking-tight truncate">Rp125k</p>
                        <a href="{{ route('settings') }}" class="relative z-10 mt-auto w-full bg-white/10 hover:bg-white/20 border border-white/10 text-white py-1.5 md:py-3 rounded-md md:rounded-xl text-[7px] sm:text-xs md:text-sm font-bold transition-all text-center flex items-center justify-center gap-1 md:gap-2 backdrop-blur-md">
                            <svg class="hidden md:block w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            Isi <span class="hidden sm:inline">Saldo</span>
                        </a>
                    </div>
                @else
                    <!-- Disconnected State -->
                    <div class="relative rounded-[1rem] md:rounded-3xl p-3 sm:p-4 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col h-full overflow-hidden border-2 border-dashed border-slate-200 bg-slate-50 group">
                        
                        <div class="absolute top-0 right-0 p-2 md:p-4 z-10">
                            <span class="text-[5px] sm:text-[7px] md:text-[10px] bg-slate-200 text-slate-500 font-extrabold px-1.5 md:px-3 py-0.5 md:py-1.5 rounded-full uppercase flex items-center gap-1 md:gap-1.5">
                                <span class="hidden sm:inline">Belum Terhubung</span><span class="sm:hidden">OFF</span>
                            </span>
                        </div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-2 md:gap-4 mb-2 md:mb-4 mt-1 md:mt-2">
                            <div class="w-6 h-6 sm:w-8 sm:h-8 md:w-12 md:h-12 bg-slate-200 text-slate-400 rounded-md md:rounded-xl flex items-center justify-center shadow-inner group-hover:bg-slate-300 transition-colors">
                                <svg class="w-4 h-4 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-600 text-[9px] sm:text-xs md:text-lg tracking-wide leading-tight">E-Wallet</h3>
                                <p class="text-[6px] sm:text-[8px] md:text-xs text-slate-400 mt-0 md:mt-0.5">Pilih pembayaran</p>
                            </div>
                        </div>
                        
                        <div class="flex-1 flex items-center justify-center mt-2 mb-2 md:mb-4">
                            <p class="text-[8px] sm:text-[10px] md:text-xs font-medium text-slate-400 text-center px-2">Hubungkan E-Wallet untuk pembayaran lebih mudah.</p>
                        </div>
                        
                        <a href="{{ route('settings') }}" class="relative z-10 mt-auto w-full bg-white border border-slate-200 text-slate-600 hover:text-teal-600 hover:border-teal-200 py-1.5 md:py-3 rounded-md md:rounded-xl text-[7px] sm:text-xs md:text-sm font-bold transition-all text-center flex items-center justify-center gap-1 md:gap-2 shadow-sm">
                            <svg class="hidden md:block w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                            Hubungkan <span class="hidden sm:inline">Sekarang</span>
                        </a>
                    </div>
                @endif

                <!-- Point Saya (Gold VIP Card) -->
                <div class="relative rounded-[1rem] md:rounded-3xl p-3 sm:p-4 md:p-6 shadow-xl hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 flex flex-col h-full overflow-hidden group bg-gradient-to-br from-amber-400 via-amber-500 to-orange-500 border border-amber-300">
                    <div class="absolute -bottom-10 -left-10 w-24 md:w-40 h-24 md:h-40 bg-white/20 rounded-full blur-2xl group-hover:bg-white/30 transition-all"></div>
                    <div class="absolute top-0 right-0 w-full h-full bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSIvPjwvc3ZnPg==')] opacity-20 pointer-events-none"></div>
                    
                    <a href="{{ url('/vouchers') }}" class="relative z-10 flex flex-col md:flex-row md:items-center gap-2 md:gap-4 mb-2 md:mb-4 cursor-pointer">
                        <div class="w-6 h-6 sm:w-8 sm:h-8 md:w-12 md:h-12 bg-white/20 backdrop-blur-sm text-white rounded-md md:rounded-xl flex items-center justify-center shadow-inner border border-white/30">
                            <svg class="w-4 h-4 md:w-6 md:h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h2.25c.12.83.84 1.53 2.15 1.53 1.59 0 2.13-.96 2.13-1.62 0-.8-.47-1.47-2.64-1.96-2.53-.57-3.6-1.89-3.6-3.41 0-1.65 1.25-2.83 2.98-3.12V4h2.67v1.91c1.38.23 2.56 1.08 2.87 2.72h-2.21c-.17-.79-.81-1.33-1.91-1.33-1.12 0-1.88.66-1.88 1.48 0 .74.45 1.3 2.5 1.83 2.76.71 3.74 1.93 3.74 3.51 0 1.94-1.48 2.9-3.11 3.16z"/></svg>
                        </div>
                        <h3 class="font-black text-white text-[9px] sm:text-xs md:text-lg tracking-wide drop-shadow-sm leading-tight">Poin <span class="hidden sm:inline">Loyalty</span></h3>
                    </a>
                    <a href="{{ url('/vouchers') }}" class="relative z-10 block cursor-pointer group mb-0.5 md:mb-1">
                        <div class="text-[12px] sm:text-xl md:text-4xl font-black text-white drop-shadow-md tracking-tight">{{ Auth::user()->points ?? 0 }} <span class="text-[8px] md:text-lg text-amber-100 font-bold">Pts</span></div>
                    </a>
                    <p class="relative z-10 text-[5px] sm:text-[7px] md:text-[11px] text-amber-100 font-bold mb-2 md:mb-6 flex-1 tracking-widest uppercase mt-0.5 md:mt-2 truncate">Bulan ini</p>
                    <a href="{{ url('/vouchers') }}" class="relative z-10 mt-auto w-full bg-white text-orange-600 hover:bg-orange-50 font-black py-1.5 md:py-3 rounded-md md:rounded-xl text-[7px] sm:text-xs md:text-sm transition-all text-center shadow-lg shadow-orange-600/20 truncate">
                        Tukar <span class="hidden sm:inline">Voucher</span>
                    </a>
                </div>
                
                <!-- Member ID (Clean Tech Card) -->
                <div class="relative rounded-[1rem] md:rounded-3xl p-3 sm:p-4 md:p-6 shadow-xl hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 flex flex-col h-full overflow-hidden group bg-white border border-slate-200">
                    <div class="absolute -right-8 -top-8 w-24 md:w-32 h-24 md:h-32 bg-teal-100 rounded-full blur-2xl group-hover:bg-teal-200 transition-all"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-2 md:gap-4 mb-2 md:mb-4">
                        <div class="w-6 h-6 sm:w-8 sm:h-8 md:w-12 md:h-12 bg-gradient-to-br from-teal-400 to-teal-600 text-white rounded-md md:rounded-xl flex items-center justify-center font-black text-xs sm:text-sm md:text-xl shadow-lg shadow-teal-500/30">
                            <svg class="w-3 h-3 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-[9px] sm:text-xs md:text-lg tracking-wide leading-tight">Member<span class="hidden sm:inline"> Pass</span></h3>
                            <p class="text-[6px] sm:text-[8px] md:text-xs text-slate-500 font-bold uppercase tracking-wider">Priority</p>
                        </div>
                    </div>
                    
                    <div class="relative z-10 mt-1 md:mt-2 mb-0.5 md:mb-1">
                        <div class="inline-block bg-slate-50 border border-slate-200 rounded-lg md:rounded-xl px-2 md:px-4 py-1.5 md:py-2.5 w-full">
                            <span class="font-mono tracking-widest font-extrabold text-teal-700 text-[8px] sm:text-[10px] md:text-lg block text-center md:text-left truncate">{{ Auth::user()->member_code ?? 'WR-434241115' }}</span>
                        </div>
                    </div>
                    <p class="relative z-10 text-[6px] sm:text-[8px] md:text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-2 md:mb-6 flex-1 mt-1.5 md:mt-3 truncate">Tunjukkan ID di Drop Point</p>
                    
                    <button onclick="toggleBarcode()" class="relative z-10 mt-auto w-full bg-slate-900 hover:bg-slate-800 text-white shadow-lg shadow-slate-900/20 py-1.5 md:py-3 rounded-md md:rounded-xl text-[7px] sm:text-xs md:text-sm font-extrabold transition-all flex items-center justify-center gap-1 md:gap-2 group-hover:scale-[1.02]">
                        <svg class="hidden md:block w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span class="hidden sm:inline">Tampilkan </span>Barcode
                    </button>
                </div>
            </div>

            <!-- KATEGORI LAYANAN (Carousel) -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-slate-800">Kategori</h2>
                    <a href="{{ url('/kategori') }}" class="text-sm text-teal-600 font-semibold hover:underline">Lihat Semua &rarr;</a>
                </div>

                @php
                    $layananCarousel = $services->map(function($service) {
                        return [
                            'slug' => $service->slug,
                            'nama' => $service->nama,
                            'harga' => $service->harga_label . '/' . $service->satuan,
                            'img' => $service->image,
                            'poin_didapat' => $service->poin_didapat,
                        ];
                    })->toArray();
                @endphp

                <!-- Carousel Container -->
                <div id="kategoriCarousel" class="relative bg-gradient-to-br from-sky-100 via-sky-50 to-blue-100 rounded-3xl py-4 px-4 sm:py-6 sm:px-8 overflow-hidden shadow-sm border border-sky-100">
                    <!-- Bubble Ornaments -->
                    <div class="absolute inset-0 pointer-events-none overflow-hidden">
                        <div class="absolute w-24 h-24 bg-sky-200/50 rounded-full blur-xl top-4 left-8"></div>
                        <div class="absolute w-16 h-16 bg-blue-200/40 rounded-full blur-lg bottom-6 right-12"></div>
                        <div class="absolute w-10 h-10 bg-sky-300/30 rounded-full blur-md top-1/2 left-1/4"></div>
                        <div class="absolute w-6 h-6 bg-white/60 rounded-full top-8 right-1/3"></div>
                        <div class="absolute w-4 h-4 bg-white/50 rounded-full bottom-10 left-1/3"></div>
                        <div class="absolute w-20 h-20 bg-blue-100/40 rounded-full blur-lg top-10 right-1/4"></div>
                    </div>

                    <!-- Sliding Stage -->
                    <div id="carouselStage" class="relative z-10 h-[190px] sm:h-[220px] md:h-[240px] overflow-hidden cursor-grab active:cursor-grabbing">
                        <!-- Items are injected by JS here -->
                    </div>

                    <!-- Navigation Controls -->
                    <div class="relative z-10 flex items-center justify-center gap-6 mt-6">
                        <button onclick="carouselPrev()" class="w-10 h-10 rounded-full bg-white/80 hover:bg-white shadow-md flex items-center justify-center text-slate-600 hover:text-teal-600 transition-all active:scale-90 z-20 relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <div class="text-center min-w-[140px] z-20 relative select-none">
                            <h3 id="carouselTitle" class="text-xl sm:text-2xl font-extrabold text-slate-800 leading-tight transition-opacity duration-300"></h3>
                            <p id="carouselPrice" class="text-xs sm:text-sm text-teal-600 font-bold mt-1 transition-opacity duration-300"></p>
                            <p id="carouselPoint" class="text-[10px] sm:text-xs text-orange-500 font-bold mt-0.5 transition-opacity duration-300"></p>
                        </div>
                        <button onclick="carouselNext()" class="w-10 h-10 rounded-full bg-white/80 hover:bg-white shadow-md flex items-center justify-center text-slate-600 hover:text-teal-600 transition-all active:scale-90 z-20 relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <!-- Dot Indicators -->
                    <div id="carouselDots" class="flex justify-center gap-2 mt-4 relative z-20"></div>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const items = @json($layananCarousel);
                let currentIdx = 0;
                let isAnimating = false;
                const baseImgUrl = "{{ asset('images/layanan') }}";
                const baseSlugUrl = "{{ url('/layanan') }}";

                const stage = document.getElementById('carouselStage');

                // Slot visual config based on distance from center
                const slotConfig = {
                    0: { xPct: 50, scale: 1.0,  opacity: 1.0,  z: 20, blur: 0,   size: 180, bg: 'rgba(255,255,255,0.6)', border: '2px solid rgba(255,255,255,0.7)', shadow: '0 20px 50px rgba(0,0,0,0.12)' },
                    1: { xPct: 25, scale: 0.72, opacity: 0.65, z: 10, blur: 0,   size: 130, bg: 'rgba(255,255,255,0.4)', border: '1px solid rgba(255,255,255,0.5)', shadow: '0 4px 15px rgba(0,0,0,0.06)' },
                    2: { xPct: 8,  scale: 0.55, opacity: 0.35, z: 5,  blur: 1.5, size: 95,  bg: 'rgba(255,255,255,0.25)', border: '1px solid rgba(255,255,255,0.3)', shadow: 'none' },
                    3: { xPct: -5, scale: 0.4,  opacity: 0.0,  z: 1,  blur: 3,   size: 70,  bg: 'rgba(255,255,255,0.15)', border: '1px solid rgba(255,255,255,0.2)', shadow: 'none' },
                };

                const nodes = [];
                items.forEach((item, i) => {
                    const link = document.createElement('a');
                    link.className = 'absolute top-1/2 rounded-full flex items-center justify-center cursor-pointer';
                    link.style.transition = 'all 600ms cubic-bezier(0.25, 0.1, 0.25, 1)';
                    link.style.willChange = 'transform, opacity, filter';
                    
                    link.onclick = (e) => {
                        if (isAnimating) {
                            e.preventDefault();
                            return;
                        }
                        if (currentIdx !== i) {
                            e.preventDefault();
                            currentIdx = i;
                            render();
                        }
                    };

                    const img = document.createElement('img');
                    img.src = baseImgUrl + '/' + item.img;
                    img.alt = item.nama;
                    img.className = 'object-contain pointer-events-none select-none';
                    img.style.transition = 'all 600ms cubic-bezier(0.25, 0.1, 0.25, 1)';
                    img.draggable = false;

                    link.appendChild(img);
                    stage.appendChild(link);
                    nodes.push({ el: link, item: item });
                });

                function getShortestDist(from, to, len) {
                    let d = to - from;
                    if (d > len / 2) d -= len;
                    if (d < -len / 2) d += len;
                    return d;
                }

                function render() {
                    const n = items.length;

                    nodes.forEach((nodeObj, i) => {
                        const node = nodeObj.el;
                        const item = nodeObj.item;
                        const dist = getShortestDist(currentIdx, i, n);
                        const absDist = Math.abs(dist);
                        const maxTier = 3;
                        const tier = Math.min(absDist, maxTier);
                        const cfg = slotConfig[tier];

                        let xPct;
                        if (dist === 0) xPct = 50;
                        else if (dist > 0) xPct = 100 - cfg.xPct;
                        else xPct = cfg.xPct;

                        const sz = cfg.size;
                        const imgSz = Math.round(sz * 0.65);

                        node.style.width = sz + 'px';
                        node.style.height = sz + 'px';
                        node.style.left = xPct + '%';
                        node.style.transform = 'translateX(-50%) translateY(-50%) scale(' + cfg.scale + ')';
                        node.style.opacity = cfg.opacity;
                        node.style.zIndex = cfg.z;
                        node.style.filter = cfg.blur > 0 ? 'blur(' + cfg.blur + 'px)' : 'none';
                        node.style.background = cfg.bg;
                        node.style.border = cfg.border;
                        node.style.boxShadow = cfg.shadow;
                        node.style.backdropFilter = tier <= 1 ? 'blur(8px)' : 'none';
                        node.style.pointerEvents = 'auto';
                        node.style.visibility = absDist <= 3 ? 'visible' : 'hidden';

                        if (dist === 0) {
                            node.href = baseSlugUrl + '/' + item.slug;
                            node.title = 'Lihat Detail ' + item.nama;
                        } else {
                            node.removeAttribute('href');
                            node.title = 'Geser ke ' + item.nama;
                        }

                        const img = node.querySelector('img');
                        img.style.width = imgSz + 'px';
                        img.style.height = imgSz + 'px';
                    });

                    const active = items[currentIdx];
                    document.getElementById('carouselTitle').textContent = active.nama;
                    document.getElementById('carouselPrice').textContent = 'Mulai ' + active.harga;
                    document.getElementById('carouselPoint').textContent = 'Dapatkan +' + active.poin_didapat + ' Poin';

                    const dotsEl = document.getElementById('carouselDots');
                    dotsEl.innerHTML = '';
                    items.forEach((_, i) => {
                        const dot = document.createElement('button');
                        dot.className = 'w-2 h-2 rounded-full transition-all duration-300 relative z-20 ' +
                            (i === currentIdx ? 'bg-teal-500 w-6' : 'bg-slate-300 hover:bg-slate-400');
                        dot.onclick = () => { if (!isAnimating) { currentIdx = i; render(); } };
                        dotsEl.appendChild(dot);
                    });
                }

                function go(dir) {
                    if (isAnimating) return;
                    isAnimating = true;
                    currentIdx = (currentIdx + dir + items.length) % items.length;
                    render();
                    setTimeout(() => { isAnimating = false; }, 650);
                }

                window.carouselPrev = function() { go(-1); };
                window.carouselNext = function() { go(1); };

                // Swipe and Drag Support
                let startX = 0;
                let currentX = 0;
                let isDragging = false;
                stage.addEventListener('touchstart', e => { startX = e.touches[0].clientX; isDragging = true; currentX = startX; });
                stage.addEventListener('touchmove', e => { if(!isDragging) return; currentX = e.touches[0].clientX; });
                stage.addEventListener('touchend', e => {
                    if(!isDragging) return;
                    isDragging = false;
                    let diff = currentX - startX;
                    if(Math.abs(diff) > 50) { if(diff > 0) carouselPrev(); else carouselNext(); }
                });
                stage.addEventListener('mousedown', e => { startX = e.clientX; isDragging = true; currentX = startX; e.preventDefault(); });
                stage.addEventListener('mousemove', e => { if(!isDragging) return; currentX = e.clientX; });
                stage.addEventListener('mouseup', e => {
                    if(!isDragging) return;
                    isDragging = false;
                    let diff = currentX - startX;
                    if(Math.abs(diff) > 50) { if(diff > 0) carouselPrev(); else carouselNext(); }
                });
                stage.addEventListener('mouseleave', e => { isDragging = false; });

                render();
            });
            </script>

            <!-- QUICK ACTIONS -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-slate-800 mb-4">Quick Actions</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                              <!-- Pesanan Saya -->
                    <div class="relative bg-white rounded-3xl p-6 shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col h-full border border-slate-100 overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-teal-400/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-all duration-500"></div>
                        
                        <div class="relative z-10 flex items-center gap-4 mb-5">
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-teal-500/30 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <h3 class="font-black text-slate-800 text-lg leading-tight">Pesanan<br><span class="text-teal-600">Saya</span></h3>
                        </div>
                        <p class="relative z-10 text-sm text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Pantau status cucian Anda saat ini secara real-time.</p>
                        <a href="{{ url('/pesanan') }}" class="relative z-10 mt-auto w-full bg-slate-50 hover:bg-teal-50 border border-slate-100 hover:border-teal-100 text-slate-700 hover:text-teal-700 py-3 rounded-xl text-sm font-extrabold transition-all text-center block shadow-sm group-hover:shadow-md">
                            Lihat Pesanan
                        </a>
                    </div>

                    <!-- Chat -->
                    <div class="relative bg-white rounded-3xl p-6 shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col h-full border border-slate-100 overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-rose-400/10 rounded-full blur-2xl group-hover:bg-rose-400/20 transition-all duration-500"></div>
                        
                        <div class="relative z-10 flex items-center gap-4 mb-5">
                            <div class="w-14 h-14 bg-gradient-to-br from-rose-400 to-rose-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-rose-500/30 group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </div>
                            <h3 class="font-black text-slate-800 text-lg leading-tight">Live<br><span class="text-rose-600">Chat</span></h3>
                        </div>
                        <p class="relative z-10 text-sm text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Hubungi kurir atau mitra laundry Anda dengan cepat.</p>
                        <a href="{{ url('/chat') }}" class="relative z-10 mt-auto w-full bg-slate-50 hover:bg-rose-50 border border-slate-100 hover:border-rose-100 text-slate-700 hover:text-rose-700 py-3 rounded-xl text-sm font-extrabold transition-all text-center block shadow-sm group-hover:shadow-md">
                            Buka Chat
                        </a>
                    </div>

                    <!-- My History -->
                    <div class="relative bg-white rounded-3xl p-6 shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col h-full border border-slate-100 overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-indigo-400/10 rounded-full blur-2xl group-hover:bg-indigo-400/20 transition-all duration-500"></div>
                        
                        <div class="relative z-10 flex items-center gap-4 mb-5">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-400 to-indigo-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="font-black text-slate-800 text-lg leading-tight">My<br><span class="text-indigo-600">History</span></h3>
                        </div>
                        <p class="relative z-10 text-sm text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Riwayat seluruh transaksi dan layanan Anda.</p>
                        <a href="{{ route('pesanan') }}" class="relative z-10 mt-auto w-full bg-slate-50 hover:bg-indigo-50 border border-slate-100 hover:border-indigo-100 text-slate-700 hover:text-indigo-700 py-3 rounded-xl text-sm font-extrabold transition-all text-center block shadow-sm group-hover:shadow-md">
                            Lihat Riwayat
                        </a>
                    </div>
                </div>

                <!-- Jam Operasional Full Width -->
                <div class="w-full bg-gradient-to-r from-amber-400 to-orange-500 rounded-3xl p-6 sm:p-8 shadow-md flex flex-col md:flex-row items-start md:items-center justify-between text-white relative overflow-hidden mb-8">
                    <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/20 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                    
                    <div class="relative z-10 flex items-center gap-5 mb-6 md:mb-0">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl sm:text-3xl leading-tight drop-shadow-sm mb-1">Jam Operasional</h3>
                            <p class="text-white/90 font-medium text-sm sm:text-base uppercase tracking-widest">Senin - Minggu</p>
                        </div>
                    </div>
                    
                    <div class="relative z-10 text-left md:text-right">
                        <p class="text-4xl sm:text-5xl font-extrabold drop-shadow-md tracking-tight">07.00 - 22.00</p>
                        <p class="text-xs sm:text-sm text-white/90 mt-3 font-semibold bg-white/20 inline-block px-4 py-2 rounded-full backdrop-blur-sm">*Layanan pickup & pengiriman tutup di luar jam ini</p>
                    </div>
                </div>
            </div>
                  </div>
@push('scripts')
<script>
    // Hanya sisakan logika spesifik halaman ini (seperti modal barcode)
    const barcodeModal = document.getElementById('barcodeModal');
    function toggleBarcode() {
        if(barcodeModal) barcodeModal.classList.toggle('hidden');
    }
</script>
@endpush
@endsection
