@extends('layouts.dashboard')
@section('title', 'Riwayat Transaksi')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-6xl mx-auto space-y-6">

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-black text-slate-800">Arsip Riwayat Pesanan</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Lacak detail pesanan yang sudah selesai atau dibatalkan untuk keperluan komplain dan verifikasi bukti pengiriman.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 md:p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 shrink-0">
                    <h2 class="text-base font-extrabold text-slate-900">Pesanan Selesai / Dibatalkan</h2>
                </div>
                
                <form action="{{ route('mitra.riwayat') }}" method="GET" class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 md:w-64">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-11 p-2.5 font-medium shadow-sm transition-all" placeholder="Cari ID/Nama Pelanggan...">
                    </div>
                    <div class="w-full sm:w-48 relative">
                        <select name="date" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block w-full px-4 py-2.5 font-bold shadow-sm transition-all" onchange="this.form.submit()">
                            <option value="">Semua Waktu</option>
                            <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="yesterday" {{ request('date') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                            <option value="this_month" {{ request('date') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="last_month" {{ request('date') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm px-5 py-2.5 shadow-sm transition-colors hidden sm:block">
                        Cari
                    </button>
                </form>
            </div>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-6">
            @if($orders->isEmpty())
                <div class="col-span-full py-12 px-6 text-center bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="w-20 h-20 mx-auto bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-4 border border-slate-100">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <p class="text-base font-bold text-slate-600">Belum Ada Riwayat Pesanan</p>
                    <p class="text-sm text-slate-400 mt-1 max-w-xs mx-auto">Pesanan yang selesai atau dibatalkan akan muncul di sini.</p>
                </div>
            @else
                @php
                    $groupedOrders = $orders->groupBy(function($order) {
                        if ($order->updated_at->isToday()) return 'Hari Ini';
                        if ($order->updated_at->isYesterday()) return 'Kemarin';
                        return $order->updated_at->translatedFormat('d F Y');
                    });
                @endphp

                @foreach($groupedOrders as $dateLabel => $ordersGroup)
                    <div class="mb-8 last:mb-0">
                        <div class="flex items-center gap-3 mb-4">
                            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider">{{ $dateLabel }}</h3>
                            <div class="flex-1 h-px bg-slate-300"></div>
                        </div>
                        <div class="space-y-4">
                            @foreach($ordersGroup as $order)
                                <!-- Card List -->
                                <a href="{{ route('mitra.nota', $order->id) }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:border-teal-400 flex flex-col hover:shadow-md transition-all cursor-pointer block w-full opacity-90 hover:opacity-100 group relative overflow-hidden">
                                    <!-- Dekorasi Samping -->
                                    <div class="absolute left-0 top-0 bottom-0 w-1 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-400' : 'bg-red-400' }}"></div>
                                    
                                    <div class="flex items-start justify-between mb-4 pl-2">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} rounded-xl flex items-center justify-center font-bold shrink-0 text-lg">
                                                #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-lg">{{ $order->customer->name ?? 'Tamu Walk-in' }}</p>
                                                <div class="flex items-center gap-2 mt-0.5">
                                                    <p class="text-[10px] font-bold text-slate-400 uppercase">{{ ($order->tipe_order == 'offline' || is_null($order->tipe_order) && $order->customer_id == null) ? 'Pesan di Tempat' : 'Via Web' }}</p>
                                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                                    <p class="text-xs text-slate-500 font-medium">{{ $order->updated_at->format('H:i') }} WIB</p>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }} text-[10px] font-bold rounded-full whitespace-nowrap uppercase tracking-wider">
                                            {{ $order->status_pesanan }}
                                        </span>
                                    </div>
                                    
                                    <div class="bg-slate-50 rounded-xl p-3.5 mb-4 border border-slate-100 flex-1 ml-2">
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 text-sm">
                                            <div class="flex items-start gap-2">
                                                <svg class="w-4 h-4 text-teal-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                <span class="font-medium text-slate-600 max-w-[200px] sm:max-w-xs truncate" title="{{ $order->alamat_pickup ?? '-' }}">{{ $order->alamat_pickup ?? '-' }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-slate-100 shadow-sm">
                                                <span class="text-slate-500 font-medium text-xs">Kurir:</span>
                                                <span class="font-bold text-slate-700 flex items-center gap-1.5 text-xs">
                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $order->kurir->name ?? 'Belum ada' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-slate-50 pt-3 ml-2">
                                        <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            Lihat Nota Struk
                                        </div>
                                        <div class="hidden sm:block text-teal-600 group-hover:translate-x-1 transition-transform">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>
</div>

<style>
    /* Custom Scrollbar for Modal Body */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }
</style>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
        document.body.style.overflow = ''; // Restore background scrolling
    }
</script>
@endsection
