<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password — WashRiders</title>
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
        
        <!-- Left Side: Branding -->
        <div class="hidden md:flex md:w-[45%] relative p-12 items-center justify-center bg-gradient-to-br from-teal-600 via-teal-700 to-emerald-900 overflow-hidden">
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
                    <img src="{{ asset('images/hero-rider.png') }}" onerror="this.src='{{ asset('images/layanan/helm.png') }}'" alt="Mascot" class="w-full h-full object-contain">
                </div>
                <h1 class="text-4xl font-extrabold text-white tracking-tight mb-4">
                    Ganti <span class="text-teal-300">Password</span>
                </h1>
                <p class="text-teal-50 text-lg leading-relaxed max-w-sm mx-auto font-medium">
                    Masukkan password baru Anda untuk kembali mengakses akun WashRiders.
                </p>
            </div>
            
            <!-- Abstract decorative shapes -->
            <div class="absolute -bottom-32 -left-32 w-80 h-80 border-[30px] border-white/5 rounded-full pointer-events-none"></div>
            <div class="absolute -top-24 -right-24 w-80 h-80 border-[40px] border-white/5 rounded-full pointer-events-none"></div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full md:w-[55%] p-8 sm:p-10 lg:p-12 bg-white relative max-h-[90vh] overflow-y-auto custom-scrollbar">
            
            <div class="mb-10">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Buat Password Baru 🔐</h2>
                <p class="text-slate-500 font-medium text-sm">Pastikan password baru Anda kuat dan mudah diingat.</p>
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

            <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-slate-700">Alamat Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </div>
                        <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" readonly required
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-sm font-medium focus:outline-none shadow-sm cursor-not-allowed">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-bold text-slate-700">Password Baru</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required
                            class="w-full pl-11 pr-12 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm">
                    </div>
                </div>

                <!-- Confirm Password Input -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700">Ulangi Password Baru</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password di atas" required
                            class="w-full pl-11 pr-12 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-lg shadow-teal-600/25 hover:shadow-teal-600/40 transform hover:-translate-y-0.5 transition-all duration-200 text-[15px]">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</body>
</html>
