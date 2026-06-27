<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Layanan — WashRiders</title>
    <meta name="description" content="Jelajahi semua kategori layanan laundry WashRiders">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased overflow-hidden">

<div class="flex h-screen bg-slate-50 overflow-hidden w-full relative">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-teal-700 to-teal-900 text-white transform -translate-x-full lg:relative lg:translate-x-0 transition-all duration-300 flex flex-col h-full shadow-2xl lg:shadow-none border-r border-teal-800/50">
        <div class="h-16 flex items-center px-6 border-b border-teal-800/50 font-extrabold text-white text-2xl flex-shrink-0 tracking-tight">
            WashRiders
        </div>
        
        <!-- User Identity Block -->
        <div class="px-5 py-5 border-b border-teal-800/50">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 flex items-center gap-4 border border-white/10 shadow-sm">
                <div class="w-11 h-11 rounded-full bg-teal-500 flex items-center justify-center text-base font-bold shadow-inner border-2 border-white/80 ring-2 ring-white/20">
                    {{ substr(Auth::user()->name ?? 'RH', 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-extrabold text-white truncate drop-shadow-sm tracking-wide">{{ Auth::user()->name ?? 'Rafi Hariman' }}</p>
                    <p class="text-[10px] text-teal-100 font-bold uppercase tracking-widest mt-0.5">Customer</p>
                </div>
            </div>
        </div>

        <div class="p-4 flex-1 overflow-y-auto space-y-2 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
            <p class="text-xs font-bold text-teal-100 mb-2 px-2 mt-2 tracking-wider">MENU UTAMA</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Beranda
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Pesanan Saya
            </a>
            <a href="{{ url('/cart') }}" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                Keranjang
            </a>
            <a href="{{ url('/vouchers') }}" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                Voucher
            </a>
            <a href="{{ url('/history') }}" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                History
            </a>
            <a href="{{ url('/#mitra') }}" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Find Drop Point
            </a>
            <p class="text-xs font-bold text-teal-100 mb-2 px-2 mt-6 tracking-wider">SISTEM</p>
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Bantuan
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 hover:bg-white/10 text-teal-50 hover:text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pengaturan
            </a>
        </div>
        
        <!-- Bottom Logout Block -->
        <div class="p-4 border-t border-teal-800/50 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-3 py-2.5 text-red-300 hover:text-white hover:bg-red-500/80 rounded-xl font-bold transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden transition-all duration-300 w-full relative">
        
        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
            <button id="toggleBtn" class="text-slate-500 hover:text-slate-800 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div class="hidden lg:flex items-center text-sm font-semibold text-slate-500 ml-4">
                <span class="text-slate-400">WashRiders</span>
                <span class="mx-2">&middot;</span>
                <span class="text-slate-400">Customer</span>
                <span class="mx-2">&middot;</span>
                <span class="text-slate-800">Semua Layanan</span>
            </div>
            
            <div class="text-right flex items-center gap-2 sm:gap-4">
                <a href="{{ url('/cart') }}" class="relative p-2 text-slate-400 hover:text-teal-600 transition-colors">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                </a>
                
                <div class="w-px h-6 bg-slate-200 mx-1"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Rafi Hariman' }}</p>
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold mt-0.5">Customer</p>
                    </div>
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm shadow-inner border-2 border-slate-700">
                        {{ substr(Auth::user()->name ?? 'RH', 0, 2) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="p-6 md:p-8 flex-1 overflow-y-auto">
            
            <!-- Back Button & Page Title -->
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 shadow-sm flex items-center justify-center text-slate-500 hover:text-teal-600 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800">Semua Layanan</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Pilih kategori layanan laundry sesuai kebutuhan Anda.</p>
                </div>
            </div>

            <!-- Grid Layanan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pb-8">
                @foreach($services as $lyn)
                    <a href="{{ url('/layanan/' . $lyn->slug) }}" class="bg-white rounded-3xl p-7 shadow-sm border border-slate-100 hover:shadow-lg hover:border-teal-300 hover:-translate-y-1 transition-all duration-300 group block">
                        <div class="w-20 h-20 rounded-full bg-teal-50 flex items-center justify-center mb-5 overflow-hidden border-2 border-teal-100 group-hover:border-teal-400 group-hover:shadow-lg group-hover:shadow-teal-500/20 transition-all duration-300">
                            <img src="{{ asset('images/layanan/' . $lyn->image) }}" alt="{{ $lyn->nama }}" class="w-12 h-12 object-contain">
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-teal-600 transition-colors">{{ $lyn->nama }}</h3>
                        <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-[11px] uppercase tracking-wider font-bold mb-2">Mulai {{ $lyn->harga_label }}/{{ $lyn->satuan }}</span>
                        @if($lyn->poin_didapat > 0)
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-[10px] uppercase tracking-wider font-bold mb-3 border border-orange-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Dapatkan +{{ $lyn->poin_didapat }} Poin
                            </span>
                        @endif
                        <p class="text-sm text-slate-500 leading-relaxed mb-4">{{ Str::limit($lyn->deskripsi, 80) }}</p>
                        <span class="inline-flex items-center gap-1 text-sm font-semibold text-teal-600 group-hover:text-teal-800 transition-colors">Pesan Sekarang <span class="group-hover:translate-x-1 transition-transform">&rarr;</span></span>
                    </a>
                @endforeach
            </div>

        </div>
    </main>
</div>

<!-- Sidebar Toggle Script -->
<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
    
    toggleBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>

</body>
</html>
