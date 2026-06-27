@extends('layouts.dashboard')
@section('title', 'Vouchers')

@section('content')
<!-- VOUCHER CONTENT -->
        <div class="p-6 md:p-8 flex-1 overflow-y-auto bg-slate-50 relative">
            
            <!-- Point Info Header -->
            <div class="bg-white rounded-[2rem] shadow-sm p-6 flex items-center justify-between border border-slate-100 mb-8 max-w-6xl mx-auto relative overflow-hidden">
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-500">
                        <!-- Custom Ticket/Point Icon -->
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h2.25c.12.83.84 1.53 2.15 1.53 1.59 0 2.13-.96 2.13-1.62 0-.8-.47-1.47-2.64-1.96-2.53-.57-3.6-1.89-3.6-3.41 0-1.65 1.25-2.83 2.98-3.12V4h2.67v1.91c1.38.23 2.56 1.08 2.87 2.72h-2.21c-.17-.79-.81-1.33-1.91-1.33-1.12 0-1.88.66-1.88 1.48 0 .74.45 1.3 2.5 1.83 2.76.71 3.74 1.93 3.74 3.51 0 1.94-1.48 2.9-3.11 3.16z"/></svg>
                    </div>
                    <span class="font-bold text-lg text-slate-800">Point Saya</span>
                </div>
                <div class="relative z-10">
                    <span class="text-3xl font-black text-slate-800">{{ auth()->user()->points ?? 0 }}</span>
                </div>
            </div>

            <!-- System Tab & Search -->
            <div class="max-w-6xl mx-auto mb-8">
                <!-- Tabs -->
                <div class="flex border-b border-slate-200 mb-6 relative">
                    <button onclick="switchTab('tab-voucher')" id="btn-tab-voucher" class="flex-1 py-3 text-center font-bold text-teal-600 border-b-2 border-teal-600 transition-colors text-sm">Voucher</button>
                    <button onclick="switchTab('tab-mine')" id="btn-tab-mine" class="flex-1 py-3 text-center font-bold text-slate-400 border-b-2 border-transparent transition-colors text-sm">Voucher saya</button>
                </div>
                
                <!-- Search -->
                <div class="relative">
                    <input type="text" placeholder="Search" class="w-full bg-white border border-slate-200 rounded-full py-3 px-5 pl-5 pr-12 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-sm">
                    <button class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </div>

            <!-- TAB 1 CONTENT: Voucher -->
            <div id="tab-voucher" class="max-w-6xl mx-auto pb-20 block">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($availableVouchers as $voucher)
                    @php
                        if ($voucher->tipe === 'cuci_gratis') {
                            $tipeText = 'Gratis Ongkir';
                            $bgColor = 'bg-gradient-to-br from-amber-400 to-amber-600';
                            $nilaiText = $voucher->nilai >= 1000 ? ($voucher->nilai/1000).'Rb' : $voucher->nilai;
                        } elseif ($voucher->tipe === 'diskon_persen') {
                            $tipeText = 'Diskon Persen';
                            $bgColor = 'bg-gradient-to-br from-sky-400 to-sky-600';
                            $nilaiText = $voucher->nilai . '%';
                        } else {
                            $tipeText = 'Diskon Harga';
                            $bgColor = 'bg-gradient-to-br from-orange-400 to-orange-600';
                            $nilaiText = $voucher->nilai >= 1000 ? ($voucher->nilai/1000).'Rb' : $voucher->nilai;
                        }
                    @endphp
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex overflow-hidden group hover:shadow-md transition-all cursor-pointer active:scale-[0.98]" onclick="openModal('{{ $voucher->id }}', '{{ $nilaiText }}', '{{ $voucher->nama }}', '{{ $voucher->biaya_poin }}', '{{ $bgColor }}', '{{ $tipeText }}')">
                        <!-- Sisi Kiri (Warna & Diskon) -->
                        <div class="w-32 flex flex-col justify-center items-center text-white relative overflow-hidden {{ $bgColor }}">
                            <div class="absolute -left-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-slate-50"></div>
                            <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                            <p class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">{{ $tipeText }}</p>
                            <h3 class="text-2xl font-black text-center leading-none">{{ $nilaiText }}</h3>
                        </div>

                        <!-- Sisi Kanan (Detail) -->
                        <div class="flex-1 p-5 relative flex flex-col justify-center">
                            <h3 class="text-lg font-extrabold text-slate-800">{{ $voucher->nama }}</h3>
                            <p class="text-xs text-slate-500 font-medium mt-1 mb-3">{{ $voucher->biaya_poin }} Point</p>
                            <button class="w-full bg-slate-200 text-slate-600 font-bold py-2 rounded-xl transition-colors text-sm hover:bg-slate-300">Tukar point</button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-slate-500 py-10">
                        Belum ada voucher yang tersedia saat ini.
                    </div>
                @endforelse
                </div>
            </div>

            <!-- TAB 2 CONTENT: Voucher saya -->
            <div id="tab-mine" class="max-w-6xl mx-auto pb-20 hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($myVouchers as $myVoucher)
                    @php
                        if ($myVoucher->tipe === 'cuci_gratis') {
                            $tipeText = 'Gratis Ongkir';
                            $bgColor = 'bg-gradient-to-br from-amber-400 to-amber-600';
                            $nilaiText = $myVoucher->nilai >= 1000 ? ($myVoucher->nilai/1000).'Rb' : $myVoucher->nilai;
                        } elseif ($myVoucher->tipe === 'diskon_persen') {
                            $tipeText = 'Diskon Persen';
                            $bgColor = 'bg-gradient-to-br from-sky-400 to-sky-600';
                            $nilaiText = $myVoucher->nilai . '%';
                        } else {
                            $tipeText = 'Diskon Harga';
                            $bgColor = 'bg-gradient-to-br from-orange-400 to-orange-600';
                            $nilaiText = $myVoucher->nilai >= 1000 ? ($myVoucher->nilai/1000).'Rb' : $myVoucher->nilai;
                        }
                    @endphp
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex overflow-hidden group hover:shadow-md transition-all cursor-pointer active:scale-[0.98]" onclick="openModalMine('{{ $nilaiText }}', '{{ $myVoucher->nama }}', '{{ $myVoucher->kode }}', '{{ \Carbon\Carbon::parse($myVoucher->pivot->expired_at)->format('d M Y') }}', '{{ $bgColor }}', '{{ $tipeText }}')">
                        <!-- Sisi Kiri (Warna & Diskon) -->
                        <div class="w-32 flex flex-col justify-center items-center text-white relative overflow-hidden {{ $bgColor }}">
                            <div class="absolute -left-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-slate-50"></div>
                            <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                            <p class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">{{ $tipeText }}</p>
                            <h3 class="text-2xl font-black text-center leading-none">{{ $nilaiText }}</h3>
                        </div>

                        <!-- Sisi Kanan (Detail) -->
                        <div class="flex-1 p-5 relative flex flex-col justify-center">
                            <h3 class="text-lg font-extrabold text-slate-800">{{ $myVoucher->nama }}</h3>
                            <p class="text-xs text-sky-500 font-bold mt-1 mb-3">Berlaku hingga {{ \Carbon\Carbon::parse($myVoucher->pivot->expired_at)->format('d.m.Y') }}</p>
                            <a href="{{ route('cart') }}" class="block text-center w-full bg-sky-50 text-sky-600 hover:bg-sky-100 font-bold py-2 rounded-xl transition-colors text-sm">Pakai di Keranjang</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-slate-500 py-10">
                        Anda belum memiliki voucher. Tukarkan poin Anda sekarang!
                    </div>
                @endforelse
                </div>
            </div>

        </div>

        <!-- MODAL AVAILABLE VOUCHER (Syarat & Ketentuan) -->
        <div id="voucherModal" class="fixed inset-0 bg-slate-900/60 z-[100] hidden flex items-end sm:items-center justify-center sm:p-4 backdrop-blur-sm transition-opacity">
            <div class="bg-[#eef5f5] rounded-t-3xl sm:rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-transform translate-y-full sm:translate-y-0" id="voucherModalContent">
                <!-- Header -->
                <div class="bg-slate-500 text-white p-4 pb-12 flex items-center gap-3 rounded-b-[2rem]">
                    <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <h2 class="text-lg font-bold">Syarat & Ketentuan</h2>
                </div>

                <!-- Content -->
                <div class="p-6 relative -mt-10">
                    <!-- Ticket Replica -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex overflow-hidden mb-6 z-10 relative">
                        <div id="m1-bg" class="w-28 flex flex-col justify-center items-center text-white relative overflow-hidden">
                            <div class="absolute -left-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[#eef5f5]"></div>
                            <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                            <p id="m1-toptext" class="text-[9px] font-bold uppercase tracking-widest opacity-80 mb-1"></p>
                            <h3 id="m1-icon" class="text-xl font-black text-center leading-none"></h3>
                        </div>
                        <div class="flex-1 p-4 bg-white flex flex-col justify-center">
                            <h4 id="m1-title" class="font-extrabold text-slate-800 text-sm leading-snug mb-1"></h4>
                            <p id="m1-points" class="text-xs text-slate-500"></p>
                        </div>
                    </div>

                    <div class="space-y-4 text-left px-2">
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-sm mb-1">Masa Berlaku</h4>
                            <p class="text-sm text-slate-600">3 Bulan Setelah Penukaran Voucher Akan Hangus</p>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-sm mb-1">Promosi</h4>
                            <p class="text-sm text-slate-600 leading-relaxed" id="m1-promo">Voucher dapat di gunakan di semua kategori dan semua metode pembayaran yang tersedia.</p>
                        </div>
                    </div>

                    <div class="mt-8 px-2">
                        <form id="form-redeem-voucher" method="POST" action="">
                            @csrf
                            <button type="submit" class="w-full py-3.5 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded-full shadow-md transition-all text-sm">Tukar point</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL MY VOUCHER -->
        <div id="voucherModalMine" class="fixed inset-0 bg-slate-900/60 z-[100] hidden flex items-end sm:items-center justify-center sm:p-4 backdrop-blur-sm transition-opacity">
            <div class="bg-[#eef5f5] rounded-t-3xl sm:rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-transform translate-y-full sm:translate-y-0" id="voucherModalMineContent">
                <!-- Header -->
                <div class="bg-slate-500 text-white p-4 pb-12 flex items-center gap-3 rounded-b-[2rem]">
                    <button onclick="closeModalMine()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <h2 class="text-lg font-bold">Voucher Saya</h2>
                </div>

                <!-- Content -->
                <div class="p-6 relative -mt-10">
                    <!-- Ticket Replica -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex overflow-hidden mb-6 z-10 relative">
                        <div id="m2-bg" class="w-28 flex flex-col justify-center items-center text-white relative overflow-hidden">
                            <div class="absolute -left-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[#eef5f5]"></div>
                            <div class="absolute -right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white"></div>
                            <p id="m2-toptext" class="text-[9px] font-bold uppercase tracking-widest opacity-80 mb-1"></p>
                            <h3 id="m2-icon" class="text-xl font-black text-center leading-none"></h3>
                        </div>
                        <div class="flex-1 p-4 bg-white flex flex-col justify-center">
                            <h4 id="m2-title" class="font-extrabold text-slate-800 text-sm leading-snug mb-1"></h4>
                            <p class="text-xs text-slate-500">Aktif</p>
                        </div>
                    </div>

                    <div class="space-y-4 text-left px-2">
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-sm mb-1">Kode Voucher</h4>
                            <p class="text-sm font-bold text-slate-800" id="m2-code"></p>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-sm mb-1">Masa Berlaku</h4>
                            <p class="text-sm text-sky-500 font-bold" id="m2-exp"></p>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-sm mb-1">Promosi</h4>
                            <p class="text-sm text-slate-600 leading-relaxed" id="m2-promo">Voucher dapat di gunakan di semua kategori dan semua metode pembayaran yang tersedia.</p>
                        </div>
                    </div>

                    <div class="mt-8 px-2 flex gap-3">
                        <button onclick="copyCode()" class="flex-1 py-3.5 bg-white text-slate-700 border border-slate-200 font-bold rounded-full transition-all text-sm hover:bg-slate-50">Salin Kode</button>
                        <a href="{{ route('cart') }}" class="flex-1 py-3.5 bg-[#9ca3af] hover:bg-slate-500 text-white font-bold rounded-full shadow-md transition-all text-sm block text-center">Pakai Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

