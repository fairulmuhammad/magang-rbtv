<div class="space-y-6">
    <!-- Popular Articles -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">
            Artikel Terpopuler
        </h3>
        <div class="space-y-4">
            @forelse($popularArticles ?? [] as $index => $article)
            <div class="flex items-start space-x-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded-full flex items-center justify-center">
                    {{ $index + 1 }}
                </span>
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 transition-colors">
                        <a href="{{ route('article.show', $article->slug) }}">
                            {{ Str::limit($article->title, 60) }}
                        </a>
                    </h4>
                    <div class="text-xs text-gray-500 mt-1">
                        <span>{{ $article->published_at->format('d M Y') }}</span>
                        @if($article->view_count ?? 0 > 0)
                        <span class="ml-2">{{ $article->view_count }} views</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm">Belum ada artikel populer.</p>
            @endforelse
        </div>
    </div>

    <!-- Sidebar Ad -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <x-ad-banner position="sidebar" />
    </div>

    <!-- Categories -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">
            Kategori
        </h3>
        <div class="space-y-2">
            @forelse($categories ?? [] as $category)
            <div class="flex items-center justify-between">
                <a href="{{ route('category.show', $category->slug) }}" 
                   class="text-gray-700 hover:text-blue-600 text-sm font-medium transition-colors">
                    {{ $category->name }}
                </a>
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                    {{ $category->articles_count ?? 0 }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-sm">Belum ada kategori.</p>
            @endforelse
        </div>
    </div>

    <!-- Latest Articles -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">
            Artikel Terbaru
        </h3>
        <div class="space-y-4">
            @forelse($latestArticles ?? [] as $article)
            <div class="flex items-start space-x-3">
                @if($article->featured_image_url)
                <x-image-loader 
                    :src="$article->featured_image_url" 
                    :alt="$article->title" 
                    wrapper-class="w-16 h-12 rounded"
                />
                @else
                <div class="w-16 h-12 bg-gray-200 rounded flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                @endif
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 transition-colors">
                        <a href="{{ route('article.show', $article->slug) }}">
                            {{ Str::limit($article->title, 60) }}
                        </a>
                    </h4>
                    <div class="text-xs text-gray-500 mt-1">
                        <span class="text-blue-600">{{ $article->category->name }}</span>
                        <span class="ml-2">{{ $article->published_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm">Belum ada artikel terbaru.</p>
            @endforelse
        </div>
    </div>

    <!-- Tags Cloud -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">
            Tag Populer
        </h3>
        <div class="flex flex-wrap gap-2">
            @forelse($popularTags ?? [] as $tag)
            <a href="{{ route('tag.show', $tag->slug) }}" 
               class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors">
                #{{ $tag->name }}
                @if($tag->articles_count ?? 0 > 0)
                <span class="text-xs">({{ $tag->articles_count }})</span>
                @endif
            </a>
            @empty
            <p class="text-gray-500 text-sm">Belum ada tag populer.</p>
            @endforelse
        </div>
    </div>

    <!-- Newsletter Signup -->
    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg shadow-md p-6 text-white">
        <h3 class="text-lg font-bold mb-2">
            Newsletter Kabar Jogja
        </h3>
        <p class="text-blue-100 text-sm mb-4">
            Dapatkan berita terkini langsung di email Anda setiap hari.
        </p>
        <form class="space-y-3">
            <input type="email" 
                   placeholder="Email Anda" 
                   class="w-full px-3 py-2 rounded text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                   required>
            <button type="submit" 
                    class="w-full bg-white text-blue-600 py-2 px-4 rounded text-sm font-semibold hover:bg-blue-50 transition-colors">
                Berlangganan
            </button>
        </form>
    </div>

    <!-- Social Media -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">
            Ikuti Kami
        </h3>
        <div class="grid grid-cols-3 gap-3">
            <a href="#" class="flex items-center justify-center py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                </svg>
            </a>
            <a href="#" class="flex items-center justify-center py-3 bg-blue-800 text-white rounded hover:bg-blue-900 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                </svg>
            </a>
            <a href="#" class="flex items-center justify-center py-3 bg-pink-600 text-white rounded hover:bg-pink-700 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.263.098.119.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.624 0 11.99-5.367 11.99-11.989C24.007 5.367 18.641.001.017.001z.017 0z"/>
                </svg>
            </a>
        </div>
    </div>
</div>