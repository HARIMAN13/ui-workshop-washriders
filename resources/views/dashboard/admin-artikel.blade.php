@extends('layouts.dashboard')
@section('title', 'Artikel & Berita CMS')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminArtikel()">
    <div class="max-w-7xl mx-auto space-y-6">

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl font-bold mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl font-bold mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Content Management System</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Tulis artikel, berita, atau promo yang akan tampil di halaman utama (Landing Page) pelanggan.</p>
            </div>
            
            <button @click="showModal = true" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Tulis Artikel Baru
            </button>
        </div>

        <!-- DAFTAR ARTIKEL -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $artikel)
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden group hover:shadow-md transition-shadow flex flex-col">
                    <!-- Image Thumbnail -->
                    <div class="h-48 relative overflow-hidden bg-slate-200">
                        <img src="{{ $artikel->image ?? 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=600&q=80' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                        <span class="absolute bottom-4 left-4 bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase">ARTIKEL</span>
                    </div>

                    <!-- Content -->
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-extrabold text-slate-800 line-clamp-2">{{ $artikel->title }}</h3>
                        <p class="text-xs font-medium text-slate-500 mt-2 mb-4 line-clamp-3">{{ $artikel->excerpt }}</p>
                        
                        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-xs">👨‍💼</div>
                                <span class="text-[10px] font-bold text-slate-400">{{ $artikel->created_at->format('d M Y') }}</span>
                            </div>
                            
                            <div class="flex gap-2">
                                <form action="{{ route('admin.articles.destroy', $artikel->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini? Artikel akan hilang dari Landing Page.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-slate-500 py-10">Belum ada artikel.</div>
            @endforelse
        </div>

    </div>

    <!-- MODAL TULIS ARTIKEL -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center px-4 py-8" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl max-h-full flex flex-col relative z-10 overflow-hidden transform transition-all" @click.stop>
            <form action="{{ route('admin.articles.store') }}" method="POST" class="flex flex-col h-full max-h-[85vh]">
                @csrf
                <input type="hidden" name="status" value="published">
                
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                    <h2 class="font-extrabold text-slate-800 text-lg">Tulis Artikel / Berita Baru</h2>
                    <button type="button" @click="showModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <div class="p-6 overflow-y-auto space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Artikel</label>
                        <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold text-slate-800" placeholder="Ketik judul yang menarik perhatian...">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                            <select class="w-full border border-slate-200 bg-white rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                <option value="promo">Promo & Diskon</option>
                                <option value="tips">Tips & Trik Cucian</option>
                                <option value="berita">Berita WashRiders</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Thumbnail Gambar URL</label>
                            <input type="url" name="image" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="https://contoh.com/gambar.jpg">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Konten / Isi Artikel</label>
                        <div class="border border-slate-200 rounded-xl overflow-hidden flex flex-col h-64">
                            <textarea name="content" required class="w-full h-full p-4 text-sm focus:outline-none resize-none" placeholder="Tuliskan isi berita di sini..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-100 bg-white shrink-0">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md shadow-blue-500/20 active:scale-[0.98]">
                        Publish Artikel Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function adminArtikel() {
        return {
            showModal: false
        }
    }
</script>
@endsection
