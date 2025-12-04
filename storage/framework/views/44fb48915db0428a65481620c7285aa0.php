<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', $title ?? 'Kabar Jogja - Portal Berita RBTV Jogja'); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo-footer.png')); ?>">
    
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
                            <h1 class="text-2xl font-bold text-blue-600">KABAR JOGJA</h1>
                            <p class="text-xs text-gray-600">Portal Berita RBTV Jogja</p>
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
        
        <!-- Bottom Layer: Navigation Menu -->
        <div class="bg-blue-600">
            <div class="container mx-auto px-4">
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="<?php echo e(route('home')); ?>" 
                       class="px-4 py-3 text-white hover:bg-blue-700 transition-colors font-medium">
                        Home
                    </a>
                    <?php $__currentLoopData = $categories->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('category.show', $category->slug)); ?>" 
                           class="px-4 py-3 text-white hover:bg-blue-700 transition-colors font-medium">
                            <?php echo e($category->name); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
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
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kabar Jogja</h3>
                    <p class="text-gray-400 mb-4">
                        Portal berita terpercaya untuk informasi terkini Yogyakarta dan sekitarnya. 
                        Menyajikan berita politik, olahraga, teknologi, budaya, ekonomi, dan kesehatan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.263.098.119.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.624 0 11.99-5.367 11.99-11.989C24.007 5.367 18.641.001.017.001z.017 0z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kategori</h3>
                    <ul class="space-y-2">
                        <?php $__currentLoopData = $categories->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e(route('category.show', $category->slug)); ?>" 
                               class="text-gray-400 hover:text-white transition-colors">
                                <?php echo e($category->name); ?>

                            </a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <div class="text-gray-400 space-y-2">
                        <p>RBTV Jogja</p>
                        <p>Jl. Malioboro No. 123</p>
                        <p>Yogyakarta 55271</p>
                        <p>Email: redaksi@kabarjogja.rbtvjogja.tv</p>
                        <p>Telp: (0274) 123-4567</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo e(date('Y')); ?> Kabar Jogja - RBTV Jogja. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /app/resources/views/layouts/app.blade.php ENDPATH**/ ?>