<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Berita — WashRiders</title>
    <meta name="description" content="Baca artikel terbaru seputar tips laundry, perawatan pakaian, dan informasi menarik dari WashRiders.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">

    {{-- NAVBAR (shared component) --}}
    @include('components.navbar')

    {{-- ============================================================
         HERO BANNER
         ============================================================ --}}
    <section class="pt-28 pb-12 md:pt-36 md:pb-16 bg-gradient-to-br from-brand-50 via-white to-teal-50">
        <div class="section-container text-center">
            <div class="badge bg-brand-100 text-brand-700 mb-4 mx-auto">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                Artikel & Berita
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
                Tips & Info <span class="bg-gradient-to-r from-brand-600 to-brand-400 bg-clip-text text-transparent">Laundry</span>
            </h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto leading-relaxed">
                Temukan artikel terbaru seputar tips perawatan pakaian, panduan laundry profesional, dan informasi menarik dari WashRiders.
            </p>
        </div>
    </section>

    {{-- ============================================================
         ARTICLE GRID
         ============================================================ --}}
    <section class="py-12 md:py-20">
        <div class="section-container">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
                @foreach ($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="card card-hover group block overflow-hidden" id="article-{{ $article->slug }}">
                    {{-- Thumbnail --}}
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        @if (!empty($article->image))
                            <img src="{{ $article->image }}" alt="{{ $article->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center">
                                <svg class="w-12 h-12 text-brand-400" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="p-5">
                        <p class="text-xs text-slate-400 mb-2 font-medium">
                            {{ is_string($article->created_at) ? $article->created_at : $article->created_at->format('d M Y') }}
                        </p>
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug group-hover:text-brand-600 transition-colors line-clamp-2">
                            {{ $article->title }}
                        </h3>
                        <p class="text-sm text-slate-500 leading-relaxed line-clamp-3">
                            {{ is_object($article) && method_exists($article, 'getExcerptAttribute') ? $article->excerpt : Str::limit(strip_tags($article->content), 150) }}
                        </p>
                        <div class="mt-4 flex items-center gap-1.5 text-sm font-semibold text-brand-600">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FOOTER (shared component) --}}
    @include('components.footer')

    {{-- Navbar scroll + mobile menu script --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var navbar = document.getElementById('navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                navbar.classList.add('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
            } else {
                navbar.classList.remove('bg-white/90', 'backdrop-blur-xl', 'shadow-sm', 'border-b', 'border-slate-100');
            }
        });
        // Trigger scroll check on load (for pages that start scrolled)
        window.dispatchEvent(new Event('scroll'));

        var menuBtn = document.getElementById('mobileMenuBtn');
        var mobileMenu = document.getElementById('mobileMenu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', function() { mobileMenu.classList.toggle('hidden'); });
            mobileMenu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() { mobileMenu.classList.add('hidden'); });
            });
        }
    });
    </script>

</body>
</html>
