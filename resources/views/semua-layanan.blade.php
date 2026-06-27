<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Layanan — WashRiders</title>
    <meta name="description" content="Pilih kategori layanan laundry WashRiders sesuai kebutuhan Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-tr from-orange-50/30 via-white to-teal-50/60 text-slate-800 overflow-x-hidden flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    @include('components.navbar')

    {{-- MAIN CONTENT --}}
    <main class="flex-grow pt-24 pb-20 md:pt-32 md:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto inline-flex">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.488.488 0 00-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.07.62-.07.94s.02.64.07.94l-2.03 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
                    Daftar Lengkap
                </div>
                
                <div class="flex items-center justify-center gap-4 mb-4">
                    <a href="{{ url('/') }}#layanan" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 shadow-sm flex items-center justify-center text-slate-500 hover:text-brand-600 transition-all z-20 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Semua Kategori Layanan</h1>
                </div>

                <p class="text-lg text-slate-500 max-w-2xl mx-auto">Pilih kategori layanan laundry yang paling sesuai dengan kebutuhan dan jenis material barang Anda.</p>
            </div>

            <!-- Grid Layanan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($services as $lyn)
                    <div class="relative bg-white rounded-3xl p-7 shadow-sm border border-slate-100 hover:shadow-lg hover:border-brand-300 hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                        {{-- Link Seluruh Kartu ke Detail Layanan --}}
                        <a href="{{ route('services.show', $lyn->slug) }}" class="absolute inset-0 z-10" aria-label="Lihat Detail {{ $lyn->nama }}"></a>

                        <div class="w-20 h-20 rounded-full bg-brand-50 flex items-center justify-center mb-5 overflow-hidden border-2 border-brand-100 group-hover:border-brand-400 group-hover:shadow-lg group-hover:shadow-brand-500/20 transition-all duration-300">
                            <img src="{{ asset('images/layanan/' . $lyn->image) }}" alt="{{ $lyn->nama }}" class="w-12 h-12 object-contain">
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-brand-600 transition-colors">{{ $lyn->nama }}</h3>
                        <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-[11px] uppercase tracking-wider font-bold mb-2 self-start">Mulai {{ $lyn->harga_label }}/{{ $lyn->satuan }}</span>
                        @if($lyn->poin_didapat > 0)
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-[10px] uppercase tracking-wider font-bold mb-3 border border-orange-100 self-start">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Dapatkan +{{ $lyn->poin_didapat }} Poin
                            </span>
                        @endif
                        <p class="text-sm text-slate-500 leading-relaxed mb-4">{{ Str::limit($lyn->deskripsi, 80) }}</p>
                        
                        {{-- Tombol Pesan Sekarang dengan Guest Logic --}}
                        <div class="mt-auto pt-4 relative z-20">
                            @guest
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-800 transition-colors relative z-20">
                                    Pesan Sekarang <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </a>
                            @else
                                <a href="{{ route('cart') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-800 transition-colors relative z-20">
                                    Pesan Sekarang <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </a>
                            @endguest
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    @include('components.footer')

    {{-- SCRIPTS --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Navbar scroll effect
        var navbar = document.getElementById('navbar');
        if (navbar) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 20) {
                    navbar.classList.add('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
                } else {
                    navbar.classList.remove('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
                }
            });
        }

        // Mobile menu toggle
        var menuBtn = document.getElementById('mobileMenuBtn');
        var mobileMenu = document.getElementById('mobileMenu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
            mobileMenu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                });
            });
        }
    });
    </script>
</body>
</html>
