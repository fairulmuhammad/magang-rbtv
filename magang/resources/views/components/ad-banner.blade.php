@props(['position'])

@php
    $ads = \App\Models\Ad::getByPosition($position);
@endphp

@if($ads->count() > 0)
    <div class="ad-container {{ $position === 'sidebar' ? 'text-center' : '' }}">
        @if($position === 'sidebar' || $position === 'header' || $position === 'footer')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item {{ $position === 'sidebar' ? 'mb-4' : 'py-2' }} rounded-lg overflow-hidden {{ $position === 'sidebar' ? 'bg-gray-50' : '' }}">
                <a href="{{ route('ad.click', $ad->id) }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="block hover:opacity-80 transition-all duration-300 hover:scale-105"
                   title="{{ $ad->title }}"
                   data-ad-id="{{ $ad->id }}">
                    <img src="{{ $ad->full_image_url }}" 
                         alt="{{ $ad->title }}"
                         class="w-full h-auto {{ $position === 'header' ? 'max-h-24' : ($position === 'sidebar' ? 'max-h-64' : 'max-h-32') }} object-cover rounded"
                         loading="lazy"
                         onerror="this.parentElement.parentElement.style.display='none'">
                </a>
                @if($position === 'sidebar')
                <div class="p-2">
                    <p class="text-xs text-gray-500 font-medium">Advertisement</p>
                    @if($ad->title)
                    <p class="text-xs text-gray-700 mt-1 font-semibold">{{ Str::limit($ad->title, 30) }}</p>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        @elseif($position === 'inline_content')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item my-8 text-center bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-xl border border-gray-200">
                <p class="text-xs text-gray-500 mb-3 uppercase tracking-widest font-semibold">Advertisement</p>
                <a href="{{ route('ad.click', $ad->id) }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-block hover:opacity-90 transition-all duration-300 hover:scale-105 group"
                   title="{{ $ad->title }}"
                   data-ad-id="{{ $ad->id }}">
                    <img src="{{ $ad->full_image_url }}" 
                         alt="{{ $ad->title }}"
                         class="max-w-full h-auto max-h-64 mx-auto rounded-lg shadow-md group-hover:shadow-lg transition-shadow"
                         loading="lazy"
                         onerror="this.parentElement.parentElement.style.display='none'">
                </a>
                @if($ad->title)
                <p class="text-sm text-gray-600 mt-3 font-medium">{{ $ad->title }}</p>
                @endif
            </div>
            @endforeach
        @endif
    </div>
@else
    @if($position === 'sidebar')
    <div class="bg-gray-100 p-6 text-center rounded-lg border-2 border-dashed border-gray-300">
        <div class="text-gray-400">
            <svg class="w-8 h-8 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="text-gray-500 text-sm font-medium">Ruang Iklan Tersedia</p>
        <p class="text-xs text-gray-400 mt-1">320x250px</p>
    </div>
    @elseif($position === 'header')
    <div class="bg-gray-100 p-4 text-center rounded border-2 border-dashed border-gray-300">
        <p class="text-gray-500 text-sm font-medium">Ruang Iklan Header</p>
        <p class="text-xs text-gray-400 mt-1">728x90px</p>
    </div>
    @elseif($position === 'footer')
    <div class="bg-gray-100 p-4 text-center rounded border-2 border-dashed border-gray-300">
        <p class="text-gray-500 text-sm font-medium">Ruang Iklan Footer</p>
        <p class="text-xs text-gray-400 mt-1">Full Width</p>
    </div>
    @elseif($position === 'inline_content')
    <div class="my-8 bg-gray-100 p-6 text-center rounded-lg border-2 border-dashed border-gray-300">
        <div class="text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="text-gray-500 text-lg font-medium">Ruang Iklan Konten</p>
        <p class="text-xs text-gray-400 mt-2">Iklan akan tampil di sini</p>
    </div>
    @endif
@endif

@if($ads->count() > 0)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track ad views when they come into viewport
    const adElements = document.querySelectorAll('a[data-ad-id]');
    
    if (adElements.length > 0 && 'IntersectionObserver' in window) {
        const adObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio >= 0.5) {
                    const adId = entry.target.getAttribute('data-ad-id');
                    
                    // Track view only once per page load
                    if (!entry.target.hasAttribute('data-viewed')) {
                        entry.target.setAttribute('data-viewed', 'true');
                        
                        // Send view tracking request
                        fetch(`/ad/view/${adId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            }
                        }).catch(console.error);
                    }
                }
            });
        }, { threshold: 0.5 });
        
        adElements.forEach(ad => {
            adObserver.observe(ad);
        });
    }
});
</script>
@endpush
@endif