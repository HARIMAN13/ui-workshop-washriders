{{-- ============================================================
     NAVBAR — Shared Component
     ============================================================ --}}
<header id="navbar" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <nav class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group" id="nav-logo">
                <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center shadow-lg shadow-brand-600/25 group-hover:shadow-brand-600/40 transition-shadow overflow-hidden p-0.5 border border-brand-100">
                    <img src="{{ asset('images/hero-rider.png') }}" alt="WashRiders Mascot" class="w-full h-full object-contain drop-shadow-sm">
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Wash<span class="text-brand-600">Riders</span>
                </span>
            </a>

            {{-- Desktop Nav Links --}}
            <div class="hidden lg:flex items-center gap-x-1 xl:gap-x-3" id="nav-links">
                <a href="{{ url('/') }}#layanan" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Layanan</a>
                <a href="{{ url('/') }}#cara-kerja" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Cara Kerja</a>
                <a href="{{ url('/') }}#tentang" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Tentang</a>
                
                {{-- Dropdown Gabung Mitra --}}
                <div class="relative">
                    <button id="btnGabungMitra" class="btn-ghost !px-2.5 text-sm flex items-center gap-1 whitespace-nowrap">
                        Gabung Mitra
                        <svg class="w-4 h-4 text-slate-400 hover:text-brand-600 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div id="menuGabungMitra" class="absolute hidden top-full left-0 mt-2 w-48 bg-white shadow-lg rounded-xl z-50 overflow-hidden border border-gray-100">
                        <a href="{{ url('/info-mitra') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 font-semibold transition-colors whitespace-nowrap">Mitra Drop Point</a>
                        <a href="{{ url('/info-kurir') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 font-semibold transition-colors whitespace-nowrap">Karier Kurir</a>
                    </div>
                </div>

                <a href="{{ url('/') }}#informasi" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Informasi</a>
                <a href="{{ url('/') }}#lokasi" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Lokasi</a>
                <a href="{{ url('/') }}#artikel" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Artikel</a>
                <a href="{{ url('/') }}#kontak" class="btn-ghost !px-2.5 text-sm whitespace-nowrap">Kontak</a>
            </div>

            {{-- CTA --}}
            <div class="flex items-center gap-3" id="nav-actions">
                <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-ghost text-brand-600 font-semibold">
                    Masuk
                </a>
                <a href="{{ route('login') }}" class="btn-primary !py-2.5 !px-5 text-sm" id="nav-cta">
                    Mulai Pesan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition" id="mobileMenuBtn" aria-label="Menu">
                <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
        </nav>
    </div>

    {{-- Mobile Menu --}}
    <div class="md:hidden hidden bg-white/95 backdrop-blur-xl border-t border-slate-100 shadow-lg" id="mobileMenu">
        <div class="section-container py-4 flex flex-col gap-1">
            <a href="{{ url('/') }}#layanan" class="btn-ghost justify-start">Layanan</a>
            <a href="{{ url('/') }}#cara-kerja" class="btn-ghost justify-start">Cara Kerja</a>
            <a href="{{ url('/') }}#tentang" class="btn-ghost justify-start">Tentang</a>
            
            <div class="px-3 py-1.5">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Gabung Mitra</p>
                <div class="flex flex-col gap-0.5 pl-3 border-l-2 border-slate-100">
                    <a href="{{ url('/info-mitra') }}" class="btn-ghost justify-start !py-1.5 text-sm text-brand-600">Mitra Drop Point</a>
                    <a href="{{ url('/info-kurir') }}" class="btn-ghost justify-start !py-1.5 text-sm text-brand-600">Karier Kurir</a>
                </div>
            </div>

            <a href="{{ url('/') }}#informasi" class="btn-ghost justify-start">Informasi</a>
            <a href="{{ url('/') }}#mitra" class="btn-ghost justify-start">Lokasi</a>
            <a href="{{ url('/') }}#artikel" class="btn-ghost justify-start">Artikel</a>
            <a href="{{ url('/') }}#kontak" class="btn-ghost justify-start">Kontak</a>
            <hr class="my-2 border-slate-100">
            <a href="{{ route('login') }}" class="btn-primary text-center">Masuk / Daftar</a>
        </div>
    </div>

    {{-- Script untuk Navbar --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika Dropdown Gabung Mitra
            const btnGabungMitra = document.getElementById('btnGabungMitra');
            const menuGabungMitra = document.getElementById('menuGabungMitra');

            if (btnGabungMitra && menuGabungMitra) {
                // Toggle dropdown saat tombol diklik
                btnGabungMitra.addEventListener('click', function(e) {
                    e.stopPropagation(); // Mencegah klik menembus ke document
                    menuGabungMitra.classList.toggle('hidden');
                });

                // Sembunyikan dropdown saat klik di luar elemen
                document.addEventListener('click', function(e) {
                    if (!btnGabungMitra.contains(e.target) && !menuGabungMitra.contains(e.target)) {
                        menuGabungMitra.classList.add('hidden');
                    }
                });
            }

            // Logika Mobile Menu
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });

                // Close on link click
                mobileMenu.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                    });
                });
            }
        });
    </script>
</header>
