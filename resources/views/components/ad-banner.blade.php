@props(['position'])

@php
    $ads = \App\Models\Ad::getByPosition($position);
@endphp

@if($ads->count() > 0)
    <div class="ad-container {{ $position === 'sidebar' ? 'text-center' : '' }}">
        @if($position === 'sidebar' || $position === 'header' || $position === 'footer')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item {{ $position === 'sidebar' ? 'mb-4' : 'py-2' }}">
                <a href="{{ $ad->link_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="block hover:opacity-80 transition-opacity">
                    <img src="{{ $ad->image_url }}" 
                         alt="{{ $ad->title }}"
                         class="w-full h-auto {{ $position === 'header' ? 'max-h-24' : ($position === 'sidebar' ? 'max-h-64' : 'max-h-32') }} object-contain">
                </a>
                @if($position === 'sidebar')
                <p class="text-xs text-gray-500 mt-2">Advertisement</p>
                @endif
            </div>
            @endforeach
        @elseif($position === 'inline_content')
            @foreach($ads->take(1) as $ad)
            <div class="ad-item my-6 text-center bg-gray-50 p-4 rounded">
                <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide">Advertisement</p>
                <a href="{{ $ad->link_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-block hover:opacity-80 transition-opacity">
                    <img src="{{ $ad->image_url }}" 
                         alt="{{ $ad->title }}"
                         class="max-w-full h-auto max-h-48 mx-auto">
                </a>
            </div>
            @endforeach
        @endif
    </div>
@else
    @if($position === 'sidebar')
    <div class="bg-gray-100 p-6 text-center rounded">
        <p class="text-gray-500 text-sm">Ruang Iklan Tersedia</p>
        <p class="text-xs text-gray-400 mt-1">320x250</p>
    </div>
    @elseif($position === 'header')
    <div class="bg-gray-100 p-4 text-center">
        <p class="text-gray-500 text-sm">Ruang Iklan Header</p>
    </div>
    @elseif($position === 'footer')
    <div class="bg-gray-100 p-4 text-center">
        <p class="text-gray-500 text-sm">Ruang Iklan Footer</p>
    </div>
    @elseif($position === 'inline_content')
    <div class="my-6 bg-gray-100 p-6 text-center rounded">
        <p class="text-gray-500 text-sm">Ruang Iklan Konten</p>
    </div>
    @endif
@endif