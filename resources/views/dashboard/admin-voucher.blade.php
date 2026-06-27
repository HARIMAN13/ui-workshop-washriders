@extends('layouts.dashboard')
@section('title', 'Voucher Promo')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="{ showModal: false }">
    <div class="max-w-7xl mx-auto space-y-6">

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl font-bold mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl font-bold mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Manajemen Voucher</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Buat kode promo menarik untuk meningkatkan konversi dan retensi pelanggan.</p>
            </div>
            
            <button @click="showModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Voucher Baru
            </button>
        </div>

        <!-- DAFTAR VOUCHER -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($vouchers as $voucher)
                @php
                    $isAktif = $voucher->is_active && $voucher->berlaku_hingga >= now()->format('Y-m-d');
                    
                    $tipeText = '';
                    $bgColor = '';
                    $nilaiText = '';

                    if ($voucher->tipe === 'cuci_gratis') {
                        $tipeText = 'Gratis Ongkir';
                        $bgColor = 'bg-gradient-to-br from-amber-400 to-amber-600';
                        $nilaiText = $voucher->nilai >= 1000 ? ($voucher->nilai/1000).'Rb' : $voucher->nilai;
                    } elseif ($voucher->tipe === 'diskon_persen') {
                        $tipeText = 'Diskon Persen';
                        $bgColor = 'bg-gradient-to-br from-sky-400 to-sky-600';
                        $nilaiText = $voucher->nilai . '%';
                    } else {
                        $tipeText = 'Diskon Harga';
                        $bgColor = 'bg-gradient-to-br from-orange-400 to-orange-600';
                        $nilaiText = $voucher->nilai >= 1000 ? ($voucher->nilai/1000).'Rb' : $voucher->nilai;
                    }
                @endphp
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex overflow-hidden group hover:shadow-md transition-all">
                    <!-- Sisi Kiri (Warna & Diskon) -->
                    <div class="w-32 flex flex-col justify-center items-center text-white relative overflow-hidden {{ $isAktif ? $bgColor : 'bg-slate-400' }}">
                        <div class="absolute -left-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                        <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                        
                        <p class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">{{ $tipeText }}</p>
                        <h3 class="text-2xl font-black text-center leading-none">{{ $nilaiText }}</h3>
                    </div>

                    <!-- Sisi Kanan (Detail) -->
                    <div class="flex-1 p-5 relative">
                        <!-- Badge Status -->
                        <div class="absolute top-4 right-4 flex gap-2">
                            <span class="px-2 py-1 rounded text-[9px] font-bold uppercase tracking-wider {{ $isAktif ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                {{ $isAktif ? 'Aktif' : 'Kedaluwarsa' }}
                            </span>
                            <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>

                        <h3 class="text-lg font-extrabold text-slate-800">{{ $voucher->nama }}</h3>
                        <p class="text-xs text-slate-500 font-medium mt-1 mb-3">Biaya Penukaran: {{ $voucher->biaya_poin }} Poin | {{ $tipeText }}</p>
                        
                        <div class="flex items-center gap-4 bg-slate-50 rounded-xl p-3 border border-slate-100 border-dashed">
                            <div class="flex-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Kode Promo</p>
                                <p class="text-sm font-black tracking-widest text-slate-700 font-mono">{{ $voucher->kode }}</p>
                            </div>
                            <div class="flex-1 border-l border-slate-200 pl-4">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Berlaku Hingga</p>
                                <p class="text-xs font-bold text-slate-600">{{ \Carbon\Carbon::parse($voucher->berlaku_hingga)->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- MODAL BUAT VOUCHER -->
    <div x-show="showModal" class="fixed inset-0 z-[100] flex items-center justify-center px-4" x-cloak style="display: none;">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden transform transition-all" @click.stop>
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h2 class="font-extrabold text-slate-800 text-lg">Generate Voucher Baru</h2>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('admin.vouchers.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kode Voucher</label>
                    <input type="text" name="kode" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none uppercase font-mono font-bold text-slate-700 tracking-widest" placeholder="Cth: WASHMERDEKA">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Promo</label>
                    <input type="text" name="nama" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Cth: Diskon Hari Kemerdekaan">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe</label>
                        <select name="tipe" class="w-full border border-slate-200 bg-white rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="diskon_rupiah">Diskon Harga (Rupiah)</option>
                            <option value="diskon_persen">Diskon Persen (%)</option>
                            <option value="cuci_gratis">Cuci Gratis / Ongkir</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nilai Diskon (Rp / %)</label>
                        <input type="number" name="nilai" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Cth: 20000 atau 25">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Biaya Tukar Poin</label>
                        <input type="number" name="biaya_poin" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Cth: 50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Berlaku Hingga</label>
                        <input type="date" name="berlaku_hingga" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none text-slate-600">
                    </div>
                </div>
                <button type="submit" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md active:scale-[0.98]">
                    Generate & Publikasikan Voucher
                </button>
            </form>
        </div>
    </div>

</div>

@endsection
