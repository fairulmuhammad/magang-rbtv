@extends('layouts.app')

@section('title', $category->name . ' - Kabar Jogja')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="flex text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $category->name }}</span>
    </nav>

    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-gray-600">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            @if($articles->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    @foreach($articles as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <h3 class="text-xl font-semibold mb-2">Belum Ada Artikel</h3>
                    <p class="text-gray-600">Belum ada artikel dalam kategori ini</p>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-1">
            <div class="bg-gray-100 rounded-lg p-4 mb-6">
                <x-ad-banner position="sidebar" />
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">Berita Populer</h3>
                <div class="space-y-4">
                    @foreach($popularArticles as $article)
                        <a href="{{ route('article.show', $article->slug) }}" class="flex space-x-3 hover:bg-gray-50 p-2 rounded">
                            @if($article->featured_image_url)
                                <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-20 h-20 object-cover rounded">
                            @else
                                <div class="w-20 h-20 bg-gray-200 rounded"></div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-semibold text-sm line-clamp-2 mb-1">{{ $article->title }}</h4>
                                <p class="text-xs text-gray-500">{{ $article->published_at->format('d M Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
