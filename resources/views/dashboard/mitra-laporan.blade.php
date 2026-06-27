@extends('layouts.dashboard')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-6xl mx-auto space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2 hide-on-print">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Laporan Penjualan</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Rekapitulasi transaksi dan pendapatan cabang.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                <form action="{{ route('mitra.laporan') }}" method="GET" class="w-full sm:w-auto">
                    <input type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()" class="bg-white border border-slate-200 text-slate-800 text-sm font-bold rounded-xl focus:ring-violet-500 focus:border-violet-500 block w-full sm:w-auto px-4 py-2.5 shadow-sm transition-all cursor-pointer">
                </form>
                <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak (PDF)
                </button>
            </div>
        </div>

        <!-- Print Header (Only visible when printing) -->
        <div class="hidden print:block text-center mb-8 border-b-2 border-slate-800 pb-6">
            <h1 class="text-3xl font-black text-slate-900 uppercase tracking-widest">WashRiders</h1>
            <h2 class="text-xl font-bold text-slate-700 mt-1">Laporan Pendapatan Mitra Cabang</h2>
            <p class="text-slate-500 mt-2">Dicetak pada: {{ now()->format('d F Y, H:i') }} | Oleh: {{ Auth::user()->name }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Omzet Card --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 print:shadow-none print:border-slate-300 print:rounded-none">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center hide-on-print">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Total Omzet</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="text-xs font-medium text-emerald-600 flex items-center gap-1 bg-emerald-50 w-fit px-2 py-1 rounded-md">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Naik 12% dari bulan lalu
                </p>
            </div>

            {{-- Transaksi Card --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 print:shadow-none print:border-slate-300 print:rounded-none">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center hide-on-print">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Total Transaksi Selesai</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">{{ $completedOrders->count() }} <span class="text-sm text-slate-400 font-medium">pesanan</span></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Rincian --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden print:shadow-none print:border-none print:rounded-none">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-lg font-extrabold text-slate-900">Rincian Transaksi Selesai ({{ \Carbon\Carbon::parse($selectedMonth)->translatedFormat('F Y') }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse print:text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider font-bold print:bg-white print:border-b-2 print:border-slate-800">
                            <th class="py-4 px-6 border-b border-slate-100 print:border-slate-300">No. Order</th>
                            <th class="py-4 px-6 border-b border-slate-100 print:border-slate-300">Tanggal</th>
                            <th class="py-4 px-6 border-b border-slate-100 print:border-slate-300">Tipe</th>
                            <th class="py-4 px-6 border-b border-slate-100 print:border-slate-300">Pelanggan</th>
                            <th class="py-4 px-6 border-b border-slate-100 print:border-slate-300 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 print:divide-slate-200">
                        @forelse($completedOrders as $order)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-4 px-6 font-black text-slate-700">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4 px-6 text-sm text-slate-600">{{ $order->updated_at->format('d M Y, H:i') }}</td>
                                <td class="py-4 px-6">
                                    @if($order->tipe_order == 'online')
                                        <span class="px-2 py-1 bg-sky-50 text-sky-600 text-[10px] font-bold rounded uppercase print:border print:border-sky-200">Online App</span>
                                    @else
                                        <span class="px-2 py-1 bg-amber-50 text-amber-600 text-[10px] font-bold rounded uppercase print:border print:border-amber-200">Walk-in</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-sm font-bold text-slate-800">{{ $order->customer->name ?? 'Tamu Walk-in' }}</td>
                                <td class="py-4 px-6 text-sm font-black text-slate-800 text-right">Rp {{ number_format($order->subtotal_laundry ?? $order->total_harga ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 font-medium text-sm">Belum ada transaksi selesai pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 print:bg-white font-black text-slate-800 text-sm">
                        <tr>
                            <td colspan="4" class="py-4 px-6 text-right uppercase tracking-wider">Total Pendapatan</td>
                            <td class="py-4 px-6 text-right text-violet-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>

<style>
    @media print {
        @page { size: auto; margin: 15mm; }
        body { background-color: #fff !important; }
        .hide-on-print, header, nav, #sidebar, #sidebarOverlay { display: none !important; }
        .print\:block { display: block !important; }
        .print\:shadow-none { box-shadow: none !important; }
        .print\:border-none { border: none !important; }
        .print\:rounded-none { border-radius: 0 !important; }
        .print\:border-slate-300 { border-color: #cbd5e1 !important; }
        .print\:border-slate-800 { border-color: #1e293b !important; }
        .print\:bg-white { background-color: #fff !important; }
        .print\:text-xs { font-size: 0.75rem !important; }
        .print\:divide-slate-200 > :not([hidden]) ~ :not([hidden]) { border-color: #e2e8f0 !important; }
        
        /* Expand the content container to fill page */
        .flex-1 { padding: 0 !important; margin: 0 !important; }
        main, div { overflow: visible !important; }
    }
</style>
@endsection
