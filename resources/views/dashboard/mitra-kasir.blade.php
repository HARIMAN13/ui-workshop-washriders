@extends('layouts.dashboard')
@section('title', 'Kasir (Walk-in)')

@section('content')
<div class="flex-1 p-4 sm:p-6 bg-slate-50 overflow-y-auto" x-data="posSystem()">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6">

        <!-- KIRI: DAFTAR LAYANAN -->
        <div class="lg:w-7/12 xl:w-8/12 flex flex-col gap-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 h-full">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-extrabold text-slate-800">Menu Layanan</h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <template x-for="service in services" :key="service.id">
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 flex flex-col hover:border-teal-400 hover:shadow-md transition-all cursor-pointer"
                             @click="addToCart(service)">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mb-3 shadow-sm shrink-0"
                                 :class="service.color">
                                <img :src="`{{ asset('images/layanan') }}/${service.img}`" alt="icon" class="w-8 h-8 object-contain">
                            </div>
                            <h3 class="font-bold text-slate-700 text-sm" x-text="service.name"></h3>
                            <p class="text-xs text-teal-600 font-extrabold mt-1">
                                Rp <span x-text="formatRupiah(service.price)"></span><span class="text-[10px] text-slate-400 font-medium"> / <span x-text="service.unit"></span></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- KANAN: KERANJANG & CHECKOUT -->
        <div class="lg:w-5/12 xl:w-4/12 flex flex-col gap-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex flex-col h-full overflow-hidden">
                <div class="p-6 bg-slate-900 text-white">
                    <h2 class="text-lg font-black flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Keranjang
                    </h2>
                </div>

                <div class="flex-1 p-6 overflow-y-auto bg-slate-50 min-h-[300px]">
                    <template x-if="cart.length === 0">
                        <div class="h-full flex flex-col items-center justify-center text-slate-400 opacity-70">
                            <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <p class="text-sm font-bold">Belum ada layanan yang dipilih</p>
                        </div>
                    </template>

                    <div class="space-y-4">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm relative group">
                                <button @click="removeFromCart(index)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-100 text-red-600 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-bold text-slate-800 text-sm" x-text="item.name"></h4>
                                    <span class="font-extrabold text-teal-600 text-sm">Rp <span x-text="formatRupiah(item.price * item.qty)"></span></span>
                                </div>
                                <div class="flex items-center justify-between mt-3">
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest" x-text="`Rp ${formatRupiah(item.price)} / ${item.unit}`"></p>
                                    
                                    <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-lg p-1">
                                        <button @click="updateQty(index, -1)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded-md transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"></path></svg></button>
                                        
                                        <input type="number" x-model.number="item.qty" step="0.1" min="0.1" @change="validateQty(index)" class="w-10 text-center bg-transparent font-bold text-sm text-slate-800 outline-none appearance-none">
                                        
                                        <button @click="updateQty(index, 1)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded-md transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg></button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="p-6 bg-white border-t border-slate-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-bold text-slate-500">Subtotal</span>
                        <span class="text-base font-extrabold text-slate-800">Rp <span x-text="formatRupiah(subtotal)"></span></span>
                    </div>
                    <div class="flex justify-between items-center mb-4" x-show="pengiriman === 'diantar kurir'">
                        <span class="text-sm font-bold text-slate-500">Ongkos Kirim</span>
                        <span class="text-base font-extrabold text-slate-800">Rp 4.000</span>
                    </div>
                    <div class="w-full h-px bg-slate-200 border-dashed border-b mb-4"></div>
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-sm font-black text-slate-800 uppercase tracking-wider">Total Pembayaran</span>
                        <span class="text-2xl font-black text-teal-600">Rp <span x-text="formatRupiah(total)"></span></span>
                    </div>

                    <button @click="openCheckoutModal()" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-black py-4 rounded-xl text-base shadow-lg shadow-teal-500/30 transition-all flex items-center justify-center gap-2" :disabled="cart.length === 0" :class="{'opacity-50 cursor-not-allowed': cart.length === 0}">
                        Lanjutkan Pembayaran
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Checkout -->
    <div x-show="showCheckout" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity" @click="showCheckout = false">
                <div class="absolute inset-0 bg-slate-900 opacity-60 backdrop-blur-sm"></div>
            </div>

            <div class="inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-3xl z-10 relative">
                <button @click="showCheckout = false" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center bg-slate-100 hover:bg-red-100 text-slate-400 hover:text-red-600 rounded-full transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Selesaikan Pembayaran
                </h3>

                <form action="{{ route('mitra.walk-in') }}" method="POST">
                    @csrf
                    
                    <!-- Inject hidden items array -->
                    <template x-for="(item, index) in cart" :key="index">
                        <div>
                            <input type="hidden" :name="`items[${index}][kategori]`" :value="item.id">
                            <input type="hidden" :name="`items[${index}][qty]`" :value="item.qty">
                            <input type="hidden" :name="`items[${index}][harga]`" :value="item.price">
                        </div>
                    </template>

                    <div class="space-y-6">
                        <!-- Data Pelanggan -->
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Identitas Pelanggan (Scan QR)</label>
                            <input type="text" name="member_code" class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 outline-none font-bold text-slate-800 bg-white" placeholder="Member Code (Kosongkan jika Guest)">
                            
                            <div class="mt-4 pt-4 border-t border-slate-200 space-y-3">
                                <p class="text-xs font-bold text-slate-500">Data Pelanggan Baru (Guest):</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <input type="text" name="guest_name" class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-teal-500 outline-none font-medium text-slate-800 bg-white" placeholder="Nama">
                                    <input type="text" name="guest_phone" class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-teal-500 outline-none font-medium text-slate-800 bg-white" placeholder="No. HP">
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- Opsi Pengiriman -->
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Opsi Pengembalian</label>
                                <select name="metode_pengambilan" x-model="pengiriman" required class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-sm focus:border-teal-500 outline-none font-bold text-slate-800 bg-white appearance-none cursor-pointer">
                                    <option value="diambil sendiri">Diambil Sendiri ke Toko</option>
                                    <option value="diantar kurir">Diantar Kurir (+Rp 4.000)</option>
                                </select>
                            </div>
                            
                            <div x-show="pengiriman === 'diantar kurir'" x-transition>
                                <textarea name="guest_address" rows="2" class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 outline-none font-medium text-slate-800 bg-white" placeholder="Masukkan Alamat Pengiriman Lengkap (Wajib)"></textarea>
                            </div>
                        </div>

                        <!-- Catatan Khusus -->
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Pesan / Request Khusus</label>
                            <textarea name="catatan" rows="2" class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 outline-none font-medium text-slate-800 bg-white" placeholder="Contoh: Pisahkan luntur, tambah pewangi..."></textarea>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Metode Pembayaran (Lunas)</label>
                            <input type="hidden" name="status_pembayaran" value="lunas">
                            <select name="metode_pembayaran" required class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-sm focus:border-teal-500 outline-none font-bold text-slate-800 bg-white appearance-none cursor-pointer">
                                <option value="cod">Cash / Tunai</option>
                                <option value="qris">QRIS</option>
                                <option value="ewallet">E-Wallet (OVO/Dana/dll)</option>
                                <option value="va_bca">Transfer Bank (BCA)</option>
                                <option value="va_mandiri">Transfer Bank (Mandiri)</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold px-6 py-4 rounded-xl transition-all shadow-lg text-base">
                            Buat Pesanan & Cetak Nota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function posSystem() {
        return {
            services: [
                @foreach($services as $i => $service)
                    @php
                        $colors = ['bg-blue-100', 'bg-amber-100', 'bg-purple-100', 'bg-sky-100', 'bg-emerald-100', 'bg-slate-200', 'bg-pink-100'];
                        $color = $colors[$i % count($colors)];
                    @endphp
                    { id: '{{ $service->slug }}', name: '{{ $service->nama }}', price: {{ $service->harga }}, unit: '{{ $service->satuan }}', color: '{{ $color }}', img: '{{ $service->image }}' },
                @endforeach
            ],
            cart: [],
            pengiriman: 'diambil sendiri',
            showCheckout: false,
            
            addToCart(service) {
                // Check if already in cart
                const existing = this.cart.findIndex(i => i.id === service.id);
                if(existing > -1) {
                    this.cart[existing].qty += 1;
                } else {
                    this.cart.push({
                        id: service.id,
                        name: service.name,
                        price: service.price,
                        unit: service.unit,
                        qty: 1
                    });
                }
            },
            
            removeFromCart(index) {
                this.cart.splice(index, 1);
            },
            
            updateQty(index, change) {
                let current = parseFloat(this.cart[index].qty);
                if (isNaN(current)) current = 1;
                
                let step = this.cart[index].unit === 'kg' ? 0.5 : 1;
                let newVal = current + (change * step);
                
                if (newVal < 0.1) newVal = 0.5;
                this.cart[index].qty = newVal;
            },
            
            validateQty(index) {
                let current = parseFloat(this.cart[index].qty);
                if (isNaN(current) || current <= 0) {
                    this.cart[index].qty = 1;
                }
            },
            
            get subtotal() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },
            
            get total() {
                let ongkir = this.pengiriman === 'diantar kurir' ? 4000 : 0;
                return this.subtotal + ongkir;
            },
            
            openCheckoutModal() {
                if(this.cart.length > 0) {
                    this.showCheckout = true;
                }
            },
            
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            }
        }
    }
</script>
@endsection
