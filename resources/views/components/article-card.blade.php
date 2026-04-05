<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300']) }}>
    <a href="{{ route('article.show', $article->slug) }}">
        @if($article->featured_image_url)
        <x-image-loader 
            :src="$article->featured_image_url" 
            :alt="$article->title" 
            wrapper-class="h-48"
        />
        @else
        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        @endif
    </a>
    <div class="p-4">
        <a href="{{ route('category.show', $article->category->slug) }}" 
           class="text-sm text-blue-600 font-semibold hover:text-blue-800 transition-colors">
            {{ $article->category->name }}
        </a>
        <h3 class="mt-2 font-bold text-lg leading-tight">
            <a href="{{ route('article.show', $article->slug) }}" 
               class="text-gray-900 hover:text-gray-700 transition-colors">
                {{ Str::limit($article->title, 80) }}
            </a>
        </h3>
        
        @if($showExcerpt ?? true)
        <p class="text-gray-600 text-sm mt-2 line-clamp-3">
            {{ Str::limit(strip_tags($article->content), 120) }}
        </p>
        @endif
        
        <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
            <div class="flex items-center space-x-2">
                <span>Oleh {{ $article->user->name }}</span>
                <span>&bull;</span>
                <span>{{ $article->published_at->format('d M Y') }}</span>
            </div>
            
            @if($showViews ?? true)
            <div class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span>{{ $article->view_count ?? 0 }}</span>
            </div>
            @endif
        </div>
        
        @if($article->tags->count() > 0)
        <div class="mt-3 flex flex-wrap gap-1">
            @foreach($article->tags->take(3) as $tag)
            <a href="{{ route('tag.show', $tag->slug) }}" 
               class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full hover:bg-gray-200 transition-colors">
                #{{ $tag->name }}
            </a>
            @endforeach
        </div>
        @endif
    </div>
</div>