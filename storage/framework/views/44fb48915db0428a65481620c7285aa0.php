<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <link rel="icon" href="<?php echo e(asset('images/logo-rbtv.png')); ?>" type="image/x-icon">

    <title><?php echo $__env->yieldContent('title', $title ?? 'Kabar Jogja - Portal Berita RBTV Jogja'); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo e($description ?? 'Portal berita terkini Jogja dan sekitarnya. Dapatkan informasi politik, olahraga, teknologi, budaya, ekonomi, dan kesehatan dari RBTV Jogja.'); ?>">
    <meta name="keywords" content="<?php echo e($keywords ?? 'berita jogja, rbtv, portal berita, jogja news, yogyakarta'); ?>">
    
    <?php echo $__env->yieldContent('meta'); ?>
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo e($title ?? 'Kabar Jogja - Portal Berita RBTV Jogja'); ?>">
    <meta property="og:description" content="<?php echo e($description ?? 'Portal berita terkini Jogja dan sekitarnya'); ?>">
    <meta property="og:image" content="<?php echo e($ogImage ?? asset('images/logo-og.png')); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:type" content="website">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/homepage-enhanced.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/ads-professional.css')); ?>">
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- News Ticker -->
    <?php if(isset($showTicker) && $showTicker): ?>
    <div class="bg-red-600 text-white py-2 px-4 overflow-hidden">
        <div class="flex items-center">
            <span class="bg-white text-red-600 px-3 py-1 text-sm font-bold mr-4 rounded">BREAKING</span>
            <div class="ticker-content whitespace-nowrap animate-scroll">
                <span id="ticker-text"><?php echo e($tickerText ?? 'Portal Berita Kabar Jogja - Informasi Terkini Yogyakarta dan Sekitarnya'); ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 2-Layer Sticky Header -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
        <!-- Top Layer: Logo + Search + Login -->
        <div class="border-b border-gray-200">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <a href="<?php echo e(route('home')); ?>" class="flex-shrink-0">
                        <div>
                            <!-- <h1 class="text-2xl font-bold text-blue-600">KABAR JOGJA</h1> -->
                            <!-- <p class="text-xs text-gray-600">Portal Berita RBTV Jogja</p> -->
                            <img src="<?php echo e(asset('images/logo_home_kj-cropped.png')); ?>" alt="RBTV Logo" class="h-12 w-auto">
                        </div>
                    </a>
                    
                    <!-- Search Bar -->
                    <div class="flex-1 max-w-xl mx-4 lg:mx-8">
                        <form action="<?php echo e(route('search')); ?>" method="GET" class="flex">
                            <input 
                                type="text" 
                                name="q" 
                                placeholder="Cari artikel..." 
                                value="<?php echo e(request('q')); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <button type="submit" class="px-4 lg:px-6 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    
                    <!-- Login Button -->
                    <div class="flex items-center">
                        <a href="<?php echo e(route('filament.admin.auth.login')); ?>" 
                           class="px-4 lg:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm lg:text-base whitespace-nowrap">
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Layer: Navigation Menu with Gradient -->
        <div class="relative overflow-hidden">
            <!-- Base gradient background -->
            <div class="relative py-3 overflow-hidden" style="background: linear-gradient(90deg, rgba(255,255,255,0.95) 0%, rgba(96,165,250,0.35) 8%, rgba(37,99,235,0.95) 20%, rgba(37,99,235,0.98) 80%, rgba(96,165,250,0.35) 92%, rgba(255,255,255,0.95) 100%);">
                <!-- <div class="absolute inset-0 opacity-70 pointer-events-none" style="background: radial-gradient(circle at top, rgba(255,255,255,0.45), transparent 55%), radial-gradient(circle at bottom, rgba(255,255,255,0.35), transparent 60%);"></div> -->
                <div class="absolute inset-y-0 left-0 w-48 bg-gradient-to-r from-white/90 via-white/50 to-transparent pointer-events-none z-0"></div>
                <div class="absolute inset-y-0 right-0 w-48 bg-gradient-to-l from-white/90 via-white/50 to-transparent pointer-events-none z-0"></div>
                <div class="container mx-auto px-4">
                    <nav class="hidden md:flex items-center justify-center space-x-1 relative z-10">
                        <a href="<?php echo e(route('home')); ?>" 
                           class="px-4 py-2 text-white hover:bg-blue-700/50 transition-colors font-medium">
                            Home
                        </a>
                        <?php $__currentLoopData = $categories->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('category.show', $category->slug)); ?>" 
                               class="px-4 py-2 text-white hover:bg-blue-700/50 transition-colors font-medium">
                                <?php echo e($category->name); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <?php echo $__env->yieldContent('content'); ?>

    <!-- Footer Ads (Before Footer) -->
    <div class="bg-gray-100 py-4 border-t">
        <div class="container mx-auto px-4">
            <?php if (isset($component)) { $__componentOriginal05dc54befcc6d0564df630d9fd35ccf3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal05dc54befcc6d0564df630d9fd35ccf3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ad-banner','data' => ['position' => 'footer']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ad-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['position' => 'footer']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal05dc54befcc6d0564df630d9fd35ccf3)): ?>
<?php $attributes = $__attributesOriginal05dc54befcc6d0564df630d9fd35ccf3; ?>
<?php unset($__attributesOriginal05dc54befcc6d0564df630d9fd35ccf3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal05dc54befcc6d0564df630d9fd35ccf3)): ?>
<?php $component = $__componentOriginal05dc54befcc6d0564df630d9fd35ccf3; ?>
<?php unset($__componentOriginal05dc54befcc6d0564df630d9fd35ccf3); ?>
<?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-100 border-t-4 border-blue-600">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <!-- Logo and Copyright -->
                <div class="flex items-center gap-4">
                    <img src="<?php echo e(asset('images/logo-rbtv.png')); ?>" alt="RBTV Logo" class="h-12 w-auto">
                    <p class="text-sm text-gray-600">
                        © <?php echo e(date('Y')); ?> Kabar Jogja. PT Reksa Birama Televisi. All Rights Reserved.
                    </p>
                </div>
                
                <!-- Navigation Links -->
                <div class="flex items-center gap-6">
                    <a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-700 hover:text-blue-600 transition-colors font-medium">
                        Tentang Kami
                    </a>
                    <a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-700 hover:text-blue-600 transition-colors font-medium">
                        Siaran
                    </a>
                    <a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-700 hover:text-blue-600 transition-colors font-medium">
                        Streaming
                    </a>
                </div>
                
                <!-- Contact Us -->
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-700 font-medium">Contact Us:</span>
                    <div class="flex items-center gap-3">
                        <!-- Instagram -->
                        <a href="https://instagram.com/rbtvjogja" target="_blank" class="text-gray-700 hover:text-pink-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        
                        <!-- YouTube -->
                        <a href="https://youtube.com/@rbtvjogja" target="_blank" class="text-gray-700 hover:text-red-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        
                        <!-- WhatsApp -->
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-gray-700 hover:text-green-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </a>
                        
                        <!-- Phone -->
                        <a href="tel:+622741234567" class="text-gray-700 hover:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /app/resources/views/layouts/app.blade.php ENDPATH**/ ?>