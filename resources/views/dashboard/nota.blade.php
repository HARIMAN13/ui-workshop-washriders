@extends('layouts.dashboard')
@section('title', 'Nota Pesanan')

@section('content')
<div class="flex-1 overflow-y-auto bg-slate-50 pb-20">

    <!-- Header -->
    <div class="bg-teal-600 pt-6 pb-20 px-4 sm:px-6 relative">
        <div class="max-w-xl mx-auto flex items-center gap-4 relative z-10">
            <a href="{{ $backUrl ?? url('/pesanan') }}" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors relative z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-xl font-extrabold text-white">Nota Pembayaran</h1>
        </div>
        
        <!-- Decorative bg -->
        <div class="absolute inset-0 bg-white/5 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M0 0h20v20H0V0zm10 10l10-10H0l10 10zm0 0L0 20h20L10 10z\' fill=\'%23ffffff\' fill-opacity=\'0.05\' fill-rule=\'evenodd\'/%3E%3C/svg%3E')]"></div>
    </div>

    <!-- Receipt Card -->
    <div class="max-w-xl mx-auto px-4 sm:px-6 -mt-14 relative z-10">
        <div class="bg-white rounded-t-2xl rounded-b-lg shadow-xl overflow-hidden relative border-t-4 border-teal-500">
            
            <!-- Receipt Header -->
            <div class="p-6 sm:p-8 text-center border-b border-slate-100 border-dashed relative">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</h2>
                <p class="text-emerald-600 font-bold text-sm mt-1 uppercase tracking-wide">{{ $order->status_pembayaran === 'lunas' ? 'Transaksi Lunas' : 'Belum Lunas' }}</p>
                <p class="text-xs text-slate-400 mt-2">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>

                <!-- Receipt Cutout decorations (left/right) -->
                <div class="w-6 h-6 bg-slate-50 rounded-full absolute -bottom-3 -left-3 shadow-inner"></div>
                <div class="w-6 h-6 bg-slate-50 rounded-full absolute -bottom-3 -right-3 shadow-inner"></div>
            </div>

            <!-- Receipt Body -->
            <div class="p-6 sm:p-8">
                
                <div class="mb-6">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Detail Transaksi</p>
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-500 text-sm">Nomor Resi / Pesanan</span>
                            <span class="text-slate-800 font-bold text-sm text-right">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-500 text-sm">Metode Pembayaran</span>
                            <span class="text-slate-800 font-bold text-sm text-right flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-orange-500 inline-block"></span> {{ strtoupper(str_replace('_', ' ', $order->metode_pembayaran ?? 'CASH')) }}
                            </span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-500 text-sm">Status Pesanan</span>
                            <span class="text-emerald-600 font-extrabold text-sm text-right capitalize">{{ $order->status_pesanan }}</span>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-3">Layanan</p>
                    
                    <!-- Items -->
                    @foreach($order->items as $item)
                    <div class="flex items-start gap-3 mb-3 pb-3 border-b border-slate-50">
                        <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center p-1.5 shrink-0">
                            <img src="{{ asset('images/layanan/' . strtolower(str_replace(' ', '_', $item->kategori)) . '.png') }}" onerror="this.src='{{ asset('images/layanan/pakaian.png') }}'" class="w-full h-full object-contain">
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-slate-800 text-sm">{{ ucwords(str_replace('_', ' ', $item->kategori)) }}</h4>
                            <p class="text-xs text-slate-500">{{ $item->qty }}x {{ $item->ukuran ? '('.$item->ukuran.')' : '' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-slate-800 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Rincian Pembayaran</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-slate-500">
                            <span>Subtotal Pesanan</span>
                            <span class="font-bold text-slate-700">Rp {{ number_format($order->subtotal_laundry, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Biaya Pengiriman</span>
                            <span class="font-bold text-slate-700">Rp {{ number_format($order->biaya_ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Biaya Layanan</span>
                            <span class="font-bold text-slate-700">Rp 1.000</span>
                        </div>
                        @if(($order->diskon_voucher ?? 0) > 0)
                        <div class="flex justify-between text-emerald-600">
                            <span>Voucher Promo</span>
                            <span class="font-bold">-Rp {{ number_format($order->diskon_voucher, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        
                        <div class="border-t border-slate-100 pt-3 mt-3 flex justify-between items-center bg-teal-50/50 p-3 rounded-lg border border-teal-100">
                            <span class="font-extrabold text-slate-800">Total Dibayar</span>
                            <span class="font-black text-teal-700 text-lg">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bukti Foto Kurir -->
            <div class="px-6 sm:px-8 pb-8">
                <div class="border-t border-slate-100 pt-6">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Bukti Serah Terima (Kurir)</p>
                    <div class="grid grid-cols-2 gap-3">
                        @if($order->pickup_photo)
                        <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer" onclick="window.open('{{ str_starts_with($order->pickup_photo, 'data:image') ? $order->pickup_photo : asset('storage/' . $order->pickup_photo) }}', '_blank')">
                            <img src="{{ str_starts_with($order->pickup_photo, 'data:image') ? $order->pickup_photo : asset('storage/' . $order->pickup_photo) }}" class="w-full h-full object-cover">
                            <div class="absolute bottom-1 left-1 bg-black/50 text-white text-[8px] px-1.5 py-0.5 rounded font-bold">Penjemputan</div>
                        </div>
                        @else
                        <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer">
                            <svg class="w-6 h-6 text-slate-300 mb-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="text-[10px] font-bold text-slate-600 text-center leading-tight">Foto<br/>Penjemputan</span>
                        </div>
                        @endif

                        @if($order->delivery_photo)
                        <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer" onclick="window.open('{{ str_starts_with($order->delivery_photo, 'data:image') ? $order->delivery_photo : asset('storage/' . $order->delivery_photo) }}', '_blank')">
                            <img src="{{ str_starts_with($order->delivery_photo, 'data:image') ? $order->delivery_photo : asset('storage/' . $order->delivery_photo) }}" class="w-full h-full object-cover">
                            <div class="absolute bottom-1 left-1 bg-black/50 text-white text-[8px] px-1.5 py-0.5 rounded font-bold">Pengiriman</div>
                        </div>
                        @else
                        <div class="rounded-xl overflow-hidden border border-slate-200 group relative bg-slate-50 flex flex-col items-center justify-center h-24 hover:bg-slate-100 transition-colors cursor-pointer">
                            <svg class="w-6 h-6 text-slate-300 mb-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-[10px] font-bold text-slate-600 text-center leading-tight">Foto<br/>Pengiriman</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Zigzag bottom edge (CSS magic) -->
            <div class="h-4 w-full" style="background: linear-gradient(135deg, transparent 50%, #f8fafc 50%), linear-gradient(45deg, transparent 50%, #f8fafc 50%); background-position: top left, top left; background-size: 16px 16px; background-repeat: repeat-x;"></div>
            
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex gap-4 print:hidden">
            <button onclick="window.print()" class="flex-1 py-3 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl shadow-sm hover:bg-slate-50 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh PDF
            </button>
            <a href="{{ $backUrl ?? url('/pesanan') }}" class="flex-1 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-md text-center">
                Tutup Nota
            </a>
        </div>
    </div>

</div>
@endsection