@push('scripts')
<script>
    function switchTab(tabId) {
        document.getElementById('tab-voucher').classList.add('hidden');
        document.getElementById('tab-mine').classList.add('hidden');
        document.getElementById('btn-tab-voucher').classList.remove('text-teal-600', 'border-teal-600');
        document.getElementById('btn-tab-voucher').classList.add('text-slate-400', 'border-transparent');
        document.getElementById('btn-tab-mine').classList.remove('text-teal-600', 'border-teal-600');
        document.getElementById('btn-tab-mine').classList.add('text-slate-400', 'border-transparent');
        
        document.getElementById(tabId).classList.remove('hidden');
        document.getElementById('btn-' + tabId).classList.remove('text-slate-400', 'border-transparent');
        document.getElementById('btn-' + tabId).classList.add('text-teal-600', 'border-teal-600');
    }

    const vModal = document.getElementById('voucherModal');
    const vModalContent = document.getElementById('voucherModalContent');
    const vModalMine = document.getElementById('voucherModalMine');
    const vModalMineContent = document.getElementById('voucherModalMineContent');

    function openModal(id, iconText, title, points, bgColorClass, topText) {
        document.getElementById('m1-icon').innerText = iconText;
        document.getElementById('m1-title').innerText = title;
        document.getElementById('m1-points').innerText = points + ' Point';
        document.getElementById('m1-toptext').innerText = topText;
        document.getElementById('m1-bg').className = `w-28 flex flex-col justify-center items-center text-white relative overflow-hidden ${bgColorClass}`;
        document.getElementById('m1-promo').innerText = `Voucher dapat digunakan di semua kategori dan semua metode pembayaran yang tersedia dengan ${title.toLowerCase()}.`;
        
        // Update form action
        document.getElementById('form-redeem-voucher').action = `{{ url('/vouchers') }}/${id}/redeem`;
        
        vModal.classList.remove('hidden');
        setTimeout(() => {
            vModalContent.classList.remove('translate-y-full');
            if(window.innerWidth >= 640) vModalContent.classList.remove('scale-95');
        }, 10);
    }

    function closeModal() {
        if(window.innerWidth >= 640) vModalContent.classList.add('scale-95');
        else vModalContent.classList.add('translate-y-full');
        setTimeout(() => vModal.classList.add('hidden'), 300);
    }

    function openModalMine(iconText, title, code, exp, bgColorClass, topText) {
        document.getElementById('m2-icon').innerText = iconText;
        document.getElementById('m2-title').innerText = title;
        document.getElementById('m2-code').innerText = code;
        document.getElementById('m2-exp').innerText = exp;
        document.getElementById('m2-toptext').innerText = topText;
        document.getElementById('m2-bg').className = `w-28 flex flex-col justify-center items-center text-white relative overflow-hidden ${bgColorClass}`;
        document.getElementById('m2-promo').innerText = `Voucher dapat digunakan di semua kategori dan semua metode pembayaran yang tersedia dengan ${title.toLowerCase()}.`;
        
        vModalMine.classList.remove('hidden');
        setTimeout(() => {
            vModalMineContent.classList.remove('translate-y-full');
            if(window.innerWidth >= 640) vModalMineContent.classList.remove('scale-95');
        }, 10);
    }

    function closeModalMine() {
        if(window.innerWidth >= 640) vModalMineContent.classList.add('scale-95');
        else vModalMineContent.classList.add('translate-y-full');
        setTimeout(() => vModalMine.classList.add('hidden'), 300);
    }

    function copyCode() {
        const code = document.getElementById('m2-code').innerText;
        navigator.clipboard.writeText(code);
        alert('Kode ' + code + ' berhasil disalin!');
    }
</script>
@endpush

@endsection
