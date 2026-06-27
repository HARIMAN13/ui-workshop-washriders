<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karier Kurir WashRiders — Jadilah Pahlawan Kebersihan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">

    @include('components.navbar')

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-slate-900 text-white">
        <div class="absolute inset-0 z-0 opacity-20">
            <div class="absolute -top-20 left-0 w-[500px] h-[500px] bg-brand-500 rounded-full blur-[100px] -translate-x-1/2"></div>
            <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-blue-500 rounded-full blur-[80px] translate-x-1/2 translate-y-1/2"></div>
        </div>
        
        <div class="section-container relative z-10 text-center max-w-4xl mx-auto">
            <div class="inline-block bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-4 py-1.5 text-sm font-semibold text-brand-300 mb-6 animate-fade-in-up">
                🛵 Rekrutmen Rider WashRiders
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6 animate-fade-in-up animation-delay-100">
                Jadilah Pahlawan Kebersihan,<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-cyan-300">Kejar Penghasilan Fleksibel</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 leading-relaxed mb-10 max-w-2xl mx-auto animate-fade-in-up animation-delay-200">
                Waktu kerja yang bisa Anda atur sendiri, sistem bonus yang menarik, dan ratusan order menanti setiap harinya. Bergabunglah menjadi Rider WashRiders!
            </p>
            <div class="animate-fade-in-up animation-delay-300">
                <a href="{{ route('register') }}" class="btn-primary !px-8 !py-4 text-lg shadow-xl shadow-brand-500/30 hover:scale-105 transition-transform">
                    Daftar Kurir Sekarang
                </a>
            </div>
        </div>
    </section>

    {{-- Keuntungan Section --}}
    <section class="py-20 bg-white">
        <div class="section-container">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Kenapa Menjadi Rider Kami?</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Keuntungan melimpah menanti Anda di setiap perjalanan menjemput dan mengantar kebersihan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-500 transition-colors">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Waktu Kerja Fleksibel</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Anda adalah bos untuk diri Anda sendiri! Atur kapan Anda ingin mulai bekerja, kapan ingin beristirahat. Anda cukup mengaktifkan aplikasi untuk mulai menerima pesanan.</p>
                </div>

                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-brand-500 transition-colors">
                        <svg class="w-8 h-8 text-brand-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Insentif per Pengantaran</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Dapatkan pendapatan pasti dari ongkos kirim setiap menyelesaikan order, ditambah bonus mingguan untuk rider dengan performa terbaik.</p>
                </div>

                <div class="card p-8 text-center group hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-purple-500 transition-colors">
                        <svg class="w-8 h-8 text-purple-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Sistem Navigasi Pintar</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Aplikasi kurir kami dilengkapi sistem mapping akurat, memudahkan Anda mencari titik penjemputan pelanggan dan rute tercepat menuju mitra laundry.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Syarat Section --}}
    <section class="py-20 bg-surface border-t border-slate-100">
        <div class="section-container max-w-3xl">
            <div class="glass p-8 md:p-12 border-brand-200">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6 text-center">Persyaratan Dokumen & Kendaraan</h2>
                <ul class="space-y-4">
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Kartu Tanda Penduduk (KTP) yang masih berlaku.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Surat Izin Mengemudi (SIM C) yang masih aktif.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Memiliki kendaraan motor pribadi yang layak jalan dengan surat-surat lengkap (STNK).</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                        <p class="text-slate-700">Smartphone Android/iOS dengan paket data aktif dan fitur GPS.</p>
                    </li>
                </ul>

                <div class="mt-12 text-center">
                    <a href="{{ route('register') }}" class="btn-primary w-full md:w-auto !px-10 !py-4 text-base">Bergabung Jadi Kurir Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    @include('components.footer')

</body>
</html>
