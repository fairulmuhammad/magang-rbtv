<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Kabar Jogja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="bg-blue-600 text-white">
            <div class="container mx-auto px-4 py-2">
                <h1 class="text-xl font-bold">Kabar Jogja</h1>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Article Content -->
            <article class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        {{ $article->title }}
                    </h1>

                    <div class="flex items-center text-sm text-gray-600 mb-6">
                        <span>{{ $article->user->name }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $article->published_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    @if($article->featured_image_url)
                    <div class="mb-6">
                        <img src="{{ $article->featured_image_url }}" 
                             alt="{{ $article->title }}"
                             class="w-full h-64 object-cover rounded-lg">
                    </div>
                    @endif

                    <div class="prose max-w-none">
                        {!! $article->content !!}
                    </div>

                    @if($article->tags && $article->tags->count() > 0)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Tags:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($article->tags as $tag)
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                #{{ $tag->name }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Related Articles -->
                @if($relatedArticles && $relatedArticles->count() > 0)
                <section class="bg-white rounded-lg shadow-sm p-6 mt-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Berita Terkait</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($relatedArticles as $related)
                        <article class="flex space-x-4">
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-gray-900 leading-tight mb-2">
                                    <a href="{{ route('article.show', $related->slug) }}" class="hover:text-blue-600">
                                        {{ $related->title }}
                                    </a>
                                </h4>
                                <div class="text-xs text-gray-500">
                                    {{ $related->published_at->format('d M Y') }}
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </section>
                @endif
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-1">
                <!-- Popular Articles -->
                <div class="bg-white rounded-lg shadow-sm mb-6">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold rounded-t-lg">TERPOPULER</div>
                    <div class="p-4">
                        <div class="space-y-4">
                            @if($popularArticles && $popularArticles->count() > 0)
                                @foreach($popularArticles as $index => $popular)
                                <div class="flex items-start space-x-3">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-gray-800 leading-tight">
                                            <a href="{{ route('article.show', $popular->slug) }}" class="hover:text-blue-600">
                                                {{ $popular->title }}
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold rounded-t-lg">KATEGORI</div>
                    <div class="p-4">
                        <div class="space-y-2">
                            @if($categories && $categories->count() > 0)
                                @foreach($categories as $category)
                                <div class="flex justify-between items-center py-2">
                                    <a href="{{ route('category.show', $category->slug) }}" 
                                       class="text-sm text-gray-700 hover:text-blue-600">
                                        {{ $category->name }}
                                    </a>
                                    <span class="text-xs text-gray-500">
                                        {{ $category->articles_count ?? 0 }}
                                    </span>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 Kabar Jogja. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Simple analytics tracking
        console.log('Article viewed: {{ $article->title }}');
    </script>
</body>
</html>