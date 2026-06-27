@extends('layouts.dashboard')
@section('title', 'Daftar Pesanan')

@section('content')
<!-- State isOnline ini diikat ke atribut user is_working -->
<!-- Alpine components merged: kurirApp mengelola toggle status, kurirTransaksiApp mengelola pesanan dummy -->
<div x-data="kurirApp({{ Auth::user()->is_working ? 'true' : 'false' }})" class="flex flex-col h-[calc(100vh-64px)] relative bg-slate-50">
    
    <!-- Header -->
    <div class="bg-white border-b border-slate-200 px-4 py-3 flex justify-between items-center shadow-sm sticky top-0 z-30">
        <h1 class="text-sm font-black text-slate-800 uppercase tracking-wide">Daftar Pesanan</h1>
        <div class="flex items-center gap-2">
            @if(in_array(Auth::id(), [1, 2, 3, 4]))
                @if(session('dummy_active'))
                    <form action="{{ route('dummy.stop') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 text-[10px] uppercase font-black py-1 px-2.5 rounded border border-red-200 transition-colors flex items-center gap-1 shadow-sm">
                            ⏹ Stop Dummy
                        </button>
                    </form>
                @else
                    <form action="{{ route('dummy.start') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-100 hover:bg-blue-200 text-blue-700 text-[10px] uppercase font-black py-1 px-2.5 rounded border border-blue-200 transition-colors flex items-center gap-1 shadow-sm">
                            ▶ Mulai Dummy
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <!-- KONTEN UTAMA DENGAN ALPINE TRANSAKSI -->
    <div class="flex-1 overflow-y-auto pb-24 relative" x-data="kurirTransaksiApp()">
        
        <!-- Toast Notification -->
        <div x-show="toastMessage" x-transition.opacity class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] px-4 py-2 bg-slate-800 text-white rounded-full text-xs font-bold shadow-lg" x-text="toastMessage" x-cloak></div>

        <!-- AREA DAFTAR PESANAN & DASHBOARD INFO -->
        <div x-show="!selectedOrder" class="min-h-full max-w-4xl mx-auto p-4 sm:p-6">
            
            <!-- OFFLINE STATE -->
            <div x-show="!isOnline" x-transition.opacity class="flex flex-col items-center justify-center min-h-[calc(100vh-200px)] text-center py-10" x-cloak>
                <div class="w-56 h-56 rounded-full bg-slate-100/80 flex items-center justify-center relative mb-8 shadow-inner border border-slate-200">
                    <img src="{{ asset('images/hero-rider.png') }}" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3063/3063822.png'" class="w-36 h-36 object-contain relative z-10" alt="Motor Offline">
                    <div class="absolute bottom-10 w-28 h-3 bg-slate-200 rounded-full blur-[3px]"></div>
                </div>
                <h2 class="text-xl font-extrabold text-slate-800 mb-3">Status Kerja Tidak Aktif</h2>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 text-left max-w-sm w-full relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-400"></div>
                    <p class="text-sm font-bold text-slate-700 mb-3">Sudah siap terima pesanan? Pastikan:</p>
                    <ul class="text-sm text-slate-500 font-medium space-y-2 mb-4 ml-4 list-disc marker:text-amber-400">
                        <li>Menggunakan atribut resmi secara lengkap.</li>
                        <li>Bahan bakar cukup untuk keliling.</li>
                        <li>Siap <i>on-bid</i> dan tidak mengabaikan pesanan yang masuk.</li>
                    </ul>
                </div>
            </div>

            <!-- ONLINE STATE (Dashboard Info + Order List) -->
            <div x-show="isOnline" x-transition.opacity class="space-y-6" x-cloak>
                
                {{-- Wallet Balance & Rating Info --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-emerald-600 to-teal-500 rounded-2xl p-5 shadow-md text-white flex justify-between items-center relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                        <div>
                            <p class="text-emerald-100 font-bold text-xs tracking-wider uppercase mb-1">Saldo Dompet</p>
                            <p class="text-2xl font-black">Rp {{ number_format(Auth::user()->wallet_balance ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-xl text-xs font-bold transition-colors">Withdraw</button>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-center relative">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-slate-500 font-bold text-xs tracking-wider uppercase mb-1">Rating Kinerja</p>
                                <div class="flex items-center gap-2">
                                    <svg class="w-6 h-6 text-amber-400 drop-shadow-sm" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <p class="text-2xl font-black text-slate-800">{{ number_format(Auth::user()->avg_rating, 1) }} <span class="text-sm text-slate-400 font-medium">/ 5.0</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- AVAILABLE ORDERS (Pesanan Tersedia) -->
                <div x-show="available.length > 0 && orders.length < 2" class="mb-8" x-cloak>
                    <h2 class="text-sm font-black text-slate-800 mb-3 tracking-wider uppercase flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                        Pesanan Tersedia
                    </h2>

                    <div class="space-y-4">
                        <template x-for="order in available" :key="order.id">
                            <div class="bg-white rounded-2xl p-4 shadow-sm border border-blue-200 cursor-pointer hover:border-blue-400 transition-colors relative" @click="selectOrder(order)">
                                <div class="absolute left-0 top-4 bottom-4 w-1 bg-blue-500 rounded-r-full"></div>
                                <div class="pl-2">
                                    <div class="flex justify-between items-start mb-2">
                                        <h2 class="text-base font-black text-slate-800" x-text="'#' + String(order.id).padStart(5, '0')"></h2>
                                        <span class="px-2 py-1 bg-blue-50 text-blue-700 font-bold text-[10px] uppercase rounded-md tracking-wider" x-text="order.status_pesanan"></span>
                                    </div>
                                    <div class="flex items-start gap-3 mt-4">
                                        <div class="flex-1 space-y-3">
                                            <div>
                                                <p class="text-xs font-bold text-slate-800" x-text="order.customer?.name + ' (Jemput)'"></p>
                                                <p class="text-[10px] text-slate-500 mt-0.5" x-text="order.customer?.address"></p>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-400" x-text="order.mitra?.name + ' (Laundry)'"></p>
                                                <p class="text-[10px] text-slate-400 mt-0.5" x-text="order.mitra?.address"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- LIST PESANAN (Simulasi Frontend) -->
                <div>
                    <h2 class="text-sm font-black text-slate-800 mb-3 tracking-wider uppercase flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Pesanan Aktif (Maks 2)
                    </h2>

                    <template x-if="orders.length === 0">
                        <div class="py-16 text-center flex flex-col items-center justify-center bg-white rounded-3xl border border-slate-100 shadow-sm mt-2">
                            <div class="w-24 h-24 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mb-6 relative">
                                <span class="absolute inset-0 border-4 border-emerald-100 rounded-full animate-ping opacity-50"></span>
                                <svg class="w-12 h-12 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-800 mb-2">Mencari Pesanan...</h3>
                            <p class="text-sm text-slate-500 font-medium mb-6">Tetap online, pesanan akan secara otomatis ditugaskan kepada Anda.</p>
                        </div>
                    </template>

                    <div class="space-y-4">
                        <template x-for="order in orders" :key="order.id">
                            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 cursor-pointer hover:border-teal-400 transition-colors relative" @click="selectOrder(order)">
                                <div class="absolute left-0 top-4 bottom-4 w-1 bg-teal-500 rounded-r-full"></div>
                                <div class="pl-2">
                                    <div class="flex justify-between items-start mb-2">
                                        <h2 class="text-base font-black text-slate-800" x-text="'#' + String(order.id).padStart(5, '0')"></h2>
                                        <span class="px-2 py-1 bg-teal-50 text-teal-700 font-bold text-[10px] uppercase rounded-md tracking-wider" x-text="order.status_pesanan"></span>
                                    </div>
                                    
                                    <div class="relative mt-4 ml-1">
                                        <div class="absolute left-[3px] top-2 bottom-4 w-0.5 bg-slate-200"></div>
                                        
                                        <!-- Item 1 -->
                                        <div class="flex gap-3 mb-4 relative">
                                            <div class="w-2 h-2 rounded-full mt-1.5 relative z-10 shrink-0" :class="['otw jemput', 'tiba di lokasi', 'menunggu pembayaran'].includes(order.status_pesanan) ? 'bg-teal-500 ring-4 ring-teal-100' : 'bg-slate-300'"></div>
                                            <div>
                                                <p class="text-xs font-bold line-clamp-1" :class="['otw jemput', 'tiba di lokasi', 'menunggu pembayaran'].includes(order.status_pesanan) ? 'text-slate-800' : 'text-slate-400'" x-text="(order.pickup_name || order.customer?.name) + ' (Jemput)'"></p>
                                                <p class="text-[10px] text-slate-500 line-clamp-1 mt-0.5" x-text="order.pickup_address || order.customer?.address"></p>
                                            </div>
                                        </div>
                                        
                                        <!-- Item 2 -->
                                        <div class="flex gap-3 mb-4 relative">
                                            <div class="w-2 h-2 rounded-full mt-1.5 relative z-10 shrink-0" :class="['otw mitra', 'tiba di mitra', 'menunggu dicuci', 'sedang dicuci', 'siap dikirim'].includes(order.status_pesanan) ? 'bg-teal-500 ring-4 ring-teal-100' : 'bg-slate-300'"></div>
                                            <div>
                                                <p class="text-xs font-bold line-clamp-1" :class="['otw mitra', 'tiba di mitra', 'menunggu dicuci', 'sedang dicuci', 'siap dikirim'].includes(order.status_pesanan) ? 'text-slate-800' : 'text-slate-400'" x-text="order.mitra?.name + ' (Laundry)'"></p>
                                                <p class="text-[10px] text-slate-500 line-clamp-1 mt-0.5" x-text="order.mitra?.address"></p>
                                            </div>
                                        </div>
                                        
                                        <!-- Item 3 -->
                                        <div class="flex gap-3 relative">
                                            <div class="w-2 h-2 rounded-full mt-1.5 relative z-10 shrink-0" :class="['otw antar'].includes(order.status_pesanan) ? 'bg-teal-500 ring-4 ring-teal-100' : 'bg-slate-300'"></div>
                                            <div>
                                                <p class="text-xs font-bold line-clamp-1" :class="['otw antar'].includes(order.status_pesanan) ? 'text-slate-800' : 'text-slate-400'" x-text="(order.pickup_name || order.customer?.name) + ' (Antar)'"></p>
                                                <p class="text-[10px] text-slate-500 line-clamp-1 mt-0.5" x-text="order.pickup_address || order.customer?.address"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 mt-5">
                                        <button class="flex items-center justify-center gap-2 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50" @click.stop="openChat('customer', order.pickup_name || order.customer?.name, order.customer_id, order.id)">
                                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                            Chat
                                        </button>
                                        <button class="flex items-center justify-center gap-2 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50" @click.stop>
                                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            Telepon
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

            </div>
        </div>

        <!-- STATE 2: TRACKING DETAIL -->
        <div x-show="isOnline && selectedOrder" x-transition.opacity class="w-full" x-cloak>
            
            <!-- MAP AREA -->
            <div class="relative h-[40vh] min-h-[300px] w-full bg-slate-200 shrink-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M54.627 0l.83.83v58.34h-58.34v-58.34h57.51zm-51.51 6.83l.83-.83h48.34l-.83.83v48.34l-.83.83h-48.34l.83-.83v-48.34z\' fill=\'%2394a3b8\' fill-opacity=\'0.2\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');">
                <!-- Dummy Roads (SVG lines) -->
                <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" preserveAspectRatio="none"><path d="M0 50 Q 150 150 400 100 T 800 200" stroke="#0f172a" stroke-width="8" fill="none"/><path d="M200 0 L 200 800" stroke="#0f172a" stroke-width="6" fill="none"/></svg>
                
                <button @click="selectedOrder = null" class="absolute top-4 left-4 w-10 h-10 bg-white rounded-full shadow-md flex items-center justify-center text-slate-800 z-10 hover:bg-slate-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </button>
                <div class="absolute bottom-12 left-0 right-0 flex justify-center z-10">
                    <div class="bg-white px-5 py-2 rounded-full shadow-lg border border-slate-200 text-sm font-bold text-slate-700 flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                        Est. 12 menit lagi tiba
                    </div>
                </div>
                <!-- Petunjuk Arah Button -->
                <button class="absolute bottom-12 right-4 z-10 bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full shadow-lg shadow-blue-500/30 transition-all flex items-center justify-center hover:-translate-y-0.5" title="Petunjuk Arah">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                </button>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                    <div class="w-14 h-14 bg-teal-500/20 rounded-full animate-ping absolute -inset-3"></div>
                    <div class="w-8 h-8 bg-teal-500 border-2 border-white rounded-full shadow-xl relative z-10"></div>
                </div>
            </div>

            <!-- DETAIL SHEET -->
            <div class="relative z-20 max-w-2xl mx-auto px-4 sm:px-6 -mt-8 pb-4 w-full">
                <template x-if="selectedOrder">
                    <div class="space-y-4">
                            <!-- STATUS & TIMELINE CARD -->
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                                <div class="flex justify-between items-center mb-6">
                                    <h2 class="text-xl font-black text-slate-800" x-text="selectedOrder.status_pesanan === 'otw antar' ? selectedOrder.customer?.name : selectedOrder.customer?.name"></h2>
                                    <span class="text-sm font-bold text-slate-400" x-text="'#' + String(selectedOrder.id).padStart(5, '0')"></span>
                                </div>

                            <div class="relative">
                                <div class="absolute left-[11px] top-4 bottom-8 w-0.5 bg-slate-200 border-l border-dashed border-slate-300"></div>
                                
                                <!-- Titik 1: Jemput Customer -->
                                <div class="flex gap-4 mb-6 relative">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 relative z-10 text-[10px] font-bold transition-colors"
                                         :class="['otw jemput', 'tiba di lokasi', 'menunggu pembayaran'].includes(selectedOrder.status_pesanan) ? 'bg-teal-500 border border-teal-600 text-white shadow-md' : 'bg-slate-100 border border-slate-300 text-slate-400'">1</div>
                                    <div :class="['otw jemput', 'tiba di lokasi', 'menunggu pembayaran'].includes(selectedOrder.status_pesanan) ? 'opacity-100' : 'opacity-40'">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800" x-text="(selectedOrder.pickup_name || selectedOrder.customer?.name) + ' (Jemput)'"></p>
                                            <template x-if="selectedOrder.pickup_phone || selectedOrder.customer?.phone">
                                                <a :href="'tel:' + (selectedOrder.pickup_phone || selectedOrder.customer.phone)" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold border border-slate-200 hover:bg-slate-200" x-text="selectedOrder.pickup_phone || selectedOrder.customer.phone"></a>
                                            </template>
                                            <template x-if="!selectedOrder.pickup_phone && !selectedOrder.customer?.phone">
                                                <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-bold border border-rose-200">No. Telp Kosong</span>
                                            </template>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1" x-text="selectedOrder.pickup_address || selectedOrder.customer?.address"></p>
                                    </div>
                                </div>

                                <!-- Titik 2: Mitra Laundry -->
                                <div class="flex gap-4 mb-6 relative">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 relative z-10 text-[10px] font-bold transition-colors"
                                         :class="['otw mitra', 'tiba di mitra', 'menunggu dicuci', 'sedang dicuci', 'siap dikirim'].includes(selectedOrder.status_pesanan) ? 'bg-teal-500 border border-teal-600 text-white shadow-md' : 'bg-slate-100 border border-slate-300 text-slate-400'">2</div>
                                    <div :class="['otw mitra', 'tiba di mitra', 'menunggu dicuci', 'sedang dicuci', 'siap dikirim'].includes(selectedOrder.status_pesanan) ? 'opacity-100' : 'opacity-40'">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800" x-text="selectedOrder.mitra?.name + ' (Laundry)'"></p>
                                            <template x-if="selectedOrder.mitra?.phone">
                                                <a :href="'tel:' + selectedOrder.mitra.phone" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold border border-slate-200 hover:bg-slate-200" x-text="selectedOrder.mitra.phone"></a>
                                            </template>
                                            <template x-if="!selectedOrder.mitra?.phone">
                                                <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-bold border border-rose-200">No. Telp Kosong</span>
                                            </template>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1" x-text="selectedOrder.mitra?.address"></p>
                                    </div>
                                </div>

                                <!-- Titik 3: Antar Customer -->
                                <div class="flex gap-4 relative">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 relative z-10 text-[10px] font-bold transition-colors"
                                         :class="selectedOrder.status_pesanan === 'otw antar' ? 'bg-teal-500 border border-teal-600 text-white shadow-md' : 'bg-slate-100 border border-slate-300 text-slate-400'">3</div>
                                    <div :class="selectedOrder.status_pesanan === 'otw antar' ? 'opacity-100' : 'opacity-40'">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800" x-text="(selectedOrder.pickup_name || selectedOrder.customer?.name) + ' (Antar)'"></p>
                                            <template x-if="selectedOrder.pickup_phone || selectedOrder.customer?.phone">
                                                <a :href="'tel:' + (selectedOrder.pickup_phone || selectedOrder.customer.phone)" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold border border-slate-200 hover:bg-slate-200" x-text="selectedOrder.pickup_phone || selectedOrder.customer.phone"></a>
                                            </template>
                                            <template x-if="!selectedOrder.pickup_phone && !selectedOrder.customer?.phone">
                                                <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-bold border border-rose-200">No. Telp Kosong</span>
                                            </template>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1" x-text="selectedOrder.pickup_address || selectedOrder.customer?.address"></p>
                                    </div>
                                </div>
                                </div>
                            </div>
                            
                            <!-- ITEMS CARD -->
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                                <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400 mb-3">Rincian Layanan (Perlu Dikonfirmasi)</p>
                                <div class="space-y-3">
                                    <template x-for="(item, index) in selectedOrder.items" :key="index">
                                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl border border-slate-100">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-white border border-slate-200 rounded-lg flex items-center justify-center shrink-0 p-1.5 shadow-sm">
                                                    <img :src="'/images/layanan/' + (item.kategori.replace(/ /g, '_').toLowerCase()) + '.png'" class="w-full h-full object-contain" :alt="item.kategori" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3063/3063822.png'">
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-bold text-slate-700 capitalize" x-text="item.kategori.replace(/_/g, ' ')"></span>
                                                    <template x-if="item.ukuran">
                                                        <span class="text-[10px] text-slate-500 uppercase tracking-wider" x-text="item.ukuran"></span>
                                                    </template>
                                                </div>
                                            </div>
                                            <span class="text-xs font-black text-slate-800 bg-white px-2 py-1 rounded-md shadow-sm border border-slate-200" x-text="item.qty + 'x'"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            
                            <!-- PAYMENT CARD -->
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex justify-between items-center">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400 mb-1">Tagihan Tunai (COD)</p>
                                    <div class="flex gap-2">
                                        <span class="bg-amber-100 text-amber-700 text-[10px] px-2 py-0.5 rounded font-bold">WashRiders Pay</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-black text-slate-800" x-text="'Rp ' + (selectedOrder.total_harga || 0).toLocaleString('id-ID')"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- STICKY ACTION BAR -->
                <div class="fixed bottom-0 left-0 lg:left-64 right-0 bg-white border-t border-slate-100 p-4 pb-6 flex gap-3 shadow-[0_-10px_20px_rgba(0,0,0,0.03)] z-50">
                    <button @click="openChat('customer', selectedOrder.customer?.name, selectedOrder.customer_id, selectedOrder.id)" class="w-12 h-12 shrink-0 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-teal-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </button>
                    <button @click="openChat('mitra', selectedOrder.mitra?.name, selectedOrder.mitra_id, selectedOrder.id)" class="w-12 h-12 shrink-0 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-teal-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </button>
                    
                    <template x-if="selectedOrder && selectedOrder.status_pembayaran !== 'lunas'">
                        <button @click="openCancelModal()" type="button" class="w-12 h-12 shrink-0 bg-rose-50 border border-rose-200 rounded-xl flex items-center justify-center text-rose-600 hover:bg-rose-100 transition-colors" title="Batalkan Pesanan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </template>
                    
                    <button @click="handleMainAction()" 
                            :class="['tiba di mitra', 'menunggu dicuci', 'sedang dicuci'].includes(selectedOrder?.status_pesanan) && !'{{ session('dummy_active') }}'
                                ? 'flex-1 bg-slate-200 text-slate-500 font-extrabold text-sm rounded-xl flex items-center justify-center gap-2 cursor-not-allowed' 
                                : 'flex-1 bg-teal-500 hover:bg-teal-600 active:scale-[0.98] transition-all text-white font-extrabold text-sm rounded-xl shadow-lg shadow-teal-500/30 flex items-center justify-center gap-2'" 
                            :disabled="loading || (['tiba di mitra', 'menunggu dicuci', 'sedang dicuci'].includes(selectedOrder?.status_pesanan) && !'{{ session('dummy_active') }}')">
                        <template x-if="loading">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <template x-if="!loading">
                            <span x-text="getMainActionLabel()"></span>
                        </template>
                    </button>
                </div>
            </div>
        <!-- Photo Modal (Dummy) -->
        <div x-show="photoModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="if(!loading) closePhotoModal()"></div>
            <div class="bg-white rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl relative z-10 transform transition-all" x-transition.scale.95>
                <div class="p-6 text-center">
                    
                    <input type="file" accept="image/*" capture="environment" x-ref="photoInput" @change="handlePhotoSelect" class="hidden">
                    
                    <div x-show="!photoPreview" class="w-16 h-16 bg-teal-50 text-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 cursor-pointer hover:bg-teal-100 transition-colors" @click="$refs.photoInput.click()">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>

                    <div x-show="photoPreview" class="w-full h-40 bg-slate-100 rounded-2xl mb-4 overflow-hidden relative cursor-pointer shadow-inner" @click="$refs.photoInput.click()">
                        <img :src="photoPreview" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                            <span class="text-white font-bold text-sm bg-black/50 px-3 py-1.5 rounded-lg">Ganti Foto</span>
                        </div>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-800 mb-2">Ambil Foto Bukti</h3>
                    <p class="text-sm text-slate-500 mb-6" x-text="photoType === 'pickup' ? 'Ambil foto pakaian pelanggan saat dijemput.' : 'Ambil foto pakaian saat diserahkan ke pelanggan.'"></p>
                    
                    <button x-show="!photoPreview" class="w-full bg-slate-800 text-white font-bold py-3.5 rounded-xl hover:bg-slate-700 transition-colors mb-3 flex justify-center items-center gap-2" @click="$refs.photoInput.click()" :disabled="loading">
                        📸 Buka Kamera / Galeri
                    </button>

                    <button x-show="photoPreview" class="w-full bg-teal-500 text-white font-bold py-3.5 rounded-xl hover:bg-teal-600 transition-colors mb-3 flex justify-center items-center gap-2 shadow-lg shadow-teal-500/30" @click="submitPhoto()" :disabled="loading">
                        <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="loading ? 'Menyimpan...' : 'Simpan & Lanjutkan'"></span>
                    </button>

                    <button class="w-full text-slate-500 font-bold py-2 text-sm hover:text-slate-700 transition-colors" @click="closePhotoModal()" :disabled="loading">Batal</button>
                </div>
            </div>
        </div>

        <!-- Cancel Reason Modal -->
        <div x-show="showCancelModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeCancelModal()" x-transition.opacity></div>
            
            <div class="bg-white w-full max-w-sm rounded-3xl p-6 shadow-2xl relative z-10" x-transition.scale.origin.bottom>
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                
                <h3 class="text-xl font-black text-slate-800 mb-1">Batalkan Pesanan</h3>
                <p class="text-sm text-slate-500 mb-5">Silakan pilih alasan pembatalan. Pastikan alasan sudah benar.</p>
                
                <div class="space-y-3 mb-6">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors" :class="cancelReasonType === 'Alamat tidak ditemukan' ? 'border-rose-500 bg-rose-50' : ''">
                        <input type="radio" x-model="cancelReasonType" value="Alamat tidak ditemukan" class="text-rose-600 focus:ring-rose-500 w-4 h-4">
                        <span class="text-sm font-bold text-slate-700">Alamat tidak ditemukan</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors" :class="cancelReasonType === 'Customer tidak dapat dihubungi' ? 'border-rose-500 bg-rose-50' : ''">
                        <input type="radio" x-model="cancelReasonType" value="Customer tidak dapat dihubungi" class="text-rose-600 focus:ring-rose-500 w-4 h-4">
                        <span class="text-sm font-bold text-slate-700">Customer tidak dapat dihubungi</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors" :class="cancelReasonType === 'Customer meminta batalkan pesanan' ? 'border-rose-500 bg-rose-50' : ''">
                        <input type="radio" x-model="cancelReasonType" value="Customer meminta batalkan pesanan" class="text-rose-600 focus:ring-rose-500 w-4 h-4">
                        <span class="text-sm font-bold text-slate-700">Customer meminta batalkan pesanan</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors" :class="cancelReasonType === 'Uang customer kurang' ? 'border-rose-500 bg-rose-50' : ''">
                        <input type="radio" x-model="cancelReasonType" value="Uang customer kurang" class="text-rose-600 focus:ring-rose-500 w-4 h-4">
                        <span class="text-sm font-bold text-slate-700">Uang customer kurang</span>
                    </label>
                    <label class="flex flex-col gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors" :class="cancelReasonType === 'Lainnya' ? 'border-rose-500 bg-rose-50' : ''">
                        <div class="flex items-center gap-3">
                            <input type="radio" x-model="cancelReasonType" value="Lainnya" class="text-rose-600 focus:ring-rose-500 w-4 h-4">
                            <span class="text-sm font-bold text-slate-700">Opsi lainnya (isi sendiri)</span>
                        </div>
                        <template x-if="cancelReasonType === 'Lainnya'">
                            <input type="text" x-model="cancelReasonText" placeholder="Ketik alasan pembatalan..." class="w-full text-sm border-2 border-slate-200 rounded-lg px-3 py-2 mt-1 focus:border-rose-500 outline-none">
                        </template>
                    </label>
                </div>
                
                <div class="flex gap-3">
                    <button @click="closeCancelModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-colors text-sm">Batal</button>
                    <button @click="submitCancel()" class="flex-1 py-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-lg shadow-rose-500/30 transition-colors text-sm">Submit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTEXTUAL CHAT MODAL (Diletakkan di luar div tracking agar bisa dipanggil dari list) -->
    <div x-show="chatModal" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center sm:p-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="chatModal = false"></div>
        
        <div class="bg-slate-50 sm:rounded-3xl shadow-2xl w-full h-full sm:h-auto sm:max-h-[85vh] sm:max-w-md relative z-10 flex flex-col transform transition-all border border-slate-100 overflow-hidden" @click.stop>
             
            <!-- Chat Header -->
            <div class="px-4 py-3 border-b border-slate-200 flex items-center gap-3 bg-white shrink-0 shadow-sm relative z-20">
                <button @click="chatModal = false" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-white shrink-0 shadow-inner" 
                     :class="chatType === 'customer' ? 'bg-slate-800' : 'bg-emerald-500'" x-text="(chatTargetName || 'X').substring(0, 2).toUpperCase()"></div>
                <div class="flex-1 min-w-0">
                    <p class="font-extrabold text-sm text-slate-800 truncate leading-tight" x-text="chatTargetName || 'Chat'"></p>
                    <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider mt-0.5">Online</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-4" id="modalChatMessagesKurir">
                <div class="flex justify-center mb-4">
                    <span class="bg-white border border-slate-200 px-3 py-1 rounded-full text-[10px] font-bold text-slate-500 uppercase shadow-sm" x-text="'Konteks: Pesanan #' + String(selectedOrder?.id || 'Aktif').padStart(5, '0')"></span>
                </div>

                <template x-for="msg in modalMessages" :key="msg.id">
                    <div>
                        <!-- Incoming Message -->
                        <div x-show="!msg.is_mine" class="flex items-end gap-2 max-w-[85%] mb-4">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-[8px] font-black text-white shrink-0 shadow-sm" :class="chatType === 'customer' ? 'bg-slate-800' : 'bg-emerald-500'" x-text="(chatTargetName || 'X').substring(0,2).toUpperCase()"></div>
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
                                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl rounded-br-md px-4 py-2.5 shadow-sm text-white">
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
                    <div class="flex-1 bg-slate-100 rounded-xl border border-slate-200 flex items-center focus-within:ring-2 focus-within:ring-teal-500 transition-all px-3 py-2">
                        <input type="text" x-model="modalMessage" placeholder="Ketik pesan..." class="w-full bg-transparent border-none focus:ring-0 text-sm font-medium text-slate-800 placeholder:text-slate-400 p-0">
                    </div>
                    <button type="submit" class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm transition-all" :class="modalMessage.trim() === '' ? 'bg-slate-300' : 'bg-teal-500 hover:bg-teal-600'">
                        <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- HAPUS MODAL INPUT BERAT KARENA KINI DITANGANI OLEH MITRA SAJA -->
</div>

    <!-- BOTTOM ACTION BAR (TOGGLE STATUS KERJA) - SEMBUNYIKAN JIKA SEDANG TRACKING DETAIL -->
    <div x-show="!selectedOrder" class="fixed bottom-0 left-0 lg:left-64 right-0 bg-white shadow-[0_-10px_20px_rgba(0,0,0,0.03)] z-40 p-4 border-t border-slate-100" x-transition.opacity>
        <form action="{{ route('kurir.toggle-status') }}" method="POST" id="form-toggle-status" class="m-0 max-w-4xl mx-auto">
            @csrf
            <button type="button" @click="submitStatus()" 
                    class="w-full relative flex items-center justify-center py-4 rounded-xl font-extrabold text-base transition-all shadow-lg overflow-hidden"
                    :class="isOnline ? 'bg-red-500 hover:bg-red-600 text-white shadow-red-500/20' : 'bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 text-white shadow-emerald-500/30'">
                <div x-show="!isOnline" class="absolute left-1.5 top-1.5 bottom-1.5 w-14 bg-white/20 backdrop-blur-sm flex items-center justify-center rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                </div>
                <span x-text="isOnline ? 'BERHENTI BEKERJA' : 'MULAI BEKERJA'" class="tracking-widest"></span>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Alpine Component Induk (Mengelola Status Kerja)
    function kurirApp(initialOnlineState) {
        return {
            isOnline: initialOnlineState,
            submitStatus() {
                document.getElementById('form-toggle-status').submit();
            }
        }
    }

    // Alpine Component Anak (Mengelola Transaksi Dummy)
    document.addEventListener('alpine:init', () => {
        Alpine.data('kurirTransaksiApp', () => ({
            orders: @json(collect($myOrders ?? [])->values()->all()),
            available: @json(collect($availableOrders ?? [])->values()->all()),
            selectedOrder: null,
            loading: false,
            photoModal: false,
            photoType: '',
            photoPreview: null,
            
            // Chat Modal logic
            chatModal: false,
            chatType: '', // 'customer' or 'mitra'
            chatTargetName: '',
            modalMessage: '',

            init() {
                // Initialize component
            },

            openChat(type, name, partnerId, orderId) {
                if (!partnerId) {
                    alert('Partner tidak tersedia.');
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
                                const container = document.getElementById('modalChatMessagesKurir');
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
                    const container = document.getElementById('modalChatMessagesKurir');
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
            },

            resetDemo() {
                // If they click Mulai Dummy, submit the form instead
                document.getElementById('form-dummy-start').submit();
            },

            selectOrder(order) {
                this.selectedOrder = order;
            },

            showToast(msg) {
                this.toastMessage = msg;
                setTimeout(() => this.toastMessage = '', 3000);
            },

            // Cancel Modal logic
            showCancelModal: false,
            cancelReasonType: '',
            cancelReasonText: '',

            openCancelModal() {
                this.cancelReasonType = '';
                this.cancelReasonText = '';
                this.showCancelModal = true;
            },

            closeCancelModal() {
                this.showCancelModal = false;
            },

            submitCancel() {
                if(!this.cancelReasonType) {
                    alert('Silakan pilih alasan pembatalan!');
                    return;
                }
                
                let finalReason = this.cancelReasonType;
                if(finalReason === 'Lainnya') {
                    if(!this.cancelReasonText.trim()) {
                        alert('Silakan isi detail alasan lainnya!');
                        return;
                    }
                    finalReason = this.cancelReasonText.trim();
                }
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/kurir/orders/' + this.selectedOrder.id + '/cancel';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                const reasonInput = document.createElement('input');
                reasonInput.type = 'hidden';
                reasonInput.name = 'alasan_batal';
                reasonInput.value = finalReason;
                
                form.appendChild(csrfInput);
                form.appendChild(reasonInput);
                document.body.appendChild(form);
                form.submit();
            },

            getMainActionLabel() {
                if (!this.selectedOrder) return '';
                const status = this.selectedOrder.status_pesanan;

                if (status === 'mencari kurir') return 'Terima Pesanan Ini';
                if (status === 'otw jemput') return 'Tiba di Lokasi Jemput';
                if (status === 'tiba di lokasi jemput') return 'Konfirmasi Pesanan Sesuai';
                if (status === 'menunggu pembayaran') return 'Cek Pembayaran Pelanggan';
                if (status === 'otw mitra') return 'Tiba di Mitra Laundry';
                if (status === 'tiba di mitra' || status === 'menunggu dicuci' || status === 'sedang dicuci') return '{{ session('dummy_active') }}' ? 'Lompati Proses Mitra (Dummy)' : 'Menunggu Cucian di Mitra';
                if (status === 'siap dikirim') return 'Ambil dari Mitra (Cucian Selesai)';
                if (status === 'otw antar') return 'Selesaikan Pesanan';
                return 'Update Status';
            },

            async handleMainAction() {
                const status = this.selectedOrder.status_pesanan;

                this.loading = true;

                try {
                    let success = false;
                    if (status === 'mencari kurir') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'otw jemput', kurir_id: '{{ Auth::id() }}' });
                        if (success) this.showToast('Pesanan berhasil diterima!');
                    }
                    else if (status === 'otw jemput') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'tiba di lokasi jemput' });
                        if (success) this.showToast('Berhasil tiba di lokasi penjemputan!');
                    } 
                    else if (status === 'tiba di lokasi jemput') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'menunggu pembayaran' });
                        if (success) this.showToast('Pesanan dikonfirmasi! Menunggu pelanggan membayar.');
                    } 
                    else if (status === 'menunggu pembayaran') {
                        if (!confirm('PERINGATAN: Pastikan pelanggan benar-benar sudah membayar tagihan lunas! Lanjutkan hanya jika uang/pembayaran sudah Anda terima. Apakah Anda yakin?')) {
                            return;
                        }
                        this.photoType = 'pickup';
                        this.photoModal = true;
                    }
                    else if (status === 'otw mitra') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'tiba di mitra' });
                        if (success) this.showToast('Diserahkan ke Mitra. Silakan tunggu dicuci.');
                    }
                    else if (status === 'tiba di mitra' || status === 'menunggu dicuci' || status === 'sedang dicuci') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'siap dikirim' });
                        if (success) this.showToast('Cucian selesai! Silakan ambil dari Mitra.');
                    }
                    else if (status === 'siap dikirim') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'otw antar' });
                        if (success) this.showToast('Cucian selesai! Silakan antar ke pelanggan.');
                    }
                    else if (status === 'otw antar') {
                        this.photoType = 'delivery';
                        this.photoModal = true;
                    }
                } finally {
                    this.loading = false;
                }
            },

            escapeHtml(unsafe) {
                return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
            },

            closePhotoModal() {
                this.photoModal = false;
                this.photoPreview = null;
                if(this.$refs.photoInput) this.$refs.photoInput.value = '';
            },

            handlePhotoSelect(e) {
                const file = e.target.files[0];
                if (!file) return;
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };
                reader.readAsDataURL(file);
            },

            async submitPhoto() {
                if (!this.photoPreview) {
                    alert('Harap ambil foto atau pilih dari galeri terlebih dahulu!');
                    return;
                }

                this.loading = true;
                
                try {
                    let success = false;
                    if (this.photoType === 'pickup') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'otw mitra', status_pembayaran: 'lunas', pickup_photo: this.photoPreview });
                        if (success) this.showToast('Foto berhasil disimpan! Silakan menuju Mitra Laundry.');
                    } else if (this.photoType === 'delivery') {
                        success = await this.updateOrder(this.selectedOrder.id, { status_pesanan: 'selesai', delivery_photo: this.photoPreview });
                        if (success) {
                            this.showToast('Pesanan diselesaikan! Kerja bagus.');
                            setTimeout(() => {
                                this.orders = this.orders.filter(o => o.id !== this.selectedOrder.id);
                                this.selectedOrder = null;
                            }, 500);
                        }
                    }
                    if (success) {
                        this.closePhotoModal();
                    }
                } finally {
                    this.loading = false;
                }
            },

            async updateOrder(id, newProps) {
                // Jangan update UI instan, tunggu DB update berhasil
                try {
                    const res = await fetch(`/kurir/orders/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(newProps)
                    });
                    
                    const data = await res.json();
                    if (!res.ok || !data.success) {
                        this.showToast('Gagal update database: ' + (data.message || 'Unknown error'));
                        return false;
                    }

                    // JIKA SUKSES, UPDATE UI LOKAL
                    let idx = this.orders.findIndex(o => o.id === id);
                    if (idx !== -1) {
                        this.orders[idx] = { ...this.orders[idx], ...newProps };
                        if (this.selectedOrder && this.selectedOrder.id === id) {
                            this.selectedOrder = this.orders[idx];
                        }
                    } else {
                        // Coba cari di available
                        let availIdx = this.available.findIndex(o => o.id === id);
                        if (availIdx !== -1) {
                            let acceptedOrder = { ...this.available[availIdx], ...newProps };
                            this.available.splice(availIdx, 1);
                            this.orders.unshift(acceptedOrder);
                            if (this.selectedOrder && this.selectedOrder.id === id) {
                                this.selectedOrder = acceptedOrder;
                            }
                        }
                    }
                    return true;
                } catch(e) {
                    console.error("Fetch Error:", e);
                    this.showToast('Koneksi terputus! Gagal memperbarui.');
                    return false;
                }
            }
        }));
    });
</script>
@endpush
@endsection
