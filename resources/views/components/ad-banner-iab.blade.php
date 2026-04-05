@props(['position', 'size' => 'auto'])

@php
    // Get ads for this position
    $ads = \App\Models\Ad::getCachedByPosition($position);
    
    // Define IAB standard sizes and their properties
    $adSizes = [
        'leaderboard' => ['width' => 728, 'height' => 90, 'class' => 'ad-leaderboard'],
        'super-leaderboard' => ['width' => 970, 'height' => 90, 'class' => 'ad-super-leaderboard'],
        'medium-rectangle' => ['width' => 300, 'height' => 250, 'class' => 'ad-medium-rectangle'],
        'large-rectangle' => ['width' => 336, 'height' => 280, 'class' => 'ad-large-rectangle'],
        'half-page' => ['width' => 300, 'height' => 600, 'class' => 'ad-half-page'],
        'mobile-banner' => ['width' => 320, 'height' => 50, 'class' => 'ad-mobile-banner'],
    ];
    
    // Auto-detect size based on position if not specified
    if ($size === 'auto') {
        $size = match($position) {
            'header' => 'leaderboard',
            'footer' => 'super-leaderboard',
            'sidebar' => 'medium-rectangle',
            'sidebar-secondary' => 'medium-rectangle',
            'inline_content' => 'leaderboard',
            'article_top' => 'large-rectangle',
            'article_mid' => 'medium-rectangle',
            'article_bottom' => 'leaderboard',
            default => 'medium-rectangle',
        };
    }
    
    $currentSize = $adSizes[$size] ?? $adSizes['medium-rectangle'];
    $isSticky = in_array($position, ['sidebar', 'sidebar-secondary']);
    $lazyLoad = !in_array($position, ['header', 'sidebar']); // Load header & sidebar immediately
@endphp

@if($ads->count() > 0)
    @php $ad = $ads->first() @endphp
    
    <div class="ad-wrapper-iab {{ $currentSize['class'] }} {{ $isSticky ? 'ad-sticky-container' : '' }}" data-ad-position="{{ $position }}">
        <!-- Ad Label -->
        <div class="ad-label-iab">
            <span>Advertisement</span>
        </div>
        
        <!-- Ad Content -->
        <a href="{{ route('ad.click', $ad->id) }}" 
           target="_blank" 
           rel="noopener noreferrer sponsored"
           class="ad-link-iab"
           data-ad-id="{{ $ad->id }}">
            <div class="ad-image-container-iab" style="width: {{ $currentSize['width'] }}px; height: {{ $currentSize['height'] }}px;">
                <img src="{{ $ad->full_image_url }}" 
                     alt="{{ $ad->title }}"
                     class="ad-image-iab"
                     {{ $lazyLoad ? 'loading="lazy"' : 'loading="eager"' }}
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-ad.png') }}';">
            </div>
        </a>
    </div>
@else
    <!-- Placeholder when no ads available -->
    <div class="ad-wrapper-iab {{ $currentSize['class'] }} ad-placeholder" data-ad-position="{{ $position }}">
        <div class="ad-label-iab">
            <span>Advertisement</span>
        </div>
        <div class="ad-image-container-iab" style="width: {{ $currentSize['width'] }}px; height: {{ $currentSize['height'] }}px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 14px;">
            Ad Space: {{ $currentSize['width'] }}×{{ $currentSize['height'] }}
        </div>
    </div>
@endif
