@extends('layouts.dashboard')
@section('title', 'Laporan Konsolidasi')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminLaporan()">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Laporan Konsolidasi</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Laporan keuangan menyeluruh dari semua aktivitas Mitra dan Kurir.</p>
            </div>
            
            <button onclick="window.print()" class="print:hidden bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Laporan PDF
            </button>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- TABEL PENCAIRAN SALDO (WITHDRAWAL) -->
            <div class="xl:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col h-full">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h2 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                        <span>💸</span> Antrean Pencairan Dana Mitra
                    </h2>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 text-[10px] uppercase text-slate-500 font-extrabold tracking-wider border-b border-slate-100">
                                <th class="px-5 py-4">Mitra Pemohon</th>
                                <th class="px-5 py-4">Nominal</th>
                                <th class="px-5 py-4">Rekening Tujuan</th>
                                <th class="px-5 py-4 text-right">Aksi Transfer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <template x-for="wd in pendingWithdrawals" :key="wd.id">
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-slate-800 text-sm" x-text="wd.mitra"></p>
                                        <p class="text-[10px] text-slate-400 font-bold" x-text="wd.tanggal"></p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-black text-amber-600 text-sm" x-text="formatRupiah(wd.nominal)"></p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-slate-700" x-text="wd.bank"></p>
                                        <p class="text-xs text-slate-500 font-mono tracking-widest" x-text="wd.norek"></p>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button @click="prosesTransfer(wd.id)" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white px-4 py-2 rounded-lg text-xs font-bold transition-all uppercase tracking-wider">
                                            Proses Transfer
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="pendingWithdrawals.length === 0" x-cloak>
                                <td colspan="4" class="py-8 text-center text-slate-400 font-medium text-xs">Tidak ada antrean pencairan dana.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ANALISA LABA -->
            <div class="space-y-6">
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 shadow-sm border border-slate-700 text-white relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-32 h-32 bg-white/5 rounded-bl-full pointer-events-none"></div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Laba Bersih (Admin)</p>
                    <h3 class="text-3xl font-black mb-4">
                        {{ $isDummy ? 'Rp 12.450.000' : 'Rp ' . number_format($realStats['total_laba'] ?? 0, 0, ',', '.') }}
                    </h3>
                    
                    <div class="space-y-3 pt-4 border-t border-slate-700/50">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-medium">Potongan Sistem Mitra (10%)</span>
                            <span class="font-bold text-emerald-400">+ {{ $isDummy ? 'Rp 8.450.000' : 'Rp ' . number_format($realStats['potongan_mitra'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-medium">Fee Aplikasi Kurir (Rp 1rb/Trip)</span>
                            <span class="font-bold text-emerald-400">+ {{ $isDummy ? 'Rp 4.000.000' : 'Rp ' . number_format($realStats['fee_kurir'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-800 mb-4">Pembagian Metode Pembayaran</h2>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-slate-600">Tunai (Cash)</span>
                                <span class="text-slate-800">45%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-slate-600">E-Wallet (GoPay, OVO)</span>
                                <span class="text-slate-800">35%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: 35%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-slate-600">Transfer Bank</span>
                                <span class="text-slate-800">20%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>

        <!-- ULASAN TERBARU -->
        <div class="mt-6 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                    <span>⭐</span> Pantauan Ulasan Pelanggan
                </h2>
            </div>
            <div class="p-6">
                @php
                    $recentRatings = \App\Models\Rating::with(['customer', 'target'])->latest()->take(6)->get();
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($recentRatings as $rating)
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <span class="text-xs font-bold text-slate-600 bg-white px-2 py-1 rounded border border-slate-200 shadow-sm flex items-center gap-1.5">
                                        Untuk: <span class="text-slate-800">{{ $rating->target->name ?? 'Sistem' }}</span> 
                                        <span class="uppercase text-[9px] bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded-sm">{{ $rating->target_role }}</span>
                                    </span>
                                    <div class="flex text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $rating->bintang ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                @if($rating->ulasan)
                                    <p class="text-sm text-slate-700 font-medium italic leading-relaxed">"{{ $rating->ulasan }}"</p>
                                @else
                                    <p class="text-sm text-slate-400 italic">Tanpa ulasan teks.</p>
                                @endif
                            </div>
                            <div class="mt-4 text-[10px] text-slate-500 font-medium border-t border-slate-200 pt-3 flex justify-between items-center">
                                <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> {{ $rating->customer->name ?? 'Customer' }}</span>
                                <span>{{ $rating->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center bg-slate-50 border border-dashed border-slate-200 rounded-2xl">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-2 border border-slate-100">
                                <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            </div>
                            <p class="text-slate-400 font-bold text-sm">Belum ada ulasan yang masuk dari pelanggan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function adminLaporan() {
        return {
            pendingWithdrawals: {{ $isDummy ? json_encode([
                ['id' => 1, 'mitra' => 'WashClean Pusat', 'nominal' => 2500000, 'bank' => 'BCA - Ahmad Syafiq', 'norek' => '8291023456', 'tanggal' => 'Hari Ini, 10:45'],
                ['id' => 2, 'mitra' => 'KlinKlin Sidoarjo', 'nominal' => 1800000, 'bank' => 'Mandiri - Siti Aminah', 'norek' => '141002345678', 'tanggal' => 'Kemarin, 14:20'],
                ['id' => 3, 'mitra' => 'WashRiders Barat', 'nominal' => 3200000, 'bank' => 'BRI - Budi Santoso', 'norek' => '03410100123456', 'tanggal' => '12 Okt 2026'],
            ]) : json_encode(App\Models\Withdrawal::where('status', 'pending')->with('mitra')->get()->map(function($w){
                return [
                    'id' => $w->id,
                    'mitra' => $w->mitra->name ?? 'Mitra',
                    'nominal' => $w->amount,
                    'bank' => $w->bank_name,
                    'norek' => $w->bank_account,
                    'tanggal' => $w->created_at->format('d M Y, H:i')
                ];
            })) }},

            prosesTransfer(id) {
                if(confirm('Pastikan Anda sudah mentransfer dana ke rekening yang dituju. Tandai selesai?')) {
                    this.pendingWithdrawals = this.pendingWithdrawals.filter(wd => wd.id !== id);
                }
            },

            formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    }
</script>
@endsection
