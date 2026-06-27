@extends('layouts.dashboard')
@section('title', 'Rating Kinerja Kurir')

@section('content')
<div class="p-6 w-full pb-24 h-[calc(100vh-64px)] overflow-y-auto">
    <!-- Header Page -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Rating Kinerja</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Ulasan dari pelanggan atas kinerja Anda</p>
        </div>
    </div>

    <!-- Rating Summary Card -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center gap-8 mb-8 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-amber-50 rounded-full blur-3xl"></div>
        <div class="flex flex-col items-center justify-center shrink-0">
            <h2 class="text-5xl font-black text-slate-800 tracking-tighter">{{ number_format($averageRating, 1) }}</h2>
            <div class="flex items-center gap-1 text-amber-400 mt-2 mb-1">
                @for($i=1; $i<=5; $i++)
                    <svg class="w-6 h-6 {{ $i <= round($averageRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                @endfor
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $ratings->count() }} Ulasan</p>
        </div>
        
        <div class="flex-1 w-full relative z-10">
            <!-- Progress bars for each star level (Mock data for visual) -->
            @foreach([5,4,3,2,1] as $star)
                @php 
                    $count = $ratings->where('bintang', $star)->count();
                    $percentage = $ratings->count() > 0 ? ($count / $ratings->count()) * 100 : 0;
                @endphp
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-4 text-sm font-bold text-slate-500">{{ $star }}</span>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-400 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <span class="w-8 text-xs font-bold text-slate-400 text-right">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Review List -->
    <h3 class="text-base font-black text-slate-800 mb-4">Ulasan Pelanggan</h3>
    <div class="space-y-4">
        @forelse($ratings as $rating)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 font-bold flex items-center justify-center shrink-0">
                            {{ substr($rating->customer->name ?? '?', 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $rating->customer->name ?? 'Pelanggan' }}</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $rating->created_at->format('d M Y, H:i') }} • Pesanan #{{ str_pad($rating->order_id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-0.5 text-amber-400 bg-amber-50 px-2 py-1 rounded-md border border-amber-100">
                        <span class="text-xs font-black mr-1 text-amber-700">{{ $rating->bintang }}.0</span>
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                </div>
                <p class="text-sm text-slate-600 bg-slate-50 p-4 rounded-xl border border-slate-100">"{{ $rating->ulasan ?? 'Tidak ada komentar tertulis.' }}"</p>
            </div>
        @empty
            <div class="text-center p-10 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl">
                <div class="w-16 h-16 mx-auto bg-slate-200 rounded-full flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                </div>
                <p class="text-sm font-bold text-slate-500">Belum ada rating yang masuk.</p>
                <p class="text-xs text-slate-400 mt-1">Selesaikan pesanan dengan baik untuk mendapatkan rating pertamamu!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
