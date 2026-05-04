{{--
    ============================================================
    PAGE: home.blade.php (Homepage)
    VERSION: v2.0.0 — 2026-05-04
    DESCRIPTION:
      - Redesigned homepage inspired by Tempo.co layout.
      - Hero section: main featured article (16:9 image, title
        below) + 4 secondary articles in a 2x2 card grid.
      - Sidebar: Terpopuler list with numbered ranking, separated
        from main content by a left border (lg:border-l).
      - Dynamic category sections: 1 featured article (left, 5 col)
        + compact list of 3 articles (right, 7 col) per category.
      - 'Lainnya' section: 3-column compact thumbnail+title list.
      - All sections use bg-white with border-t dividers.
        No bg-gray-50 gaps between sections.
    REVERT NOTES:
      To roll back to the previous homepage design, run:
        git checkout server -- resources/views/pages/home.blade.php
      Or check git log for the commit tagged 'v2.0.0-ui-refresh'
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Kabar Jogja - Portal Berita Terpercaya')

@section('content')

    {{-- HERO SECTION --}}
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">

                {{-- LEFT: Main + Secondary --}}
                <div class="lg:col-span-8 lg:pr-10">
                    @if($featuredArticles->count() > 0)
                        @php $mainArticle = $featuredArticles->first() @endphp

                        {{-- Main featured article --}}
                        <article class="group mb-8">
                            <a href="{{ route('article.show', $mainArticle->slug) }}" class="block">
                                <div class="overflow-hidden rounded-lg mb-5" style="aspect-ratio:16/9">
                                    @if($mainArticle->featured_image_url)
                                        <img src="{{ $mainArticle->featured_image_url }}"
                                             alt="{{ $mainArticle->title }}"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                             loading="eager">
                                    @else
                                        <div class="w-full h-full bg-gray-100"></div>
                                    @endif
                                </div>
                                <p class="text-xs font-black uppercase tracking-widest text-red-600 mb-2">
                                    {{ $mainArticle->category->name ?? 'Utama' }}
                                    <span class="text-gray-400 font-normal normal-case tracking-normal ml-1">• {{ $mainArticle->published_at->diffForHumans() }}</span>
                                </p>
                                <h1 class="text-2xl lg:text-3xl font-black text-gray-900 leading-tight mb-3 group-hover:text-blue-700 transition-colors">
                                    {{ $mainArticle->title }}
                                </h1>
                                @if($mainArticle->excerpt)
                                    <p class="text-base text-gray-500 leading-relaxed line-clamp-2">{{ $mainArticle->excerpt }}</p>
                                @endif
                            </a>
                        </article>

                        {{-- Secondary articles --}}
                        @if($featuredArticles->count() > 1)
                            <div class="border-t border-gray-100 pt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($featuredArticles->skip(1)->take(4) as $article)
                                    <article class="group">
                                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                                            <div class="overflow-hidden rounded-lg mb-3" style="aspect-ratio:16/10">
                                                @if($article->featured_image_url)
                                                    <img src="{{ $article->featured_image_url }}"
                                                         alt="{{ $article->title }}"
                                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                                @else
                                                    <div class="w-full h-full bg-gray-100"></div>
                                                @endif
                                            </div>
                                            <p class="text-[11px] font-black uppercase tracking-widest text-red-600 mb-1.5">
                                                {{ $article->category->name ?? '' }}
                                            </p>
                                            <h3 class="font-bold text-base text-gray-900 leading-snug line-clamp-2 group-hover:text-blue-700 transition-colors mb-1.5">
                                                {{ $article->title }}
                                            </h3>
                                            <p class="text-xs text-gray-400">{{ $article->published_at->diffForHumans() }}</p>
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>

                {{-- RIGHT: Sidebar (with left border separator) --}}
                <aside class="lg:col-span-4 lg:border-l lg:border-gray-200 lg:pl-8 mt-8 lg:mt-0">
                    {{-- Ad --}}
                    <div class="mb-8 flex justify-center">
                        <x-ad-banner-iab position="sidebar" size="medium-rectangle" />
                    </div>

                    {{-- Terpopuler --}}
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 border-b-2 border-blue-600 pb-2 mb-0">Terpopuler</h3>
                        <div class="divide-y divide-gray-100">
                            @forelse($popularArticles->take(5) as $i => $popular)
                                <article class="group py-4">
                                    <a href="{{ route('article.show', $popular->slug) }}" class="flex gap-4 items-start">
                                        <span class="text-3xl font-black text-gray-200 group-hover:text-blue-200 transition-colors leading-none flex-shrink-0 w-8">{{ $i + 1 }}</span>
                                        <div class="flex-1">
                                            <p class="text-[11px] font-black uppercase tracking-widest text-red-600 mb-1">{{ $popular->category->name ?? '' }}</p>
                                            <h4 class="font-bold text-sm text-gray-900 leading-snug line-clamp-3 group-hover:text-blue-700 transition-colors mb-1">{{ $popular->title }}</h4>
                                            <p class="text-xs text-gray-400">{{ $popular->published_at->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                </article>
                            @empty
                                <p class="py-6 text-sm text-gray-400">Belum ada artikel populer.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>

    {{-- DYNAMIC CATEGORY SECTIONS --}}
    @foreach($topCategorySections as $section)
        @php
            $cat     = $section['category'];
            $catArts = $section['articles'];
        @endphp

        @if($catArts->count() > 0)
            <div class="bg-white border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-6 py-8">

                    {{-- Section header --}}
                    <div class="flex items-center justify-between border-b-2 border-gray-100 pb-3 mb-6">
                        <a href="{{ route('category.show', $cat->slug) }}" class="group flex items-center gap-3">
                            <span class="inline-block w-1 h-5 bg-blue-600 rounded-sm"></span>
                            <h2 class="text-base font-black uppercase tracking-widest text-gray-900 group-hover:text-blue-700 transition-colors">{{ $cat->name }}</h2>
                        </a>
                        <a href="{{ route('category.show', $cat->slug) }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wide transition-colors">Lihat Semua →</a>
                    </div>

                    {{-- 1 featured + 3 list --}}
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
                        @php $catMain = $catArts->first() @endphp

                        {{-- Featured --}}
                        <article class="md:col-span-5 md:pr-8 group">
                            <a href="{{ route('article.show', $catMain->slug) }}" class="block">
                                <div class="overflow-hidden rounded-lg mb-4" style="aspect-ratio:16/10">
                                    @if($catMain->featured_image_url)
                                        <img src="{{ $catMain->featured_image_url }}"
                                             alt="{{ $catMain->title }}"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                                    @else
                                        <div class="w-full h-full bg-gray-100"></div>
                                    @endif
                                </div>
                                <h3 class="font-bold text-lg text-gray-900 leading-snug line-clamp-3 group-hover:text-blue-700 transition-colors mb-2">{{ $catMain->title }}</h3>
                                <p class="text-xs text-gray-400">{{ $catMain->published_at->diffForHumans() }}</p>
                            </a>
                        </article>

                        {{-- List of 3 --}}
                        <div class="md:col-span-7 md:border-l md:border-gray-100 md:pl-8 divide-y divide-gray-100 mt-6 md:mt-0">
                            @foreach($catArts->skip(1)->take(3) as $art)
                                <article class="group py-4 first:pt-0 last:pb-0">
                                    <a href="{{ route('article.show', $art->slug) }}" class="flex gap-4 items-start">
                                        <div class="flex-shrink-0 w-24 h-16 overflow-hidden rounded-lg">
                                            @if($art->featured_image_url)
                                                <img src="{{ $art->featured_image_url }}"
                                                     alt="{{ $art->title }}"
                                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                            @else
                                                <div class="w-full h-full bg-gray-100"></div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-bold text-[15px] text-gray-900 leading-snug line-clamp-3 group-hover:text-blue-700 transition-colors mb-1.5">{{ $art->title }}</h3>
                                            <p class="text-xs text-gray-400">{{ $art->published_at->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if($loop->iteration % 2 === 0)
                <div class="bg-white border-t border-gray-100 py-5 flex justify-center">
                    <x-ad-banner-iab position="inline_content" size="leaderboard" />
                </div>
            @endif
        @endif
    @endforeach

    {{-- LAINNYA --}}
    @if($otherArticles->count() > 0)
        <div class="bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-6 py-8 pb-16">

                <div class="border-b-2 border-gray-100 pb-3 mb-6 flex items-center gap-3">
                    <span class="inline-block w-1 h-5 bg-blue-600 rounded-sm"></span>
                    <h2 class="text-base font-black uppercase tracking-widest text-gray-900">Lainnya</h2>
                </div>

                {{-- 3-column compact list --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-0">
                    @foreach($otherArticles as $art)
                        <article class="group border-b border-gray-100 py-5 first:pt-0">
                            <a href="{{ route('article.show', $art->slug) }}" class="flex gap-4 items-start">
                                <div class="flex-shrink-0 w-24 h-16 overflow-hidden rounded-lg">
                                    @if($art->featured_image_url)
                                        <img src="{{ $art->featured_image_url }}"
                                             alt="{{ $art->title }}"
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full bg-gray-100"></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    @if($art->category)
                                        <p class="text-[11px] font-black uppercase tracking-widest text-red-600 mb-1">{{ $art->category->name }}</p>
                                    @endif
                                    <h3 class="font-bold text-[15px] text-gray-900 leading-snug line-clamp-3 group-hover:text-blue-700 transition-colors mb-1.5">{{ $art->title }}</h3>
                                    <p class="text-xs text-gray-400">{{ $art->published_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput?.closest('form');
            let searchTimeout, suggestionsContainer;
            if (!searchInput) return;

            function createSuggestionsContainer() {
                if (suggestionsContainer) return;
                suggestionsContainer = document.createElement('div');
                suggestionsContainer.className = 'absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-b shadow-lg z-50 max-h-64 overflow-y-auto hidden';
                searchInput.parentElement.style.position = 'relative';
                searchInput.parentElement.appendChild(suggestionsContainer);
            }

            function showSuggestions(data) {
                if (!suggestionsContainer) createSuggestionsContainer();
                suggestionsContainer.innerHTML = '';
                if (!data.articles.length && !data.categories.length) { suggestionsContainer.classList.add('hidden'); return; }
                ['articles','categories'].forEach(type => {
                    if (!data[type].length) return;
                    const h = document.createElement('div');
                    h.className = 'px-4 py-2 text-xs font-bold text-gray-400 bg-gray-50 border-b uppercase tracking-widest';
                    h.textContent = type === 'articles' ? 'Artikel' : 'Kategori';
                    suggestionsContainer.appendChild(h);
                    data[type].forEach(item => {
                        const a = document.createElement('a');
                        a.href = type === 'articles' ? `/article/${item.slug}` : `/category/${item.slug}`;
                        a.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-50 text-sm text-gray-900';
                        a.textContent = item.title || item.name;
                        suggestionsContainer.appendChild(a);
                    });
                });
                suggestionsContainer.classList.remove('hidden');
            }

            function hideSuggestions() { suggestionsContainer?.classList.add('hidden'); }
            function fetchSuggestions(q) {
                if (q.length < 2) { hideSuggestions(); return; }
                fetch(`/api/search-suggestions?q=${encodeURIComponent(q)}`).then(r=>r.json()).then(showSuggestions).catch(hideSuggestions);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const q = this.value.trim();
                if (q.length >= 2) searchTimeout = setTimeout(() => fetchSuggestions(q), 300);
                else hideSuggestions();
            });
            searchInput.addEventListener('focus', function() { if (this.value.trim().length >= 2) fetchSuggestions(this.value.trim()); });
            document.addEventListener('click', e => { if (!searchForm?.contains(e.target)) hideSuggestions(); });
        });
    </script>
@endpush