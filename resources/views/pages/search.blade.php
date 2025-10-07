<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $query ? "Hasil Pencarian: $query" : 'Pencarian' }} - Kabar Jogja</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $query ? "Hasil pencarian untuk '$query'" : 'Cari berita terkini' }} di Kabar Jogja - Portal berita terpercaya">
    <meta name="keywords" content="pencarian berita, {{ $query }}, kabar jogja, berita terkini">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy': '#1e3a8a',
                        'gold': '#d97706'
                    }
                }
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="flex overflow-hidden flex-col bg-white">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="container mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="{{ route('home') }}">
                            <h1 class="text-3xl font-bold text-gray-900">Kabar Jogja</h1>
                        </a>
                    </div>

                    <!-- Search Bar -->
                    <div class="flex-1 max-w-md mx-8">
                        <form action="{{ route('search') }}" method="GET" class="flex">
                            <input type="text" name="q" value="{{ $query }}" placeholder="Cari berita" class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" class="px-4 py-2 bg-amber-400 text-white rounded-r-lg hover:bg-amber-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Login Button -->
                    <div class="flex-shrink-0">
                        <button class="px-6 py-2 bg-yellow-600 text-white font-bold rounded-lg hover:bg-yellow-700 transition-colors">
                            Login
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Navigation Categories -->
        <nav class="bg-gradient-to-r from-blue-600 to-yellow-500">
            <div class="container mx-auto px-4">
                <div class="flex justify-center items-center space-x-1 py-3 overflow-x-auto">
                    @if($categories->count() > 0)
                        @foreach($categories->take(7) as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            {{ $category->name }}
                        </a>
                        @endforeach
                    @else
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Politik
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Hukum
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Ekonomi
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Lingkungan
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Olahraga
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Info Publik
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Lifestyle
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Search Results Content -->
                <div class="lg:col-span-3">
                    <!-- Search Header -->
                    <div class="mb-6">
                        @if($query)
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                                Hasil Pencarian untuk: "{{ $query }}"
                            </h1>
                            <p class="text-gray-600">
                                Ditemukan {{ $articles->total() }} artikel
                            </p>
                        @else
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                                Pencarian Berita
                            </h1>
                            <p class="text-gray-600">
                                Masukkan kata kunci untuk mencari berita
                            </p>
                        @endif
                    </div>

                    <!-- Search Results -->
                    @if($articles->count() > 0)
                        <div class="space-y-6">
                            @foreach($articles as $article)
                            <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                                <div class="flex flex-col md:flex-row">
                                    <!-- Article Image -->
                                    <div class="md:w-1/3">
                                        <a href="{{ route('article.show', $article->slug) }}">
                                            @if($article->featured_image_url)
                                                <img src="{{ $article->featured_image_url }}" 
                                                     alt="{{ $article->title }}"
                                                     onerror="this.src='{{ $article->image_placeholder }}'; this.onerror=null;"
                                                     class="w-full h-48 md:h-full object-cover">
                                            @else
                                                <div class="w-full h-48 md:h-full bg-gray-200 flex items-center justify-center">
                                                    <span class="text-gray-500">No Image</span>
                                                </div>
                                            @endif
                                        </a>
                                    </div>
                                    
                                    <!-- Article Content -->
                                    <div class="md:w-2/3 p-6">
                                        <div class="mb-2">
                                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded font-semibold">
                                                {{ $article->category->name }}
                                            </span>
                                        </div>
                                        
                                        <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight hover:text-blue-600">
                                            <a href="{{ route('article.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h2>
                                        
                                        <p class="text-gray-600 mb-4 leading-relaxed">
                                            {{ Str::limit(strip_tags($article->content), 150) }}
                                        </p>
                                        
                                        <div class="flex items-center justify-between text-sm text-gray-500">
                                            <div class="flex items-center space-x-4">
                                                <span>{{ $article->user->name }}</span>
                                                <span>{{ $article->published_at->format('d M Y, H:i') }} WIB</span>
                                            </div>
                                            
                                            @if($article->tags->count() > 0)
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($article->tags->take(3) as $tag)
                                                        <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                                            #{{ $tag->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($articles->hasPages())
                            <div class="mt-8">
                                {{ $articles->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <!-- No Results -->
                        <div class="text-center py-12">
                            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">
                                @if($query)
                                    Tidak ada hasil ditemukan untuk "{{ $query }}"
                                @else
                                    Mulai pencarian Anda
                                @endif
                            </h3>
                            <p class="mt-2 text-gray-500">
                                @if($query)
                                    Coba gunakan kata kunci yang berbeda atau lebih umum.
                                @else
                                    Ketik kata kunci di kotak pencarian untuk menemukan berita.
                                @endif
                            </p>
                            
                            @if($query)
                                <!-- Search Suggestions -->
                                <div class="mt-8 text-left">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Saran pencarian:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <h5 class="text-sm font-medium text-gray-600 mb-2">Kategori populer:</h5>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($categories->take(5) as $category)
                                                <a href="{{ route('search') }}?q={{ $category->name }}" 
                                                   class="inline-block bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs px-3 py-1 rounded-full transition-colors">
                                                    {{ $category->name }}
                                                </a>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="text-sm font-medium text-gray-600 mb-2">Tag populer:</h5>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($popularTags->take(5) as $tag)
                                                <a href="{{ route('search') }}?q={{ $tag->name }}" 
                                                   class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs px-3 py-1 rounded-full transition-colors">
                                                    #{{ $tag->name }}
                                                </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Popular Searches -->
                                <div class="mt-8 text-left">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Pencarian populer:</h4>
                                    <div class="flex flex-wrap justify-center gap-2">
                                        <a href="{{ route('search') }}?q=politik" class="inline-block bg-blue-100 hover:bg-blue-200 text-blue-700 text-sm px-4 py-2 rounded-full transition-colors">Politik</a>
                                        <a href="{{ route('search') }}?q=ekonomi" class="inline-block bg-green-100 hover:bg-green-200 text-green-700 text-sm px-4 py-2 rounded-full transition-colors">Ekonomi</a>
                                        <a href="{{ route('search') }}?q=olahraga" class="inline-block bg-yellow-100 hover:bg-yellow-200 text-yellow-700 text-sm px-4 py-2 rounded-full transition-colors">Olahraga</a>
                                        <a href="{{ route('search') }}?q=teknologi" class="inline-block bg-purple-100 hover:bg-purple-200 text-purple-700 text-sm px-4 py-2 rounded-full transition-colors">Teknologi</a>
                                        <a href="{{ route('search') }}?q=kesehatan" class="inline-block bg-red-100 hover:bg-red-200 text-red-700 text-sm px-4 py-2 rounded-full transition-colors">Kesehatan</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-1" aria-label="Search sidebar">
                    <!-- Popular Articles -->
                    <div class="bg-white rounded-lg shadow-sm mb-6">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">TERPOPULER</div>
                        <div class="p-4">
                            <div class="space-y-4">
                                @foreach($popularArticles as $index => $popular)
                                <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 cursor-pointer">
                                            <a href="{{ route('article.show', $popular->slug) }}">
                                                {{ Str::limit($popular->title, 80) }}
                                            </a>
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $popular->published_at->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white rounded-lg shadow-sm mb-6">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">KATEGORI</div>
                        <div class="p-4">
                            <div class="space-y-2">
                                @foreach($categories as $category)
                                <a href="{{ route('category.show', $category->slug) }}" 
                                   class="flex justify-between items-center py-2 px-3 hover:bg-gray-50 rounded transition-colors">
                                    <span class="text-sm font-medium text-gray-700">{{ $category->name }}</span>
                                    <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full">
                                        {{ $category->articles_count }}
                                    </span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Popular Tags -->
                    @if($popularTags->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">TAG POPULER</div>
                        <div class="p-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach($popularTags as $tag)
                                <a href="#" class="inline-block bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs px-3 py-1 rounded-full transition-colors">
                                    #{{ $tag->name }} ({{ $tag->articles_count }})
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </aside>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-200 py-8 mt-12">
            <div class="container mx-auto px-4">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-600 text-white px-3 py-2 rounded font-bold">
                            RBTV
                        </div>
                        <span class="text-sm text-gray-700">© 2025 Kabar Jogja. PT Reksa Birama Televisi. All Rights Reserved.</span>
                    </div>
                    <div class="flex items-center space-x-6">
                        <a href="#" class="text-sm text-gray-700 hover:text-blue-600 transition-colors">Tentang Kami</a>
                        <a href="#" class="text-sm text-gray-700 hover:text-blue-600 transition-colors">Siaran</a>
                        <a href="#" class="text-sm text-gray-700 hover:text-blue-600 transition-colors">Streaming</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Search Suggestions JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput.closest('form');
            let searchTimeout;
            let suggestionsContainer;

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
</body>
</html>