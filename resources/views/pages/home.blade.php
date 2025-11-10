@extends('layouts.app')

@section('title', 'Kabar Jogja - Portal Berita Terpercaya')

@section('content')
    <main class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Featured Article (Left Column - spans 3 columns) -->
            <div class="lg:col-span-3">
                @if($featuredArticles->count() > 0)
                    @php $mainArticle = $featuredArticles->first() @endphp
                    <article class="relative mb-6 rounded-lg overflow-hidden shadow-lg group">
                        <a href="{{ route('article.show', $mainArticle->slug) }}" class="block">
                            @if($mainArticle->featured_image_url)
                                <img src="{{ $mainArticle->featured_image_url }}" 
                                     class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                                     alt="{{ $mainArticle->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=800&h=400&fit=crop&crop=center" 
                                     class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                                     alt="Featured news">
                            @endif
                            
                            <!-- Voting Results Box (top right overlay) -->
                            <!-- <div class="absolute top-4 right-4 bg-black/80 text-white p-3 rounded-lg text-xs">
                                <div class="text-center">
                                    <div class="text-gold font-bold text-sm mb-1">Voting Result</div>
                                    <div class="space-y-1">
                                        <div class="flex justify-between"><span>JN PHYSIQ</span><span class="text-gold">142</span></div>
                                        <div class="flex justify-between"><span>ANAVAR</span><span class="text-gold">70</span></div>
                                        <div class="flex justify-between"><span>ABSTENTION</span><span class="text-gold">12</span></div>
                                    </div>
                                </div>
                            </div> -->
                            
                            <!-- Main Article Overlay -->
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/90 to-transparent p-6">
                                <div class="text-white">
                                    <div class="bg-blue-600 text-white px-3 py-1 text-xs font-bold mb-3 inline-block rounded">
                                        Berita Terkini
                                    </div>
                                    <h1 class="text-3xl font-bold mb-3 leading-tight">
                                        {{ $mainArticle->title ?? '4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza' }}
                                    </h1>
                                    <p class="text-sm opacity-90 mb-4">
                                        {{ $mainArticle->category->name ?? 'Politik' }} • {{ $mainArticle->published_at ? $mainArticle->published_at->diffForHumans() : '7 menit yang lalu' }}
                                    </p>
                                    
                                    <!-- Sub Articles -->
                                    <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        @if($featuredArticles->count() > 1)
                                            @foreach($featuredArticles->skip(1)->take(2) as $subArticle)
                                                <div class="text-sm">
                                                    <h3 class="font-medium hover:text-gold transition-colors">
                                                        {{ Str::limit($subArticle->title, 60) }}
                                                    </h3>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-sm">
                                                <h3 class="font-medium hover:text-gold transition-colors">
                                                    Balasan Erick Thohir ke Presiden FIFA
                                                </h3>
                                            </div>
                                            <div class="text-sm">
                                                <h3 class="font-medium hover:text-gold transition-colors">
                                                    Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur
                                                </h3>
                                            </div>
                                        @endif
                                    </div> -->
                                </div>
                            </div>
                        </a>
                    </article>
                @else
                    <article class="relative mb-6 rounded-lg overflow-hidden shadow-lg group">
                        <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=800&h=400&fit=crop&crop=center" 
                             class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                             alt="Featured news">
                        
                        <!-- Voting Results Box (top right overlay) -->
                        <!-- <div class="absolute top-4 right-4 bg-black/80 text-white p-3 rounded-lg text-xs">
                            <div class="text-center">
                                <div class="text-gold font-bold text-sm mb-1">Voting Result</div>
                                <div class="space-y-1">
                                    <div class="flex justify-between"><span>JN PHYSIQ</span><span class="text-gold">142</span></div>
                                    <div class="flex justify-between"><span>ANAVAR</span><span class="text-gold">70</span></div>
                                    <div class="flex justify-between"><span>ABSTENTION</span><span class="text-gold">12</span></div>
                                </div>
                            </div>
                        </div> -->
                        
                        <!-- Main Article Overlay -->
                        <!-- <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/90 to-transparent p-6">
                            <div class="text-white">
                                <div class="bg-blue-600 text-white px-3 py-1 text-xs font-bold mb-3 inline-block rounded">
                                    Berita Terkini
                                </div>
                                <h1 class="text-3xl font-bold mb-3 leading-tight">
                                    4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza
                                </h1>
                                <p class="text-sm opacity-90 mb-4">
                                    Politik • 7 menit yang lalu
                                </p>
                                
                                <!-- Sub Articles -->
                                <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div class="text-sm">
                                        <h3 class="font-medium hover:text-gold transition-colors">
                                            Balasan Erick Thohir ke Presiden FIFA
                                        </h3>
                                    </div>
                                    <div class="text-sm">
                                        <h3 class="font-medium hover:text-gold transition-colors">
                                            Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur
                                        </h3>
                                    </div>
                                </div> -->
                            </div>
                        </div> -->
                    </article>
                @endif



                <!-- Latest News Section (TERBARU) -->
                <!-- <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold text-sm">
                        TERBARU
                    </div>
                    <div class="p-4 space-y-4">
                        @if($featuredArticles->count() > 1)
                            @foreach($featuredArticles->skip(1)->take(4) as $index => $article)
                            <article class="flex items-start space-x-3 pb-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-shrink-0">
                                    @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}"
                                         alt="{{ $article->title }}"
                                         loading="lazy"
                                         class="w-20 h-16 object-cover rounded">
                                    @else
                                    <div class="w-20 h-16 bg-gray-200 flex items-center justify-center rounded">
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-1">
                                        <span class="text-xs text-blue-600 font-semibold uppercase">{{ $article->category->name ?? 'Politik' }}</span>
                                    </div>
                                    <h3 class="font-medium text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600">
                                        <a href="{{ route('article.show', $article->slug) }}">
                                            {{ Str::limit($article->title, 80) }}
                                        </a>
                                    </h3>
                                    <div class="text-xs text-gray-500">
                                        {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : '18 September 2023, 13:59' }} WIB
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @else
                            @for($i = 0; $i < 4; $i++)
                            <article class="flex items-start space-x-3 pb-4 {{ $i < 3 ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=80&h=60&fit=crop"
                                         alt="News article"
                                         class="w-20 h-16 object-cover rounded">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-1">
                                        <span class="text-xs text-blue-600 font-semibold uppercase">Politik</span>
                                    </div>
                                    <h3 class="font-medium text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600">
                                        <a href="#">
                                            Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                        </a>
                                    </h3>
                                    <div class="text-xs text-gray-500">
                                        18 September 2023, 13:59 WIB
                                    </div>
                                </div>
                            </article>
                            @endfor
                        @endif
                        
                        <div class="text-center pt-2">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                        </div>
                    </div>
                </div> -->
            </div>
            
            <!-- Sidebar (Right Column) -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Sticky Container for Sidebar -->
                <div class="lg:sticky lg:top-24 space-y-6">
                    <!-- Ad Banner -->
                    <div class="bg-gray-50 rounded-lg overflow-hidden shadow-sm">
                        <x-ad-banner position="sidebar" />
                    </div>

                    <!-- Popular Articles (TERPOPULER) -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold text-sm">
                        TERPOPULER
                    </div>
                    <div class="p-4 space-y-3">
                        @if($popularArticles && $popularArticles->count() > 0)
                            @foreach($popularArticles->take(5) as $index => $popular)
                            <div class="flex items-start space-x-3 pb-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 leading-tight hover:text-blue-600">
                                        <a href="{{ route('article.show', $popular->slug) }}">
                                            {{ Str::limit($popular->title, 80) }}
                                        </a>
                                    </h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $popular->category->name ?? 'Politik' }} • {{ $popular->published_at ? $popular->published_at->format('d M Y') : '17 Sep 2023' }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            @for($i = 0; $i < 5; $i++)
                            <div class="flex items-start space-x-3 pb-3 {{ $i < 4 ? 'border-b border-gray-100' : '' }}">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $i + 1 }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 leading-tight hover:text-blue-600">
                                        <a href="#">
                                            Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                        </a>
                                    </h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Politik • 17 Sep 2023
                                    </div>
                                </div>
                            </div>
                            @endfor
                        @endif
                    </div>
                </div>
                </div> <!-- Close sticky container -->
            </div>
        </div>
    </main>

    <!-- Middle Ad Banner -->
    <div class="max-w-7xl mx-auto px-4 my-8">
        <div class="bg-gray-50 rounded-lg overflow-hidden shadow-sm">
            <x-ad-banner position="inline_content" />
        </div>
    </div>

    <!-- Other News Section (LAINNYA) -->
    <section class="max-w-7xl mx-auto px-4 mb-12">
        <div class="flex items-center mb-6">
            <h2 class="bg-blue-600 text-white px-4 py-3 text-lg font-bold">LAINNYA</h2>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($otherArticles as $otherArticle)
                <!-- <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <a href="{{ route('article.show', $otherArticle->slug) }}" class="block">
                        @if($otherArticle->featured_image_url)
                            <img src="{{ $otherArticle->featured_image_url }}"
                                 alt="{{ $otherArticle->title }}"
                                 loading="lazy"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400 text-sm">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <div class="mb-2">
                                <span class="text-xs text-blue-600 font-semibold uppercase">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 transition-colors line-clamp-2">
                                {{ Str::limit($otherArticle->title, 70) }}
                            </h3>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2">
                                {{ Str::limit($otherArticle->excerpt, 80) }}
                            </p>
                            <div class="text-xs text-gray-500">
                                {{ $otherArticle->published_at ? $otherArticle->published_at->format('d M Y, H:i') : now()->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </a>
                </article> -->
            @empty
                <!-- Fallback when no other articles available -->
                @for($i = 0; $i < 9; $i++)
                <!-- <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <a href="#" class="block">
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">Belum Ada Berita</span>
                        </div>
                        <div class="p-4">
                            <div class="mb-2">
                                <span class="text-xs text-blue-600 font-semibold uppercase">Berita</span>
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 transition-colors line-clamp-2">
                                Belum ada artikel tersedia
                            </h3>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2">
                                Silakan tambahkan artikel melalui admin panel
                            </p>
                            <div class="text-xs text-gray-500">
                                {{ now()->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </a>
                </article> -->
                @endfor
            @endforelse
        </div>
    </section>
@endsection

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