<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — WashRiders</title>
    <meta name="description" content="Daftar akun WashRiders baru.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden min-h-screen flex items-center justify-center relative selection:bg-teal-500 selection:text-white">

    <!-- Decorative Background Orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-teal-400/20 blur-[120px]"></div>
        <div class="absolute top-[20%] -right-[10%] w-[40%] h-[60%] rounded-full bg-emerald-400/20 blur-[120px]"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[60%] h-[40%] rounded-full bg-cyan-400/20 blur-[100px]"></div>
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-[1000px] bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10 mx-5 my-8 border border-slate-100">
        
        <!-- Left Side: Branding / Visual (Hidden on mobile) -->
        <div class="hidden md:flex md:w-[45%] relative p-12 items-center justify-center bg-gradient-to-br from-teal-600 via-teal-700 to-emerald-900 overflow-hidden">
            <!-- Background Pattern inside the branding area -->
            <div class="absolute inset-0 opacity-10">
                <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse">
                            <circle cx="2" cy="2" r="1.5" fill="currentColor"></circle>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#dots)"></rect>
                </svg>
            </div>
            
            <div class="relative z-10 text-center mt-[-10%]">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-3xl shadow-xl p-3 mb-8 transform hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('images/hero-rider.png') }}" alt="WashRiders Mascot" class="w-full h-full object-contain">
                </div>
                <h1 class="text-4xl font-extrabold text-white tracking-tight mb-4">
                    Wash<span class="text-teal-300">Riders</span>
                </h1>
                <p class="text-teal-50 text-lg leading-relaxed max-w-sm mx-auto font-medium mb-8">
                    Bergabung bersama kami sekarang dan nikmati layanan laundry on-demand terbaik.
                </p>

                <div class="bg-white/10 rounded-2xl p-6 text-left backdrop-blur-sm border border-white/10 shadow-inner">
                    <h3 class="text-teal-100 font-bold mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Keuntungan Mendaftar
                    </h3>
                    <ul class="space-y-2 text-sm text-white font-medium">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Layanan antar jemput cepat</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Pilihan parfum eksklusif</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Lacak pesanan secara real-time</li>
                    </ul>
                </div>
            </div>
            
            <!-- Abstract decorative shapes -->
            <div class="absolute -bottom-32 -left-32 w-80 h-80 border-[30px] border-white/5 rounded-full pointer-events-none"></div>
            <div class="absolute -top-24 -right-24 w-80 h-80 border-[40px] border-white/5 rounded-full pointer-events-none"></div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full md:w-[55%] p-8 sm:p-10 lg:p-12 bg-white relative max-h-[90vh] overflow-y-auto custom-scrollbar">
            
            <div class="md:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center shadow-sm border border-teal-100">
                    <img src="{{ asset('images/hero-rider.png') }}" alt="WashRiders Mascot" class="w-7 h-7 object-contain">
                </div>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight">
                    Wash<span class="text-teal-600">Riders</span>
                </span>
            </div>

            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Buat Akun Baru ✨</h2>
                <p class="text-slate-500 font-medium text-sm">Lengkapi data Anda untuk mendaftar.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-100 rounded-2xl p-4 mb-6">
                    <ul class="list-none space-y-1.5">
                        @foreach ($errors->all() as $error)
                            <li class="text-red-600 text-sm flex items-start gap-2.5 font-medium">
                                <svg class="w-5 h-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Role Selection -->
                <div class="space-y-2">
                    <label for="role" class="block text-sm font-bold text-slate-700">Daftar Sebagai <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <select id="role" name="role" class="w-full pl-4 pr-10 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm appearance-none cursor-pointer" required>
                            <option value="customer" selected>Pengguna / Customer</option>
                            <option value="mitra">Mitra Laundry (Cabang)</option>
                            <option value="kurir">Kurir / Rider</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Name Input -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-bold text-slate-700">Nama Lengkap <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                            placeholder="Masukkan nama lengkap">
                    </div>
                </div>

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-slate-700">Alamat Email <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                            placeholder="Contoh: budi@gmail.com">
                    </div>
                </div>

                <!-- Grid for Passwords -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Password Input -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            </div>
                            <input id="password" type="password" name="password" required
                                class="w-full pl-11 pr-11 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                                placeholder="Minimal 8 karakter">
                            <button type="button" id="togglePasswordBtn" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-teal-600 transition-colors focus:outline-none" aria-label="Toggle password visibility">
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-bold text-slate-700">Ulangi Password <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full pl-11 pr-11 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                                placeholder="Ulangi password">
                            <button type="button" id="toggleConfirmBtn" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-teal-600 transition-colors focus:outline-none" aria-label="Toggle password visibility">
                                <svg id="eyeConfirmIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Dynamic Fields Container (For Mitra/Kurir) --}}
                <div id="dynamic_fields" class="space-y-4 hidden pt-4 mt-2 border-t border-slate-100">
                    <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-2">
                        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Data Tambahan
                    </h4>
                    
                    {{-- Mitra ID (Kurir) --}}
                    <div id="mitra_field" class="hidden">
                        <label for="mitra_id" class="block text-sm font-bold text-slate-700 mb-1.5">Pilih Cabang Mitra <span class="text-red-500">*</span></label>
                        <select id="mitra_id" name="mitra_id" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm appearance-none cursor-pointer">
                            <option value="" selected disabled>-- Pilih Mitra / Cabang --</option>
                            @foreach($mitras as $mitra)
                                <option value="{{ $mitra->id }}">{{ $mitra->name }} ({{ $mitra->city }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- City (Mitra) --}}
                    <div id="city_field" class="hidden">
                        <label for="city" class="block text-sm font-bold text-slate-700 mb-1.5">Kota Operasional <span class="text-red-500">*</span></label>
                        <input id="city" type="text" name="city" value="{{ old('city') }}"
                            class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                            placeholder="Contoh: Surabaya">
                    </div>

                    {{-- Address (Mitra) --}}
                    <div id="address_field" class="hidden">
                        <label for="address" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Detail Toko/Stand <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="3"
                            class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm"
                            placeholder="Contoh: Jl. Rungkut Madya No. 12, Kavling C">{{ old('address') }}</textarea>
                    </div>


                    {{-- KTP (Mitra & Kurir) --}}
                    <div id="ktp_field" class="hidden">
                        <label for="ktp_photo" class="block text-sm font-bold text-slate-700 mb-1.5">Foto KTP (Asli) <span class="text-red-500">*</span></label>
                        <input id="ktp_photo" type="file" name="ktp_photo" accept="image/*"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <p class="text-xs text-slate-400 mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Maksimal 2MB (Format: JPG/PNG)</p>
                    </div>

                    {{-- Stand Photo (Mitra) --}}
                    <div id="stand_field" class="hidden">
                        <label for="stand_photo" class="block text-sm font-bold text-slate-700 mb-1.5">Foto Lokasi Stand/Toko <span class="text-red-500">*</span></label>
                        <input id="stand_photo" type="file" name="stand_photo" accept="image/*"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <p class="text-xs text-slate-400 mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Terlihat jelas plang & kondisi toko</p>
                    </div>

                    {{-- SIM Photo (Kurir) --}}
                    <div id="sim_field" class="hidden">
                        <label for="sim_photo" class="block text-sm font-bold text-slate-700 mb-1.5">Foto SIM C Aktif <span class="text-red-500">*</span></label>
                        <input id="sim_photo" type="file" name="sim_photo" accept="image/*"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <p class="text-xs text-slate-400 mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Tulisan dan foto harus terbaca jelas</p>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 px-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-lg shadow-teal-600/30 hover:shadow-teal-600/40 transform hover:-translate-y-0.5 transition-all duration-200 text-[15px]">
                        Daftar Akun Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm font-medium text-slate-500 pt-6 border-t border-slate-100">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-teal-600 font-bold hover:text-teal-700 hover:underline underline-offset-2">Masuk di sini</a>
            </div>

            <div class="absolute top-6 right-6 hidden sm:block">
                <a href="{{ url('/') }}" class="p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600 rounded-full transition-colors inline-flex" title="Kembali ke Beranda">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            </div>
            <div class="sm:hidden mt-8 text-center">
                <a href="{{ url('/') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const dynamicFields = document.getElementById('dynamic_fields');
            const ktpField = document.getElementById('ktp_field');
            const standField = document.getElementById('stand_field');
            const simField = document.getElementById('sim_field');

            const ktpInput = document.getElementById('ktp_photo');
            const standInput = document.getElementById('stand_photo');
            const simInput = document.getElementById('sim_photo');

            const mitraField = document.getElementById('mitra_field');
            const cityField = document.getElementById('city_field');
            const addressField = document.getElementById('address_field');
            const mitraInput = document.getElementById('mitra_id');
            const cityInput = document.getElementById('city');
            const addressInput = document.getElementById('address');

            function updateDynamicFields() {
                const role = roleSelect.value;

                // Reset visibility and required attributes
                dynamicFields.classList.add('hidden');
                ktpField.classList.add('hidden');
                standField.classList.add('hidden');
                simField.classList.add('hidden');
                mitraField.classList.add('hidden');
                cityField.classList.add('hidden');
                addressField.classList.add('hidden');

                ktpInput.required = false;
                standInput.required = false;
                simInput.required = false;
                mitraInput.required = false;
                cityInput.required = false;
                addressInput.required = false;

                if (role === 'mitra') {
                    dynamicFields.classList.remove('hidden');
                    ktpField.classList.remove('hidden');
                    standField.classList.remove('hidden');
                    cityField.classList.remove('hidden');
                    addressField.classList.remove('hidden');
                    ktpInput.required = true;
                    standInput.required = true;
                    cityInput.required = true;
                    addressInput.required = true;
                } else if (role === 'kurir') {
                    dynamicFields.classList.remove('hidden');
                    ktpField.classList.remove('hidden');
                    simField.classList.remove('hidden');
                    mitraField.classList.remove('hidden');
                    ktpInput.required = true;
                    simInput.required = true;
                    mitraInput.required = true;
                }
            }

            roleSelect.addEventListener('change', updateDynamicFields);
            
            // Call on load in case of old input
            updateDynamicFields();

            // Toggle Password Visibility Logic
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const eyeIcon = document.getElementById('eyeIcon');

            const confirmPasswordInput = document.getElementById('password_confirmation');
            const toggleConfirmBtn = document.getElementById('toggleConfirmBtn');
            const eyeConfirmIcon = document.getElementById('eyeConfirmIcon');

            const svgEyeOpen = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            const svgEyeClosed = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';

            togglePasswordBtn.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                eyeIcon.innerHTML = type === 'password' ? svgEyeOpen : svgEyeClosed;
            });

            toggleConfirmBtn.addEventListener('click', function () {
                const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordInput.setAttribute('type', type);
                eyeConfirmIcon.innerHTML = type === 'password' ? svgEyeOpen : svgEyeClosed;
            });
        });
    </script>
    <style>
        /* Custom scrollbar for form area to keep design clean if it overflows */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #e2e8f0;
            border-radius: 10px;
        }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
        }
    </style>
</body>
</html>
