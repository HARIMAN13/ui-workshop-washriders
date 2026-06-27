@extends('layouts.dashboard')
@section('title', 'Riwayat Pesanan Kurir')

@section('content')
<div class="p-6 w-full pb-24 h-[calc(100vh-64px)] overflow-y-auto">
    <!-- Header Page -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Riwayat Pesanan</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Daftar semua pesanan yang telah Anda selesaikan atau dibatalkan.</p>
        </div>
    </div>

    <!-- Filter UI -->
    <div class="mb-6 bg-white border border-slate-200 rounded-2xl shadow-sm p-4">
        <form action="{{ route('kurir.riwayat') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Pesanan atau Nama Pelanggan..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 block pl-10 p-2.5 transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div class="sm:w-48">
                <select name="date" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5 cursor-pointer font-medium">
                    <option value="">Semua Waktu</option>
                    <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="yesterday" {{ request('date') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                    <option value="this_month" {{ request('date') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="last_month" {{ request('date') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                </select>
            </div>
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm px-5 py-2.5 shadow-sm transition-colors hidden sm:block">
                Cari
            </button>
        </form>
    </div>

    <!-- Riwayat List -->
    @if($orders->isEmpty())
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden text-center p-12">
            <div class="w-20 h-20 mx-auto bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-4 border border-slate-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <p class="text-base font-bold text-slate-600">Belum Ada Riwayat Pesanan</p>
            <p class="text-sm text-slate-400 mt-1 max-w-xs mx-auto">Anda belum menyelesaikan atau membatalkan pesanan apa pun. Mulai ambil pesanan sekarang!</p>
        </div>
    @else
        <div class="space-y-6">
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
                            <a href="{{ route('kurir.nota', $order->id) }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:border-teal-400 flex flex-col hover:shadow-md transition-all cursor-pointer block w-full opacity-90 hover:opacity-100 group relative overflow-hidden">
                                <!-- Dekorasi Samping -->
                                <div class="absolute left-0 top-0 bottom-0 w-1 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-400' : 'bg-red-400' }}"></div>
                                
                                <div class="flex items-start sm:items-center justify-between mb-4 pl-2">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} rounded-xl flex items-center justify-center font-bold shrink-0">
                                            #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-lg">{{ $order->customer->name ?? 'Pelanggan' }}</p>
                                            <p class="text-xs text-slate-500 mt-0.5 font-medium">{{ $order->updated_at->format('H:i') }} WIB</p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }} text-[10px] sm:text-xs font-bold rounded-full whitespace-nowrap mt-2 sm:mt-0 uppercase tracking-wider">
                                        {{ $order->status_pesanan }}
                                    </span>
                                </div>
                                
                                <div class="bg-slate-50 rounded-xl p-3.5 mb-3 border border-slate-100 ml-2">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 text-sm">
                                        <div class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-teal-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            <span class="font-medium text-slate-600 max-w-[200px] truncate" title="{{ $order->alamat_pickup ?? '-' }}">{{ $order->alamat_pickup ?? '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-slate-100 shadow-sm">
                                            <span class="text-slate-500 font-medium text-xs">Komisi:</span>
                                            <span class="font-black text-teal-600">Rp {{ number_format($order->biaya_ongkir > 0 ? $order->biaya_ongkir : 8000, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                @php $rating = $order->ratings->where('target_role', 'kurir')->first(); @endphp
                                @if($rating)
                                    <div class="bg-amber-50/50 rounded-xl p-3 mb-3 border border-amber-100 ml-2">
                                        <div class="flex items-center gap-1.5 mb-1.5">
                                            <div class="flex text-amber-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $rating->bintang ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                            <span class="text-xs font-bold text-amber-700">Ulasan Pelanggan</span>
                                        </div>
                                        @if($rating->ulasan)
                                            <p class="text-xs text-amber-800 italic leading-relaxed">"{{ $rating->ulasan }}"</p>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex items-center justify-between border-t border-slate-50 pt-3 ml-2">
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Lihat Nota & Bukti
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
        </div>
    @endif
</div>
</div>
@endsection
