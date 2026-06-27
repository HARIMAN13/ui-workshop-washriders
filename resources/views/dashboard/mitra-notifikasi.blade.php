@extends('layouts.dashboard')
@section('title', 'Notifikasi Mitra')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Pusat Notifikasi</h1>
                <p class="text-sm font-medium text-slate-500 mt-2">Pantau pesanan masuk, chat baru, dan pembaruan sistem toko Anda.</p>
            </div>
            <form action="{{ route('mitra.notifikasi.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm font-bold text-teal-600 bg-teal-50 hover:bg-teal-100 px-4 py-2 rounded-xl transition-colors">Tandai Semua Dibaca</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="divide-y divide-slate-100">
                @forelse($notifications as $notif)
                    @php
                        $iconBg = 'bg-slate-100';
                        $iconColor = 'text-slate-500';
                        $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>';
                        
                        $type = $notif->data['type'] ?? 'system';
                        if ($type === 'order') {
                            $iconBg = 'bg-indigo-50';
                            $iconColor = 'text-indigo-500';
                            $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>';
                        } elseif ($type === 'chat') {
                            $iconBg = 'bg-emerald-50';
                            $iconColor = 'text-emerald-500';
                            $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>';
                        } elseif ($type === 'system') {
                            $iconBg = 'bg-rose-50';
                            $iconColor = 'text-rose-500';
                            $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>';
                        }

                        $url = $notif->data['url'] ?? ($type === 'chat' ? route('chat') : route('mitra.transaksi'));
                    @endphp

                    <a href="{{ $url }}" class="flex items-start gap-4 p-5 sm:p-6 hover:bg-slate-50 transition-colors {{ $notif->read_at ? 'opacity-70' : 'bg-slate-50/50' }}">
                        <div class="w-12 h-12 rounded-2xl {{ $iconBg }} {{ $iconColor }} flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $iconSvg !!}</svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row justify-between items-start mb-1">
                                <h3 class="text-sm font-black text-slate-800 truncate">{{ $notif->data['title'] ?? 'Pemberitahuan' }}</h3>
                                <span class="text-[10px] font-bold text-slate-400 mt-1 sm:mt-0 whitespace-nowrap">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs font-medium text-slate-600 line-clamp-2 leading-relaxed">{{ $notif->data['message'] ?? '' }}</p>
                        </div>
                        @if(!$notif->read_at)
                            <div class="w-2.5 h-2.5 rounded-full bg-teal-500 shrink-0 mt-1.5 shadow-[0_0_8px_rgba(20,184,166,0.5)]"></div>
                        @endif
                    </a>
                @empty
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <p class="text-base font-bold text-slate-500">Tidak ada notifikasi baru</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
