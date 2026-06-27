@extends('layouts.dashboard')
@section('title', 'Bantuan')

@section('content')
<!-- CONTENT -->
        <div class="flex-1 overflow-y-auto bg-slate-50" x-data="bantuanApp()">
            
            <!-- Hero Search Section -->
            <div class="bg-gradient-to-r from-teal-700 to-teal-500 px-6 py-12 text-center text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M1 1h18v18H1V1zm1 1v16h16V2H2z\' fill=\'%23ffffff\' fill-opacity=\'0.05\' fill-rule=\'evenodd\'/%3E%3C/svg%3E')]"></div>
                <div class="relative z-10 max-w-2xl mx-auto">
                    <h1 class="text-3xl font-extrabold mb-3">Hai, ada yang bisa dibantu?</h1>
                    <p class="text-teal-100 mb-8 text-sm">Temukan jawaban atau hubungi Customer Service kami 24/7</p>
                    
                    <div class="relative max-w-lg mx-auto">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" x-model="searchQuery" placeholder="Cari topik bantuan..." class="w-full pl-12 pr-4 py-4 rounded-2xl border-0 shadow-xl text-slate-800 placeholder-slate-400 focus:ring-4 focus:ring-teal-500/30 outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto p-4 md:p-8 -mt-8 relative z-20 space-y-8">
                
                <!-- Kategori Bantuan -->
                <div class="grid grid-cols-3 gap-4">
                    <button class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center justify-center text-center hover:border-teal-300 hover:shadow-md transition-all group">
                        <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg></div>
                        <p class="font-bold text-sm text-slate-800">Pesanan</p>
                    </button>
                    <button class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center justify-center text-center hover:border-teal-300 hover:shadow-md transition-all group">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg></div>
                        <p class="font-bold text-sm text-slate-800">Pembayaran</p>
                    </button>
                    <button class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center justify-center text-center hover:border-teal-300 hover:shadow-md transition-all group">
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                        <p class="font-bold text-sm text-slate-800">Akun</p>
                    </button>
                </div>

                <!-- FAQ Accordion -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <h2 class="font-extrabold text-lg text-slate-800 px-6 py-5 border-b border-slate-100">Pertanyaan Populer (FAQ)</h2>
                    <div class="divide-y divide-slate-100">
                        <template x-for="(faq, index) in faqs" :key="index">
                            <div class="group" x-data="{ open: false }">
                                <button @click="open = !open" class="w-full px-6 py-4 flex items-center justify-between bg-white hover:bg-slate-50 transition-colors focus:outline-none">
                                    <span class="font-bold text-sm text-slate-800 text-left" x-text="faq.q"></span>
                                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="{ 'rotate-180 text-teal-600': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="open" x-transition.opacity class="px-6 pb-4 bg-slate-50/50" style="display: none;">
                                    <p class="text-sm text-slate-600 leading-relaxed pt-2 border-t border-slate-100" x-text="faq.a"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- CS / Report Bug -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-teal-50 rounded-2xl p-6 border-2 border-teal-100 text-center flex flex-col items-center justify-center">
                        <div class="w-14 h-14 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mb-4"><svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg></div>
                        <h3 class="font-extrabold text-slate-800 mb-2">Butuh Bantuan Langsung?</h3>
                        <p class="text-sm text-slate-600 mb-6">Tim Customer Service kami siap melayani Anda melalui WhatsApp selama 24/7.</p>
                        <a href="https://wa.me/6281234567890" target="_blank" class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-md transition-all">Chat via WhatsApp</a>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                        <h3 class="font-extrabold text-slate-800 mb-4 flex items-center gap-2"><svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg> Lapor Kendala / Bug</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Judul Kendala" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 outline-none">
                            <textarea rows="3" placeholder="Jelaskan kendala secara detail..." class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 outline-none resize-none"></textarea>
                            <button @click="reportSubmitted = true; setTimeout(() => reportSubmitted=false, 3000)" class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl transition-all text-sm">Kirim Laporan</button>
                            <p x-show="reportSubmitted" style="display: none;" class="text-xs text-emerald-600 font-bold text-center mt-2" x-transition>Laporan berhasil dikirim!</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>


@push('scripts')
<script>
function bantuanApp() {
    return {
        searchQuery: '',
        reportSubmitted: false,
        faqs: [
            { q: 'Berapa lama estimasi pengerjaan reguler?', a: 'Pengerjaan reguler memakan waktu sekitar 2-3 hari kerja sejak pakaian dijemput.' },
            { q: 'Apakah ada garansi jika pakaian rusak?', a: 'Ya, kami memberikan garansi 100% untuk pakaian yang rusak akibat proses pencucian kami sesuai S&K.' },
            { q: 'Bagaimana cara menggunakan voucher?', a: 'Pilih layanan, lalu di halaman Keranjang/Checkout, masukkan kode voucher dan klik Pakai.' }
        ]
    }
}
</script>
@endpush

@endsection
