@extends('layouts.app')

@section('title', $article->title . ' - Kabar Jogja')

@section('content')
<div class="bg-white min-h-screen">
    <div class="container mx-auto px-4 py-6 lg:py-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                
                <main class="lg:col-span-8">
                    <article class="bg-white">
                        <div class="mb-3">
                            <a href="{{ route('category.show', $article->category->slug) }}" 
                               class="inline-block px-3 py-1 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 uppercase tracking-wide rounded">
                                {{ $article->category->name }}
                            </a>
                        </div>

                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight mb-4 font-serif">
                            {{ $article->title }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600 mb-4 pb-4 border-b border-gray-200">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-medium">{{ $article->user->name }}</span>
                            </div>
                            <span class="text-gray-400">|</span>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                <time datetime="{{ $article->published_at->toISOString() }}">
                                    {{ $article->published_at->format('d M Y, H:i') }} WIB
                                </time>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mb-6 pb-6 border-b border-gray-200">
                            <span class="text-sm text-gray-600 font-medium">Bagikan:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                               target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center w-9 h-9 rounded bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}" 
                               target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center w-9 h-9 rounded bg-sky-500 text-white hover:bg-sky-600 transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . request()->url()) }}" 
                               target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center w-9 h-9 rounded bg-green-500 text-white hover:bg-green-600 transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            </a>
                            <button onclick="copyToClipboard()" 
                                    class="inline-flex items-center justify-center w-9 h-9 rounded bg-gray-600 text-white hover:bg-gray-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                            </button>
                        </div>

                        @if($article->featured_image_url)
                        <figure class="mb-6">
                            <x-image-loader 
                                :src="$article->featured_image_url" 
                                :alt="$article->title" 
                                wrapper-class="rounded"
                                loading="eager"
                            />
                            @if($article->excerpt)
                            <figcaption class="mt-2 text-sm text-gray-600 italic leading-relaxed">{{ $article->excerpt }}</figcaption>
                            @endif
                        </figure>
                        @endif

                        @php
                            // Split content into paragraphs
                            $content = strip_tags($article->content, '<p><br><strong><em><a><ul><ol><li><blockquote><h2><h3><h4>');
                            preg_match_all('/<p[^>]*>.*?<\/p>/s', $content, $paragraphs);
                            $paragraphs = $paragraphs[0];
                            $totalParagraphs = count($paragraphs);
                            
                            // Get first paragraph
                            $firstPart = array_slice($paragraphs, 0, 1);
                            // Get next paragraph
                            $secondPart = array_slice($paragraphs, 1, 1);
                            // Get remaining paragraphs
                            $remainingPart = array_slice($paragraphs, 2);
                        @endphp

                        <!-- First Paragraph -->
                        <div class="article-content text-gray-800 leading-relaxed prose prose-lg max-w-none mb-6">
                            {!! implode('', $firstPart) !!}
                        </div>

                        <!-- Inline Ad (Middle of Article) -->
                        <div class="my-8 py-6">
                            <x-ad-banner-iab position="article_mid" size="medium-rectangle" />
                        </div>

                        <!-- Second Paragraph -->
                        <div class="article-content text-gray-800 leading-relaxed prose prose-lg max-w-none mb-6">
                            {!! implode('', $secondPart) !!}
                        </div>

                        <!-- Remaining Content with Strategic Baca Juga Placement -->
                        @php
                            $remainingCount = count($remainingPart);
                            
                            // Calculate positions for 2 Baca Juga boxes based on content length
                            if ($remainingCount > 0) {
                                // Divide remaining paragraphs into 3 sections
                                $firstBreak = (int) ceil($remainingCount / 3);
                                $secondBreak = (int) ceil(($remainingCount * 2) / 3);
                                
                                // Ensure at least 1 paragraph before each Baca Juga
                                $firstBreak = max(1, $firstBreak);
                                $secondBreak = max($firstBreak + 1, $secondBreak);
                            }
                        @endphp

                        @foreach($remainingPart as $index => $paragraph)
                            <div class="article-content text-gray-800 leading-relaxed prose prose-lg max-w-none mb-6">
                                {!! $paragraph !!}
                            </div>

                            @php
                                $currentPosition = $index + 1; // 1-indexed position
                            @endphp

                            <!-- First Baca Juga Box -->
                            @if($currentPosition == $firstBreak && isset($relatedArticles) && $relatedArticles->count() > 0)
                            <div class="bg-blue-50 border-l-4 border-blue-600 p-6 my-8 rounded-r-lg">
                                <h3 class="text-sm font-bold text-blue-600 uppercase mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                    </svg>
                                    Baca Juga
                                </h3>
                                <a href="{{ route('article.show', $relatedArticles[0]->slug) }}" 
                                   class="block text-gray-900 hover:text-blue-600 transition-colors">
                                    <h4 class="font-bold text-base leading-snug">{{ $relatedArticles[0]->title }}</h4>
                                </a>
                            </div>
                            @endif

                            <!-- Second Baca Juga Box (Different Article) -->
                            @if($currentPosition == $secondBreak && isset($relatedArticles) && $relatedArticles->count() > 1)
                            <div class="bg-blue-50 border-l-4 border-blue-600 p-6 my-8 rounded-r-lg">
                                <h3 class="text-sm font-bold text-blue-600 uppercase mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                    </svg>
                                    Baca Juga
                                </h3>
                                <a href="{{ route('article.show', $relatedArticles[1]->slug) }}" 
                                   class="block text-gray-900 hover:text-blue-600 transition-colors">
                                    <h4 class="font-bold text-base leading-snug">{{ $relatedArticles[1]->title }}</h4>
                                </a>
                            </div>
                            @endif
                        @endforeach

                        @if($article->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 items-center mt-8 pt-6 border-t border-gray-200">
                            <span class="text-sm font-semibold text-gray-700">Tag:</span>
                            @foreach($article->tags as $tag)
                            <a href="{{ route('tag.show', $tag->slug) }}" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition-colors">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                        @endif

                        <!-- Lainnya Section (Related Articles at Bottom) -->
                        @if(isset($relatedArticles) && $relatedArticles->count() > 1)
                        <section class="mt-12 pt-8 border-t-4 border-blue-600">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Lainnya</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($relatedArticles->skip(1) as $related)
                                <article class="group bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                                    <a href="{{ route('article.show', $related->slug) }}" class="block">
                                        @if($related->featured_image_url)
                                        <x-image-loader 
                                            :src="$related->featured_image_url" 
                                            :alt="$related->title" 
                                            class="group-hover:scale-105 transition-transform duration-300"
                                            wrapper-class="h-48"
                                        />
                                        @endif
                                        <div class="p-4">
                                            <div class="mb-2">
                                                <span class="inline-block px-2 py-1 text-xs font-semibold text-white bg-blue-600 rounded">
                                                    {{ $related->category->name }}
                                                </span>
                                            </div>
                                            <h3 class="font-bold text-base text-gray-900 group-hover:text-blue-600 line-clamp-3 mb-2 transition-colors">
                                                {{ $related->title }}
                                            </h3>
                                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                <span>{{ $related->published_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                                @endforeach
                            </div>
                        </section>
                        @endif
                    </article>
                </main>

                <aside class="lg:col-span-4">
                    <div class="flex flex-col h-full justify-between">
                        <!-- Sidebar Ad -->
                        <x-ad-banner-iab position="sidebar" size="medium-rectangle" />

                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                            <div class="bg-blue-600 text-white px-4 py-3">
                                <h3 class="font-bold text-lg">Terpopuler</h3>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach($popularArticles->take(5) as $index => $popular)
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
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                            <div class="bg-gray-900 text-white px-4 py-3">
                                <h3 class="font-bold text-lg">Terbaru</h3>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach($latestArticles->take(5) as $latest)
                                <article class="p-4 hover:bg-gray-50 transition-colors">
                                    <a href="{{ route('article.show', $latest->slug) }}" class="block">
                                        <div class="flex gap-3">
                                            @if($latest->featured_image_url)
                                            <x-image-loader 
                                                :src="$latest->featured_image_url" 
                                                :alt="$latest->title" 
                                                wrapper-class="w-20 h-16 rounded flex-shrink-0"
                                            />
                                            @endif
                                            <div class="flex-1">
                                                <h4 class="font-bold text-sm text-gray-900 hover:text-blue-600 line-clamp-2 mb-1">{{ $latest->title }}</h4>
                                                <div class="text-xs text-gray-500">{{ $latest->published_at->diffForHumans() }}</div>
                                            </div>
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
</div>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Link berhasil disalin!');
    }).catch(err => {
        console.error('Failed to copy: ', err);
    });
}
</script>
@endsection
