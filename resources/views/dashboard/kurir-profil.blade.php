@extends('layouts.dashboard')
@section('title', 'Profil')

@section('content')
<div x-data="{ profileModal: false }" class="h-[calc(100vh-64px)] overflow-y-auto bg-slate-50 sm:p-6 relative">
    <div class="max-w-2xl mx-auto pb-20">
        
        <!-- Driver Profile Card -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-900/20 text-white relative overflow-hidden mb-8">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-black/10 rounded-full blur-xl"></div>
            
            <div class="relative flex flex-col sm:flex-row items-center gap-6">
                <!-- Avatar -->
                <div class="relative group">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 bg-white rounded-full p-1 shadow-lg border-2 border-teal-300 relative z-10">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Budi Kurir') }}&background=E2E8F0&color=0F766E&size=150" alt="Profile" class="w-full h-full rounded-full object-cover">
                    </div>
                    <button class="absolute bottom-0 right-0 bg-amber-400 text-amber-900 w-8 h-8 rounded-full flex items-center justify-center shadow-md border-2 border-white hover:bg-amber-300 transition-colors z-20" title="Ganti Foto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </button>
                </div>
                
                <!-- Info -->
                <div class="flex-1 text-center sm:text-left">
                    <h1 class="text-2xl sm:text-3xl font-black text-white uppercase tracking-wide mb-1">{{ Auth::user()->name ?? 'Budi Kurir' }}</h1>
                    <p class="text-teal-100 font-semibold text-sm tracking-widest uppercase mb-4">Kurir WashRiders</p>
                    
                    <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                        <div class="bg-black/20 backdrop-blur-sm px-4 py-2 rounded-xl flex items-center gap-2 border border-white/10">
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="font-bold text-white text-sm">5.00</span>
                        </div>
                        <div class="bg-black/20 backdrop-blur-sm px-4 py-2 rounded-xl flex items-center gap-2 border border-white/10">
                            <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            <span class="font-bold text-white text-sm">100% Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Data Driver -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Informasi Pribadi</h3>
                </div>
                <button @click="profileModal = true" class="text-xs font-bold text-teal-600 bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Profil
                </button>
            </div>
            
            <div class="divide-y divide-slate-100">
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Budi Kurir' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nomor HP</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->phone ?? '-' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Area Penugasan (Cabang)</span>
                    <span class="text-sm font-bold text-slate-800">{{ Auth::user()->mitraCabangOwner->name ?? 'Belum Dialokasikan' }}</span>
                </div>
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">ID Driver</span>
                    <span class="text-sm font-black text-teal-600 bg-teal-50 px-3 py-1 rounded-md tracking-widest">DRV-{{ str_pad(Auth::id() ?? '123', 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <!-- Kendaraan & Dokumen -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Data Kendaraan & Dokumen</h3>
            </div>
            
            <div class="divide-y divide-slate-100">
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <div>
                        <p class="text-sm font-bold text-slate-800 group-hover:text-teal-600 transition-colors">Surat Ijin Mengemudi (SIM C)</p>
                        <p class="text-xs text-slate-500 mt-1 font-medium">Berlaku s/d 12 Okt 2029</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <div>
                        <p class="text-sm font-bold text-slate-800 group-hover:text-teal-600 transition-colors">Data Kendaraan Bermotor</p>
                        <p class="text-xs text-slate-500 mt-1 font-medium">{{ Auth::user()->kendaraan_type ?? 'Kendaraan' }} - {{ Auth::user()->kendaraan_plate ?? 'Plat Belum Diisi' }}</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="#" class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                    <div>
                        <p class="text-sm font-bold text-slate-800 group-hover:text-teal-600 transition-colors">Dompet WashRiders Pay</p>
                        <p class="text-xs text-slate-500 mt-1 font-medium">Terhubung ke Rekening BCA</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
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
    <div x-show="profileModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="profileModal = false"></div>
        
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden border border-slate-100 flex flex-col transform transition-all h-[90vh] sm:h-auto sm:max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                <h3 class="font-black text-slate-800 uppercase tracking-wider">Info Driver & Kendaraan</h3>
                <button @click="profileModal = false" class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 bg-white custom-scrollbar">
                <form id="kurirProfileForm" action="{{ route('profile.kurir.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest mb-4 pb-2 border-b border-slate-100">Info Pribadi</h4>
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Driver</label>
                            <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penempatan Cabang</label>
                            <select name="mitra_id" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                                <option value="" {{ empty(Auth::user()->mitra_id) ? 'selected' : '' }}>Belum Dialokasikan</option>
                                @foreach($allMitras ?? [] as $mitra)
                                    <option value="{{ $mitra->id }}" {{ Auth::user()->mitra_id == $mitra->id ? 'selected' : '' }}>{{ $mitra->name }} ({{ $mitra->city }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ganti Password (Opsional)</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                        </div>
                    </div>

                    <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest mb-4 pb-2 border-b border-slate-100">Info Kendaraan</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Kendaraan</label>
                            <select name="kendaraan_type" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                                <option value="" {{ empty(Auth::user()->kendaraan_type) ? 'selected' : '' }}>Pilih Kendaraan...</option>
                                <option value="Motor" {{ Auth::user()->kendaraan_type == 'Motor' ? 'selected' : '' }}>Motor</option>
                                <option value="Mobil" {{ Auth::user()->kendaraan_type == 'Mobil' ? 'selected' : '' }}>Mobil / Pick-up</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Plat Nomor Kendaraan</label>
                            <input type="text" name="kendaraan_plate" value="{{ Auth::user()->kendaraan_plate }}" placeholder="Contoh: L 1234 AB" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors uppercase">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">No. SIM</label>
                                <input type="text" name="sim_number" value="{{ Auth::user()->sim_number }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">No. STNK</label>
                                <input type="text" name="stnk_number" value="{{ Auth::user()->stnk_number }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 font-medium transition-colors">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 bg-white shrink-0 flex gap-3">
                <button type="button" @click="profileModal = false" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm py-4 rounded-xl transition-all">Batal</button>
                <button type="submit" form="kurirProfileForm" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/30 font-extrabold text-sm py-4 rounded-xl transition-all">Simpan Info</button>
            </div>
        </div>
    </div>
</div>
@endsection
