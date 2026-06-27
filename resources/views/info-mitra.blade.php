<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Mitra WashRiders — Buka Peluang Usaha</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">

    @include('components.navbar')

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-brand-50">
        <div class="absolute inset-0 z-0 opacity-20">
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-400 rounded-full blur-[100px] translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-amber-500 rounded-full blur-[80px] -translate-x-1/2 translate-y-1/2"></div>
        </div>
        
        <div class="section-container relative z-10 text-center max-w-4xl mx-auto">
            <div class="inline-block bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-4 py-1.5 text-sm font-semibold text-brand-200 mb-6 animate-fade-in-up">
                🤝 Kemitraan WashRiders
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6 animate-fade-in-up animation-delay-100">
                Buka Peluang Usaha Tanpa Ribet Bersama <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-amber-500">WashRiders</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-600 leading-relaxed mb-10 max-w-2xl mx-auto animate-fade-in-up animation-delay-200">
                Ubah lokasi nganggur Anda menjadi drop point laundry modern yang menghasilkan. Kami yang urus kurir dan pencucian, Anda tinggal terima pesanan dan raih keuntungan!
            </p>
            <div class="animate-fade-in-up animation-delay-300">
                <a href="{{ route('register') }}" class="btn-primary !px-8 !py-4 text-lg shadow-xl shadow-brand-500/30 hover:scale-105 transition-transform">
                    Daftar Mitra Kios Sekarang
                </a>
            </div>
        </div>
    </section>

    {{-- Keuntungan Section --}}
    <section class="py-20 bg-white">
        <div class="section-container">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Kenapa Memilih Kami?</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Bergabung dengan WashRiders memberikan Anda berbagai kemudahan dan dukungan penuh untuk mengembangkan usaha Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-500 transition-colors">
                        <svg class="w-8 h-8 text-brand-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Sistem Bagi Hasil Transparan</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Nikmati keuntungan yang jelas dan transparan dari setiap transaksi. Pendapatan langsung masuk ke saldo E-Wallet Anda secara otomatis tanpa potongan tersembunyi.</p>
                </div>

                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-500 transition-colors">
                        <svg class="w-8 h-8 text-brand-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Dukungan Sistem Aplikasi Canggih</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Kelola pesanan masuk, pantau status kurir, dan cek riwayat transaksi Anda melalui Dashboard khusus Mitra yang user-friendly dan responsif.</p>
                </div>

                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-500 transition-colors">
                        <svg class="w-8 h-8 text-brand-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.45" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Promosi Terpusat</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Kami terus mendatangkan pelanggan baru melalui marketing digital yang masif. Kios Anda akan otomatis dipromosikan ke seluruh pelanggan di sekitar lokasi.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Syarat Section --}}
    <section class="py-20 bg-surface border-t border-slate-100">
        <div class="section-container max-w-3xl">
            <div class="glass p-8 md:p-12 border-brand-200">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6 text-center">Persyaratan Mudah</h2>
                <ul class="space-y-4">
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Kartu Identitas (KTP) yang masih berlaku.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Foto Lokasi Stand atau Kios yang memadai untuk penempatan sementara pakaian kotor dan bersih.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Komitmen tinggi untuk memberikan pelayanan terbaik dan ramah kepada pelanggan.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Memiliki smartphone untuk mengakses Dashboard Mitra WashRiders.</p>
                    </li>
                </ul>

                <div class="mt-12 text-center">
                    <a href="{{ route('register') }}" class="btn-primary w-full md:w-auto !px-10 !py-4 text-base">Mulai Kemitraan Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    @include('components.footer')

</body>
</html>
