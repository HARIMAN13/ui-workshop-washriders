@extends('layouts.dashboard')
@section('title', 'Pengaturan')

@section('content')
<div x-data="{ profileModal: false, addressModal: false, passwordModal: false, selectedTab: 'list' }" class="h-[calc(100vh-64px)] overflow-y-auto bg-slate-50 sm:p-6 relative">
    <div class="max-w-2xl mx-auto pb-20">
        
        <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-wide mb-6 px-4 sm:px-0">Pengaturan Akun</h1>

        <!-- Section: Akun & Keamanan -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Akun & Keamanan</h3>
            </div>
            
            <div class="divide-y divide-slate-100">
                <a href="{{ route('profile') }}" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Profil Saya</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                @if(Auth::user()->role !== 'admin')
                <a href="#" @click.prevent="addressModal = true" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Daftar Alamat Penjemputan</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                @endif
                <a href="#" @click.prevent="passwordModal = true" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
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
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group" x-data="{ isChecked: true }">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Notifikasi Promo & Pesanan</span>
                    <!-- Custom Toggle -->
                    <button @click="isChecked = !isChecked" class="w-11 h-6 rounded-full relative transition-colors duration-200" :class="isChecked ? 'bg-emerald-500' : 'bg-slate-300'">
                        <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform duration-200 shadow-sm" :class="isChecked ? 'translate-x-5' : 'translate-x-0'"></div>
                    </button>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Pengaturan Suara</span>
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
                <a href="{{ route('bantuan') }}" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Pusat Bantuan Pelanggan</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="{{ route('bantuan') }}" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Syarat & Ketentuan Layanan</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="{{ route('bantuan') }}" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Kebijakan Privasi</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="px-6 py-4 flex items-center justify-between bg-slate-50">
                    <span class="text-sm font-bold text-slate-400">Versi Aplikasi</span>
                    <span class="text-sm font-bold text-slate-500">v2.1.0</span>
                </div>
            </div>
        </div>
        
        <!-- Logout Button -->
        <div class="px-4 sm:px-0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-50 text-red-600 font-extrabold py-4 rounded-2xl border border-red-100 hover:bg-red-100 active:bg-red-200 transition-colors shadow-sm">
                    KELUAR DARI AKUN
                </button>
            </form>
        </div>

        @if(Auth::user()->role !== 'admin')
        <!-- ADDRESS MODAL -->
        <div x-show="addressModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="addressModal = false"></div>
            
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden border border-slate-100 flex flex-col transform transition-all h-[80vh] sm:h-auto sm:max-h-[85vh]">
                 
                <!-- Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                    <h3 class="font-black text-slate-800">Daftar Alamat Penjemputan</h3>
                    <button @click="addressModal = false" class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Body (Scrollable) -->
                <div class="p-6 overflow-y-auto flex-1">
                    
                    <template x-if="selectedTab === 'list'">
                        <div class="space-y-4">
                            @forelse(Auth::user()->addresses as $addr)
                            <div class="border-2 {{ $addr->is_primary ? 'border-teal-500 bg-teal-50/30' : 'border-slate-200' }} rounded-xl p-4 relative">
                                @if($addr->is_primary)
                                    <span class="absolute top-4 right-4 bg-teal-100 text-teal-700 text-[10px] font-extrabold px-2 py-1 rounded-full">UTAMA</span>
                                @endif
                                <div class="flex gap-3 mb-2">
                                    <div class="mt-1 {{ $addr->is_primary ? 'text-teal-600' : 'text-slate-400' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg></div>
                                    <div>
                                        <p class="font-extrabold text-slate-800 text-sm">{{ $addr->label ? $addr->label . ' - ' : '' }}{{ $addr->contact_name }}</p>
                                        <p class="font-semibold text-slate-500 text-xs mb-1">{{ $addr->phone }}</p>
                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $addr->full_address }}</p>
                                    </div>
                                </div>
                                <div class="ml-8 mt-3 flex gap-3 items-center">
                                    <button @click="selectedTab = 'edit_{{ $addr->id }}'" class="text-xs font-bold text-teal-600 hover:underline">Ubah</button>
                                    <form action="{{ route('profile.address.delete', $addr->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus alamat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                    @if(!$addr->is_primary)
                                    <form action="{{ route('profile.address.primary', $addr->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-blue-600 hover:underline">Jadikan Utama</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <p class="text-slate-500 text-sm">Belum ada alamat tersimpan.</p>
                            </div>
                            @endforelse
                        </div>
                    </template>

                    <template x-if="selectedTab === 'add'">
                        <form id="addressForm_add" action="{{ route('profile.address.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Label Alamat</label>
                                <input type="text" name="label" placeholder="Cth: Rumah, Kantor, Kosan" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Nama Penerima/Pengirim</label>
                                <input type="text" name="contact_name" value="{{ Auth::user()->name }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Nomor HP</label>
                                <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Alamat Lengkap</label>
                                <textarea name="full_address" rows="3" placeholder="Nama Jalan, Gedung, No. Rumah..." class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800 resize-none" required></textarea>
                            </div>
                        </form>
                    </template>

                    @foreach(Auth::user()->addresses as $addr)
                    <template x-if="selectedTab === 'edit_{{ $addr->id }}'">
                        <form id="addressForm_edit_{{ $addr->id }}" action="{{ route('profile.address.update', $addr->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Label Alamat</label>
                                <input type="text" name="label" value="{{ $addr->label }}" placeholder="Cth: Rumah, Kantor, Kosan" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Nama Penerima/Pengirim</label>
                                <input type="text" name="contact_name" value="{{ $addr->contact_name }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Nomor HP</label>
                                <input type="text" name="phone" value="{{ $addr->phone }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5">Alamat Lengkap</label>
                                <textarea name="full_address" rows="3" placeholder="Nama Jalan, Gedung, No. Rumah..." class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all font-semibold text-slate-800 resize-none" required>{{ $addr->full_address }}</textarea>
                            </div>
                        </form>
                    </template>
                    @endforeach

                </div>

                <!-- Footer -->
                <div class="px-6 py-4 border-t border-slate-100 bg-white shrink-0">
                    <template x-if="selectedTab === 'list'">
                        <button @click="selectedTab = 'add'" class="w-full bg-teal-50 text-teal-700 hover:bg-teal-100 active:scale-[0.98] transition-all font-extrabold text-sm py-4 rounded-xl flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Alamat Baru
                        </button>
                    </template>
                    <template x-if="selectedTab !== 'list'">
                        <div class="flex gap-3">
                            <button @click="selectedTab = 'list'" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm py-4 rounded-xl transition-all">
                                Batal
                            </button>
                            <button type="submit" :form="selectedTab === 'add' ? 'addressForm_add' : 'addressForm_' + selectedTab" class="flex-1 bg-teal-500 hover:bg-teal-600 text-white shadow-lg shadow-teal-500/30 font-extrabold text-sm py-4 rounded-xl transition-all">
                                Simpan
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        @endif

    </div>

    <!-- PASSWORD MODAL -->
    <div x-show="passwordModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="passwordModal = false"></div>
        
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden border border-slate-100 flex flex-col transform transition-all">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                <h3 class="font-black text-slate-800 uppercase tracking-wider">Ganti Password</h3>
                <button @click="passwordModal = false" class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 bg-white">
                <form id="passwordForm" action="{{ route('profile.' . Auth::user()->role . '.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <!-- We need to pass required fields to prevent validation failure -->
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="phone" value="{{ Auth::user()->phone }}">
                    @if(Auth::user()->role === 'mitra')
                        <input type="hidden" name="city" value="{{ Auth::user()->city }}">
                    @endif
                    
                    <div class="space-y-4">
                        <p class="text-xs text-slate-500 mb-4">Masukkan password baru Anda di bawah ini. Pastikan menggunakan kombinasi yang aman.</p>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password Baru</label>
                            <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors" required minlength="6">
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 bg-white shrink-0 flex gap-3">
                <button type="button" @click="passwordModal = false" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm py-4 rounded-xl transition-all">Batal</button>
                <button type="submit" form="passwordForm" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/30 font-extrabold text-sm py-4 rounded-xl transition-all">Simpan Password</button>
            </div>
        </div>
    </div>

</div>
@endsection
