<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — WashRiders</title>
    <meta name="description" content="{{ Str::limit(strip_tags($article->content), 160) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">

    {{-- NAVBAR (shared component) --}}
    @include('components.navbar')

    {{-- ============================================================
         ARTICLE CONTENT
         ============================================================ --}}
    <main class="pt-28 pb-16 md:pt-36 md:pb-24">
        <div class="max-w-3xl mx-auto px-5 sm:px-8">

            {{-- Back Button --}}
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600 hover:text-brand-700 mb-8 group transition-colors">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Kembali ke Artikel
            </a>

            {{-- Article Header --}}
            <article>
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="badge bg-brand-100 text-brand-700">Artikel</span>
                        <span class="text-sm text-slate-400">
                            {{ is_string($article->created_at) ? $article->created_at : $article->created_at->format('d M Y') }}
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4">
                        {{ $article->title }}
                    </h1>
                </div>

                {{-- Featured Image --}}
                @if (!empty($article->image))
                <div class="rounded-2xl overflow-hidden mb-10 shadow-lg">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-auto object-cover max-h-[420px]" loading="eager">
                </div>
                @endif

                {{-- Article Body --}}
                <div class="prose prose-lg prose-slate max-w-none
                            prose-headings:font-bold prose-headings:text-slate-900
                            prose-p:text-slate-600 prose-p:leading-relaxed
                            prose-a:text-brand-600 prose-a:no-underline hover:prose-a:underline
                            prose-img:rounded-xl prose-img:shadow-md">
                    <div class="text-base sm:text-lg text-slate-600 leading-relaxed whitespace-pre-line">{{ $article->content }}</div>
                </div>

                {{-- Share / CTA --}}
                <div class="mt-12 pt-8 border-t border-slate-100">
                    <div class="card p-8 text-center bg-gradient-to-br from-brand-50 to-teal-50 border-brand-100">
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Butuh Layanan Laundry?</h3>
                        <p class="text-slate-500 mb-6">Pesan layanan WashRiders sekarang dan nikmati kemudahan laundry tanpa keluar rumah.</p>
                        <a href="{{ route('login') }}" class="btn-primary">
                            Mulai Pesan Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

        </div>
    </main>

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
