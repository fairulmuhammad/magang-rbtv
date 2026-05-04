{{--
    ============================================================
    PAGE: category.blade.php (Category Listing)
    VERSION: v2.0.0 — 2026-05-04
    DESCRIPTION:
      - Redesigned category listing page, Tempo.co-style.
      - Layout: 8-column main feed + 4-column sidebar with left
        border separator (lg:border-l lg:border-gray-200).
      - Article list: fixed-size thumbnail (w-40 h-[100px]) +
        category label in red + title (text-lg) + date.
      - Ad injected every 5 articles inline in the feed.
      - Sidebar: Terpopuler ranked list.
      - Pagination uses Laravel default links().
    REVERT NOTES:
      To roll back this page, run:
        git checkout server -- resources/views/pages/category.blade.php
      Or check git log for the commit tagged 'v2.0.0-ui-refresh'
    ============================================================
--}}
@extends('layouts.app')

@section('title', $category->name . ' - Kabar Jogja')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Category breadcrumb header --}}
        <div class="border-b-2 border-blue-600 pb-3 mb-8">
            <p class="text-xs text-gray-400 mb-1">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors font-medium">Beranda</a>
                <span class="mx-1">/</span>
            </p>
            <h1 class="text-2xl font-black uppercase tracking-wide text-gray-900">{{ $category->name }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">

            {{-- Article feed --}}
            <div class="lg:col-span-8 lg:pr-10">
                @if($articles->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($articles as $i => $article)
                            @if($i > 0 && $i % 5 === 0)
                                <div class="py-6 flex justify-center">
                                    <x-ad-banner-iab position="inline_content" size="leaderboard" />
                                </div>
                            @endif

                            <article class="group py-6 first:pt-0">
                                <a href="{{ route('article.show', $article->slug) }}" class="flex gap-5 items-start">
                                    <div class="flex-shrink-0 w-40 h-[100px] overflow-hidden rounded-lg">
                                        @if($article->featured_image_url)
                                            <img src="{{ $article->featured_image_url }}"
                                                 alt="{{ $article->title }}"
                                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <div class="w-full h-full bg-gray-100"></div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[11px] font-black uppercase tracking-widest text-red-600 mb-2">{{ $category->name }}</p>
                                        <h2 class="font-bold text-lg text-gray-900 leading-snug mb-2 line-clamp-3 group-hover:text-blue-700 transition-colors">
                                            {{ $article->title }}
                                        </h2>
                                        <p class="text-sm text-gray-400">{{ $article->published_at->format('d M Y, H:i') }} WIB</p>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    @if($articles->hasPages())
                        <div class="mt-10 pt-6 border-t border-gray-100">
                            {{ $articles->links() }}
                        </div>
                    @endif
                @else
                    <div class="py-20 text-center">
                        <p class="text-base text-gray-400">Belum ada artikel dalam kategori ini.</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar with left border --}}
            <aside class="lg:col-span-4 lg:border-l lg:border-gray-200 lg:pl-8 mt-10 lg:mt-0">
                <div class="space-y-10">
                    <div class="flex justify-center">
                        <x-ad-banner-iab position="sidebar" size="medium-rectangle" />
                    </div>

                    <div>
                        <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 border-b-2 border-blue-600 pb-2 mb-0">Terpopuler</h3>
                        <div class="divide-y divide-gray-100">
                            @foreach($popularArticles->take(5) as $i => $art)
                                <article class="group py-4">
                                    <a href="{{ route('article.show', $art->slug) }}" class="flex gap-4 items-start">
                                        <span class="text-3xl font-black text-gray-200 group-hover:text-blue-200 transition-colors leading-none flex-shrink-0 w-8">{{ $i + 1 }}</span>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-sm text-gray-900 leading-snug line-clamp-3 group-hover:text-blue-700 transition-colors mb-1">{{ $art->title }}</h4>
                                            <p class="text-xs text-gray-400">{{ $art->published_at->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>
@endsection
