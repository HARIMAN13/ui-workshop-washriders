@extends('layouts.dashboard')
@section('title', 'Manajemen Pesanan (Proses Cuci)')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-hidden flex flex-col" x-data="mitraChatApp()">
    <div class="w-full flex justify-between items-center mb-6 shrink-0">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-slate-800">Manajemen Transaksi</h1>
            </div>
            <p class="text-sm font-medium text-slate-500 mt-1">Pantau dan update status pakaian pelanggan (Kanban Board)</p>
        </div>
        <div class="hidden sm:flex items-center gap-3">
            <span class="flex items-center gap-2 text-xs font-bold text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span> Penjemputan
            </span>
            <span class="flex items-center gap-2 text-xs font-bold text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Proses Cuci
            </span>
            <span class="flex items-center gap-2 text-xs font-bold text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Pengiriman
            </span>
        </div>
    </div>

    <!-- Search & Filter Form -->
    <form action="{{ route('mitra.transaksi') }}" method="GET" class="mb-6 shrink-0 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" class="bg-white border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-11 p-3 font-medium shadow-sm transition-all" placeholder="Cari ID Pesanan atau Nama Pelanggan...">
        </div>
        <div class="w-full sm:w-56 relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <select name="date" class="bg-white border border-slate-200 text-slate-700 text-sm rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-11 p-3 font-bold shadow-sm transition-all appearance-none" onchange="this.form.submit()">
                <option value="">Semua Waktu</option>
                <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="yesterday" {{ request('date') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                <option value="this_month" {{ request('date') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="last_month" {{ request('date') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
            </select>
            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-sm px-6 py-3 shadow-sm transition-colors hidden sm:flex items-center gap-2">
            <span>Cari</span>
        </button>
    </form>
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-sm font-bold shadow-sm shrink-0">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm font-bold shadow-sm shrink-0">❌ {{ session('error') }}</div>
    @endif

    <div class="flex-1 overflow-y-auto overflow-x-hidden pb-4 custom-scrollbar">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 h-full items-start">
            
            <!-- KOLOM 1: PENJEMPUTAN -->
            <div class="w-full flex flex-col max-h-full bg-blue-50/50 rounded-3xl border border-blue-100 p-4">
                <div class="flex items-center justify-between mb-4 px-2 shrink-0">
                    <h2 class="font-extrabold text-blue-900 text-base">Menunggu / Penjemputan</h2>
                    <span class="bg-blue-200 text-blue-800 text-xs font-black px-2.5 py-1 rounded-full">{{ $orders->whereIn('status_pesanan', ['mencari kurir', 'otw jemput', 'tiba di lokasi jemput', 'menunggu pembayaran', 'otw mitra'])->count() }}</span>
                </div>
                
                <div class="flex-1 overflow-y-auto space-y-4 px-1 custom-scrollbar pb-2">
                    @foreach($orders->whereIn('status_pesanan', ['mencari kurir', 'otw jemput', 'tiba di lokasi jemput', 'menunggu pembayaran', 'otw mitra']) as $order)
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all group relative overflow-hidden">
                            <!-- Indicator -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-400"></div>
                            
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-wider">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-blue-600">{{ $order->status_pesanan }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base">{{ $order->customer->name ?? 'Walk-in Customer' }}</h3>
                            <p class="text-xs text-slate-500 mt-1 mb-4 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $order->created_at->diffForHumans() }}
                            </p>
                            
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 border border-slate-100 text-sm">
                                <div class="flex justify-between items-center mb-2 pb-2 border-b border-slate-200">
                                    <span class="text-slate-500 font-medium text-xs">Kurir:</span>
                                    <span class="text-slate-800 font-bold text-xs">{{ $order->kurir->name ?? 'Belum ada' }}</span>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Rincian Cucian:</p>
                                @if($order->items->count() > 0)
                                    <ul class="space-y-1 mb-2">
                                        @foreach($order->items as $item)
                                        <li class="flex justify-between items-center text-xs">
                                            <span class="font-medium text-slate-700">{{ $item->kategori }} {{ $item->ukuran ? '('.$item->ukuran.')' : '' }}</span>
                                            <span class="font-bold text-slate-800">{{ $item->qty }}x</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs font-medium text-slate-700 mb-2">
                                        {{ $order->tipe_order == 'offline' ? ($order->berat_cucian ? $order->berat_cucian.' kg (Walk-in)' : 'Walk-in') : 'Belum ada rincian item' }}
                                    </p>
                                @endif
                                
                                @if($order->catatan)
                                    <div class="mt-2 pt-2 border-t border-slate-200">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Pesan / Request Khusus:</p>
                                        <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $order->catatan }}"</p>
                                    </div>
                                @endif
                            </div>
                            
                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <button type="button" @click.prevent="openChat('customer', '{{ addslashes($order->customer->name ?? 'Walk-in') }}', {{ $order->customer_id ?? 'null' }}, {{ $order->id }})" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold py-2.5 rounded-xl text-center transition-colors">Chat</button>
                                    <a href="{{ route('mitra.radar') }}" class="flex-1 bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs font-bold py-2.5 rounded-xl text-center transition-colors flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        Lacak
                                    </a>
                                </div>

                                @if($order->status_pesanan == 'mencari kurir')
                                <form action="{{ route('mitra.orders.assign', $order) }}" method="POST" class="mt-3 bg-slate-50 p-3 rounded-xl border border-blue-100/50">
                                    @csrf
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 block">Tugaskan Manual (Jika > 5 Menit):</label>
                                    <div class="flex flex-col gap-2">
                                        <select name="kurir_id" class="w-full bg-white border border-slate-200 text-slate-800 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2 font-medium" required>
                                            <option value="">Pilih Kurir...</option>
                                            @foreach($kurirList as $k)
                                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs px-3 py-2 transition-colors">Pilih</button>
                                    </div>
                                </form>
                                @endif

                            <!-- Demo Bypass -->
                            @if(in_array(Auth::user()->email, ['mitra@washriders.com', 'admin@washriders.com']))
                            <form action="{{ route('mitra.orders.update-status', $order) }}" method="POST" class="mt-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="force_status" value="tiba di mitra">
                                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-[10px] uppercase font-bold py-2 rounded-xl transition-colors opacity-50 hover:opacity-100 flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    [Demo] Anggap Kurir Tiba
                                </button>
                            </form>
                            @endif

                            @if($order->status_pembayaran == 'belum lunas')
                            <form action="{{ route('mitra.orders.cancel', $order) }}" method="POST" class="mt-2" onsubmit="return confirm('Yakin membatalkan pesanan ini?')">
                                @csrf
                                <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-[10px] uppercase font-bold py-2 rounded-xl transition-colors border border-rose-100 flex items-center justify-center gap-1">
                                    Batalkan Pesanan
                                </button>
                            </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KOLOM 2: PROSES CUCI -->
            <div class="w-full flex flex-col max-h-full bg-amber-50/50 rounded-3xl border border-amber-100 p-4">
                <div class="flex items-center justify-between mb-4 px-2 shrink-0">
                    <h2 class="font-extrabold text-amber-900 text-base">Proses Cuci</h2>
                    <span class="bg-amber-200 text-amber-800 text-xs font-black px-2.5 py-1 rounded-full">{{ $orders->whereIn('status_pesanan', ['tiba di mitra', 'sedang dicuci', 'sedang dilipat'])->count() }}</span>
                </div>
                
                <div class="flex-1 overflow-y-auto space-y-4 px-1 custom-scrollbar pb-2">
                    @foreach($orders->whereIn('status_pesanan', ['tiba di mitra', 'sedang dicuci', 'sedang dilipat']) as $order)
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all group relative overflow-hidden">
                            <!-- Indicator -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400"></div>
                            
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-wider">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-50 text-amber-600">{{ $order->status_pesanan }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base">{{ $order->customer->name ?? 'Walk-in Customer' }}</h3>
                            
                            <div class="my-4">
                                @php
                                    $next = match($order->status_pesanan) {
                                        'tiba di mitra'  => 'Mulai Cuci',
                                        'sedang dicuci'  => 'Mulai Lipat',
                                        'sedang dilipat' => 'Selesai & Siap Kirim',
                                        default          => null,
                                    };
                                @endphp
                                @if($next)
                                <form action="{{ route('mitra.orders.update-status', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-black py-3 rounded-xl transition-all shadow-md hover:shadow-lg text-sm flex justify-center items-center gap-2">
                                        Update: {{ $next }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </button>
                                </form>
                                @endif
                                
                            </div>

                            <!-- Items summary if any -->
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 border border-slate-100 text-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Rincian Cucian:</p>
                                @if($order->items->count() > 0)
                                    <ul class="space-y-1 mb-2">
                                        @foreach($order->items as $item)
                                        <li class="flex justify-between items-center text-xs">
                                            <span class="font-medium text-slate-700">{{ $item->kategori }} {{ $item->ukuran ? '('.$item->ukuran.')' : '' }}</span>
                                            <span class="font-bold text-slate-800">{{ $item->qty }}x</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs font-medium text-slate-700 mb-2">
                                        {{ $order->tipe_order == 'offline' ? ($order->berat_cucian ? $order->berat_cucian.' kg (Walk-in)' : 'Walk-in') : 'Belum ada rincian item' }}
                                    </p>
                                @endif
                                
                                @if($order->catatan)
                                    <div class="mt-2 pt-2 border-t border-slate-200">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Pesan / Request Khusus:</p>
                                        <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $order->catatan }}"</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KOLOM 3: PENGIRIMAN / SIAP DIAMBIL -->
            <div class="w-full flex flex-col max-h-full bg-teal-50/50 rounded-3xl border border-teal-100 p-4">
                <div class="flex items-center justify-between mb-4 px-2 shrink-0">
                    <h2 class="font-extrabold text-teal-900 text-base">Pengiriman</h2>
                    <span class="bg-teal-200 text-teal-800 text-xs font-black px-2.5 py-1 rounded-full">{{ $orders->whereIn('status_pesanan', ['siap dikirim', 'otw antar'])->count() }}</span>
                </div>
                
                <div class="flex-1 overflow-y-auto space-y-4 px-1 custom-scrollbar pb-2">
                    @foreach($orders->whereIn('status_pesanan', ['siap dikirim', 'otw antar']) as $order)
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden">
                            <!-- Indicator -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-teal-400"></div>
                            
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-wider">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-teal-50 text-teal-600">{{ $order->status_pesanan }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base mb-3">{{ $order->customer->name ?? 'Walk-in Customer' }}</h3>
                            
                            <!-- Items summary if any -->
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 border border-slate-100 text-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Rincian Cucian:</p>
                                @if($order->items->count() > 0)
                                    <ul class="space-y-1 mb-2">
                                        @foreach($order->items as $item)
                                        <li class="flex justify-between items-center text-xs">
                                            <span class="font-medium text-slate-700">{{ $item->kategori }} {{ $item->ukuran ? '('.$item->ukuran.')' : '' }}</span>
                                            <span class="font-bold text-slate-800">{{ $item->qty }}x</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs font-medium text-slate-700 mb-2">
                                        {{ $order->tipe_order == 'offline' ? ($order->berat_cucian ? $order->berat_cucian.' kg (Walk-in)' : 'Walk-in') : 'Belum ada rincian item' }}
                                    </p>
                                @endif
                                
                                @if($order->catatan)
                                    <div class="mt-2 pt-2 border-t border-slate-200">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Pesan / Request Khusus:</p>
                                        <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $order->catatan }}"</p>
                                    </div>
                                @endif
                            </div>
                            
                            @if($order->status_pesanan == 'siap dikirim')
                                @if($order->metode_pengambilan != 'diambil sendiri')
                                    @if(is_null($order->kurir_id))
                                        <p class="text-xs text-slate-500 font-medium mb-3">Pesanan sudah siap dikirim. Silakan pilih kurir untuk mengantar ke alamat pelanggan.</p>
                                        <form action="{{ route('mitra.orders.assign', $order) }}" method="POST" class="mt-3 bg-emerald-50/50 p-3 rounded-xl border border-emerald-100">
                                            @csrf
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 block">Tugaskan Kurir Pengantar:</label>
                                            <div class="flex flex-col gap-2">
                                                <select name="kurir_id" class="w-full bg-white border border-slate-200 text-slate-800 text-xs rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2 font-medium" required>
                                                    <option value="">Pilih Kurir...</option>
                                                    @foreach($kurirList as $k)
                                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs px-3 py-2 transition-colors">Tugaskan</button>
                                            </div>
                                        </form>
                                    @else
                                        <p class="text-xs text-slate-500 font-medium mb-3">Menunggu kurir {{ $order->kurir->name }} untuk mengambil dari toko.</p>
                                    @endif
                                    
                                    <!-- Demo Bypass -->
                                    @if(in_array(Auth::user()->email, ['mitra@washriders.com', 'admin@washriders.com']))
                                    <form action="{{ route('mitra.orders.update-status', $order) }}" method="POST" class="mt-2">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="force_status" value="selesai">
                                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs uppercase font-bold py-2.5 rounded-xl transition-colors shadow flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            [Demo] Selesaikan Order
                                        </button>
                                    </form>
                                    @endif
                                @else
                                    <p class="text-xs text-slate-500 font-medium mb-3">Menunggu pelanggan mengambil cucian di toko.</p>
                                    
                                    <!-- Tombol Selesai Walk-in -->
                                    <form action="{{ route('mitra.orders.update-status', $order) }}" method="POST" class="mt-2">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="force_status" value="selesai">
                                        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs uppercase font-bold py-2.5 rounded-xl transition-colors shadow flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Tandai Sudah Diambil
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KOLOM 4: SELESAI / DIBATALKAN -->
            <div class="w-full flex flex-col max-h-full bg-slate-50/50 rounded-3xl border border-slate-200 p-4 opacity-75 hover:opacity-100 transition-opacity">
                <div class="flex items-center justify-between mb-4 px-2 shrink-0">
                    <h2 class="font-extrabold text-slate-800 text-base">Selesai / Batal</h2>
                    <span class="bg-slate-200 text-slate-800 text-xs font-black px-2.5 py-1 rounded-full">{{ $orders->whereIn('status_pesanan', ['selesai', 'dibatalkan'])->count() }}</span>
                </div>
                
                <div class="flex-1 overflow-y-auto space-y-4 px-1 custom-scrollbar pb-2">
                    @foreach($orders->whereIn('status_pesanan', ['selesai', 'dibatalkan']) as $order)
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden grayscale hover:grayscale-0 transition-all">
                            <!-- Indicator -->
                            @php $indColor = $order->status_pesanan == 'dibatalkan' ? 'bg-red-400' : 'bg-slate-400'; @endphp
                            <div class="absolute left-0 top-0 bottom-0 w-1 {{ $indColor }}"></div>
                            
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-wider">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $order->status_pesanan == 'dibatalkan' ? 'bg-red-50 text-red-600' : 'bg-slate-100 text-slate-600' }}">{{ $order->status_pesanan }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base mb-3">{{ $order->customer->name ?? 'Walk-in Customer' }}</h3>
                            
                            <!-- Items summary if any -->
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 border border-slate-100 text-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Rincian Cucian:</p>
                                @if($order->items->count() > 0)
                                    <ul class="space-y-1 mb-2">
                                        @foreach($order->items as $item)
                                        <li class="flex justify-between items-center text-xs">
                                            <span class="font-medium text-slate-700">{{ $item->kategori }} {{ $item->ukuran ? '('.$item->ukuran.')' : '' }}</span>
                                            <span class="font-bold text-slate-800">{{ $item->qty }}x</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs font-medium text-slate-700 mb-2">
                                        {{ $order->tipe_order == 'offline' ? ($order->berat_cucian ? $order->berat_cucian.' kg (Walk-in)' : 'Walk-in') : 'Belum ada rincian item' }}
                                    </p>
                                @endif
                                
                                @if($order->catatan)
                                    <div class="mt-2 pt-2 border-t border-slate-200">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Pesan / Request Khusus:</p>
                                        <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $order->catatan }}"</p>
                                    </div>
                                @endif
                            </div>
                            
                            @if($order->status_pesanan == 'selesai')
                                <p class="text-xs font-bold text-emerald-600 flex items-center gap-1 mb-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Transaksi Selesai
                                </p>
                                
                                @php $rating = $order->ratings->where('target_role', 'mitra')->first(); @endphp
                                @if($rating)
                                    <div class="bg-amber-50 rounded-xl p-3 border border-amber-100">
                                        <div class="flex items-center gap-1.5 mb-1.5">
                                            <div class="flex text-amber-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $rating->bintang ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Penilaian</span>
                                        </div>
                                        @if($rating->ulasan)
                                            <p class="text-xs text-amber-800 italic leading-relaxed">"{{ $rating->ulasan }}"</p>
                                        @endif
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- CONTEXTUAL CHAT MODAL -->
    <div x-show="chatModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center sm:p-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="chatModal = false"></div>
        
        <div class="bg-slate-50 sm:rounded-3xl shadow-2xl w-full h-full sm:h-auto sm:max-h-[85vh] sm:max-w-md relative z-10 flex flex-col transform transition-all border border-slate-100 overflow-hidden" @click.stop>
             
            <!-- Chat Header -->
            <div class="px-4 py-3 border-b border-slate-200 flex items-center gap-3 bg-white shrink-0 shadow-sm relative z-20">
                <button @click="chatModal = false" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-white shrink-0 shadow-inner bg-slate-800" x-text="(chatTargetName || 'X').substring(0, 2).toUpperCase()"></div>
                <div class="flex-1 min-w-0">
                    <p class="font-extrabold text-sm text-slate-800 truncate leading-tight" x-text="chatTargetName || 'Chat'"></p>
                    <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider mt-0.5">Online</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-4" id="modalChatMessagesMitra">
                <div class="flex justify-center mb-4">
                    <span class="bg-white border border-slate-200 px-3 py-1 rounded-full text-[10px] font-bold text-slate-500 uppercase shadow-sm" x-text="'Konteks: Pesanan #' + String(chatOrderId || 'Aktif').padStart(5, '0')"></span>
                </div>

                <template x-for="msg in modalMessages" :key="msg.id">
                    <div>
                        <!-- Incoming Message -->
                        <div x-show="!msg.is_mine" class="flex items-end gap-2 max-w-[85%] mb-4">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-[8px] font-black text-white shrink-0 shadow-sm bg-slate-800" x-text="(chatTargetName || 'X').substring(0,2).toUpperCase()"></div>
                            <div>
                                <div class="bg-white rounded-2xl rounded-bl-md px-4 py-2.5 shadow-sm border border-slate-100" :class="msg.pesan.startsWith('🤖') ? 'border-amber-200 bg-amber-50' : ''">
                                    <p class="text-sm font-medium" :class="msg.pesan.startsWith('🤖') ? 'text-amber-700 italic' : 'text-slate-700'" x-text="msg.pesan"></p>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 mt-1 ml-1" x-text="msg.time"></p>
                            </div>
                        </div>
                        <!-- Outgoing Message -->
                        <div x-show="msg.is_mine" class="flex items-end gap-2 max-w-[85%] ml-auto flex-row-reverse mb-4">
                            <div>
                                <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl rounded-br-md px-4 py-2.5 shadow-sm text-white">
                                    <p class="text-sm font-medium" x-text="msg.pesan"></p>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 mt-1 mr-1 text-right" x-text="msg.time"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Chat Input -->
            <div class="bg-white border-t border-slate-200 p-3 shrink-0 relative z-20">
                <form @submit.prevent="sendModalMessage()" class="flex items-end gap-2">
                    <div class="flex-1 bg-slate-100 rounded-xl border border-slate-200 flex items-center focus-within:ring-2 focus-within:ring-amber-500 transition-all px-3 py-2">
                        <input type="text" x-model="modalMessage" placeholder="Ketik pesan..." class="w-full bg-transparent border-none focus:ring-0 text-sm font-medium text-slate-800 placeholder:text-slate-400 p-0">
                    </div>
                    <button type="submit" class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm transition-all" :class="modalMessage.trim() === '' ? 'bg-slate-300' : 'bg-amber-500 hover:bg-amber-600'">
                        <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('mitraChatApp', () => ({
            chatModal: false,
            chatType: '', 
            chatTargetName: '',
            chatPartnerId: null,
            chatOrderId: null,
            modalMessage: '',
            modalMessages: [],
            modalPollInterval: null,

            openChat(type, name, partnerId, orderId) {
                if (!partnerId) {
                    alert('Pelanggan walk-in / Tidak ada ID Partner.');
                    return;
                }
                this.chatType = type;
                this.chatTargetName = name;
                this.chatPartnerId = partnerId;
                this.chatOrderId = orderId;
                this.chatModal = true;
                this.modalMessage = '';
                this.modalMessages = [];
                
                this.fetchModalMessages();
                if (this.modalPollInterval) clearInterval(this.modalPollInterval);
                this.modalPollInterval = setInterval(() => {
                    if (this.chatModal) this.fetchModalMessages(false);
                }, 5000);
            },

            async fetchModalMessages(scrollToBottom = true) {
                if (!this.chatPartnerId) return;
                try {
                    const res = await fetch(`/chat/messages?partner_id=${this.chatPartnerId}&order_id=${this.chatOrderId || ''}`);
                    const data = await res.json();
                    
                    if (this.modalMessages.length !== data.length) {
                        this.modalMessages = data;
                        if (scrollToBottom) {
                            setTimeout(() => {
                                const container = document.getElementById('modalChatMessagesMitra');
                                if(container) container.scrollTop = container.scrollHeight;
                            }, 50);
                        }
                    }
                } catch(e) {}
            },

            async sendModalMessage() {
                if(this.modalMessage.trim() === '') return;
                const msgText = this.modalMessage;
                this.modalMessage = '';
                
                this.modalMessages.push({
                    id: Date.now(),
                    pesan: msgText,
                    is_mine: true,
                    time: 'Baru Saja'
                });
                
                setTimeout(() => {
                    const container = document.getElementById('modalChatMessagesMitra');
                    if(container) container.scrollTop = container.scrollHeight;
                }, 50);

                try {
                    await fetch('{{ route("chat.send") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            receiver_id: this.chatPartnerId,
                            pesan: msgText,
                            order_id: this.chatOrderId || ''
                        })
                    });
                    this.fetchModalMessages(true);
                } catch(e) {}
            }
        }));
    });
</script>
@endpush

<style>
    /* Custom Scrollbar for Kanban columns */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(148, 163, 184, 0.3);
        border-radius: 10px;
    }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb {
        background-color: rgba(148, 163, 184, 0.5);
    }
</style>
@endsection
