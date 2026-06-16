Image Skeleton Loading Guideline
1. Concept
The goal is to improve Perceived Performance by showing a shimmering gray placeholder (skeleton) while an image is fetching. Once the image is fully loaded, the skeleton is hidden, and the image fades in.

2. Technical Stack
Framework: Laravel Blade
Styling: Tailwind CSS v4 (using @theme or utility classes)
Scripting: Vanilla JavaScript (lightweight, no extra dependencies)
3. Implementation Logic
Wrapper: A div container that holds both the skeleton and the img.
Skeleton: A div with a gray background and a CSS animation (pulse/shimmer).
Image: The img tag, initially hidden (opacity-0) or positioned absolutely.
Event: Listen for the load event on the img.
Transition: When loaded, remove the skeleton and set img to opacity-100.
4. Proposed Blade Component
Create a reusable component: resources/views/components/image-loader.blade.php.

html
@props(['src', 'alt' => '', 'class' => ''])
<div 
    x-data="{ loaded: false }" 
    class="relative overflow-hidden bg-gray-200 {{ $class }}"
    style="min-height: 100px;" {{-- Optional min-height to prevent collapse --}}
>
    <!-- Skeleton / Placeholder -->
    <div 
        class="absolute inset-0 bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 animate-pulse"
        style="display: block;"
        id="skeleton-{{ $id = Str::random(8) }}"
    ></div>
    <!-- Image -->
    <img 
        src="{{ $src }}" 
        alt="{{ $alt }}" 
        loading="lazy"
        class="w-full h-full object-cover opacity-0 transition-opacity duration-500 ease-in-out"
        onload="
            document.getElementById('skeleton-{{ $id }}').style.display = 'none'; 
            this.classList.remove('opacity-0');
        "
        onerror="
            document.getElementById('skeleton-{{ $id }}').style.display = 'none'; 
            this.src = 'https://via.placeholder.com/800x400?text=Image+Error'; 
            this.classList.remove('opacity-0');
        "
    >
</div>
Explanation of the Code:
relative container: Confines the absolute skeleton.
animate-pulse: Tailwind utility for the loading shimmer effect.
opacity-0: Hides the image initially.
onload: Inline JS (simplest for this use case) to swap visibility.
Hides skeleton by ID.
Removes opacity-0 to trigger the CSS transition fade-in.
onerror: Handles broken links by showing a fallback.
5. Usage
html
<x-image-loader 
    src="{{ $article->featured_image_url }}" 
    alt="{{ $article->title }}" 
    class="w-full h-48 md:h-64 rounded-lg"
/>
6. Next Steps
Create the resources/views/components/image-loader.blade.php file.
Replace standard <img> tags in 
resources/views/pages/home.blade.php
 and 
article-card.blade.php
 with this component.