<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->nama }} — WashRiders</title>
    <meta name="description" content="Layanan {{ $service->nama }} dari WashRiders. {{ Str::limit($service->deskripsi, 150) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .service-bg {
            background: linear-gradient(180deg, #0d9488 0%, #0f766e 100%);
        }
        .service-circle {
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.05) 70%, transparent 100%);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 overflow-x-hidden">

    {{-- ============================================================
         MOBILE-APP STYLE CONTAINER
         ============================================================ --}}
    <div class="max-w-md mx-auto bg-white min-h-screen shadow-2xl shadow-slate-900/10 relative flex flex-col">

        {{-- ============================================================
             HEADER — Background Teal + Gambar 3D
             ============================================================ --}}
        <div class="service-bg relative overflow-hidden pb-6">
            {{-- Decorative circles --}}
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-white/5"></div>

            {{-- Top Bar --}}
            <div class="relative z-10 flex items-center justify-between px-5 pt-5 pb-4">
                @guest
                    <a href="{{ url('/') }}#layanan" class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm flex items-center justify-center hover:bg-white/25 transition-colors" id="btn-back" aria-label="Kembali">
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm flex items-center justify-center hover:bg-white/25 transition-colors" id="btn-back" aria-label="Kembali">
                @endauth
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                </a>
                <span class="text-white/80 text-sm font-semibold tracking-wide">Detail Layanan</span>
                <div class="w-10"></div> {{-- Spacer --}}
            </div>

            {{-- Service Image (Circle Container) --}}
            <div class="relative z-10 flex items-center justify-center py-6">
                <div class="service-circle w-52 h-52 sm:w-60 sm:h-60 rounded-full flex items-center justify-center border-2 border-white/10">
                    <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-full bg-white/10 flex items-center justify-center overflow-hidden shadow-xl shadow-teal-900/30">
                        <img src="{{ asset('images/layanan/' . $service->image) }}" alt="{{ $service->nama }}" class="w-[80%] h-[80%] object-contain drop-shadow-lg" loading="eager">
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================
             CONTENT AREA
             ============================================================ --}}
        <div class="flex-1 px-6 pt-6 pb-28">

            {{-- Nama Layanan --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $service->nama }}</h1>
                <p class="text-sm text-slate-400 mt-1">WashRiders Premium Service</p>
            </div>

            {{-- Harga & Min Order --}}
            <div class="flex items-center justify-between bg-slate-50 rounded-2xl p-5 mb-6 border border-slate-100">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Harga</p>
                    <p class="text-xl font-extrabold text-teal-600"><span id="display-price">{{ $service->harga_label }}</span><span class="text-sm font-medium text-slate-400">/{{ $service->satuan }}</span></p>
                </div>
                <div class="w-px h-10 bg-slate-200"></div>
                <div class="text-right">
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Min. Order</p>
                    <p class="text-xl font-extrabold text-slate-700">{{ $service->min_order }}</p>
                </div>
            </div>

            @if($service->poin_didapat > 0)
            <div class="flex items-center gap-3 bg-orange-50 rounded-2xl p-4 mb-6 border border-orange-100">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm text-orange-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] text-orange-600/80 uppercase tracking-wider font-bold mb-0.5">Bonus Poin</p>
                    <p class="text-sm font-black text-orange-600">Dapatkan +{{ $service->poin_didapat }} Poin</p>
                </div>
            </div>
            @endif

            {{-- Varian Ukuran --}}
            @if($service->has_ukuran)
            <div class="mb-6">
                <h2 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-3">Pilih Ukuran</h2>
                <div class="grid grid-cols-3 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="ukuran_radio" value="kecil" class="peer sr-only" checked>
                        <div class="w-full text-center bg-white border border-slate-200 rounded-xl py-3 peer-checked:bg-teal-50 peer-checked:border-teal-500 peer-checked:ring-1 peer-checked:ring-teal-500 transition-all">
                            <span class="block text-sm font-bold text-slate-700 peer-checked:text-teal-700">Kecil</span>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="ukuran_radio" value="sedang" class="peer sr-only">
                        <div class="w-full text-center bg-white border border-slate-200 rounded-xl py-3 peer-checked:bg-teal-50 peer-checked:border-teal-500 peer-checked:ring-1 peer-checked:ring-teal-500 transition-all">
                            <span class="block text-sm font-bold text-slate-700 peer-checked:text-teal-700">Sedang</span>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="ukuran_radio" value="besar" class="peer sr-only">
                        <div class="w-full text-center bg-white border border-slate-200 rounded-xl py-3 peer-checked:bg-teal-50 peer-checked:border-teal-500 peer-checked:ring-1 peer-checked:ring-teal-500 transition-all">
                            <span class="block text-sm font-bold text-slate-700 peer-checked:text-teal-700">Besar</span>
                        </div>
                    </label>
                </div>
            </div>
            @endif

            {{-- Deskripsi --}}
            <div class="mb-6">
                <h2 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-3">Description</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $service->deskripsi }}
                </p>
            </div>

            {{-- Keunggulan --}}
            <div class="mb-6">
                <h2 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-3">Keunggulan</h2>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Deterjen Premium</p>
                            <p class="text-xs text-slate-400">Menggunakan produk berkualitas tinggi</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Proses Profesional</p>
                            <p class="text-xs text-slate-400">Ditangani oleh tenaga ahli berpengalaman</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Jemput & Antar</p>
                            <p class="text-xs text-slate-400">Kurir datang ke lokasi Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================
             BOTTOM ACTION BAR — Qty + Pesan Button
             ============================================================ --}}
        <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white border-t border-slate-100 px-6 py-4 z-30 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
            <div class="flex items-center gap-2 sm:gap-3">
                {{-- Quantity Selector --}}
                <div class="flex items-center h-12 sm:h-14 bg-slate-50 rounded-xl border border-slate-200 overflow-hidden shrink-0">
                    <button type="button" id="btn-minus" class="w-10 sm:w-12 h-full flex items-center justify-center text-slate-500 hover:bg-slate-100 active:bg-slate-200 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                    </button>
                    <span id="qty-value" class="w-8 sm:w-10 text-center text-base sm:text-lg font-bold text-slate-800 select-none">1</span>
                    <button type="button" id="btn-plus" class="w-10 sm:w-12 h-full flex items-center justify-center text-slate-500 hover:bg-slate-100 active:bg-slate-200 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </button>
                </div>

                {{-- Form Hidden untuk Tambah Keranjang --}}
                <form id="form-add-cart" action="{{ route('cart.add') }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="id" value="{{ $service->slug }}">
                    <input type="hidden" name="name" value="{{ $service->nama }}">
                    <input type="hidden" name="price" id="form-price" value="{{ $service->harga }}">
                    <input type="hidden" name="type" value="{{ $service->satuan }}">
                    <input type="hidden" name="poin" value="{{ $service->poin_didapat }}">
                    <input type="hidden" name="img" value="{{ $service->image ?? 'pakaian.png' }}">
                    <input type="hidden" name="qty" id="form-qty" value="1">
                    <input type="hidden" name="ukuran" id="form-ukuran" value="{{ $service->has_ukuran ? 'kecil' : '' }}">
                    <input type="hidden" name="redirect_to_cart" id="form-redirect" value="0">
                </form>

                {{-- Add to Cart Button (NEW SINGLE BUTTON) --}}
                @php
                    // Logika Waktu Operasional (07:00 - 22:00 WIB)
                    $now = \Carbon\Carbon::now('Asia/Jakarta');
                    $openTime = \Carbon\Carbon::createFromTime(7, 0, 0, 'Asia/Jakarta');
                    $closeTime = \Carbon\Carbon::createFromTime(22, 0, 0, 'Asia/Jakarta');
                    $isOpen = true; // $now->between($openTime, $closeTime); (Dibuka sementara untuk dummy test)
                @endphp

                @if($isOpen)
                    <button type="button" onclick="submitCart(true)" id="btn-tambah-keranjang"
                       class="flex-1 h-12 sm:h-14 bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-bold text-sm sm:text-base rounded-xl shadow-lg shadow-teal-600/25 hover:shadow-xl hover:shadow-teal-600/30 transition-all duration-300 flex items-center justify-center gap-2 px-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        Tambah ke Keranjang
                    </button>
                @else
                    <button disabled id="btn-tambah-keranjang-disabled"
                       class="flex-1 h-12 sm:h-14 bg-slate-300 text-slate-500 font-bold text-sm sm:text-base rounded-xl flex items-center justify-center gap-2 px-2 cursor-not-allowed">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Tutup (Buka 07:00)
                    </button>
                @endif
            </div>
        </div>

    </div>

    <script>
    function submitCart(goToCart) {
        @if(!auth()->check())
            window.location.href = "{{ route('login') }}";
            return;
        @endif
        
        document.getElementById('form-qty').value = document.getElementById('qty-value').textContent;
        document.getElementById('form-redirect').value = goToCart ? '1' : '0';
        document.getElementById('form-add-cart').submit();
    }
    </script>

    {{-- ============================================================
         QUANTITY SCRIPT (Vanilla JS)
         ============================================================ --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var qty = 1;
        var qtyEl = document.getElementById('qty-value');
        var minusBtn = document.getElementById('btn-minus');
        var plusBtn = document.getElementById('btn-plus');

        minusBtn.addEventListener('click', function() {
            if (qty > 1) {
                qty--;
                qtyEl.textContent = qty;
            }
        });

        plusBtn.addEventListener('click', function() {
            if (qty < 99) {
                qty++;
                qtyEl.textContent = qty;
            }
        });

        // Logika Varian Ukuran
        var hasUkuran = {{ $service->has_ukuran ? 'true' : 'false' }};
        if (hasUkuran) {
            var hargaKecil = {{ $service->harga_kecil ?? 0 }};
            var hargaSedang = {{ $service->harga_sedang ?? 0 }};
            var hargaBesar = {{ $service->harga_besar ?? 0 }};
            var radios = document.querySelectorAll('input[name="ukuran_radio"]');
            var displayPrice = document.getElementById('display-price');
            var formPrice = document.getElementById('form-price');
            var formUkuran = document.getElementById('form-ukuran');

            function updatePrice() {
                var selected = document.querySelector('input[name="ukuran_radio"]:checked').value;
                var currentPrice = 0;
                if (selected === 'kecil') currentPrice = hargaKecil;
                else if (selected === 'sedang') currentPrice = hargaSedang;
                else if (selected === 'besar') currentPrice = hargaBesar;

                displayPrice.textContent = 'Rp ' + currentPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                formPrice.value = currentPrice;
                formUkuran.value = selected;
            }

            radios.forEach(function(radio) {
                radio.addEventListener('change', updatePrice);
            });

            // Trigger once on load to set initial state correctly
            updatePrice();
        }
    });
    </script>

</body>
</html>
