@extends('layouts.dashboard')
@section('title', 'Radar Kurir')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-hidden flex flex-col h-full">
    <div class="max-w-7xl mx-auto w-full flex flex-col h-full">

        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shrink-0">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800 flex items-center gap-2">
                    <svg class="w-8 h-8 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Radar Live Tracking
                </h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Pantau pergerakan kurir yang sedang aktif di lapangan secara real-time.</p>
            </div>
            
            <div class="flex items-center gap-3 bg-white px-4 py-2.5 rounded-2xl shadow-sm border border-slate-100">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                <span class="text-xs font-bold text-slate-700">Radar Aktif & Tersinkronisasi</span>
            </div>
        </div>

        <div class="flex-1 bg-slate-800 rounded-3xl shadow-lg border border-slate-700 relative overflow-hidden flex min-h-[400px]">
            
            <!-- Map Simulation Overlay (Since it's a prototype) -->
            <div class="absolute inset-0 bg-[#0f172a] opacity-90 z-0">
                <!-- Grid background -->
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.1) 1px, transparent 0); background-size: 32px 32px;"></div>
                <!-- Radar Circle Sweep animation -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-[800px] h-[800px] border border-teal-500/20 rounded-full flex items-center justify-center">
                        <div class="w-[600px] h-[600px] border border-teal-500/30 rounded-full flex items-center justify-center">
                            <div class="w-[400px] h-[400px] border border-teal-500/40 rounded-full flex items-center justify-center relative">
                                <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-teal-500/0 via-teal-500/10 to-teal-500/50" style="animation: spin 4s linear infinite;"></div>
                                <!-- Cabang Pin -->
                                <div class="w-6 h-6 rounded-full bg-teal-500 shadow-[0_0_15px_rgba(20,184,166,0.8)] border-2 border-white z-10 flex items-center justify-center">
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simulated Courier Markers -->
            @foreach($kurirList as $index => $k)
                @php
                    // Random positions for simulation based on index
                    $top = rand(15, 85);
                    $left = rand(15, 85);
                    $delay = $index * 0.5;
                @endphp
                <div class="absolute z-10 group cursor-pointer" style="top: {{ $top }}%; left: {{ $left }}%;">
                    <!-- Marker -->
                    <div class="relative flex items-center justify-center" style="animation: float 3s ease-in-out infinite; animation-delay: {{ $delay }}s;">
                        <span class="absolute inline-flex h-8 w-8 rounded-full bg-sky-400 opacity-20 group-hover:animate-ping"></span>
                        <div class="w-8 h-8 rounded-full bg-sky-500 border-2 border-white shadow-lg flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </div>
                    </div>
                    
                    <!-- Tooltip Card -->
                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-48 bg-white rounded-xl shadow-xl border border-slate-100 p-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-20">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs">
                                {{ substr($k->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $k->name }}</p>
                                <p class="text-[10px] text-slate-500">{{ $k->phone ?? '-' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('chat') }}" class="block w-full bg-teal-50 hover:bg-teal-100 text-teal-700 text-center text-xs font-bold py-1.5 rounded-lg transition-colors">Kirim Pesan</a>
                        
                        <!-- Tooltip Arrow -->
                        <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white border-b border-r border-slate-100 transform rotate-45"></div>
                    </div>
                </div>
            @endforeach

            <!-- Side Panel (List) -->
            <div class="relative z-20 w-80 bg-slate-900/80 backdrop-blur-md border-l border-slate-700 h-full ml-auto flex flex-col shrink-0 text-white">
                <div class="p-5 border-b border-slate-700/50">
                    <h3 class="font-bold text-lg">Kurir di Lapangan</h3>
                    <p class="text-xs text-slate-400 mt-1">Status dan tugas saat ini</p>
                </div>
                
                <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar">
                    @forelse($kurirList as $k)
                        <div class="bg-slate-800/80 border border-slate-600 rounded-xl p-4 hover:border-sky-500 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <p class="font-bold text-sm">{{ $k->name }}</p>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sky-500/20 text-sky-400 border border-sky-500/30">
                                    Otw
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Update 2 menit lalu
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            <p class="text-sm font-medium text-slate-500">Tidak ada kurir yang aktif di lapangan saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }
</style>
@endsection
