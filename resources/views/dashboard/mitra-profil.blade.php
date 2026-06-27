@extends('layouts.dashboard')
@section('title', 'Profil Mitra')

@section('content')
<div x-data="{ profileModal: false }" class="h-[calc(100vh-64px)] overflow-y-auto bg-slate-50 sm:p-6 relative">
    <div class="max-w-2xl mx-auto pb-20">
        
        <!-- Mitra Profile Card -->
        <div class="bg-gradient-to-br from-blue-800 to-slate-900 rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-900/20 text-white relative overflow-hidden mb-8">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-black/10 rounded-full blur-xl"></div>
            
            <div class="relative flex flex-col sm:flex-row items-center gap-6">
                <!-- Avatar -->
                <div class="relative group">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 bg-white rounded-full p-1 shadow-lg border-2 border-blue-300 relative z-10">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Mitra Toko') }}&background=E2E8F0&color=1E3A8A&size=150" alt="Profile" class="w-full h-full rounded-full object-cover">
                    </div>
                </div>
                
                <!-- Info -->
                <div class="flex-1 text-center sm:text-left">
                    <h1 class="text-2xl sm:text-3xl font-black text-white uppercase tracking-wide mb-1">{{ Auth::user()->name ?? 'Toko Mitra' }}</h1>
                    <p class="text-blue-200 font-semibold text-sm tracking-widest uppercase mb-4">Mitra WashRiders</p>
                    
                    <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                        <div class="bg-black/20 backdrop-blur-sm px-4 py-2 rounded-xl flex items-center gap-2 border border-white/10">
                            <span class="font-bold text-white text-sm">Toko Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Data Mitra -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Informasi Toko</h3>
                </div>
                <button @click="profileModal = true" class="text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Profil
                </button>
            </div>
            
            <div class="divide-y divide-slate-100">
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Toko</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Toko Mitra' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Email</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->email }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nomor HP</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->phone ?? '-' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kota Operasional</span>
                    <span class="text-sm font-bold text-slate-800 text-right">{{ Auth::user()->city ?? 'Belum Diatur' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</span>
                    <span class="text-sm font-bold text-slate-800 text-right">{{ Auth::user()->address ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Logout Button -->
        <div class="px-4 sm:px-0 mt-6 mb-8">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-50 text-red-600 font-extrabold py-4 rounded-2xl border border-red-100 hover:bg-red-100 active:bg-red-200 transition-colors shadow-sm">
                    KELUAR DARI AKUN
                </button>
            </form>
        </div>
        
    </div>

    <!-- PROFILE MODAL -->
    <div x-show="profileModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center sm:p-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="profileModal = false"></div>
        <div class="bg-white sm:rounded-3xl shadow-2xl w-full h-full sm:h-auto sm:max-h-[90vh] sm:max-w-md relative z-10 flex flex-col transform transition-all border border-slate-100 overflow-hidden" @click.stop>
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-white shrink-0">
                <h3 class="font-black text-slate-800 text-lg uppercase tracking-wider">Edit Profil Toko</h3>
                <button @click="profileModal = false" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-6 bg-slate-50 custom-scrollbar">
                <form id="mitraProfileForm" action="{{ route('profile.mitra.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Toko Mitra</label>
                            <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor Telepon Toko</label>
                            <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kota Operasional</label>
                            <input type="text" name="city" value="{{ Auth::user()->city }}" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap Toko</label>
                            <textarea name="address" rows="2" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">{{ Auth::user()->address }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ganti Password (Opsional)</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="px-6 py-4 border-t border-slate-200 bg-white shrink-0 flex gap-3">
                <button type="button" @click="profileModal = false" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 rounded-xl transition-colors">Batal</button>
                <button type="submit" form="mitraProfileForm" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-colors shadow-lg shadow-blue-600/30">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>
@endsection
