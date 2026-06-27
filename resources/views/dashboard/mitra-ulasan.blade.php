@extends('layouts.dashboard')
@section('title', 'Ulasan Pelanggan')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-4xl mx-auto">

        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-black text-slate-800">Ulasan & Penilaian Pelanggan</h1>
            <p class="text-sm md:text-base font-medium text-slate-500 mt-2">Masukan dari pelanggan adalah kunci untuk meningkatkan kualitas pelayanan cabang Anda.</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 mb-8 flex flex-col md:flex-row items-center gap-8 md:gap-12 relative overflow-hidden">
            <!-- Deco -->
            <div class="absolute right-0 top-0 w-64 h-64 bg-amber-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
            
            <div class="text-center shrink-0 relative z-10">
                <p class="text-6xl font-black text-slate-800">{{ number_format($averageRating, 1) }}</p>
                <div class="flex items-center justify-center gap-1 my-3 text-amber-400">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($averageRating))
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @else
                            <svg class="w-6 h-6 text-slate-200 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endif
                    @endfor
                </div>
                <p class="text-sm font-bold text-slate-500">Dari {{ $ratings->count() }} Ulasan</p>
            </div>

            <div class="flex-1 space-y-3 relative z-10 w-full">
                @php
                    $counts = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
                    foreach($ratings as $r) {
                        $counts[$r->bintang]++;
                    }
                    $total = max(1, $ratings->count());
                @endphp
                @for($i = 5; $i >= 1; $i--)
                    @php $pct = ($counts[$i] / $total) * 100; @endphp
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-slate-600 w-3">{{ $i }}</span>
                        <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-slate-500 w-8 text-right">{{ $counts[$i] }}</span>
                    </div>
                @endfor
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-black text-slate-800 mb-4 px-2">Daftar Komentar Pelanggan</h3>
            @forelse($ratings as $rating)
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex gap-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-lg shrink-0">
                        {{ substr($rating->customer->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2">
                            <h4 class="font-bold text-slate-800">{{ $rating->customer->name ?? 'Anonim' }}</h4>
                            <span class="text-xs font-medium text-slate-400">{{ $rating->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-1 text-amber-400 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating->bintang)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="w-4 h-4 text-slate-200 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endif
                            @endfor
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $rating->ulasan ?? 'Tidak ada komentar yang ditinggalkan.' }}</p>
                        
                        <div class="mt-4 flex items-center gap-2">
                            <span class="px-2 py-1 bg-slate-50 text-slate-500 rounded text-xs font-bold border border-slate-100">Order #{{ str_pad($rating->order_id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-3xl shadow-sm border border-slate-100">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    <p class="text-lg font-bold text-slate-700">Belum ada ulasan</p>
                    <p class="text-sm font-medium text-slate-500 mt-1">Selesaikan pesanan untuk mendapatkan ulasan pertama Anda.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
