@extends('layouts.dashboard')
@section('title', 'Checkout')

@section('content')
<div class="flex-1 overflow-y-auto bg-slate-50 pb-32" x-data="checkoutApp()" x-cloak>
    

    <div class="max-w-3xl mx-auto p-4 sm:p-6 space-y-4">

        <!-- 1. ALAMAT PENJEMPUTAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 cursor-pointer hover:border-teal-300 transition-colors" @click="activeModal = 'address'">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Alamat Penjemputan
                </h3>
                <span class="text-xs font-bold text-teal-600">Ganti &rarr;</span>
            </div>
            <div class="pl-7">
                <div class="flex items-center gap-2 mb-1">
                    <p class="font-bold text-slate-800 text-sm" x-text="getAddress().nama + ' | ' + getAddress().phone"></p>
                    <span x-show="getAddress().isMain" class="text-[10px] bg-emerald-100 text-emerald-700 font-extrabold px-1.5 py-0.5 rounded uppercase">Utama</span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed" x-text="getAddress().detail"></p>
            </div>
        </div>

        <!-- 2. KATEGORI / RINCIAN LAYANAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Rincian Pesanan
            </h3>
            <div class="space-y-4">
                <template x-for="(item, idx) in items" :key="item.slug">
                    <div x-show="!item.removed" class="flex items-center gap-4 pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                        <div class="w-16 h-16 bg-slate-50 rounded-xl flex items-center justify-center shrink-0 border border-slate-100 p-2">
                            <img :src="'{{ asset('images/layanan') }}/' + item.img" class="w-full h-full object-contain drop-shadow-sm" :alt="item.nama">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-sm text-slate-800" x-text="item.nama"></p>
                                <span x-show="item.ukuran" class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded uppercase tracking-wider" x-text="item.ukuran"></span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="'Catatan: ' + (item.catatan || '-')"></p>
                            <p class="text-sm text-teal-600 font-bold mt-1" x-text="'Rp ' + item.harga.toLocaleString('id-ID')"></p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-black text-slate-800" x-text="item.qty + ' ' + item.satuan"></p>
                        </div>
                    </div>
                </template>
            </div>
            <a href="{{ url('/kategori') }}" class="flex items-center justify-center gap-2 mt-4 py-3 bg-slate-50 hover:bg-slate-100 rounded-xl text-teal-600 transition-colors font-bold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Pesanan Lagi
            </a>
        </div>

        <!-- 3. PILIH MITRA LAUNDRY -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 cursor-pointer hover:border-teal-300 transition-colors" @click="activeModal = 'mitra'">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 mb-0.5">Cabang Laundry Terpilih</p>
                        <h3 class="font-bold text-slate-800 text-sm" x-text="getMitra().nama + ' (' + getMitra().jarak + ')'"></h3>
                    </div>
                </div>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>

        <!-- 4. VOUCHER (SHOPEE STYLE) -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 cursor-pointer hover:border-teal-300 transition-colors flex items-center justify-between" @click="activeModal = 'voucher'">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-sm mb-0.5">Voucher WashRiders</h3>
                    <p class="text-xs font-bold text-slate-500" x-show="!selectedVoucher">Gunakan voucher agar lebih hemat</p>
                    <p class="text-xs font-bold text-emerald-600" x-show="selectedVoucher" x-text="getVoucher() ? '-' + getVoucher().nama : ''"></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-white font-bold bg-rose-500 px-2 py-0.5 rounded-full" x-show="!selectedVoucher">2 Baru</span>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>

        <!-- 5. METODE PEMBAYARAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 cursor-pointer hover:border-teal-300 transition-colors" @click="activeModal = 'payment'">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="getPayment().bgClass">
                        <span class="font-black" x-text="getPayment().icon"></span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 mb-0.5">Metode Pembayaran</p>
                        <h3 class="font-bold text-slate-800 text-sm" x-text="getPayment().nama"></h3>
                    </div>
                </div>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>

        <!-- 5.5 PESAN / CATATAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 mb-4">
            <h3 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Pesan / Request Khusus
            </h3>
            <textarea x-model="catatan" rows="2" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none text-slate-800 bg-slate-50 transition-colors placeholder:text-slate-400" placeholder="Contoh: Tolong cuci yang bersih ya, wanginya yang strong..."></textarea>
        </div>

        <!-- 6. RINCIAN PEMBAYARAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 mb-8">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Rincian Pembayaran
            </h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Produk</span>
                    <span class="font-bold text-slate-800" x-text="'Rp ' + subtotal().toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Pengiriman</span>
                    <span class="font-bold text-slate-800" x-text="'Rp ' + ongkir.toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Penanganan</span>
                    <span class="font-bold text-slate-800" x-text="'Rp ' + biayaLayanan.toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between text-emerald-600 font-bold" x-show="selectedVoucher">
                    <span>Diskon Voucher</span>
                    <span x-text="'-Rp ' + voucherDiscount().toLocaleString('id-ID')"></span>
                </div>
                <div class="border-t border-slate-200 pt-4 mt-4 flex justify-between items-center">
                    <span class="font-bold text-slate-800">Total Pembayaran</span>
                    <span class="font-black text-orange-600 text-xl" x-text="'Rp ' + total().toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between items-center mt-3 bg-orange-50 px-3 py-2 rounded-lg border border-orange-100">
                    <span class="font-bold text-orange-600 text-xs flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Poin Didapat
                    </span>
                    <span class="font-black text-orange-600 text-sm" x-text="'+' + totalPoin() + ' Poin'"></span>
                </div>
            </div>
        </div>

    </div>

    <!-- STICKY FOOTER -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 z-30 lg:pl-64 flex justify-center">
        <div class="w-full max-w-3xl flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-500 font-bold mb-0.5">Total Pembayaran</p>
                <p class="font-black text-xl text-orange-600 leading-none" x-text="'Rp ' + total().toLocaleString('id-ID')"></p>
            </div>
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="address_id" :value="selectedAddress">
                <input type="hidden" name="voucher_id" :value="selectedVoucher">
                <input type="hidden" name="mitra_id" :value="selectedMitra">
                <input type="hidden" name="payment_method" :value="selectedPayment">
                <input type="hidden" name="catatan" :value="catatan">
                <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-extrabold rounded-xl shadow-lg shadow-teal-500/25 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>


    <!-- ==============================================
         MODALS (BOTTOM SHEETS)
         ============================================== -->
    <div x-show="activeModal !== null" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" x-show="activeModal !== null" x-transition.opacity @click="activeModal = null"></div>
        
        <!-- Modal Container -->
        <div class="bg-white w-full max-w-lg rounded-t-3xl sm:rounded-3xl shadow-2xl relative z-10 flex flex-col max-h-[85vh]"
             x-show="activeModal !== null" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="translate-y-full sm:scale-95 sm:opacity-0" 
             x-transition:enter-end="translate-y-0 sm:scale-100 sm:opacity-100">
            
            <!-- Header -->
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-white rounded-t-3xl sm:rounded-t-3xl shrink-0">
                <h3 class="font-extrabold text-slate-800 text-lg" 
                    x-text="activeModal === 'address' ? 'Pilih Alamat Pengiriman' : 
                           (activeModal === 'mitra' ? 'Pilih Cabang Laundry' : 
                           (activeModal === 'voucher' ? 'Pilih Voucher' : 'Metode Pembayaran'))"></h3>
                <button @click="activeModal = null" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-5 overflow-y-auto flex-1 bg-slate-50">
                
                <!-- 1. ADDRESS MODAL -->
                <div x-show="activeModal === 'address'" class="space-y-3">
                    <template x-for="addr in addresses" :key="addr.id">
                        <label class="block bg-white border rounded-xl p-4 cursor-pointer hover:border-teal-400 transition-colors"
                               :class="selectedAddress === addr.id ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/20' : 'border-slate-200'">
                            <div class="flex items-start gap-3">
                                <input type="radio" :value="addr.id" x-model="selectedAddress" class="mt-1 w-4 h-4 text-teal-600 focus:ring-teal-500">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-slate-800 text-sm" x-text="addr.nama"></span>
                                        <span class="text-slate-400 text-sm" x-text="addr.phone"></span>
                                    </div>
                                    <span x-show="addr.isMain" class="inline-block text-[10px] bg-emerald-100 text-emerald-700 font-extrabold px-1.5 py-0.5 rounded uppercase mb-1">Utama</span>
                                    <p class="text-sm text-slate-600" x-text="addr.detail"></p>
                                </div>
                            </div>
                        </label>
                    </template>
                    <a href="{{ route('settings') }}" class="block text-center w-full mt-4 py-3 border-2 border-dashed border-teal-200 hover:border-teal-400 text-teal-600 font-bold rounded-xl transition-colors bg-white">
                        + Tambah Alamat Baru
                    </a>
                </div>

                <!-- 2. MITRA MODAL -->
                <div x-show="activeModal === 'mitra'" class="space-y-3">
                    <template x-for="mitra in mitras" :key="mitra.id">
                        <label class="block bg-white border rounded-xl p-4 cursor-pointer hover:border-teal-400 transition-colors"
                               :class="selectedMitra === mitra.id ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/20' : 'border-slate-200'">
                            <div class="flex items-center gap-3">
                                <input type="radio" :value="mitra.id" x-model="selectedMitra" class="w-4 h-4 text-teal-600 focus:ring-teal-500">
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-sm" x-text="mitra.nama"></h4>
                                    <p class="text-xs text-slate-500 mt-0.5" x-text="'Jarak: ' + mitra.jarak + ' • Rating: ★ ' + mitra.rating"></p>
                                </div>
                            </div>
                        </label>
                    </template>
                </div>

                <!-- 3. VOUCHER MODAL (Shopee Style Ticket) -->
                <div x-show="activeModal === 'voucher'" class="space-y-4">
                    <!-- Input Code -->
                    <div class="flex gap-2">
                        <input type="text" placeholder="Masukkan Kode Voucher" class="flex-1 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 outline-none uppercase">
                        <button class="bg-slate-800 text-white px-4 font-bold text-sm rounded-xl hover:bg-slate-900 transition-colors">Pakai</button>
                    </div>

                    <p class="font-bold text-sm text-slate-800 mt-4 mb-2">Voucher Tersedia</p>
                    <template x-for="v in vouchers" :key="v.pivot_id">
                        <label class="relative bg-white rounded-xl shadow-sm border flex overflow-hidden cursor-pointer hover:shadow-md transition-all h-24"
                               :class="selectedVoucher == v.pivot_id ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/10' : 'border-slate-200'"
                               @click="selectedVoucher = v.pivot_id; setTimeout(() => activeModal = null, 300)">
                            <input type="radio" :value="v.pivot_id" x-model="selectedVoucher" class="sr-only">
                            <!-- Left Ticket Color -->
                            <div class="w-24 p-2 flex flex-col items-center justify-center text-center shrink-0 border-r border-dashed border-slate-200 relative transition-colors text-white"
                                 :class="v.bgClass">
                                <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 bg-slate-50 rounded-full"></div>
                                <svg class="w-8 h-8 opacity-80" fill="currentColor" viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
                            </div>
                            <!-- Right Content -->
                            <div class="flex-1 p-3 pl-5 flex flex-col justify-center relative">
                                <h4 class="font-extrabold text-slate-800 text-sm leading-snug mb-1" x-text="v.nama"></h4>
                                <p class="text-[10px] text-slate-500" x-text="'Min. Blj Rp ' + (v.min || 0).toLocaleString('id-ID')"></p>
                                
                                <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center transition-colors bg-white"
                                         :class="selectedVoucher == v.pivot_id ? 'border-teal-500 bg-teal-500' : ''">
                                        <svg x-show="selectedVoucher == v.pivot_id" class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </template>
                    <!-- Remove Voucher Option -->
                    <label class="block bg-white border rounded-xl p-4 cursor-pointer hover:border-slate-300 transition-colors text-center mt-2"
                           :class="selectedVoucher == null ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50 text-teal-700' : 'border-slate-200 text-slate-600'"
                           @click="selectedVoucher = null; setTimeout(() => activeModal = null, 300)">
                        <input type="radio" :value="null" x-model="selectedVoucher" class="sr-only">
                        <span class="font-bold text-sm">Jangan Gunakan Voucher</span>
                    </label>
                </div>

                <!-- 4. PAYMENT MODAL -->
                <div x-show="activeModal === 'payment'" class="space-y-3">
                    <template x-for="pay in paymentMethods" :key="pay.id">
                        <label class="block bg-white border rounded-xl p-4 cursor-pointer hover:border-teal-400 transition-colors"
                               :class="selectedPayment === pay.id ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/20' : 'border-slate-200'">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="pay.bgClass">
                                    <span class="font-black text-lg" x-text="pay.icon"></span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-sm" x-text="pay.nama"></h4>
                                    <p class="text-xs text-slate-500" x-text="pay.desc"></p>
                                </div>
                                <input type="radio" :value="pay.id" x-model="selectedPayment" class="w-5 h-5 text-teal-600 focus:ring-teal-500">
                            </div>
                        </label>
                    </template>
                </div>

            </div>

            <!-- Footer Modal Action -->
            <div class="p-4 bg-white border-t border-slate-100 rounded-b-3xl sm:rounded-b-3xl shrink-0">
                <button @click="activeModal = null" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-md transition-all text-sm">
                    Konfirmasi
                </button>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
