@extends('layouts.dashboard')
@section('title', 'Drop Point')

@section('content')
<!-- CONTENT -->
        <div class="flex-1 flex flex-col md:flex-row h-full overflow-hidden bg-slate-50" x-data="{ activeBranch: 1 }">
            
            <!-- Bagian Kiri: List Cabang -->
            <div class="w-full md:w-[360px] bg-white border-r border-slate-200 flex flex-col h-full overflow-hidden shrink-0">
                <div class="p-6 border-b border-slate-100 shrink-0">
                    <h1 class="text-xl font-extrabold text-slate-800 mb-2">Find Drop Point</h1>
                    <p class="text-sm text-slate-500">Pilih mitra laundry terdekat dari lokasi Anda.</p>
                </div>
                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <!-- Card Cabang 1 -->
                    <button @click="activeBranch = 1" 
                            :class="activeBranch === 1 ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/30 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'" 
                            class="w-full text-left p-4 rounded-2xl border transition-all duration-200">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-slate-800 text-sm">WashRiders Kertajaya</h3>
                            <span class="text-xs font-bold text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full shrink-0">1.5 km</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Jl. Kertajaya Indah No. 45, Surabaya</p>
                    </button>
                    
                    <!-- Card Cabang 2 -->
                    <button @click="activeBranch = 2" 
                            :class="activeBranch === 2 ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/30 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'" 
                            class="w-full text-left p-4 rounded-2xl border transition-all duration-200">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-slate-800 text-sm">WashRiders Pucang</h3>
                            <span class="text-xs font-bold text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full shrink-0">3.0 km</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Jl. Pucang Anom No. 12, Surabaya</p>
                    </button>
                </div>
            </div>

            <!-- Bagian Kanan: Maps Placeholder -->
            <div class="flex-1 bg-slate-100 relative h-64 md:h-full flex items-center justify-center overflow-hidden">
                <!-- Overlay tekstur peta bohongan -->
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                
                <div class="text-center z-10 p-8 bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl border border-white/50 transition-all transform duration-500 min-w-[260px]" :key="activeBranch" x-transition:enter="scale-90 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                    <div class="w-20 h-20 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-5 text-4xl shadow-inner animate-bounce">📍</div>
                    <h2 class="text-xl font-extrabold text-slate-800 mb-1" x-text="activeBranch === 1 ? 'WashRiders Kertajaya' : 'WashRiders Pucang'"></h2>
                    <p class="text-sm text-slate-500 font-medium">Simulasi lokasi Maps</p>
                    <button class="mt-6 px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm transition-colors shadow-md w-full">Pilih Cabang Ini</button>
                </div>
            </div>
        </div>

@endsection
