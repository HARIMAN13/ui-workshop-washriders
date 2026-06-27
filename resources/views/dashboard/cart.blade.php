@extends('layouts.dashboard')
@section('title', 'Cart')

@section('content')
<!-- CART CONTENT -->
        <div class="p-4 sm:p-6 md:p-8 flex-1 overflow-y-auto bg-slate-50" x-data="cartApp()" x-cloak>

            <!-- Back + Title -->
            <div class="max-w-5xl mx-auto mb-6">
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 shadow-sm flex items-center justify-center text-slate-500 hover:text-teal-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Keranjang Layanan</h1>
                        <p class="text-sm text-slate-500 mt-0.5" x-text="activeItems().length + ' layanan dipilih'"></p>
                    </div>
                </div>
            </div>

            <div class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-8 pb-10">
                
                <!-- Item List -->
                <div class="flex-1 space-y-4">
                    <template x-for="(item, idx) in items" :key="item.id">
                        <div x-show="!item.removed" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-8"
                             class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex gap-4 sm:gap-5 items-center hover:shadow-md transition-shadow">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-teal-50 rounded-2xl flex items-center justify-center border border-teal-100 shrink-0">
                                <img :src="'{{ asset('images/layanan') }}/' + item.img" class="w-10 h-10 sm:w-12 sm:h-12 object-contain" :alt="item.nama">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-base sm:text-lg text-slate-800 truncate">
                                    <span x-text="item.nama"></span>
                                    <span x-show="item.ukuran" class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded ml-2 align-middle uppercase tracking-wider" x-text="item.ukuran"></span>
                                </h3>
                                <p class="text-sm text-slate-500 mb-2">
                                    <span x-text="'Rp ' + item.harga.toLocaleString('id-ID')"></span> / <span x-text="item.satuan"></span>
                                </p>
                                <div class="text-xs text-slate-400 mb-2">(catatan)<span class="ml-1 text-slate-300">ⓘ</span></div>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                                        <button @click="decreaseQty(idx)" class="w-9 h-9 flex items-center justify-center text-slate-500 hover:bg-slate-100 active:bg-slate-200 transition-colors font-bold text-lg">−</button>
                                        <span class="w-10 text-center text-sm font-bold text-slate-800" x-text="item.qty"></span>
                                        <button @click="increaseQty(idx)" class="w-9 h-9 flex items-center justify-center text-slate-500 hover:bg-slate-100 active:bg-slate-200 transition-colors font-bold text-lg">+</button>
                                    </div>
                                    <span class="text-xs text-slate-400" x-text="item.satuan === 'kg' ? item.qty + ' kg' : item.qty + ' PCS'"></span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <form :action="'{{ url('/cart/remove') }}/' + item.id" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors p-1 rounded-lg hover:bg-red-50">
                                        <span class="text-xs font-bold bg-red-100 text-red-600 px-2.5 py-1 rounded-lg">Hapus</span>
                                    </button>
                                </form>
                                <p class="font-extrabold text-teal-600 mt-3 text-lg" x-text="'Rp ' + (item.harga * item.qty).toLocaleString('id-ID')"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="activeItems().length === 0" class="bg-white rounded-2xl p-12 shadow-sm border border-slate-100 text-center">
                        <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                        <h3 class="font-bold text-lg text-slate-600 mb-2">Keranjang Kosong</h3>
                        <p class="text-sm text-slate-400 mb-6">Belum ada layanan yang dipilih.</p>
                        <a href="{{ url('/kategori') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-bold transition-colors shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Pilih Layanan
                        </a>
                    </div>

                    <!-- Add More -->
                    <a x-show="activeItems().length > 0" href="{{ url('/kategori') }}" class="flex items-center justify-center gap-2 py-4 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 hover:text-teal-600 hover:border-teal-400 transition-all font-semibold text-sm group">
                        <svg class="w-5 h-5 text-teal-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Layanan Lainnya
                    </a>
                </div>

                <!-- Order Summary (Sticky) -->
                <div class="w-full lg:w-[340px] shrink-0" x-show="activeItems().length > 0">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 lg:sticky lg:top-6">
                        <h3 class="font-bold text-lg text-slate-800 mb-5">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-3 mb-5">
                            <div class="flex justify-between text-sm text-slate-600">
                                <span>Subtotal Pesanan</span>
                                <span class="font-bold text-slate-800" x-text="'Rp ' + subtotal().toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between text-sm text-slate-600">
                                <span>Biaya Pengiriman</span>
                                <span class="font-bold text-slate-800">Rp 8.000</span>
                            </div>
                            <div class="flex justify-between text-sm text-slate-600">
                                <span>Biaya Layanan</span>
                                <span class="font-bold text-slate-800">Rp 1.000</span>
                            </div>
                        </div>

                        <!-- VOUCHER (SHOPEE STYLE) -->
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 cursor-pointer hover:border-teal-400 transition-colors flex items-center justify-between mb-4" @click="activeModal = 'voucher'">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-800 text-sm mb-0.5">Voucher</h3>
                                    <p class="text-[10px] font-bold text-slate-500" x-show="!selectedVoucher">Gunakan voucher</p>
                                    <p class="text-[10px] font-bold text-emerald-600" x-show="selectedVoucher" x-text="getVoucher() ? '-' + getVoucher().nama : ''"></p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                        
                        <!-- Voucher Discount Line -->
                        <div x-show="selectedVoucher" class="flex justify-between text-sm text-emerald-600 mb-4 border-t border-slate-100 pt-3">
                            <span>Diskon Voucher</span>
                            <span class="font-bold" x-text="'-Rp ' + voucherDiscount().toLocaleString('id-ID')"></span>
                        </div>
                        
                        <div class="border-t border-slate-200 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-slate-800">Total Harga</span>
                                <span class="font-extrabold text-2xl text-teal-600" x-text="'Rp ' + total().toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between items-center mt-3 bg-orange-50 px-3 py-2 rounded-lg border border-orange-100">
                                <span class="font-bold text-orange-600 text-xs flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Poin Didapat
                                </span>
                                <span class="font-black text-orange-600 text-sm" x-text="'+' + totalPoin() + ' Poin'"></span>
                            </div>
                        </div>
                        <form action="{{ route('cart.update') }}" method="POST" id="form-checkout">
                            @csrf
                            <input type="hidden" name="items" :value="JSON.stringify(Object.fromEntries(items.map(i => [i.id, i.qty])))">
                            <input type="hidden" name="voucher_id" :value="selectedVoucher">
                            <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-teal-500/25 transform hover:-translate-y-0.5 flex items-center justify-center gap-2 text-base">
                                Lanjut Checkout
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ==============================================
                 VOUCHER MODAL (BOTTOM SHEET)
                 ============================================== -->
            <div x-show="activeModal === 'voucher'" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" style="display: none;">
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" x-show="activeModal === 'voucher'" x-transition.opacity @click="activeModal = null"></div>
                
                <!-- Modal Container -->
                <div class="bg-white w-full max-w-lg rounded-t-3xl sm:rounded-3xl shadow-2xl relative z-10 flex flex-col max-h-[85vh]"
                     x-show="activeModal === 'voucher'" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="translate-y-full sm:scale-95 sm:opacity-0" 
                     x-transition:enter-end="translate-y-0 sm:scale-100 sm:opacity-100">
                    
                    <!-- Header -->
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-white rounded-t-3xl sm:rounded-t-3xl shrink-0">
                        <h3 class="font-extrabold text-slate-800 text-lg">Pilih Voucher</h3>
                        <button @click="activeModal = null" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-5 overflow-y-auto flex-1 bg-slate-50">
                        <div class="space-y-4">
                            <!-- Input Code -->
                            <div class="flex gap-2">
                                <input type="text" placeholder="Masukkan Kode Voucher" class="flex-1 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 outline-none uppercase">
                                <button class="bg-slate-800 text-white px-4 font-bold text-sm rounded-xl hover:bg-slate-900 transition-colors">Pakai</button>
                            </div>

                            <p class="font-bold text-sm text-slate-800 mt-4 mb-2">Voucher Tersedia</p>
                            <template x-for="v in vouchers" :key="v.pivot_id">
                                <label class="relative bg-white rounded-xl shadow-sm border flex overflow-hidden cursor-pointer hover:shadow-md transition-all h-24"
                                       :class="selectedVoucher == v.pivot_id ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/10 scale-[1.02]' : 'border-slate-200'"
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
                                            <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center transition-all duration-300 bg-white"
                                                 :class="selectedVoucher == v.pivot_id ? 'border-teal-500 bg-teal-500 scale-110' : ''">
                                                <svg x-show="selectedVoucher == v.pivot_id" x-transition class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </template>
                            <!-- Remove Voucher Option -->
                            <label class="block bg-white border rounded-xl p-4 cursor-pointer hover:border-slate-300 transition-all text-center mt-2"
                                   :class="selectedVoucher == null ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50 text-teal-700 scale-[1.02]' : 'border-slate-200 text-slate-600'"
                                   @click="selectedVoucher = null; setTimeout(() => activeModal = null, 300)">
                                <input type="radio" :value="null" x-model="selectedVoucher" class="sr-only">
                                <span class="font-bold text-sm">Jangan Gunakan Voucher</span>
                            </label>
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
function cartApp() {
    const serverCart = @json($cart ?? []);
    
    // Map to Alpine expected format
    const mappedItems = Object.entries(serverCart).map(([key, item]) => ({
        id: key,
        nama: item.name,
        harga: item.price,
        satuan: item.type,
        qty: item.quantity,
        poin: item.poin || 0,
        ukuran: item.ukuran || null,
        img: item.img || 'pakaian.png',
        removed: false
    }));

    const serverVouchers = @json($myVouchers ?? []);
    const mappedVouchers = serverVouchers.map(v => ({
        pivot_id: v.pivot.id, // unique key for multiple of same voucher
        id: v.id,
        nama: v.nama,
        code: v.kode,
        tipe: v.tipe,
        min: 0, // No min order for dummy
        max: v.nilai,
        bgClass: v.tipe === 'diskon_rupiah' ? 'bg-gradient-to-br from-orange-400 to-orange-600' : (v.tipe === 'diskon_persen' ? 'bg-gradient-to-br from-sky-400 to-sky-600' : 'bg-gradient-to-br from-amber-400 to-amber-600')
    }));

    return {
        items: mappedItems,
        vouchers: mappedVouchers,
        selectedVoucher: null, // this will hold pivot_id
        activeModal: null,

        activeItems() {
            return this.items.filter(i => !i.removed);
        },
        totalPoin() {
            return this.activeItems().reduce((sum, item) => sum + (parseInt(item.poin) * parseInt(item.qty)), 0);
        },
        increaseQty(idx) {
            this.items[idx].qty++;
        },
        decreaseQty(idx) {
            if (this.items[idx].qty > 1) this.items[idx].qty--;
        },
        removeItem(idx) {
            this.items[idx].removed = true;
            if(this.activeItems().length === 0) {
                this.selectedVoucher = null;
            }
        },
        subtotal() {
            return this.activeItems().reduce((sum, item) => sum + (item.harga * item.qty), 0);
        },
        voucherDiscount() {
            if (!this.selectedVoucher) return 0;
            const v = this.vouchers.find(x => x.pivot_id === this.selectedVoucher);
            const totalSebelumDiskon = this.subtotal() + 8000 + 1000;
            if (v && this.subtotal() >= v.min) {
                if (v.tipe === 'diskon_persen') {
                    return totalSebelumDiskon * (v.max / 100);
                }
                return v.max;
            }
            return 0;
        },
        total() {
            let t = this.subtotal() + 8000 + 1000;
            t -= this.voucherDiscount();
            return Math.max(0, t);
        },
        getVoucher() {
            if(!this.selectedVoucher) return null;
            return this.vouchers.find(v => v.pivot_id === this.selectedVoucher);
        }
    }
}
</script>
@endpush

@endsection
