@props(['position'])

@php
    // Use cached results to avoid intermittent DB variability and reduce load
    $ads = \App\Models\Ad::getCachedByPosition($position);
@endphp

@if($ads->count() > 0)
    <div class="ad-container-professional {{ $position }}">
        @if($position === 'sidebar')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item-professional sidebar-ad group">
                <div class="ad-label">
                    <span class="ad-badge">Advertisement</span>
                </div>
                <a href="{{ route('ad.click', $ad->id) }}" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link"
                   title="{{ $ad->title }}"
                   data-ad-id="{{ $ad->id }}"
                   data-ad-position="{{ $position }}">
                    <div class="ad-image-wrapper">
                            <img src="{{ $ad->full_image_url }}" 
                                alt="{{ $ad->title }}"
                                class="ad-image"
                                loading="eager"
                                onerror="this.onerror=null;this.src='{{ asset('images/ijul 1.png') }}';">
                        <div class="ad-overlay">
                            <svg class="ad-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </div>
                    </div>
                    @if($ad->title)
                    <div class="ad-content">
                        <h4 class="ad-title">{{ Str::limit($ad->title, 40) }}</h4>
                        <p class="ad-cta">Learn More →</p>
                    </div>
                    @endif
                </a>
                <div class="ad-footer">
                    <span class="ad-info-text">Sponsored Content</span>
                </div>
            </div>
            @endforeach
            
        @elseif($position === 'header')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item-professional header-ad group">
                <div class="ad-label-inline">
                    <span class="ad-badge-small">AD</span>
                </div>
                <a href="{{ route('ad.click', $ad->id) }}" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link-inline"
                   title="{{ $ad->title }}"
                   data-ad-id="{{ $ad->id }}"
                   data-ad-position="{{ $position }}">
                    <img src="{{ $ad->full_image_url }}" 
                        alt="{{ $ad->title }}"
                        class="ad-image-header"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ asset('images/ijul 1.png') }}';">
                </a>
            </div>
            @endforeach
            
        @elseif($position === 'footer')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item-professional footer-ad">
                <div class="ad-label-center">
                    <span class="ad-badge-small">ADVERTISEMENT</span>
                </div>
                <a href="{{ route('ad.click', $ad->id) }}" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link-block"
                   title="{{ $ad->title }}"
                   data-ad-id="{{ $ad->id }}"
                   data-ad-position="{{ $position }}">
                    <img src="{{ $ad->full_image_url }}" 
                        alt="{{ $ad->title }}"
                        class="ad-image-footer"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ asset('images/ijul 1.png') }}';">
                </a>
            </div>
            @endforeach
            
        @elseif($position === 'inline_content')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item-professional inline-ad group">
                <div class="ad-content-wrapper">
                    <div class="ad-label-top">
                        <span class="ad-badge-inline">Sponsored</span>
                    </div>
                    <a href="{{ route('ad.click', $ad->id) }}" 
                       target="_blank" 
                       rel="noopener noreferrer sponsored"
                       class="ad-link-card"
                       title="{{ $ad->title }}"
                       data-ad-id="{{ $ad->id }}"
                       data-ad-position="{{ $position }}">
                        <div class="ad-card">
                            <div class="ad-image-container">
                                  <img src="{{ $ad->full_image_url }}" 
                                      alt="{{ $ad->title }}"
                                      class="ad-image-content"
                                      loading="eager"
                                      onerror="this.onerror=null;this.src='{{ asset('images/ijul 1.png') }}';">
                                <div class="ad-hover-overlay">
                                    <span class="ad-hover-text">View Offer</span>
                                </div>
                            </div>
                            @if($ad->title)
                            <div class="ad-card-body">
                                <h3 class="ad-card-title">{{ $ad->title }}</h3>
                                <p class="ad-card-cta">Click to learn more →</p>
                            </div>
                            @endif
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        @endif
    </div>
@else
    <!-- Placeholder for empty ad slots -->
    @if($position === 'sidebar')
    <div class="ad-placeholder sidebar-placeholder">
        <div class="ad-placeholder-icon">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="ad-placeholder-title">Ad Space Available</p>
        <p class="ad-placeholder-size">300x250</p>
    </div>
    @elseif($position === 'header')
    <div class="ad-placeholder header-placeholder">
        <p class="ad-placeholder-title">Header Ad Space</p>
        <p class="ad-placeholder-size">728x90</p>
    </div>
    @elseif($position === 'footer')
    <div class="ad-placeholder footer-placeholder">
        <p class="ad-placeholder-title">Footer Ad Space</p>
        <p class="ad-placeholder-size">Full Width Banner</p>
    </div>
    @elseif($position === 'inline_content')
    <div class="ad-placeholder inline-placeholder">
        <div class="ad-placeholder-icon">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="ad-placeholder-title">Advertisement Slot</p>
        <p class="ad-placeholder-size">Sponsored content will appear here</p>
    </div>
    @endif
@endif

@if($ads->count() > 0)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track ad views when they come into viewport
    const adElements = document.querySelectorAll('a[data-ad-id]');
    const viewedAds = new Set();
    
    if (adElements.length > 0 && 'IntersectionObserver' in window) {
        const adObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio >= 0.5) {
                    const adId = entry.target.getAttribute('data-ad-id');
                    
                    if (!viewedAds.has(adId)) {
                        viewedAds.add(adId);
                        
                        // Track view via AJAX (non-blocking, fire-and-forget)
                        fetch(`/ad/view/${adId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            keepalive: true  // Continue even if page navigates away
                        }).catch(() => {}); // Silently fail, don't block UI
                        
                        // Stop observing once tracked
                        adObserver.unobserve(entry.target);
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px'
        });
        
        adElements.forEach(el => adObserver.observe(el));
    }
    
    // Track ad clicks with analytics
    adElements.forEach(adLink => {
        adLink.addEventListener('click', function(e) {
            const adId = this.getAttribute('data-ad-id');
            const position = this.getAttribute('data-ad-position');
            
            // Analytics tracking (if available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'ad_click', {
                    'ad_id': adId,
                    'ad_position': position
                });
            }
        });
    });
});
</script>
@endpush
@endif