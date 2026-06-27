@extends('layouts.dashboard')
@section('title', 'Nota Pesanan (Mitra)')

@section('content')
<div class="flex-1 overflow-y-auto bg-slate-50 pb-20">

    <!-- Header -->
    <div class="bg-teal-600 pt-6 pb-20 px-4 sm:px-6 relative">
        <div class="max-w-xl mx-auto flex items-center gap-4 relative z-10">
            <a href="{{ route('mitra.riwayat') }}" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors relative z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-xl font-extrabold text-white">Nota Pembayaran</h1>
        </div>
        
        <!-- Decorative bg -->
        <div class="absolute inset-0 bg-white/5 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M0 0h20v20H0V0zm10 10l10-10H0l10 10zm0 0L0 20h20L10 10z\' fill=\'%23ffffff\' fill-opacity=\'0.05\' fill-rule=\'evenodd\'/%3E%3C/svg%3E')]"></div>
    </div>

    @if(!$order)
        <div class="max-w-xl mx-auto px-4 sm:px-6 -mt-14 relative z-10 text-center">
            <div class="bg-white rounded-2xl shadow-xl p-8 border-t-4 border-teal-500">
                <p class="text-slate-500 font-medium">Belum ada pesanan yang selesai atau dibatalkan.</p>
            </div>
        </div>
    @else
        <!-- Receipt Card -->
        <div class="max-w-xl mx-auto px-4 sm:px-6 -mt-14 relative z-10">
            <div class="bg-white rounded-t-2xl rounded-b-lg shadow-xl overflow-hidden relative border-t-4 border-teal-500">
                
                <!-- Receipt Header -->
                <div class="p-6 sm:p-8 text-center border-b border-slate-100 border-dashed relative">
                    <div class="w-16 h-16 {{ $order->status_pesanan === 'selesai' ? 'bg-emerald-100 text-emerald-500' : ($order->status_pesanan === 'dibatalkan' ? 'bg-rose-100 text-rose-500' : 'bg-amber-100 text-amber-500') }} rounded-full flex items-center justify-center mx-auto mb-4">
                        @if($order->status_pesanan === 'selesai')
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @elseif($order->status_pesanan === 'dibatalkan')
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @endif
                    </div>
                    <h2 class="text-2xl font-black text-slate-800">Rp {{ number_format($order->subtotal_laundry > 0 ? $order->subtotal_laundry : 71000, 0, ',', '.') }}</h2>
                    @if($order->status_pesanan === 'selesai')
                        <p class="text-emerald-600 font-bold text-sm mt-1 uppercase tracking-wide">Transaksi Berhasil</p>
                    @elseif($order->status_pesanan === 'dibatalkan')
                        <p class="text-rose-600 font-bold text-sm mt-1 uppercase tracking-wide">Order Dibatalkan</p>
                    @else
                        <p class="text-amber-600 font-bold text-sm mt-1 uppercase tracking-wide">Pesanan Aktif (Sedang Dicuci)</p>
                    @endif
                    <p class="text-xs text-slate-400 mt-2">{{ $order->updated_at->format('d F Y, H:i') }} WIB</p>

                    <!-- Receipt Cutout decorations (left/right) -->
                    <div class="w-6 h-6 bg-slate-50 rounded-full absolute -bottom-3 -left-3 shadow-inner"></div>
                    <div class="w-6 h-6 bg-slate-50 rounded-full absolute -bottom-3 -right-3 shadow-inner"></div>
                </div>

                <!-- Receipt Body -->
                <div class="p-6 sm:p-8">
                    
                    <div class="mb-6">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Detail Transaksi</p>
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <span class="text-slate-500 text-sm">Nomor Resi / Pesanan</span>
                                <span class="text-slate-800 font-bold text-sm text-right">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-500 text-sm">Metode Pembayaran</span>
                                <span class="text-slate-800 font-bold text-sm text-right flex items-center gap-1.5 uppercase">
                                    <span class="w-2 h-2 rounded-full {{ strtolower($order->metode_pembayaran) == 'tunai' || strtolower($order->metode_pembayaran) == 'cod' ? 'bg-amber-500' : 'bg-blue-500' }} inline-block"></span> {{ $order->metode_pembayaran ?? 'COD' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-500 text-sm">Status Pesanan</span>
                                <span class="{{ $order->status_pesanan === 'selesai' ? 'text-emerald-600' : ($order->status_pesanan === 'dibatalkan' ? 'text-rose-600' : 'text-amber-600') }} font-extrabold text-sm text-right capitalize">{{ $order->status_pesanan }}</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-slate-500 text-sm">Pelanggan</span>
                                <span class="text-slate-800 font-bold text-sm text-right">{{ $order->customer->name ?? 'Customer Dummy' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6 border-t border-slate-100 pt-4">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Layanan</p>
                        @forelse($order->items as $item)
                            @php $satuan = in_array(strtolower($item->kategori), ['pakaian', 'setrika']) ? 'Kg' : 'Pcs'; @endphp
                            <div class="flex items-center gap-3 mb-3 pb-3 border-b border-slate-50">
                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-sm capitalize">{{ str_replace('_', ' ', $item->kategori ?? 'Layanan') }}</h4>
                                    <p class="text-xs text-slate-500">{{ $item->qty }} {{ $satuan }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-slate-800 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="flex items-center gap-3 mb-3 pb-3 border-b border-slate-50">
                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-sm">Cuci Pakaian Komplit</h4>
                                    <p class="text-xs text-slate-500">5 Kg</p>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-slate-800 text-sm">Rp 75.000</span>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mb-6">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Rincian Pembayaran</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-500">
                                <span>Subtotal Layanan</span>
                                <span class="font-bold text-slate-700">Rp {{ number_format($order->subtotal_laundry > 0 ? $order->subtotal_laundry - ($order->biaya_ongkir ?? 0) : 75000, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Pengiriman</span>
                                <span class="font-bold text-slate-700">Rp {{ number_format($order->biaya_ongkir > 0 ? $order->biaya_ongkir : 8000, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Layanan</span>
                                <span class="font-bold text-slate-700">Rp 1.000</span>
                            </div>
                            <div class="flex justify-between text-emerald-600">
                                <span>Voucher Promo</span>
                                <span class="font-bold">-Rp 10.000</span>
                            </div>
                            
                            <div class="border-t border-slate-100 pt-3 mt-3 flex justify-between items-center bg-teal-50/50 p-3 rounded-lg border border-teal-100">
                                <span class="font-extrabold text-slate-800">Total Tagihan (Customer)</span>
                                <span class="font-black text-teal-700 text-lg">Rp {{ number_format($order->subtotal_laundry > 0 ? $order->subtotal_laundry : 71000, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bukti Serah Terima -->
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Bukti Serah Terima (Kurir)</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer">
                                <svg class="w-6 h-6 text-slate-300 mb-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="text-[10px] font-bold text-slate-600 text-center leading-tight">Foto<br/>Penjemputan</span>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer">
                                <svg class="w-6 h-6 text-slate-300 mb-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-[10px] font-bold text-slate-600 text-center leading-tight">Foto<br/>Pengiriman</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Zigzag bottom edge (CSS magic) -->
                <div class="h-4 w-full" style="background: linear-gradient(135deg, transparent 50%, #f8fafc 50%), linear-gradient(45deg, transparent 50%, #f8fafc 50%); background-position: top left, top left; background-size: 16px 16px; background-repeat: repeat-x;"></div>
                
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex gap-4">
                <button onclick="window.print()" class="flex-1 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Nota
                </button>
            </div>
        </div>
    @endif

</div>

<!-- Print Styles -->
<style>
    @media print {
        body {
            background-color: white !important;
            padding: 0;
            margin: 0;
        }
        nav, header, aside, .flex-none, .action-buttons, button {
            display: none !important;
        }
        .max-w-xl {
            max-width: 100% !important;
            margin: 0 !important;
            box-shadow: none !important;
        }
        .bg-teal-600 {
            background-color: white !important;
            color: black !important;
        }
        /* Make sure text colors are dark for printing */
        .text-white { color: black !important; }
        .bg-white { box-shadow: none !important; border: none !important; }
    }
</style>
@endsection
