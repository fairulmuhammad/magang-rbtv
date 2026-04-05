@extends('layouts.app')

@section('title', $category->name . ' - Kabar Jogja')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Top Ad Banner -->
    <div class="mb-8">
        <x-ad-banner-iab position="inline_content" size="leaderboard" />
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Main Feed -->
        <div class="lg:col-span-2">
            <div class="flex items-center mb-6">
                <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase">{{ $category->name }}</h2>
            </div>

            @if($articles->count() > 0)
                @php
                    $firstBatch = $articles->take(3);
                    $remaining = $articles->slice(3);
                @endphp

                <!-- First 3 Articles - Horizontal Cards -->
                <div class="space-y-6 mb-6">
                    @foreach($firstBatch as $article)
                        <article class="flex gap-4 pb-6 border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors rounded-lg p-4">
                            <a href="{{ route('article.show', $article->slug) }}" class="flex-shrink-0">
                                @if($article->featured_image_url)
                                    <x-image-loader 
                                        :src="$article->featured_image_url" 
                                        :alt="$article->title" 
                                        wrapper-class="w-40 h-28 rounded-lg"
                                    />
                                @else
                                    <div class="w-40 h-28 bg-gradient-to-br from-gray-300 to-gray-400 rounded-lg"></div>
                                @endif
                            </a>
                            <div class="flex-1">
                                <span class="text-blue-600 text-xs font-bold uppercase">{{ $category->name }}</span>
                                <a href="{{ route('article.show', $article->slug) }}">
                                    <h3 class="font-bold text-base text-gray-900 leading-tight mt-2 mb-2 hover:text-blue-600 transition-colors">
                                        {{ $article->title }}
                                    </h3>
                                </a>
                                <div class="text-xs text-gray-500">
                                    {{ $article->published_at->format('d F Y, H:i') }} WIB
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="text-right mb-8">
                    <a href="#more" class="text-blue-600 font-bold text-sm hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <h3 class="text-xl font-semibold mb-2">Belum Ada Artikel</h3>
                    <p class="text-gray-600">Belum ada artikel dalam kategori ini</p>
                </div>
            @endif
        </div>

        <!-- Right Column: Sidebar -->
        <aside class="lg:col-span-1">
            <!-- Ad Banner -->
            <div class="mb-6">
                <x-ad-banner-iab position="sidebar" size="medium-rectangle" />
            </div>

            <!-- Popular Articles with Counter -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-1 h-6 bg-blue-600 mr-3"></div>
                    <h3 class="text-lg font-bold text-gray-900 uppercase">Terpopuler</h3>
                </div>
                <div class="space-y-4 popular-counter-list">
                    @foreach($popularArticles->take(5) as $index => $article)
                        <div class="flex gap-3 group">
                            <span class="flex-shrink-0 text-3xl font-bold text-gray-300 leading-none">{{ $index + 1 }}</span>
                            <div class="flex-1">
                                <a href="{{ route('article.show', $article->slug) }}" class="block">
                                    <h4 class="font-semibold text-sm text-gray-900 leading-tight hover:text-blue-600 transition-colors line-clamp-3">
                                        {{ $article->title }}
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ $article->published_at->diffForHumans() }}</p>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-right mt-4">
                    <a href="#" class="text-blue-600 font-bold text-xs hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Mid-Content Ad Banner -->
    @if($articles->count() > 3)
        <div class="my-8">
            <x-ad-banner-iab position="inline_content" size="leaderboard" />
        </div>

        <!-- Second Section: More Articles -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Left Column: More Feed -->
            <div class="lg:col-span-2">
                <div class="flex items-center mb-6">
                    <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase">{{ $category->name }}</h2>
                </div>

                <div class="space-y-6 mb-6">
                    @foreach($remaining->take(3) as $article)
                        <article class="flex gap-4 pb-6 border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors rounded-lg p-4">
                            <a href="{{ route('article.show', $article->slug) }}" class="flex-shrink-0">
                                @if($article->featured_image_url)
                                    <x-image-loader 
                                        :src="$article->featured_image_url" 
                                        :alt="$article->title" 
                                        wrapper-class="w-40 h-28 rounded-lg"
                                    />
                                @else
                                    <div class="w-40 h-28 bg-gradient-to-br from-gray-300 to-gray-400 rounded-lg"></div>
                                @endif
                            </a>
                            <div class="flex-1">
                                <span class="text-blue-600 text-xs font-bold uppercase">{{ $category->name }}</span>
                                <a href="{{ route('article.show', $article->slug) }}">
                                    <h3 class="font-bold text-base text-gray-900 leading-tight mt-2 mb-2 hover:text-blue-600 transition-colors">
                                        {{ $article->title }}
                                    </h3>
                                </a>
                                <div class="text-xs text-gray-500">
                                    {{ $article->published_at->format('d F Y, H:i') }} WIB
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="text-right mb-8">
                    <a href="#more" class="text-blue-600 font-bold text-sm hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Column: Sidebar Repeat -->
            <aside class="lg:col-span-1">
                <!-- Popular Articles with Counter -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-6">
                        <div class="w-1 h-6 bg-blue-600 mr-3"></div>
                        <h3 class="text-lg font-bold text-gray-900 uppercase">Terpopuler</h3>
                    </div>
                    <div class="space-y-4 popular-counter-list">
                        @foreach($popularArticles->take(5) as $index => $article)
                            <div class="flex gap-3 group">
                                <span class="flex-shrink-0 text-3xl font-bold text-gray-300 leading-none">{{ $index + 1 }}</span>
                                <div class="flex-1">
                                    <a href="{{ route('article.show', $article->slug) }}" class="block">
                                        <h4 class="font-semibold text-sm text-gray-900 leading-tight hover:text-blue-600 transition-colors line-clamp-3">
                                            {{ $article->title }}
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">{{ $article->published_at->diffForHumans() }}</p>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-right mt-4">
                        <a href="#" class="text-blue-600 font-bold text-xs hover:text-blue-700 inline-flex items-center">
                            Lihat lainnya 
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    @endif

    <!-- Berita Lainnya Section: 3-column Grid -->
    @if($articles->count() > 6)
        <div class="mt-12">
            <div class="flex items-center mb-6">
                <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase">Berita Lainnya</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($remaining->skip(3)->take(9) as $article)
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            @if($article->featured_image_url)
                                <x-image-loader 
                                    :src="$article->featured_image_url" 
                                    :alt="$article->title" 
                                    class="transition-transform duration-500 group-hover:scale-110"
                                    wrapper-class="aspect-video"
                                />
                            @else
                                <div class="aspect-video bg-gradient-to-br from-gray-300 to-gray-400"></div>
                            @endif
                            <div class="p-4">
                                <h4 class="font-bold text-sm text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h4>
                                <div class="text-xs text-gray-500">
                                    {{ $article->published_at->format('d F Y, H:i') }} WIB
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($articles->hasPages())
                <div class="mt-8">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
