<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — WashRiders</title>
    <meta name="description" content="Dashboard pelanggan WashRiders. Kelola pesanan laundry, saldo, dan voucher Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-[Plus_Jakarta_Sans] text-slate-800 antialiased overflow-hidden">
@php
    $isDummy = session('dummy_active', false);
    $filteredUnreadNotifs = Auth::check() ? Auth::user()->unreadNotifications->filter(function ($notif) use ($isDummy) {
        return ($notif->data['is_dummy'] ?? false) === $isDummy;
    }) : collect();
    $unreadChats = Auth::check() ? \App\Models\Chat::where('receiver_id', Auth::id())->where('is_read', false)->count() : 0;
@endphp

<div class="flex h-screen bg-slate-50 overflow-hidden w-full relative" x-data="dashboardLayout()">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-br from-teal-600 via-teal-700 to-emerald-900 text-white transform -translate-x-full lg:relative lg:translate-x-0 transition-all duration-300 flex flex-col h-full shadow-[4px_0_24px_rgba(13,148,136,0.15)] lg:shadow-none border-r border-teal-800/30 overflow-hidden">
        <!-- Decorative background blobs -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-emerald-400/10 rounded-full blur-3xl transform -translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
        
        <div class="h-16 flex items-center px-6 border-b border-white/10 font-black text-white text-2xl flex-shrink-0 tracking-tight relative z-10">
            <span>Wash<span class="text-teal-300">Riders</span></span>
        </div>
        
        <!-- User Identity Block -->
        @php
            $profileRoute = route('profile');
            if (Auth::check()) {
                if (Auth::user()->role === 'kurir') {
                    $profileRoute = route('kurir.profil');
                } elseif (Auth::user()->role === 'mitra') {
                    $profileRoute = route('mitra.profil');
                }
            }
        @endphp
        <a href="{{ $profileRoute }}" class="block px-4 py-5 border-b border-white/5 hover:bg-white/5 transition-all relative z-10 group">
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-3 flex items-center gap-4 border border-white/20 shadow-lg shadow-black/10 group-hover:bg-white/20 group-hover:scale-[1.02] group-hover:border-white/40 transition-all duration-300">
                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-teal-400 to-emerald-500 flex items-center justify-center text-base font-black shadow-inner border-2 border-white/90 ring-4 ring-white/10 group-hover:ring-white/30 transition-all">
                    {{ substr(Auth::user()->name ?? 'RH', 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-extrabold text-white truncate drop-shadow-sm tracking-wide group-hover:text-teal-50 transition-colors">{{ Auth::user()->name ?? 'Rafi Hariman' }}</p>
                    <p class="text-[10px] text-teal-100 font-bold uppercase tracking-widest mt-0.5 bg-black/20 inline-block px-1.5 py-0.5 rounded">{{ Auth::user()->role ?? 'Customer' }}</p>
                </div>
            </div>
        </a>

        <div class="p-4 flex-1 overflow-y-auto space-y-1.5 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] relative z-10">
            @php 
                $role = Auth::user()->role ?? 'customer'; 
                $activeClass = 'bg-white/15 text-white rounded-xl font-bold shadow-md shadow-black/10 backdrop-blur-md border border-white/20 translate-x-1'; 
                $inactiveClass = 'hover:bg-white/10 text-teal-100 hover:text-white rounded-xl font-semibold transition-all duration-300 hover:translate-x-1 hover:shadow-sm border border-transparent';
            @endphp

            @if($role === 'customer')
                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-2 tracking-widest uppercase">MENU UTAMA</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Beranda
                </a>
                <a href="{{ route('pesanan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('pesanan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Pesanan Saya
                </a>
                <a href="{{ route('cart') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('cart') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                    Keranjang
                </a>
                <a href="{{ route('vouchers') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('vouchers') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    Voucher
                </a>
                <a href="{{ route('notifikasi') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('notifikasi') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifikasi
                    </div>
                    @if($filteredUnreadNotifs->count() > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
                <a href="{{ route('chat') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('chat') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Pesan
                    </div>
                    @if($unreadChats > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
            @elseif($role === 'kurir')
                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-2 tracking-widest uppercase">MENU KURIR</p>
                <a href="{{ route('kurir.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('kurir.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Daftar Pesanan
                </a>
                
                <!-- Toggle Status Kerja -->
                <form action="{{ route('kurir.toggle-status') }}" method="POST" class="mt-2 mb-2 px-2">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-between px-3 py-2.5 bg-black/10 hover:bg-black/20 rounded-xl transition-all shadow-inner border border-white/10 group">
                        <span class="text-xs font-black text-white group-hover:text-teal-100 transition-colors uppercase tracking-wider">Status Kerja</span>
                        <div class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors {{ Auth::user()->is_working ? 'bg-emerald-400' : 'bg-slate-500' }} shadow-inner border border-white/20">
                            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform {{ Auth::user()->is_working ? 'translate-x-4.5' : 'translate-x-1' }} shadow-sm"></span>
                        </div>
                    </button>
                </form>

                <a href="{{ route('kurir.rating') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('kurir.rating') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Rating Kinerja
                </a>
                <a href="{{ route('kurir.notifikasi') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('kurir.notifikasi') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifikasi
                    </div>
                    @if($filteredUnreadNotifs->count() > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
                <a href="{{ route('chat') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('chat') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Pesan
                    </div>
                    @if($unreadChats > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
                <a href="{{ route('kurir.insentif') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('kurir.insentif') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Insentif & Saldo
                </a>
                <a href="{{ route('kurir.riwayat') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('kurir.riwayat') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Riwayat Pesanan
                </a>
                
            @elseif($role === 'mitra')
                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-2 tracking-widest uppercase">MITRA LAUNDRY</p>
                <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Beranda
                </a>
                <a href="{{ route('mitra.notifikasi') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('mitra.notifikasi') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifikasi
                    </div>
                    @if($filteredUnreadNotifs->count() > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
                <a href="{{ route('chat') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('chat') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Pesan
                    </div>
                    @if($unreadChats > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>
                <a href="{{ route('mitra.transaksi') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.transaksi') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Manajemen Pesanan
                </a>
                <a href="{{ route('mitra.riwayat') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.riwayat') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Riwayat Transaksi
                </a>
                <a href="{{ route('mitra.kasir') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.kasir') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Kasir (POS)
                </a>
                <a href="{{ route('mitra.kurir') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.kurir') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Daftar Kurir
                </a>
                <a href="{{ route('mitra.radar') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.radar') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Radar Kurir
                </a>
                <a href="{{ route('mitra.laporan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.laporan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Laporan Penjualan
                </a>
                <a href="{{ route('mitra.ulasan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('mitra.ulasan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Ulasan & Rating
                </a>
            @elseif($role === 'admin')
                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-2 tracking-widest uppercase">MATA ELANG</p>
                <a href="{{ route('admin.dashboard') ?? '#' }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Beranda Global
                </a>
                <a href="{{ route('admin.notifikasi') }}" class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('admin.notifikasi') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifikasi
                    </div>
                    @if($filteredUnreadNotifs->count() > 0)
                        <span class="w-2 h-2 rounded-full bg-red-400 ring-2 ring-red-400/30 animate-pulse"></span>
                    @endif
                </a>

                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-4 tracking-widest uppercase">MASTER DATA</p>
                <a href="{{ route('admin.layanan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.layanan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategori & Harga
                </a>

                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-4 tracking-widest uppercase">MANAJEMEN AKUN</p>
                <a href="{{ route('admin.mitra') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.mitra') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Mitra Cabang
                </a>
                <a href="{{ route('admin.kurir') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.kurir') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Kurir & Armada
                </a>
                <a href="{{ route('admin.pelanggan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.pelanggan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Pelanggan
                </a>

                <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-4 tracking-widest uppercase">PEMASARAN & LAPORAN</p>
                <a href="{{ route('admin.voucher') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.voucher') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    Voucher Promo
                </a>
                <a href="{{ route('admin.artikel') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.artikel') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                    Artikel & Berita
                </a>
                <a href="{{ route('admin.laporan') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.laporan') ? $activeClass : $inactiveClass }}">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Laporan Konsolidasi
                </a>
            @endif


            <p class="text-[10px] font-black text-teal-200/70 mb-2 px-2 mt-6 tracking-widest uppercase">SISTEM</p>
            <a href="{{ Auth::user()->role === 'kurir' ? route('kurir.pengaturan') : (Auth::user()->role === 'mitra' ? route('mitra.pengaturan') : route('settings')) }}" class="flex items-center gap-3 px-3 py-2.5 {{ (request()->routeIs('settings') || request()->routeIs('kurir.pengaturan') || request()->routeIs('mitra.pengaturan')) ? $activeClass : $inactiveClass }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pengaturan
            </a>
        </div>
        
        <!-- Bottom Logout Block -->
        <div class="p-4 border-t border-white/10 mt-auto relative z-10 bg-black/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-3 px-3 py-3 text-red-200 hover:text-white hover:bg-red-500 rounded-xl font-bold transition-all shadow-sm border border-transparent hover:border-red-400 group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full min-w-0 overflow-hidden transition-all duration-300 relative" :class="sidebarOpen ? 'lg:ml-64' : 'ml-0 lg:ml-20'">
        
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 flex-shrink-0 z-30">
            <!-- Left: Hamburger -->
            <div class="flex items-center w-1/4 sm:w-1/3">
                <button id="toggleBtn" class="p-1.5 sm:p-2 text-slate-500 hover:text-slate-800 focus:outline-none rounded-lg hover:bg-slate-100 transition-colors">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
            
            <!-- Center: Title -->
            <div class="flex-1 flex justify-start items-center ml-2 sm:ml-4 overflow-hidden">
                <h1 class="text-base sm:text-xl font-extrabold text-slate-800 tracking-tight truncate">@yield('title', 'Dashboard')</h1>
            </div>
            
            <!-- Right Icons -->
            <div class="flex items-center justify-end shrink-0 gap-1 sm:gap-4">
                <!-- NOTIFICATION BELL (ALPINE) -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false" class="relative p-2 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if($filteredUnreadNotifs->count() > 0)
                            <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                        @endif
                    </button>
                    <!-- Dropdown -->
                    <div x-show="open" x-transition.origin.top.right class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden" style="display: none;">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                            <h3 class="font-extrabold text-slate-800 text-sm">Notifikasi</h3>
                            @php
                                $readAllRoute = 'notifikasi.read-all';
                                if (Auth::user()->role === 'admin') $readAllRoute = 'admin.notifikasi.read-all';
                                elseif (Auth::user()->role === 'mitra') $readAllRoute = 'mitra.notifikasi.read-all';
                                elseif (Auth::user()->role === 'kurir') $readAllRoute = 'kurir.notifikasi.read-all';
                            @endphp
                            <form action="{{ route($readAllRoute) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-teal-600 font-bold hover:underline">Tandai semua dibaca</button>
                            </form>
                        </div>
                        <div class="max-h-80 overflow-y-auto text-left">
                            @forelse($filteredUnreadNotifs->take(5) as $notif)
                                <div class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition-colors cursor-pointer {{ $notif->read_at ? '' : 'bg-teal-50/30' }}">
                                    <p class="text-sm font-bold text-slate-800 mb-0.5">{{ $notif->data['title'] ?? 'Notifikasi Baru' }}</p>
                                    <p class="text-xs text-slate-500">{{ $notif->data['message'] ?? '' }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center">
                                    <p class="text-xs text-slate-500 font-medium">Tidak ada notifikasi baru.</p>
                                </div>
                            @endforelse
                        </div>
                        @php
                            $allNotifRoute = 'notifikasi';
                            if (Auth::user()->role === 'admin') $allNotifRoute = 'admin.notifikasi';
                            elseif (Auth::user()->role === 'mitra') $allNotifRoute = 'mitra.notifikasi';
                            elseif (Auth::user()->role === 'kurir') $allNotifRoute = 'kurir.notifikasi';
                        @endphp
                        <a href="{{ route($allNotifRoute) }}" class="block px-4 py-2 text-center text-xs text-teal-600 font-bold bg-slate-50 hover:bg-slate-100 transition-colors">Lihat Semua Notifikasi</a>
                    </div>
                </div>
                
                @if(Auth::user() && Auth::user()->role === 'kurir')
                    @php
                        // Hitung rata-rata rating untuk header
                        $avgRatingHeader = \App\Models\Rating::where('target_id', Auth::id())->where('target_role', 'kurir')->avg('bintang') ?? 5.0;
                    @endphp
                    <a href="{{ route('kurir.rating') }}" class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-100 hover:bg-amber-100 transition-colors mr-2">
                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-xs font-black text-amber-700">{{ number_format($avgRatingHeader, 1) }}</span>
                    </a>
                    
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-100 mr-4">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        <span class="text-xs font-black text-emerald-700">100%</span>
                    </div>
                @endif
                
                @if(Auth::user() && Auth::user()->role === 'customer')
                <a href="{{ route('cart') }}" class="relative p-2 text-slate-400 hover:text-teal-600 transition-colors hidden sm:block">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                    <span class="absolute top-0 right-0 w-4 h-4 bg-teal-500 text-white text-[10px] font-bold flex items-center justify-center rounded-full">3</span>
                </a>
                @endif
                
                <div class="w-px h-6 bg-slate-200 mx-1 hidden sm:block"></div>

                <div class="flex items-center gap-3 ml-1 sm:ml-0">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Rafi Hariman' }}</p>
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold mt-0.5">{{ Auth::user()->role ?? 'Customer' }}</p>
                    </div>
                    <a href="{{ Auth::user()->role === 'kurir' ? route('kurir.profil') : route('profile') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm shadow-inner border-2 border-slate-700 hover:scale-105 transition-transform">
                        {{ substr(Auth::user()->name ?? 'RH', 0, 2) }}
                    </a>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        @yield('content')

    </main>
</div>

<script>
    function dashboardLayout() {
        return {
            // Any global state can go here
        }
    }
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('toggleBtn');
    function toggleSidebar() {
        if (window.innerWidth >= 1024) { sidebar.classList.toggle('lg:-ml-64'); }
        else { sidebar.classList.toggle('-translate-x-full'); overlay.classList.toggle('hidden'); }
    }
    if(btn) btn.addEventListener('click', toggleSidebar);
    if(overlay) overlay.addEventListener('click', toggleSidebar);
</script>

@stack('scripts')
</body>
</html>
