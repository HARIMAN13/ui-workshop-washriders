@extends('layouts.dashboard')
@section('title', 'Beranda Global (Admin)')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminDashboard()">
    <div class="max-w-7xl mx-auto space-y-8">

        <!-- HEADER BANNER (PREMIUM CONTROL ROOM VIBE) -->
        <div class="relative bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-[2rem] overflow-hidden shadow-2xl border border-slate-700/50 flex flex-col md:flex-row items-center min-h-[160px] md:min-h-[200px] group">
            
            <!-- Tech Pattern Background -->
            <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTAgMGg0MHY0MEgweiIgZmlsbD0ibm9uZSIvPjxjaXJjbGUgY3g9IjIwIiBjeT0iMjAiIHI9IjEiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
                <div class="absolute top-[-50%] right-[-10%] w-[300px] md:w-[500px] h-[300px] md:h-[500px] bg-indigo-500/30 blur-[80px] md:blur-[100px] rounded-full"></div>
            </div>

            <!-- Left Content -->
            <div class="relative z-20 w-full md:w-3/5 p-6 md:p-10 text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-3 md:px-4 py-1 md:py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/30 backdrop-blur-md mb-3 md:mb-6">
                    <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-indigo-200 text-[8px] sm:text-xs font-black tracking-widest uppercase">System Online</span>
                </div>
                
                <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight drop-shadow-lg mb-1 md:mb-2">
                    Mata <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-sky-400">Elang</span>
                </h1>
                <p class="text-slate-400 text-[10px] sm:text-sm md:text-base mb-4 md:mb-6 font-medium max-w-md mx-auto md:mx-0">
                    Pusat komando global WashRiders. Pantau seluruh pergerakan bisnis secara real-time.
                </p>

                <!-- Filter Pills -->
                <div class="flex items-center justify-center md:justify-start gap-1 md:gap-2">
                    <div class="bg-slate-900/50 backdrop-blur-md border border-slate-700 rounded-lg md:rounded-xl p-1 shadow-inner flex items-center">
                        <button @click="periode = 'hari_ini'" :class="periode === 'hari_ini' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'" class="px-2 md:px-4 py-1 md:py-2 text-[9px] sm:text-xs font-bold rounded-md md:rounded-lg transition-all duration-300">Hari Ini</button>
                        <button @click="periode = 'minggu_ini'" :class="periode === 'minggu_ini' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'" class="px-2 md:px-4 py-1 md:py-2 text-[9px] sm:text-xs font-bold rounded-md md:rounded-lg transition-all duration-300">Minggu Ini</button>
                        <button @click="periode = 'bulan_ini'" :class="periode === 'bulan_ini' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'" class="px-2 md:px-4 py-1 md:py-2 text-[9px] sm:text-xs font-bold rounded-md md:rounded-lg transition-all duration-300">Bulan Ini</button>
                    </div>
                </div>
            </div>

            <!-- Right Content (Visual/Buttons) -->
            <div class="relative z-20 w-full md:w-2/5 p-4 md:p-6 flex flex-col items-center md:items-end justify-center md:pr-10">
                @if(in_array(Auth::id(), [1, 2, 3, 4]))
                <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-700/50 rounded-xl md:rounded-2xl p-3 md:p-4 w-full max-w-[200px] md:max-w-[250px] transform md:group-hover:scale-105 transition-transform duration-500 shadow-2xl">
                    <p class="text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center mb-2 md:mb-3">Simulation Mode</p>
                    @if(session('dummy_active'))
                        <form action="{{ route('dummy.stop') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white shadow-lg shadow-rose-500/30 text-[10px] md:text-xs font-black py-2 md:py-3 px-3 md:px-4 rounded-lg md:rounded-xl transition-all flex items-center justify-center gap-1.5 md:gap-2 group-hover:-translate-y-1">
                                <div class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-white animate-pulse"></div> Stop Dummy
                            </button>
                        </form>
                    @else
                        <form action="{{ route('dummy.start') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-sky-500 hover:from-indigo-400 hover:to-sky-400 text-white shadow-lg shadow-indigo-500/30 text-[10px] md:text-xs font-black py-2 md:py-3 px-3 md:px-4 rounded-lg md:rounded-xl transition-all flex items-center justify-center gap-1.5 md:gap-2 group-hover:-translate-y-1">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Mulai Dummy
                            </button>
                        </form>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <!-- STATISTIK UTAMA (METRICS) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 relative z-10">
            <!-- Omzet -->
            <div class="col-span-2 lg:col-span-1 bg-gradient-to-br from-indigo-500 via-indigo-600 to-violet-700 rounded-2xl md:rounded-3xl p-4 md:p-6 shadow-xl shadow-indigo-500/20 text-white relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 md:w-32 h-24 md:h-32 bg-white/10 rounded-full blur-xl md:blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[9px] md:text-[10px] font-bold text-indigo-200 uppercase tracking-widest mb-1">Total Omzet Global</p>
                        <h3 class="text-xl sm:text-2xl md:text-3xl font-black drop-shadow-md" x-text="formatRupiah(stats[periode].omzet)"></h3>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-white/20 rounded-lg sm:rounded-xl md:rounded-2xl flex items-center justify-center backdrop-blur-md border border-white/20 shadow-inner">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-3 md:mt-6 flex items-center gap-1.5 text-[9px] md:text-xs font-bold text-emerald-300 bg-black/20 w-fit px-2 py-1 md:px-2.5 md:py-1.5 rounded-md md:rounded-lg border border-white/10 backdrop-blur-sm">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span x-text="stats[periode].growthOmzet + '% dari lalu'"></span>
                </div>
            </div>

            <!-- Pesanan -->
            <div class="bg-white rounded-2xl md:rounded-3xl p-4 md:p-6 shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 md:w-24 h-20 md:h-24 bg-sky-50 rounded-full blur-xl md:blur-2xl group-hover:bg-sky-100 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Transaksi</p>
                        <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-slate-800" x-text="stats[periode].transaksi"></h3>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-sky-50 rounded-lg sm:rounded-xl md:rounded-2xl flex items-center justify-center text-sky-500 border border-sky-100 shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Mitra Aktif -->
            <div class="bg-white rounded-2xl md:rounded-3xl p-4 md:p-6 shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 md:w-24 h-20 md:h-24 bg-amber-50 rounded-full blur-xl md:blur-2xl group-hover:bg-amber-100 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Mitra Cabang</p>
                        <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-slate-800" x-text="stats.mitra"></h3>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-amber-50 rounded-lg sm:rounded-xl md:rounded-2xl flex items-center justify-center text-amber-500 border border-amber-100 shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Kurir Aktif -->
            <div class="bg-white rounded-2xl md:rounded-3xl p-4 md:p-6 shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 md:w-24 h-20 md:h-24 bg-emerald-50 rounded-full blur-xl md:blur-2xl group-hover:bg-emerald-100 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kurir Aktif</p>
                        <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-slate-800" x-text="stats.kurir"></h3>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-emerald-50 rounded-lg sm:rounded-xl md:rounded-2xl flex items-center justify-center text-emerald-500 border border-emerald-100 shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 relative z-10">
            
            <!-- GRAFIK & AKTIVITAS -->
            <div class="xl:col-span-2 space-y-6">
                <!-- Grafik Area -->
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 p-6 md:p-8 h-80 sm:h-96 flex flex-col relative overflow-hidden">
                    <div class="flex justify-between items-center mb-6 md:mb-8 relative z-10">
                        <div>
                            <h2 class="text-lg md:text-xl font-black text-slate-800">Tren Pertumbuhan</h2>
                            <p class="text-xs text-slate-400 font-bold mt-1">Omzet vs Waktu</p>
                        </div>
                        <span class="bg-indigo-50 text-indigo-600 border border-indigo-100 px-3 py-1 md:px-4 md:py-1.5 text-[10px] md:text-xs font-bold rounded-xl uppercase tracking-wider" x-text="periode.replace('_', ' ')"></span>
                    </div>
                    
                    <!-- Dummy Chart Bars -->
                    <div class="flex-1 flex items-end gap-2 sm:gap-4 md:gap-6 px-2 relative z-10">
                        <template x-for="bar in chartData[periode]">
                            <div class="flex-1 flex flex-col justify-end group h-full relative cursor-pointer">
                                <!-- Bar -->
                                <div class="relative w-full bg-gradient-to-t from-indigo-100 to-sky-100 rounded-t-xl transition-all duration-500 group-hover:from-indigo-500 group-hover:to-sky-400 group-hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] z-10" :style="`height: ${bar.height}%`">
                                    <!-- Tooltip -->
                                    <div class="absolute -top-12 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[10px] sm:text-xs font-bold px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap shadow-xl z-50">
                                        <span x-text="formatRupiah(bar.value)"></span>
                                        <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 border-4 border-transparent border-t-slate-900"></div>
                                    </div>
                                </div>
                                <p class="text-[8px] sm:text-[10px] font-bold text-slate-400 text-center mt-3 uppercase tracking-wider" x-text="bar.label"></p>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Background Grid -->
                    <div class="absolute inset-0 pt-24 pb-14 px-8 flex flex-col justify-between pointer-events-none opacity-40">
                        <div class="border-b border-dashed border-slate-300"></div>
                        <div class="border-b border-dashed border-slate-300"></div>
                        <div class="border-b border-dashed border-slate-300"></div>
                        <div class="border-b border-dashed border-slate-300"></div>
                    </div>
                </div>

                <!-- Live Stream Feed -->
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 overflow-hidden">
                    <div class="p-6 md:p-8 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="relative flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </div>
                            <h2 class="text-base md:text-lg font-black text-slate-800 tracking-wide">Live Activity</h2>
                        </div>
                    </div>
                    <div class="p-6 md:p-8 space-y-6 max-h-80 overflow-y-auto custom-scrollbar">
                        <template x-for="activity in activities">
                            <div class="flex gap-4 md:gap-5 group hover:bg-slate-50 p-2 -m-2 rounded-2xl transition-colors">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-sm border border-white" :class="activity.color">
                                    <span class="text-base md:text-lg" x-text="activity.icon"></span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs md:text-sm text-slate-600 font-medium leading-relaxed">
                                        <span class="font-bold text-slate-900" x-text="activity.user"></span> 
                                        <span x-text="activity.action"></span>
                                    </p>
                                    <p class="text-[10px] md:text-xs text-slate-400 font-bold mt-1 uppercase tracking-widest" x-text="activity.time"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- LEADERBOARD (RANKING) -->
            <div class="space-y-6">
                <!-- Ranking Mitra -->
                <div class="bg-gradient-to-b from-amber-50 to-white rounded-[2rem] shadow-sm border border-amber-100/50 overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-200/30 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="p-6 border-b border-amber-100/50 relative z-10">
                        <h2 class="text-base font-black text-amber-900 flex items-center gap-2">
                            <span class="text-xl">🏆</span> Top Mitra
                        </h2>
                    </div>
                    <div class="p-3 relative z-10">
                        <template x-for="(mitra, index) in topMitra">
                            <div class="flex items-center justify-between p-3 mb-2 hover:bg-white rounded-2xl transition-all shadow-sm border border-transparent hover:border-amber-100 group">
                                <div class="flex items-center gap-4">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-xs md:text-sm shadow-sm" 
                                         :class="index === 0 ? 'bg-gradient-to-br from-amber-300 to-orange-400 text-white' : (index === 1 ? 'bg-gradient-to-br from-slate-200 to-slate-400 text-white' : 'bg-gradient-to-br from-orange-200 to-orange-300 text-white')">
                                        #<span x-text="index + 1"></span>
                                    </div>
                                    <div>
                                        <p class="text-xs md:text-sm font-black text-slate-800" x-text="mitra.name"></p>
                                        <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5" x-text="mitra.city"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs md:text-sm font-black text-emerald-600" x-text="formatRupiah(mitra.omzet)"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Ranking Kurir -->
                <div class="bg-gradient-to-b from-sky-50 to-white rounded-[2rem] shadow-sm border border-sky-100/50 overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-sky-200/30 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="p-6 border-b border-sky-100/50 relative z-10">
                        <h2 class="text-base font-black text-sky-900 flex items-center gap-2">
                            <span class="text-xl">🏍️</span> Top Kurir
                        </h2>
                    </div>
                    <div class="p-3 relative z-10">
                        <template x-for="(kurir, index) in topKurir">
                            <div class="flex items-center justify-between p-3 mb-2 hover:bg-white rounded-2xl transition-all shadow-sm border border-transparent hover:border-sky-100 group">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img :src="`https://ui-avatars.com/api/?name=${kurir.name}&background=random&color=fff`" class="w-10 h-10 rounded-xl shadow-md border-2 border-white">
                                        <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full flex items-center justify-center font-black text-[8px] text-white shadow-sm border border-white"
                                            :class="index === 0 ? 'bg-amber-400' : (index === 1 ? 'bg-slate-400' : (index === 2 ? 'bg-orange-400' : 'bg-slate-800'))">
                                            <span x-text="index+1"></span>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs md:text-sm font-black text-slate-800" x-text="kurir.name"></p>
                                        <p class="text-[9px] md:text-[10px] font-bold text-amber-500 flex items-center gap-1 mt-0.5 tracking-wider">
                                            <span>⭐</span> <span x-text="kurir.rating"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] md:text-xs font-black text-slate-600 bg-slate-100 px-2 py-1 rounded-lg"><span x-text="kurir.trip"></span> Trips</p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function adminDashboard() {
        return {
            periode: 'bulan_ini', // hari_ini, minggu_ini, bulan_ini
            
            // Stats Data
            stats: {!! $isDummy ? json_encode([
                'mitra' => 12,
                'kurir' => 48,
                'hari_ini' => ['omzet' => 2450000, 'transaksi' => 32, 'growthOmzet' => 5],
                'minggu_ini' => ['omzet' => 18750000, 'transaksi' => 245, 'growthOmzet' => 12],
                'bulan_ini' => ['omzet' => 84500000, 'transaksi' => 1120, 'growthOmzet' => 28],
            ]) : json_encode($realStats) !!},

            // Dummy Chart
            chartData: {
                hari_ini: [
                    { label: '08:00', height: 20, value: 300000 },
                    { label: '10:00', height: 45, value: 650000 },
                    { label: '12:00', height: 80, value: 1200000 },
                    { label: '14:00', height: 55, value: 800000 },
                    { label: '16:00', height: 30, value: 450000 },
                    { label: '18:00', height: 70, value: 1050000 },
                ],
                minggu_ini: [
                    { label: 'Sen', height: 40, value: 2500000 },
                    { label: 'Sel', height: 35, value: 2200000 },
                    { label: 'Rab', height: 50, value: 3100000 },
                    { label: 'Kam', height: 45, value: 2800000 },
                    { label: 'Jum', height: 70, value: 4500000 },
                    { label: 'Sab', height: 90, value: 5800000 },
                    { label: 'Min', height: 85, value: 5500000 },
                ],
                bulan_ini: [
                    { label: 'Minggu 1', height: 60, value: 18000000 },
                    { label: 'Minggu 2', height: 75, value: 22500000 },
                    { label: 'Minggu 3', height: 85, value: 25500000 },
                    { label: 'Minggu 4', height: 95, value: 28500000 },
                ]
            },

            // Leaderboard Mitra
            topMitra: {!! $isDummy ? json_encode([
                ['name' => 'WashClean Pusat', 'city' => 'Surabaya Timur', 'omzet' => 32500000],
                ['name' => 'KlinKlin Sidoarjo', 'city' => 'Sidoarjo', 'omzet' => 28400000],
                ['name' => 'WashRiders Barat', 'city' => 'Surabaya Barat', 'omzet' => 23600000],
            ]) : json_encode($realStats['topMitra'] ?? []) !!},

            // Leaderboard Kurir
            topKurir: {!! $isDummy ? json_encode([
                ['name' => 'Budi Santoso', 'rating' => '4.9', 'trip' => 142],
                ['name' => 'Agus Pratama', 'rating' => '4.8', 'trip' => 138],
                ['name' => 'Rina Melati', 'rating' => '4.9', 'trip' => 125],
                ['name' => 'Dimas Anggara', 'rating' => '4.7', 'trip' => 110],
            ]) : json_encode($realStats['topKurir'] ?? []) !!},

            // Dummy Live Activities
            activities: [
                { icon: '💰', color: 'bg-emerald-100 text-emerald-600', user: 'WashClean Pusat', action: 'menerima pesanan baru Rp 45.000', time: '1 menit yang lalu' },
                { icon: '🛵', color: 'bg-blue-100 text-blue-600', user: 'Budi Santoso', action: 'telah menyelesaikan pengantaran (#00045)', time: '3 menit yang lalu' },
                { icon: '⭐', color: 'bg-amber-100 text-amber-600', user: 'Customer (Diana)', action: 'memberikan rating 5 bintang', time: '10 menit yang lalu' },
                { icon: '🏪', color: 'bg-indigo-100 text-indigo-600', user: 'Mitra Sidoarjo', action: 'membuka toko', time: '35 menit yang lalu' },
                { icon: '❌', color: 'bg-red-100 text-red-600', user: 'Customer (Anton)', action: 'membatalkan pesanan (#00046)', time: '1 jam yang lalu' },
            ],

            formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    }
</script>
@endsection
