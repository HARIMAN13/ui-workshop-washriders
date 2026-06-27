@extends('layouts.dashboard')
@section('title', 'Daftar Kurir (Cabang)')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto">
    <div class="max-w-5xl mx-auto">

        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-black text-slate-800">Monitoring Kurir Cabang</h1>
            <p class="text-sm md:text-base font-medium text-slate-500 mt-2">Pantau status kehadiran dan ketersediaan kurir yang bertugas di area cabang Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Total Kurir</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $kurirList->count() }} <span class="text-sm font-medium text-slate-400">orang</span></p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 flex items-center gap-4 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-emerald-400/20 rounded-full blur-xl"></div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center relative z-10">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                </div>
                <div class="relative z-10">
                    <p class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Sedang Online</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $kurirList->where('is_working', true)->count() }} <span class="text-sm font-medium text-slate-400">standby</span></p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center">
                    <span class="relative flex h-3 w-3">
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-slate-300"></span>
                    </span>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Offline (Istirahat)</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $kurirList->where('is_working', false)->count() }} <span class="text-sm font-medium text-slate-400">orang</span></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h2 class="text-base font-extrabold text-slate-900">Daftar Kurir Terdaftar</h2>
                <span class="text-xs font-medium text-slate-500">*Hak akses blokir/hapus dikelola oleh Admin.</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-xs text-slate-400 uppercase tracking-wider font-bold">
                            <th class="py-4 px-6 border-b border-slate-100">Nama Kurir</th>
                            <th class="py-4 px-6 border-b border-slate-100">Kontak</th>
                            <th class="py-4 px-6 border-b border-slate-100">Status Kehadiran</th>
                            <th class="py-4 px-6 border-b border-slate-100">Status Akun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($kurirList as $k)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm">
                                            {{ substr($k->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $k->name }}</p>
                                            <p class="text-xs text-slate-500">Bergabung {{ $k->created_at->format('M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-600 text-sm">
                                    {{ $k->phone ?? 'Belum diset' }}
                                </td>
                                <td class="py-4 px-6">
                                    @if($k->is_working)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-50 text-slate-500 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Offline
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($k->is_active)
                                        <span class="text-xs font-bold text-teal-600">Terverifikasi (Aktif)</span>
                                    @else
                                        <span class="text-xs font-bold text-red-500">Diblokir / Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-6 text-center text-slate-400 font-medium text-sm">
                                    Belum ada kurir yang didaftarkan ke cabang Mitra ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
