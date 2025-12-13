@extends('layouts.app')

@section('title', 'Kabar Jogja - Portal Berita Terpercaya')

@section('content')
    <!-- Breaking News Ticker -->
    <!-- <div class="bg-red-600 text-white py-2 shadow-md sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center overflow-hidden">
                <div class="flex-shrink-0 bg-white text-red-600 px-3 py-1 text-xs font-black uppercase mr-4 rounded">
                    Breaking News
                </div>
                <div class="flex-1 overflow-hidden">
                    <div class="breaking-news-scroll">
                        @forelse($breakingNews as $news)
                            <a href="{{ route('article.show', $news->slug) }}" class="inline-block mr-8 hover:underline text-sm font-medium">
                                {{ $news->title }}
                            </a>
                        @empty
                            <span class="text-sm">Tidak ada berita terbaru saat ini</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 py-8 bg-white">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Featured Article -->
            <div class="lg:col-span-2">
                @if($featuredArticles->count() > 0)
                    @php $mainArticle = $featuredArticles->first() @endphp
                    <article class="relative group rounded-lg overflow-hidden shadow-xl h-[400px] mb-4">
                        <a href="{{ route('article.show', $mainArticle->slug) }}" class="block h-full">
                            @if($mainArticle->featured_image_url)
                                <img src="{{ $mainArticle->featured_image_url }}" 
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                                     alt="{{ $mainArticle->title }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                            @endif
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
                            
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <span class="bg-red-600 px-3 py-1 text-xs font-bold uppercase inline-block mb-3 rounded">Utama</span>
                                <h1 class="text-2xl lg:text-3xl font-black mb-2 leading-tight group-hover:text-red-400 transition-colors">
                                    {{ $mainArticle->title }}
                                </h1>
                                <p class="text-sm opacity-90 mb-2 line-clamp-2">
                                    {{ $mainArticle->excerpt }}
                                </p>
                                <div class="flex items-center text-xs opacity-80 space-x-3">
                                    <span>{{ $mainArticle->category->name ?? '' }}</span>
                                    <span>•</span>
                                    <span>{{ $mainArticle->published_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <!-- Secondary Featured Articles (up to 6 cards in 2 rows) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($featuredArticles->skip(1)->take(6) as $article)
                            <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow group">
                                <a href="{{ route('article.show', $article->slug) }}" class="block">
                                    <div class="relative h-32 overflow-hidden bg-gray-100">
                                        @if($article->featured_image_url)
                                            <img src="{{ $article->featured_image_url }}" 
                                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                                 alt="{{ $article->title }}">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                                        @endif
                                    </div>
                                    <div class="p-3">
                                        <h3 class="font-bold text-sm text-gray-900 leading-tight mb-1 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                            {{ $article->title }}
                                        </h3>
                                        <div class="flex items-center text-xs text-gray-500">
                                            <span>{{ $article->published_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Sidebar: Popular & Latest -->
            <div class="lg:col-span-1">
                <div class="space-y-2">
                    <!-- Ad Banner - Sticky -->
                    <x-ad-banner-iab position="sidebar" size="medium-rectangle" />

                    <!-- Popular Articles -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3">
                            <h3 class="font-bold text-base uppercase tracking-wide">Terpopuler</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @forelse($popularArticles->take(5) as $index => $popular)
                            <article class="p-4 hover:bg-gray-50 transition-colors">
                                <a href="{{ route('article.show', $popular->slug) }}" class="block">
                                    <div class="flex gap-3">
                                        <div class="flex-shrink-0">
                                            <span class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white font-bold text-sm rounded">{{ $index + 1 }}</span>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-sm text-gray-900 hover:text-blue-600 line-clamp-3 mb-1">{{ $popular->title }}</h4>
                                            <div class="text-xs text-gray-500">{{ $popular->published_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </a>
                            </article>
                            @empty
                                <div class="p-6 text-center text-gray-400">
                                    <p class="text-sm">Belum ada artikel populer</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Section: Politik -->
    @if($politicsArticles->count() > 0)
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase">Politik</h2>
                </div>
                <a href="/category/politik" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($politicsArticles as $article)
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative aspect-video overflow-hidden bg-gray-100">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-base text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="flex items-center text-xs text-gray-500 space-x-2">
                                    <span>{{ $article->published_at->diffForHumans() }}</span>
                                    @if($article->view_count)
                                        <span>•</span>
                                        <span>{{ number_format($article->view_count) }} views</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Inline Ad Banner - IAB Leaderboard -->
    <div class="ad-inline-section">
        <div class="max-w-7xl mx-auto px-4">
            <x-ad-banner-iab position="inline_content" size="leaderboard" />
        </div>
    </div>

    <!-- Category Section: Olahraga -->
    @if($sportsArticles->count() > 0)
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase">Olahraga</h2>
                </div>
                <a href="/category/olahraga" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($sportsArticles as $article)
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative aspect-video overflow-hidden bg-gray-100">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-base text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="flex items-center text-xs text-gray-500 space-x-2">
                                    <span>{{ $article->published_at->diffForHumans() }}</span>
                                    @if($article->view_count)
                                        <span>•</span>
                                        <span>{{ number_format($article->view_count) }} views</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Category Section: Budaya -->
    @if($cultureArticles->count() > 0)
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase">Budaya & Wisata</h2>
                </div>
                <a href="/category/budaya" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($cultureArticles as $article)
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative aspect-video overflow-hidden bg-gray-100">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-base text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="flex items-center text-xs text-gray-500 space-x-2">
                                    <span>{{ $article->published_at->diffForHumans() }}</span>
                                    @if($article->view_count)
                                        <span>•</span>
                                        <span>{{ number_format($article->view_count) }} views</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Inline Ad Banner - Second Leaderboard -->
    <div class="ad-inline-section">
        <div class="max-w-7xl mx-auto px-4">
            <x-ad-banner-iab position="inline_content" size="leaderboard" />
        </div>
    </div>

    <!-- Other News Section (Lainnya) -->
    @if($otherArticles->count() > 0)
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center mb-6">
                <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase">Lainnya</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($otherArticles as $article)
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative aspect-video overflow-hidden bg-gray-100">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                                         alt="{{ $article->title }}"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                @endif
                                @if($article->category)
                                    <span class="absolute top-3 left-3 bg-blue-600 text-white px-3 py-1 text-xs font-bold rounded-full">
                                        {{ $article->category->name }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-lg text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                @if($article->excerpt)
                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $article->excerpt }}</p>
                                @endif
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $article->published_at->format('d M Y') }}</span>
                                    @if($article->view_count)
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ number_format($article->view_count) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('styles')
<style>
    @keyframes scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    
    .breaking-news-scroll {
        display: inline-block;
        white-space: nowrap;
        animation: scroll 30s linear infinite;
    }
    
    .breaking-news-scroll:hover {
        animation-play-state: paused;
    }
</style>
@endpush

@push('scripts')
    <!-- Search Suggestions JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput?.closest('form');
            let searchTimeout;
            let suggestionsContainer;

            if (!searchInput) return;

            // Create suggestions container
            function createSuggestionsContainer() {
                if (suggestionsContainer) return;
                
                suggestionsContainer = document.createElement('div');
                suggestionsContainer.className = 'absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-b-lg shadow-lg z-50 max-h-64 overflow-y-auto hidden';
                suggestionsContainer.style.marginTop = '-1px';
                
                const inputContainer = searchInput.parentElement;
                inputContainer.style.position = 'relative';
                inputContainer.appendChild(suggestionsContainer);
            }

            // Show suggestions
            function showSuggestions(data) {
                if (!suggestionsContainer) createSuggestionsContainer();
                
                suggestionsContainer.innerHTML = '';
                
                if (data.articles.length === 0 && data.categories.length === 0) {
                    suggestionsContainer.classList.add('hidden');
                    return;
                }

                // Add articles
                if (data.articles.length > 0) {
                    const articlesHeader = document.createElement('div');
                    articlesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    articlesHeader.textContent = 'Artikel';
                    suggestionsContainer.appendChild(articlesHeader);

                    data.articles.forEach(article => {
                        const item = document.createElement('a');
                        item.href = `/article/${article.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-gray-900">${article.title}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                // Add categories
                if (data.categories.length > 0) {
                    const categoriesHeader = document.createElement('div');
                    categoriesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    categoriesHeader.textContent = 'Kategori';
                    suggestionsContainer.appendChild(categoriesHeader);

                    data.categories.forEach(category => {
                        const item = document.createElement('a');
                        item.href = `/category/${category.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-blue-600">Kategori: ${category.name}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                suggestionsContainer.classList.remove('hidden');
            }

            // Hide suggestions
            function hideSuggestions() {
                if (suggestionsContainer) {
                    suggestionsContainer.classList.add('hidden');
                }
            }

            // Fetch suggestions
            function fetchSuggestions(query) {
                if (query.length < 2) {
                    hideSuggestions();
                    return;
                }

                fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => showSuggestions(data))
                    .catch(() => hideSuggestions());
            }

            // Search input event listeners
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length >= 2) {
                    searchTimeout = setTimeout(() => fetchSuggestions(query), 300);
                } else {
                    hideSuggestions();
                }
            });

            searchInput.addEventListener('focus', function() {
                const query = this.value.trim();
                if (query.length >= 2) {
                    fetchSuggestions(query);
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchForm.contains(e.target)) {
                    hideSuggestions();
                }
            });

            // Keyboard navigation
            searchInput.addEventListener('keydown', function(e) {
                if (!suggestionsContainer || suggestionsContainer.classList.contains('hidden')) return;
                
                const items = suggestionsContainer.querySelectorAll('a');
                let currentIndex = -1;
                
                items.forEach((item, index) => {
                    if (item.classList.contains('bg-blue-100')) {
                        currentIndex = index;
                        item.classList.remove('bg-blue-100');
                    }
                });

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'Enter' && currentIndex >= 0) {
                    e.preventDefault();
                    items[currentIndex].click();
                } else if (e.key === 'Escape') {
                    hideSuggestions();
                    searchInput.blur();
                }
            });
        });
    </script>
@endpush