function checkoutApp() {
    const serverCart = @json($cart ?? []);
    const mappedItems = Object.entries(serverCart).map(([key, item]) => ({
        slug: key,
        nama: item.name,
        harga: item.price,
        satuan: item.type,
        qty: item.quantity,
        poin: item.poin || 0,
        ukuran: item.ukuran || null,
        img: item.img || 'pakaian.png',
        catatan: '',
        removed: false
    }));

    const userDetails = @json($user);
    const serverAddresses = @json($addresses ?? []);
    let mappedAddresses = serverAddresses.map(a => ({
        id: a.id,
        label: a.label || 'Alamat',
        nama: a.contact_name,
        phone: a.phone || '-',
        detail: a.full_address,
        isMain: a.is_primary == 1
    }));

    if (mappedAddresses.length === 0) {
        mappedAddresses = [{
            id: '',
            label: 'Belum ada alamat',
            nama: userDetails.name,
            phone: userDetails.phone || '-',
            detail: userDetails.address || 'Silakan tambah alamat di Pengaturan',
            isMain: true
        }];
    }

    const serverMitras = @json($mitras ?? []);
    const mappedMitras = serverMitras.map(m => ({
        id: m.id,
        nama: m.name,
        jarak: (Math.random() * 3 + 1).toFixed(1) + ' km', // Dummy distance since we don't calculate here yet
        rating: m.avg_rating || '5.0'
    }));

    const serverVouchers = @json($myVouchers ?? []);
    const mappedVouchers = serverVouchers.map(v => ({
        pivot_id: v.pivot.id,
        id: v.id,
        nama: v.nama,
        code: v.kode,
        tipe: v.tipe,
        min: 0,
        max: v.nilai,
        bgClass: v.tipe === 'diskon_rupiah' ? 'bg-gradient-to-br from-orange-400 to-orange-600' : (v.tipe === 'diskon_persen' ? 'bg-gradient-to-br from-sky-400 to-sky-600' : 'bg-gradient-to-br from-amber-400 to-amber-600')
    }));

    return {
        items: mappedItems,
        addresses: mappedAddresses,
        selectedAddress: mappedAddresses.find(a => a.isMain)?.id || mappedAddresses[0]?.id || '',
        
        mitras: mappedMitras,
        selectedMitra: mappedMitras.length > 0 ? mappedMitras[0].id : null,

        vouchers: mappedVouchers,
        selectedVoucher: {{ $selectedVoucher ?? 'null' }},
        catatan: '',

        paymentMethods: [
            { id: 'shopeepay', nama: 'ShopeePay', desc: 'Saldo: Rp 125.500', icon: 'S', bgClass: 'bg-orange-100 text-orange-500' },
            { id: 'gopay', nama: 'GoPay', desc: 'Sambungkan', icon: 'G', bgClass: 'bg-blue-100 text-blue-600' },
            { id: 'dana', nama: 'DANA', desc: 'Sambungkan', icon: 'D', bgClass: 'bg-sky-100 text-sky-600' },
            { id: 'cod', nama: 'Cash on Delivery', desc: 'Bayar di tempat', icon: '💵', bgClass: 'bg-emerald-100 text-emerald-600' }
        ],
        selectedPayment: 'cod',

        activeModal: null,

        subtotal() {
            return this.items.filter(i => !i.removed).reduce((acc, curr) => acc + (curr.harga * curr.qty), 0);
        },
        totalPoin() {
            return this.items.filter(i => !i.removed).reduce((acc, curr) => acc + (parseInt(curr.poin) * parseInt(curr.qty)), 0);
        },
        ongkir: 8000,
        biayaLayanan: 1000,
        voucherDiscount() {
            if (!this.selectedVoucher) return 0;
            const v = this.vouchers.find(x => x.pivot_id === this.selectedVoucher);
            const totalSebelumDiskon = this.subtotal() + this.ongkir + this.biayaLayanan;
            if (v && this.subtotal() >= v.min) {
                if (v.tipe === 'diskon_persen') {
                    return totalSebelumDiskon * (v.max / 100);
                }
                return v.max;
            }
            return 0;
        },
        total() {
            return this.subtotal() + this.ongkir + this.biayaLayanan - this.voucherDiscount();
        },

        getAddress() {
            return this.addresses.find(a => a.id == this.selectedAddress) || {};
        },
        getMitra() {
            return this.mitras.find(m => m.id == this.selectedMitra) || {};
        },
        getVoucher() {
            if(!this.selectedVoucher) return null;
            return this.vouchers.find(v => v.pivot_id == this.selectedVoucher) || null;
        },
        getPayment() {
            return this.paymentMethods.find(p => p.id == this.selectedPayment) || {};
        }
    }
}
</script>
@endpush
@endsection
