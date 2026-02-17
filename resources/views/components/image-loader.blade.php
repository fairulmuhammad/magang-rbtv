@props(['src', 'alt' => '', 'class' => '', 'wrapperClass' => '', 'loading' => 'lazy'])

@php
    $skeletonId = 'skeleton-' . uniqid();
@endphp

<div 
    class="relative overflow-hidden bg-gray-200 {{ $wrapperClass }}"
    style="min-height: 100px;"
>
    <!-- Skeleton / Placeholder -->
    <div 
        class="absolute inset-0 bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 animate-pulse"
        id="{{ $skeletonId }}"
    ></div>
    
    <!-- Image -->
    <img 
        src="{{ $src }}" 
        alt="{{ $alt }}" 
        loading="{{ $loading }}"
        class="relative w-full h-full object-cover opacity-0 transition-opacity duration-500 ease-in-out {{ $class }}"
        onload="
            const skeleton = document.getElementById('{{ $skeletonId }}');
            if (skeleton) skeleton.style.display = 'none';
            this.classList.remove('opacity-0');
            this.classList.add('opacity-100');
        "
        onerror="
            const skeleton = document.getElementById('{{ $skeletonId }}');
            if (skeleton) skeleton.style.display = 'none';
            this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22300%22%3E%3Crect width=%22400%22 height=%22300%22 fill=%22%23e5e7eb%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2218%22 fill=%22%239ca3af%22%3EImage Not Found%3C/text%3E%3C/svg%3E';
            this.classList.remove('opacity-0');
            this.classList.add('opacity-100');
        "
    >
</div>
