<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WashRiders — Laundry Delivery Service</title>
    <meta name="description" content="WashRiders — Platform Laundry Delivery modern berbasis kurir. Pesan dari genggaman, kurir kami siap menjemput dan mengantarkan pakaian Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">

    {{-- ============================================================
         NAVBAR
         ============================================================ --}}
    @include('components.navbar')

    {{-- ============================================================
         HERO SECTION
         ============================================================ --}}
    <section class="relative pt-20 pb-8 md:pt-24 md:pb-12 overflow-hidden min-h-[100dvh] flex flex-col md:min-h-0 md:block" id="hero">
        {{-- BG Decorations --}}
        <div class="absolute inset-0 -z-10">
            <div class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full bg-brand-100/60 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 w-[400px] h-[400px] rounded-full bg-amber-100/40 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] rounded-full bg-brand-50/80 blur-3xl"></div>
        </div>

        <div class="section-container flex-1 flex flex-col justify-center md:block">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-6 lg:gap-10 flex-1 py-4 lg:py-8">
                {{-- Text --}}
                <div class="flex-1 text-center lg:text-left max-w-2xl lg:max-w-none animate-fade-in-up flex flex-col md:block w-full">
                    <div class="my-auto md:my-0">
                        <div class="badge bg-brand-100 text-brand-700 mb-3 lg:mb-4 mx-auto lg:mx-0 w-max">
                            <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                            Platform Laundry #1 di Surabaya
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-5xl xl:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.1] mb-3 lg:mb-4">
                            Cucian Bersih,<br>
                            <span class="bg-gradient-to-r from-brand-600 to-brand-400 bg-clip-text text-transparent">
                                Tanpa Keluar Rumah.
                            </span>
                        </h1>

                        <p class="text-base sm:text-lg lg:text-lg text-slate-500 leading-relaxed mb-5 lg:mb-8 max-w-xl mx-auto lg:mx-0">
                            Pesan dari genggaman Anda. Kurir WashRiders siap menjemput dan mengantarkan kembali pakaian Anda dalam keadaan sempurna.
                        </p>

                        <div class="flex flex-col sm:flex-row items-center gap-3 justify-center lg:justify-start">
                            <a href="{{ route('login') }}" class="btn-primary text-sm sm:text-base w-full sm:w-auto" id="hero-cta-primary">
                                Mulai Pesan Sekarang
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                            <a href="#cara-kerja" class="btn-secondary text-sm sm:text-base w-full sm:w-auto" id="hero-cta-secondary">
                                Lihat Cara Kerja
                            </a>
                        </div>
                    </div>

                    {{-- Trust Indicators --}}
                    <div class="mt-auto md:mt-8 flex items-center gap-4 lg:gap-6 justify-center lg:justify-start flex-wrap pb-2 md:pb-0">
                        <div class="flex items-center gap-2 text-sm text-slate-500">
                            <svg class="w-5 h-5 text-brand-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <span class="font-semibold text-slate-700">4.9</span> Rating
                        </div>
                        <div class="w-px h-5 bg-slate-200"></div>
                        <div class="text-sm text-slate-500">
                            <span class="font-semibold text-slate-700">2,500+</span> Pelanggan
                        </div>
                    </div>
                </div>

                {{-- Hero Image --}}
                <div class="flex-1 relative animate-fade-in-up animation-delay-300 w-full max-w-[280px] sm:max-w-none mx-auto lg:mx-0">
                    <div class="relative flex items-center justify-center">
                        {{-- Glow --}}
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-400/20 to-brand-600/20 rounded-full blur-2xl scale-90"></div>
                        {{-- Image Container (LINGKARAN PENUH) --}}
                        <div class="relative bg-gradient-to-br from-brand-50 to-brand-100 rounded-full w-full aspect-square sm:w-[320px] sm:h-[320px] lg:w-[340px] lg:h-[340px] xl:w-[360px] xl:h-[360px] border border-brand-200/50 shadow-2xl shadow-brand-500/10 flex items-center justify-center overflow-hidden">
                            <img
                                src="{{ asset('images/hero-rider.png') }}"
                                alt="Kurir WashRiders siap melayani"
                                class="w-[80%] animate-float object-contain"
                                loading="eager"
                            >
                        </div>
                        {{-- Floating Card 1 --}}
                        <div class="absolute -bottom-2 -left-2 sm:-bottom-4 sm:-left-4 lg:-bottom-6 lg:-left-6 card p-2 sm:p-3 lg:p-4 flex items-center gap-2 lg:gap-3 animate-fade-in-up animation-delay-700">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-lg lg:rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] lg:text-xs text-slate-500">Status</p>
                                <p class="text-xs lg:text-sm font-bold text-slate-800">Pesanan Selesai!</p>
                            </div>
                        </div>
                        {{-- Floating Card 2 --}}
                        <div class="absolute -top-2 -right-2 sm:-top-4 sm:-right-4 lg:-top-6 lg:-right-6 card p-2 sm:p-3 lg:p-4 flex items-center gap-2 lg:gap-3 animate-fade-in-up animation-delay-500">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-lg lg:rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] lg:text-xs text-slate-500">Reward</p>
                                <p class="text-xs lg:text-sm font-bold text-slate-800">+50 Poin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         LAYANAN / SERVICES
         ============================================================ --}}
    <section id="layanan" class="py-20 md:py-28 bg-gradient-to-tr from-orange-50/30 via-white to-teal-50/60">
        <div class="section-container">
            {{-- Header --}}
            <div class="text-center mb-2 max-w-2xl mx-auto" data-animate>
                <div class="badge bg-brand-100 text-brand-700 mb-2 mx-auto">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.488.488 0 00-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.07.62-.07.94s.02.64.07.94l-2.03 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
                    Layanan Kami
                </div>
                <h2 class="section-title mb-2">Kategori Layanan Premium</h2>
                <p class="section-subtitle mx-auto">Pilih layanan perawatan terbaik yang disesuaikan khusus untuk berbagai jenis material barang Anda.</p>
            </div>

            @php
                $layananCarousel = \App\Models\Service::orderBy('id', 'asc')->get()->map(function($service) {
                    return [
                        'slug' => $service->slug,
                        'nama' => $service->nama,
                        'harga' => $service->harga_label . '/' . $service->satuan,
                        'img' => $service->image ?: 'pakaian.png',
                        'poin' => $service->poin_didapat
                    ];
                })->toArray();
            @endphp

            <div class="mb-2 text-right pr-4" data-animate>
                @guest
                    <a href="{{ url('/semua-layanan') }}" class="text-sm text-brand-600 font-semibold hover:underline">Lihat Semua &rarr;</a>
                @else
                    <a href="{{ url('/kategori') }}" class="text-sm text-brand-600 font-semibold hover:underline">Lihat Semua &rarr;</a>
                @endguest
            </div>

                <!-- Carousel Container -->
                <div id="landingCarousel" class="relative bg-gradient-to-br from-sky-100 via-sky-50 to-blue-100 rounded-3xl py-4 px-4 sm:py-6 sm:px-8 overflow-hidden shadow-sm border border-sky-100" data-animate>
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
                        <button onclick="carouselPrev()" class="w-10 h-10 rounded-full bg-white/80 hover:bg-white shadow-md flex items-center justify-center text-slate-600 hover:text-brand-600 transition-all active:scale-90 z-20 relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <div class="text-center min-w-[140px] z-20 relative select-none">
                            <h3 id="carouselTitle" class="text-xl sm:text-2xl font-extrabold text-slate-800 leading-tight transition-opacity duration-300"></h3>
                            <p id="carouselPrice" class="text-xs sm:text-sm text-brand-600 font-bold mt-1 transition-opacity duration-300"></p>
                            <p id="carouselPoin" class="text-[10px] sm:text-xs text-orange-600 font-bold mt-1.5 transition-opacity duration-300"></p>
                            @guest
                                <p class="text-[0.65rem] text-slate-400 mt-1 uppercase tracking-wider font-semibold">Login untuk Pesan</p>
                            @endguest
                        </div>
                        <button onclick="carouselNext()" class="w-10 h-10 rounded-full bg-white/80 hover:bg-white shadow-md flex items-center justify-center text-slate-600 hover:text-brand-600 transition-all active:scale-90 z-20 relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <!-- Dot Indicators -->
                    <div id="carouselDots" class="flex justify-center gap-2 mt-4 relative z-20"></div>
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
                            // If currentIdx === i, it will proceed to href naturally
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
                        node.style.pointerEvents = 'auto'; // allow clicks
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
                    
                    const poinEl = document.getElementById('carouselPoin');
                    if(active.poin > 0) {
                        poinEl.innerHTML = '<span class="px-2 py-0.5 bg-orange-100 rounded-full border border-orange-200">Dapatkan +' + active.poin + ' Poin</span>';
                        poinEl.style.display = 'block';
                    } else {
                        poinEl.style.display = 'none';
                    }

                    const dotsEl = document.getElementById('carouselDots');
                    dotsEl.innerHTML = '';
                    items.forEach((_, i) => {
                        const dot = document.createElement('button');
                        dot.className = 'w-2 h-2 rounded-full transition-all duration-300 relative z-20 ' +
                            (i === currentIdx ? 'bg-brand-500 w-6' : 'bg-slate-300 hover:bg-slate-400');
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
        </div>
    </section>

    {{-- ============================================================
         CARA KERJA / HOW IT WORKS
         ============================================================ --}}
    <section id="cara-kerja" class="py-20 md:py-28 bg-surface">
        <div class="section-container">
            <div class="text-center mb-16 max-w-2xl mx-auto" data-animate>
                <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                    Cara Kerja
                </div>
                <h2 class="section-title mb-4">Semudah 4 Langkah</h2>
                <p class="section-subtitle mx-auto">Proses cepat, transparan, dan tanpa ribet dari pesan hingga pakaian kembali ke tangan Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8" data-animate>
                {{-- Step 1 --}}
                <div class="relative text-center group" id="step-1">
                    <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white flex items-center justify-center text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-brand-600/25 group-hover:scale-110 transition-transform duration-300">1</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pesan Online</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Pilih layanan & jadwal penjemputan melalui platform kami.</p>
                    {{-- Connector --}}
                    <div class="hidden lg:block absolute top-8 left-[calc(50%+40px)] w-[calc(100%-80px)] border-t-2 border-dashed border-brand-200"></div>
                </div>
                {{-- Step 2 --}}
                <div class="relative text-center group" id="step-2">
                    <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white flex items-center justify-center text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-brand-600/25 group-hover:scale-110 transition-transform duration-300">2</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Kurir Jemput</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Kurir terverifikasi datang ke lokasi Anda untuk mengambil pakaian kotor.</p>
                    <div class="hidden lg:block absolute top-8 left-[calc(50%+40px)] w-[calc(100%-80px)] border-t-2 border-dashed border-brand-200"></div>
                </div>
                {{-- Step 3 --}}
                <div class="relative text-center group" id="step-3">
                    <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white flex items-center justify-center text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-brand-600/25 group-hover:scale-110 transition-transform duration-300">3</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Proses Cuci</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Pakaian diproses profesional. Pantau status real-time melalui akun Anda.</p>
                    <div class="hidden lg:block absolute top-8 left-[calc(50%+40px)] w-[calc(100%-80px)] border-t-2 border-dashed border-brand-200"></div>
                </div>
                {{-- Step 4 --}}
                <div class="relative text-center group" id="step-4">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-amber-500/25 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Antar Kembali</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Pakaian bersih diantar ke rumah Anda. Selesai & dapatkan reward poin!</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         TENTANG / ABOUT
         ============================================================ --}}
    <section id="tentang" class="py-20 md:py-28 bg-white">
        <div class="section-container">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20" data-animate>
                {{-- Image Side --}}
                <div class="flex-1 w-full">
                    <div class="relative bg-gradient-to-br from-brand-100 to-brand-200/50 rounded-3xl p-8 sm:p-12 min-h-[360px] flex items-center justify-center">
                        <img src="{{ asset('images/app-mockup.png') }}" alt="Aplikasi WashRiders" class="max-w-full max-h-[340px] object-contain rounded-2xl drop-shadow-xl" loading="lazy">
                        {{-- Floating Stats --}}
                        <div class="absolute -bottom-5 -right-5 card p-4 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-brand-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Pertumbuhan</p>
                                <p class="text-lg font-extrabold text-brand-600">+180%</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Text Side --}}
                <div class="flex-1">
                    <div class="badge bg-brand-100 text-brand-700 mb-4">
                        Tentang WashRiders
                    </div>
                    <h2 class="section-title mb-5">Revolusi Laundry <br class="hidden sm:block">dari Surabaya</h2>
                    <p class="text-slate-500 text-base leading-relaxed mb-8">
                        WashRiders membangun ekosistem digital yang menghubungkan pelanggan dengan kurir terverifikasi secara real-time. Dari penjemputan hingga pengantaran, setiap proses transparan dan terlacak.
                    </p>

                    {{-- Stats --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-5 rounded-2xl bg-surface border border-slate-100">
                            <div class="text-2xl font-extrabold text-brand-600 mb-1">99.5%</div>
                            <p class="text-sm text-slate-500">Kepuasan Pelanggan</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-surface border border-slate-100">
                            <div class="text-2xl font-extrabold text-brand-600 mb-1">24 Jam</div>
                            <p class="text-sm text-slate-500">Waktu Proses</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-surface border border-slate-100">
                            <div class="text-2xl font-extrabold text-brand-600 mb-1">50+</div>
                            <p class="text-sm text-slate-500">Kurir Aktif</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-surface border border-slate-100 col-span-2">
                            <div class="text-xl font-extrabold text-brand-600 mb-2">Jemput Antar Praktis & Transparan</div>
                            <p class="text-sm text-slate-500">Nikmati kemudahan layanan jemput antar pakaian langsung dari depan pintu Anda dengan tarif ongkir yang sangat terjangkau dan transparan, dihitung berdasarkan jarak (mulai dari Rp 8.000).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         INFO SECTION — Pembayaran, Jam, Lokasi, Ongkir
         ============================================================ --}}
    <section id="informasi" class="py-20 md:py-28 bg-surface">
        <div class="section-container">
            <div class="text-center mb-16 max-w-2xl mx-auto" data-animate>
                <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                    Informasi
                </div>
                <h2 class="section-title mb-4">Semua yang Perlu Anda Ketahui</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-animate>
                {{-- Metode Pembayaran --}}
                <div class="card p-6">
                    <div class="w-12 h-12 rounded-2xl bg-brand-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Metode Pembayaran</h3>
                    <ul class="text-sm text-slate-500 space-y-1">
                        <li>💵 COD (Bayar di Tempat)</li>
                        <li>📱 E-Wallet</li>
                        <li>📷 QRIS</li>
                        <li>🏦 VA Bank (BCA, Mandiri)</li>
                    </ul>
                </div>
                {{-- Jam Operasional --}}
                <div class="card p-6">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Jam Operasional</h3>
                    <p class="text-sm text-slate-500">Senin — Minggu</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1">07.00 — 20.00</p>
                    <p class="text-xs text-slate-400 mt-1">Waktu Indonesia Barat (WIB)</p>
                </div>
                {{-- Lokasi Stand Mitra --}}
                <div class="card p-6">
                    <div class="w-12 h-12 rounded-2xl bg-violet-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Layanan Offline</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Semua cabang Mitra WashRiders melayani pendaftaran pesanan secara offline (walk-in). Anda bisa datang langsung ke cabang terdekat dan scan QR Member untuk tetap mendapatkan poin.</p>
                </div>
                {{-- Skema Ongkir --}}
                <div class="card p-6">
                    <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Skema Ongkir</h3>
                    <p class="text-2xl font-extrabold text-brand-600">Rp 8.000</p>
                    <p class="text-sm text-slate-500 mt-1">untuk radius ≤ 5 km</p>
                    <p class="text-xs text-slate-400 mt-1">+ Rp 1.000/km setelahnya</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         LOKASI DROP POINT KAMI
         ============================================================ --}}
    <section id="mitra" class="py-16 md:py-20 bg-slate-50">
        <div class="section-container">
            <div class="text-center mb-12 max-w-2xl mx-auto" data-animate>
                <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto">
                    📍 Mitra Kami
                </div>
                <h2 class="section-title mb-4">Lokasi Drop Point WashRiders</h2>
                <p class="text-slate-500">Temukan layanan kasir offline kami di cabang Mitra terdekat.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6" data-animate>
                <div class="card p-6 border-t-4 border-brand-500">
                    <h3 class="text-base font-bold text-slate-900 mb-1">WashRiders Cabang Kertajaya</h3>
                    <p class="text-sm text-slate-500">Jl. Kertajaya No. 123, Surabaya</p>
                </div>
                <div class="card p-6 border-t-4 border-brand-500">
                    <h3 class="text-base font-bold text-slate-900 mb-1">WashRiders Cabang Pucang</h3>
                    <p class="text-sm text-slate-500">Jl. Pucang Anom No. 45, Surabaya</p>
                </div>
                <div class="card p-6 border-t-4 border-brand-500">
                    <h3 class="text-base font-bold text-slate-900 mb-1">WashRiders Cabang Rungkut</h3>
                    <p class="text-sm text-slate-500">Jl. Raya Rungkut No. 88, Surabaya</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         ARTIKEL / TIPS & INFO
         ============================================================ --}}
    <section id="artikel" class="py-16 md:py-20 bg-teal-50">
        <div class="section-container">
            <div class="text-center mb-12 max-w-2xl mx-auto" data-animate>
                <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    Artikel & Berita
                </div>
                <h2 class="section-title mb-4">Tips & Info Terbaru</h2>
                <p class="text-slate-500">Temukan panduan laundry profesional dan tips perawatan pakaian dari WashRiders.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mb-10" data-animate>
                @foreach($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="card card-hover group block overflow-hidden">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100 relative">
                        <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    </div>
                    <div class="p-5 flex flex-col h-full">
                        <p class="text-xs text-slate-400 mb-2 font-medium">{{ $article->created_at->format('d M Y') }}</p>
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug group-hover:text-brand-600 transition-colors line-clamp-2">
                            {{ $article->title }}
                        </h3>
                        <p class="text-sm text-slate-500 leading-relaxed line-clamp-3">
                            {{ $article->excerpt }}
                        </p>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="text-center" data-animate>
                <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600 hover:text-brand-700 bg-white border border-brand-200 hover:border-brand-300 rounded-full px-6 py-3 shadow-sm hover:shadow-md transition-all">
                    Lihat Semua Artikel
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================================================
         CTA BANNER
         ============================================================ --}}
    <section class="py-16 md:py-20">
        <div class="section-container">
            <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 rounded-3xl p-10 sm:p-16 text-center overflow-hidden" data-animate>
                {{-- BG Pattern --}}
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-brand-400 blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 w-60 h-60 rounded-full bg-amber-400 blur-3xl"></div>
                </div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-4">
                        Siap Mencoba WashRiders?
                    </h2>
                    <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                        Pesan kurir pertama Anda sekarang.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('login') }}" class="btn-primary !bg-white !text-slate-900 hover:!bg-brand-50 !shadow-xl !shadow-white/10 w-full sm:w-auto" id="cta-banner-btn">
                            Masuk & Pesan Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         FOOTER
         ============================================================ --}}
    @include('components.footer')

    {{-- ============================================================
         SCRIPTS
         ============================================================ --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ---- Navbar scroll effect ----
        var navbar = document.getElementById('navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                navbar.classList.add('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
            } else {
                navbar.classList.remove('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
            }
        });

        // Mobile menu toggle logic is now handled in components/navbar.blade.php

        // ---- Scroll animations ----
        var animateElements = document.querySelectorAll('[data-animate]');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        animateElements.forEach(function(el) {
            el.style.opacity = '0';
            observer.observe(el);
        });
    });
    </script>
</body>
</html>
