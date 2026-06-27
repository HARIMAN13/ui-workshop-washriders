<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WashRiders</title>
    <meta name="description" content="Masuk ke akun WashRiders Anda.">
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
                <p class="text-teal-50 text-lg leading-relaxed max-w-sm mx-auto font-medium">
                    Platform layanan laundry on-demand terbaik. Praktis, cepat, dan terpercaya.
                </p>
                
                <div class="mt-12 flex items-center justify-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-white shadow-sm"></div>
                    <div class="w-2 h-2 rounded-full bg-white/40"></div>
                    <div class="w-2 h-2 rounded-full bg-white/40"></div>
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

            <div class="mb-10">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Selamat Datang 👋</h2>
                <p class="text-slate-500 font-medium text-sm">Masuk ke akun Anda untuk melanjutkan.</p>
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

            @if (session('status'))
                <div class="bg-teal-50 border border-teal-100 rounded-2xl p-4 text-teal-700 text-sm font-semibold mb-6 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-slate-700">Alamat Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </div>
                        <input type="email" id="email" name="email" placeholder="Contoh: budi@gmail.com" value="{{ old('email') }}" required autocomplete="email"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                        <a href="{{ route('password.request') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 hover:underline transition-colors">Lupa Password?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required autocomplete="current-password"
                            class="w-full pl-11 pr-12 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:bg-white transition-all shadow-sm">
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-teal-600 transition-colors focus:outline-none" aria-label="Toggle password visibility">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-lg shadow-teal-600/25 hover:shadow-teal-600/40 transform hover:-translate-y-0.5 transition-all duration-200 text-[15px]">
                        Masuk ke Akun
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm font-medium text-slate-500">
                Belum punya akun? <a href="{{ route('register') }}" class="text-teal-600 font-bold hover:text-teal-700 hover:underline underline-offset-2">Daftar Sekarang</a>
            </div>

            <!-- Demo Accounts Dropdown -->
            <div class="mt-8 relative">
                <div class="absolute inset-0 flex items-center pointer-events-none" aria-hidden="true">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-3 bg-white text-[10px] font-black uppercase tracking-widest text-slate-400">Mode Uji Coba</span>
                </div>
                
                <button type="button" id="demoToggleBtn" class="mt-6 w-full flex items-center justify-center gap-2 py-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold rounded-xl transition-colors group">
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-teal-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    Pilih Akun Demo
                    <svg id="demoChevron" class="w-4 h-4 text-slate-400 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div id="demoContent" class="hidden mt-3 bg-white border border-slate-100 rounded-xl shadow-sm">
                    <div class="p-2 space-y-1">
                        <div class="demo-row flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-lg hover:bg-teal-50 cursor-pointer border border-transparent hover:border-teal-100 transition-colors group" data-email="admin@washriders.com" data-password="admin123">
                            <div class="flex items-center gap-3 mb-1 sm:mb-0">
                                <span class="px-2 py-1 rounded-md text-[10px] font-black bg-red-100 text-red-700 uppercase tracking-wide w-16 text-center">Admin</span>
                                <span class="text-sm font-semibold text-slate-700 group-hover:text-teal-700">admin@washriders.com</span>
                            </div>
                        </div>
                        <div class="demo-row flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-lg hover:bg-teal-50 cursor-pointer border border-transparent hover:border-teal-100 transition-colors group" data-email="mitra@washriders.com" data-password="mitra123">
                            <div class="flex items-center gap-3 mb-1 sm:mb-0">
                                <span class="px-2 py-1 rounded-md text-[10px] font-black bg-violet-100 text-violet-700 uppercase tracking-wide w-16 text-center">Mitra</span>
                                <span class="text-sm font-semibold text-slate-700 group-hover:text-teal-700">mitra@washriders.com</span>
                            </div>
                        </div>
                        <div class="demo-row flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-lg hover:bg-teal-50 cursor-pointer border border-transparent hover:border-teal-100 transition-colors group" data-email="kurir@washriders.com" data-password="kurir123">
                            <div class="flex items-center gap-3 mb-1 sm:mb-0">
                                <span class="px-2 py-1 rounded-md text-[10px] font-black bg-emerald-100 text-emerald-700 uppercase tracking-wide w-16 text-center">Kurir</span>
                                <span class="text-sm font-semibold text-slate-700 group-hover:text-teal-700">kurir@washriders.com</span>
                            </div>
                        </div>
                        <div class="demo-row flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-lg hover:bg-teal-50 cursor-pointer border border-transparent hover:border-teal-100 transition-colors group" data-email="customer@washriders.com" data-password="customer123">
                            <div class="flex items-center gap-3 mb-1 sm:mb-0">
                                <span class="px-2 py-1 rounded-md text-[10px] font-black bg-amber-100 text-amber-700 uppercase tracking-wide w-16 text-center">Customer</span>
                                <span class="text-sm font-semibold text-slate-700 group-hover:text-teal-700">customer@washriders.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute top-6 right-6 hidden sm:block">
                <a href="{{ url('/') }}" class="p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600 rounded-full transition-colors inline-flex" title="Kembali ke Beranda">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            </div>
            <div class="sm:hidden mt-10 text-center">
                <a href="{{ url('/') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var toggleBtn = document.getElementById('demoToggleBtn');
        var content = document.getElementById('demoContent');
        var chevron = document.getElementById('demoChevron');
        var emailInput = document.getElementById('email');
        var passInput = document.getElementById('password');
        var rows = document.querySelectorAll('.demo-row');

        // Click outside to close demo content
        document.addEventListener('click', function(e) {
            if (!toggleBtn.contains(e.target) && !content.contains(e.target)) {
                if(!content.classList.contains('hidden')) {
                    content.classList.add('hidden');
                    chevron.style.transform = 'rotate(0deg)';
                }
            }
        });

        toggleBtn.addEventListener('click', function() {
            content.classList.toggle('hidden');
            if (!content.classList.contains('hidden')) {
                chevron.style.transform = 'rotate(180deg)';
            } else {
                chevron.style.transform = 'rotate(0deg)';
            }
        });

        rows.forEach(function(row) {
            row.addEventListener('click', function() {
                emailInput.value = this.dataset.email;
                passInput.value = this.dataset.password;
                
                // Highlight input
                emailInput.classList.add('ring-4', 'ring-teal-500/20', 'border-teal-500');
                passInput.classList.add('ring-4', 'ring-teal-500/20', 'border-teal-500');
                
                setTimeout(() => {
                    emailInput.classList.remove('ring-4', 'ring-teal-500/20', 'border-teal-500');
                    passInput.classList.remove('ring-4', 'ring-teal-500/20', 'border-teal-500');
                }, 500);

                // Close dropdown
                content.classList.add('hidden');
                chevron.style.transform = 'rotate(0deg)';
            });
        });

        // Show/Hide Password
        var togglePasswordBtn = document.getElementById('togglePassword');
        var eyeIcon = document.getElementById('eyeIcon');
        
        togglePasswordBtn.addEventListener('click', function() {
            var type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passInput.setAttribute('type', type);
            
            if (type === 'text') {
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        });
    });
    </script>
</body>
</html>
