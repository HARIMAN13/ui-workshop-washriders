@extends('layouts.dashboard')
@section('title', 'Pesanan Saya')

@section('content')
<!-- CONTENT -->
        <div class="flex-1 p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="pesananApp('{{ $activeTab ?? 'process' }}')">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mb-6">Pesanan Saya</h1>

                <!-- Alpine.js Tabs -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 flex mb-6 overflow-hidden">
                    <button @click="activeTab = 'process'" 
                            :class="activeTab === 'process' ? 'border-teal-500 text-teal-600 bg-teal-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-50'" 
                            class="flex-1 py-4 text-sm font-bold border-b-2 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        On Process
                    </button>
                    <button @click="activeTab = 'history'" 
                            :class="activeTab === 'history' ? 'border-teal-500 text-teal-600 bg-teal-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-50'" 
                            class="flex-1 py-4 text-sm font-bold border-b-2 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        History
                    </button>
                </div>

                <!-- Tab Content: On Process -->
                <div x-show="activeTab === 'process'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">
                    @forelse($activeOrders as $order)
                    <!-- Card List -->
                    <a href="{{ route('transaksi', $order->id) }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:border-teal-300 flex flex-col hover:shadow-md transition-all cursor-pointer block w-full relative group">
                        <div class="flex items-start sm:items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center text-teal-600 font-bold">
                                    #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ ucwords(str_replace('_', ' ', $order->items->first()->kategori ?? 'Pesanan Laundry')) }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ ucfirst($order->status_pesanan) }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] sm:text-xs font-bold rounded-full whitespace-nowrap mt-2 sm:mt-0">Proses</span>
                        </div>
                        
                            <div class="flex items-center justify-between border-t border-slate-50 pt-3">
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center gap-1.5 text-[10px] sm:text-xs text-slate-500 font-medium">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        Mulai: {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                                    </div>
                                    @if($order->poin_didapat > 0)
                                    <div class="flex items-center gap-1.5 text-[10px] sm:text-xs text-orange-600 font-bold bg-orange-50 px-2 py-1 rounded-md border border-orange-100">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        +{{ $order->poin_didapat }} Poin
                                    </div>
                                    @endif
                                </div>
                                <div class="hidden sm:block text-teal-600 group-hover:translate-x-1 transition-transform">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </div>
                    </a>
                    @empty
                    <div class="bg-white rounded-2xl p-8 text-center border border-slate-100 shadow-sm">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <p class="text-slate-500 font-medium">Belum ada pesanan aktif.</p>
                        <a href="{{ url('/kategori') }}" class="inline-block mt-4 text-teal-600 font-bold hover:text-teal-700">Pesan Sekarang &rarr;</a>
                    </div>
                    @endforelse
                </div>

                <!-- Tab Content: History -->
                <div x-show="activeTab === 'history'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" class="space-y-4">
                    
                    <!-- Filter UI -->
                    <div class="mb-5 bg-white border border-slate-200 rounded-2xl shadow-sm p-4">
                        <form method="GET" action="{{ route('pesanan') }}" class="flex flex-col sm:flex-row gap-3">
                            <input type="hidden" name="tab" value="history">
                            <div class="flex-1 relative">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Pesanan atau Layanan..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 block pl-10 p-2.5 transition-all">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <div class="sm:w-48">
                                <select name="filter" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5 cursor-pointer font-medium">
                                    <option value="all" {{ request('filter', 'all') == 'all' ? 'selected' : '' }}>Semua Riwayat</option>
                                    <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                    <option value="yesterday" {{ request('filter') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                                    <option value="this_month" {{ request('filter') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                                </select>
                            </div>
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm px-5 py-2.5 shadow-sm transition-colors hidden sm:block">
                                Cari
                            </button>
                        </form>
                    </div>

                    @forelse($historyOrders as $order)
                    <!-- Card List -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex flex-col hover:shadow-md transition-all w-full relative">
                        <div class="flex items-start sm:items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 font-bold">
                                    #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ ucwords(str_replace('_', ' ', $order->items->first()->kategori ?? 'Pesanan Laundry')) }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Selesai pada {{ $order->updated_at->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] sm:text-xs font-bold rounded-full whitespace-nowrap mt-2 sm:mt-0">{{ ucfirst($order->status_pesanan) }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-50 pt-4 mt-2">
                            <a href="{{ route('nota', $order->id) }}" class="flex items-center gap-1.5 text-xs text-emerald-600 hover:text-emerald-700 font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Lihat Nota Struk
                            </a>
                            @if($order->poin_didapat > 0)
                            <div class="flex items-center gap-1.5 text-[10px] sm:text-xs text-orange-600 font-bold bg-orange-50 px-2 py-1 rounded-md border border-orange-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                +{{ $order->poin_didapat }} Poin
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="bg-white rounded-2xl p-8 text-center border border-slate-100 shadow-sm">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <p class="text-slate-500 font-medium">Belum ada riwayat pesanan.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        </div>


@push('scripts')
<script>
function pesananApp(initialTab) {
    return {
        activeTab: initialTab
    }
}
</script>
@endpush

@endsection
