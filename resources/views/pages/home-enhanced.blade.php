@extends('layouts.app')

@section('title', 'Kabar Jogja - Portal Berita Terpercaya')

@section('content')
    <!-- Breaking News Ticker -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-2.5 shadow-md sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center overflow-hidden">
                <div class="flex-shrink-0 flex items-center space-x-2 mr-4">
                    <span class="bg-white text-red-600 px-3 py-1 text-xs font-black rounded uppercase animate-pulse">Breaking</span>
                    <svg class="w-4 h-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </div>
                <div class="flex-1 overflow-hidden">
                    <div class="breaking-news-scroll flex items-center space-x-8">
                        @forelse($breakingNews as $news)
                            <a href="{{ route('article.show', $news->slug) }}" class="whitespace-nowrap hover:underline text-sm font-medium flex-shrink-0">
                                {{ $news->title }}
                            </a>
                        @empty
                            <span class="whitespace-nowrap text-sm">Tidak ada berita terbaru saat ini</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Featured Article -->
                <div class="lg:col-span-2">
                    @if($featuredArticles->count() > 0)
                        @php $mainArticle = $featuredArticles->first() @endphp
                        <article class="relative group rounded-xl overflow-hidden shadow-xl bg-white h-[500px]">
                            <a href="{{ route('article.show', $mainArticle->slug) }}" class="block h-full">
                                @if($mainArticle->featured_image_url)
                                    <img src="{{ $mainArticle->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                                         alt="{{ $mainArticle->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-500 to-blue-700"></div>
                                @endif
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
                                
                                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <span class="bg-red-600 px-3 py-1 text-xs font-bold rounded uppercase">Utama</span>
                                        @if($mainArticle->category)
                                            <span class="text-xs font-semibold opacity-90">{{ $mainArticle->category->name }}</span>
                                        @endif
                                    </div>
                                    
                                    <h1 class="text-3xl lg:text-4xl font-black mb-3 leading-tight line-clamp-3 group-hover:text-red-400 transition-colors">
                                        {{ $mainArticle->title }}
                                    </h1>
                                    
                                    @if($mainArticle->excerpt)
                                        <p class="text-sm opacity-90 mb-4 line-clamp-2">{{ $mainArticle->excerpt }}</p>
                                    @endif
                                    
                                    <div class="flex items-center space-x-4 text-xs opacity-80">
                                        @if($mainArticle->user)
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $mainArticle->user->name }}
                                            </span>
                                        @endif
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $mainArticle->published_at->diffForHumans() }}
                                        </span>
                                        @if($mainArticle->view_count)
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ number_format($mainArticle->view_count) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endif
                </div>

                <!-- Sidebar: Popular Articles -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden h-[500px] flex flex-col">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4">
                            <h2 class="text-lg font-black uppercase tracking-wide">Terpopuler</h2>
                        </div>
                        <div class="flex-1 overflow-y-auto custom-scrollbar">
                            <div class="divide-y divide-gray-100">
                                @forelse($popularArticles->take(5) as $index => $popular)
                                    <a href="{{ route('article.show', $popular->slug) }}" class="flex items-start p-6 hover:bg-blue-50 transition-all duration-200 group">
                                        <span class="flex-shrink-0 w-11 h-11 bg-gradient-to-br from-blue-600 to-blue-700 text-white text-lg font-black rounded-xl flex items-center justify-center mr-6 group-hover:scale-110 group-hover:shadow-lg transition-all duration-200">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex-1 min-w-0 pt-0.5">
                                            <h4 class="text-[15px] font-bold text-gray-900 leading-relaxed mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                                {{ $popular->title }}
                                            </h4>
                                            <div class="flex items-center text-xs text-gray-500 space-x-2">
                                                @if($popular->category)
                                                    <span class="font-semibold text-blue-600">{{ $popular->category->name }}</span>
                                                    <span>•</span>
                                                @endif
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ $popular->published_at->format('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-8 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                        </svg>
                                        <p class="text-sm font-medium">Belum ada artikel populer</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Section: Politics -->
    @if($politicsArticles->count() > 0)
    <section class="py-10 bg-white border-t-4 border-red-600">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-black text-gray-900 uppercase flex items-center">
                    <span class="w-1 h-8 bg-red-600 mr-3 rounded"></span>
                    Politik
                </h2>
                <a href="/category/politik" class="text-sm font-semibold text-red-600 hover:text-red-700 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($politicsArticles as $article)
                    <article class="group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative rounded-lg overflow-hidden mb-3 aspect-video">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-red-400 to-red-600"></div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                            <h3 class="font-bold text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-red-600 transition-colors">
                                {{ $article->title }}
                            </h3>
                            <div class="flex items-center text-xs text-gray-500 space-x-2">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                                @if($article->view_count)
                                    <span>•</span>
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ number_format($article->view_count) }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Inline Ad Banner -->
    <div class="py-6 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                <x-ad-banner position="inline_content" />
            </div>
        </div>
    </div>

    <!-- Category Section: Sports -->
    @if($sportsArticles->count() > 0)
    <section class="py-10 bg-gray-50 border-t-4 border-green-600">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-black text-gray-900 uppercase flex items-center">
                    <span class="w-1 h-8 bg-green-600 mr-3 rounded"></span>
                    Olahraga
                </h2>
                <a href="/category/olahraga" class="text-sm font-semibold text-green-600 hover:text-green-700 flex items-center">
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
                            <div class="relative aspect-video overflow-hidden">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-green-400 to-green-600"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-green-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="flex items-center text-xs text-gray-500 space-x-2">
                                    <span>{{ $article->published_at->format('d M Y') }}</span>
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

    <!-- Category Section: Culture -->
    @if($cultureArticles->count() > 0)
    <section class="py-10 bg-white border-t-4 border-purple-600">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-black text-gray-900 uppercase flex items-center">
                    <span class="w-1 h-8 bg-purple-600 mr-3 rounded"></span>
                    Budaya & Wisata
                </h2>
                <a href="/category/budaya" class="text-sm font-semibold text-purple-600 hover:text-purple-700 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($cultureArticles as $article)
                    <article class="group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <div class="relative rounded-lg overflow-hidden mb-3 aspect-video">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="{{ $article->title }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-purple-400 to-purple-600"></div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                            <h3 class="font-bold text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-purple-600 transition-colors">
                                {{ $article->title }}
                            </h3>
                            <div class="flex items-center text-xs text-gray-500 space-x-2">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                                @if($article->view_count)
                                    <span>•</span>
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ number_format($article->view_count) }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Other News Section (Lainnya) -->
    @if($otherArticles->count() > 0)
    <section class="py-10 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-black text-gray-900 uppercase flex items-center">
                    <span class="w-1 h-8 bg-gray-900 mr-3 rounded"></span>
                    Lainnya
                </h2>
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
        animation: scroll 30s linear infinite;
    }
    
    .breaking-news-scroll:hover {
        animation-play-state: paused;
    }
</style>
@endpush
