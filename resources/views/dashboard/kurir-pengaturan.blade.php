@extends('layouts.dashboard')
@section('title', 'Pengaturan')

@section('content')
<div x-data="{ profileModal: false }" class="h-[calc(100vh-64px)] overflow-y-auto bg-slate-50 sm:p-6 relative">
    <div class="max-w-2xl mx-auto pb-20">
        
        <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-wide mb-6 px-4 sm:px-0">Pengaturan Aplikasi</h1>

        <!-- Section: Akun & Keamanan -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Akun & Keamanan</h3>
            </div>
            
            <div class="divide-y divide-slate-100">
                <a href="{{ route('kurir.profil') }}" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Profil Saya</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Ganti Password / PIN</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Section: Preferensi Aplikasi -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Preferensi Aplikasi</h3>
            </div>
            
            <div class="divide-y divide-slate-100">
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Aplikasi Navigasi Default</span>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400">Google Maps</span>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group" x-data="{ isChecked: true }">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Terima Pesanan Otomatis (Auto-Bid)</span>
                    <!-- Custom Toggle -->
                    <button @click="isChecked = !isChecked" class="w-11 h-6 rounded-full relative transition-colors duration-200" :class="isChecked ? 'bg-emerald-500' : 'bg-slate-300'">
                        <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform duration-200 shadow-sm" :class="isChecked ? 'translate-x-5' : 'translate-x-0'"></div>
                    </button>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Pengaturan Suara Notifikasi</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Bahasa Aplikasi</span>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400">Bahasa Indonesia</span>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>
            </div>
        </div>

        <!-- Section: Bantuan & Lainnya -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Bantuan & Info</h3>
            </div>
            
            <div class="divide-y divide-slate-100">
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Pusat Bantuan Driver</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Syarat & Ketentuan Kemitraan</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Kebijakan Privasi</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="px-6 py-4 flex items-center justify-between bg-slate-50">
                    <span class="text-sm font-bold text-slate-400">Versi Aplikasi</span>
                    <span class="text-sm font-bold text-slate-500">v2.1.0</span>
                </div>
            </div>
        </div>
        
        <div class="px-4 sm:px-0 mt-6 mb-8">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-50 text-red-600 font-extrabold py-4 rounded-2xl border border-red-100 hover:bg-red-100 active:bg-red-200 transition-colors shadow-sm">
                    KELUAR DARI AKUN
                </button>
            </form>
        </div>
        
    </div>
</div>
@endsection
