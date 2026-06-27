{{-- ============================================================
     FOOTER — Shared Component
     ============================================================ --}}
<footer id="kontak" class="bg-white border-t border-slate-100 pt-16 pb-8">
    <div class="section-container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
            {{-- Logo & Description --}}
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center overflow-hidden p-1 border border-teal-100">
                        <img src="{{ asset('images/hero-rider.png') }}" alt="WashRiders Mascot" class="w-full h-full object-contain">
                    </div>
                    <span class="text-xl font-black text-slate-800 tracking-tight">Wash<span class="text-teal-600">Riders</span></span>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Platform laundry antar-jemput pertama yang menghubungkan pelanggan dengan mitra laundry terpercaya dengan sangat mudah.
                </p>
            </div>

            {{-- Tautan Singkat --}}
            <div>
                <h4 class="font-bold text-slate-800 mb-4">Tautan Singkat</h4>
                <ul class="space-y-2 text-sm text-slate-500 font-medium">
                    <li><a href="#layanan" class="hover:text-teal-600 transition-colors">Layanan Kami</a></li>
                    <li><a href="#cara-kerja" class="hover:text-teal-600 transition-colors">Cara Kerja</a></li>
                    <li><a href="#tentang" class="hover:text-teal-600 transition-colors">Tentang WashRiders</a></li>
                    <li><a href="#mitra" class="hover:text-teal-600 transition-colors">Gabung Jadi Mitra / Kurir</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="font-bold text-slate-800 mb-4">Informasi Kontak</h4>
                <ul class="space-y-3 text-sm text-slate-500 font-medium">
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <a href="mailto:halo@washriders.com" class="hover:text-teal-600 transition-colors">halo@washriders.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <a href="https://wa.me/6281234567890" target="_blank" class="hover:text-teal-600 transition-colors">+62 812-3456-7890 (WhatsApp)</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <a href="https://instagram.com/washriders" target="_blank" class="hover:text-teal-600 transition-colors">@washriders</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm font-medium text-slate-400">&copy; {{ date('Y') }} WashRiders. Hak Cipta Dilindungi.</p>
            <div class="flex items-center gap-4 text-sm font-medium text-slate-400">
                <a href="#" class="hover:text-slate-600 transition-colors">Syarat & Ketentuan</a>
                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                <a href="#" class="hover:text-slate-600 transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>
