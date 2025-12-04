<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($query ? "Hasil Pencarian: $query" : 'Pencarian'); ?> - Kabar Jogja</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo-footer.png')); ?>">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo e($query ? "Hasil pencarian untuk '$query'" : 'Cari berita terkini'); ?> di Kabar Jogja - Portal berita terpercaya">
    <meta name="keywords" content="pencarian berita, <?php echo e($query); ?>, kabar jogja, berita terkini">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- 2-Layer Sticky Header (same as layouts/app.blade.php) -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
        <!-- Top Layer: Logo + Search + Login -->
        <div class="border-b border-gray-200">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-3">
                            <div class="text-2xl lg:text-3xl font-bold text-gray-900">KABAR JOGJA</div>
                            <div class="hidden lg:block text-sm text-gray-600">Portal Berita RBTV Jogja</div>
                        </a>
                    </div>

                    <!-- Search Bar -->
                    <div class="flex-1 max-w-md mx-4 lg:mx-8">
                        <form action="<?php echo e(route('search')); ?>" method="GET" class="flex">
                            <input type="text" 
                                   name="q" 
                                   value="<?php echo e($query); ?>" 
                                   placeholder="Cari berita..." 
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <button type="submit" class="px-4 lg:px-6 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Login Button -->
                    <div class="flex-shrink-0">
                        <a href="<?php echo e(route('filament.admin.auth.login')); ?>" class="px-4 lg:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm lg:text-base whitespace-nowrap">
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
                    <?php if($categories->count() > 0): ?>
                        <?php $__currentLoopData = $categories->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('category.show', $category->slug)); ?>" 
                           class="px-4 py-3 text-white hover:bg-blue-700 transition-colors font-medium">
                            <?php echo e($category->name); ?>

                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </div>
    <main class="max-w-7xl mx-auto px-4 py-6">
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-6">
            <a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900"><?php echo e($query ? "Pencarian: $query" : 'Pencarian'); ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Search Results Content -->
            <div class="lg:col-span-3">
                <!-- Search Header -->
                <div class="mb-6">
                    <?php if($query): ?>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            Hasil Pencarian untuk: "<?php echo e($query); ?>"
                        </h1>
                        <p class="text-gray-600">
                            Ditemukan <?php echo e($articles->total()); ?> artikel
                        </p>
                    <?php else: ?>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            Pencarian Berita
                        </h1>
                        <p class="text-gray-600">
                            Masukkan kata kunci untuk mencari berita
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Search Results -->
                <?php if($articles->count() > 0): ?>
                    <div class="space-y-6">
                        <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col md:flex-row">
                                <!-- Article Image -->
                                <div class="md:w-1/3 flex-shrink-0">
                                    <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="block h-full">
                                        <?php if($article->featured_image_url): ?>
                                            <img src="<?php echo e($article->featured_image_url); ?>" 
                                                 alt="<?php echo e($article->title); ?>"
                                                 onerror="this.src='https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=400&h=300&fit=crop'; this.onerror=null;"
                                                 class="w-full h-48 md:h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-48 md:h-full bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center">
                                                <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                </div>
                                
                                <!-- Article Content -->
                                <div class="md:w-2/3 p-6 flex flex-col">
                                    <div class="mb-3">
                                        <a href="<?php echo e(route('category.show', $article->category->slug)); ?>" 
                                           class="inline-block bg-blue-600 text-white text-xs px-3 py-1 rounded-full font-semibold hover:bg-blue-700 transition-colors">
                                            <?php echo e($article->category->name); ?>

                                        </a>
                                    </div>
                                    
                                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-3 leading-tight">
                                        <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="hover:text-blue-600 transition-colors">
                                            <?php echo e($article->title); ?>

                                        </a>
                                    </h2>
                                    
                                    <p class="text-gray-600 mb-4 leading-relaxed line-clamp-2 flex-grow">
                                        <?php echo e(Str::limit(strip_tags($article->content), 180)); ?>

                                    </p>
                                    
                                    <div class="flex flex-wrap items-center justify-between text-sm text-gray-500 gap-3 mt-auto">
                                        <div class="flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <?php echo e($article->user->name); ?>

                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <?php echo e($article->published_at->format('d M Y, H:i')); ?> WIB
                                            </span>
                                        </div>
                                        
                                        <?php if($article->tags->count() > 0): ?>
                                            <div class="flex flex-wrap gap-1">
                                                <?php $__currentLoopData = $article->tags->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded hover:bg-gray-200 transition-colors">
                                                        #<?php echo e($tag->name); ?>

                                                    </span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Pagination -->
                    <?php if($articles->hasPages()): ?>
                        <div class="mt-8">
                            <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 rounded-lg shadow-sm">
                                <div class="flex flex-1 justify-between sm:hidden">
                                    <?php if($articles->onFirstPage()): ?>
                                        <span class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500">
                                            Previous
                                        </span>
                                    <?php else: ?>
                                        <a href="<?php echo e($articles->appends(request()->query())->previousPageUrl()); ?>" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Previous
                                        </a>
                                    <?php endif; ?>

                                    <?php if($articles->hasMorePages()): ?>
                                        <a href="<?php echo e($articles->appends(request()->query())->nextPageUrl()); ?>" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Next
                                        </a>
                                    <?php else: ?>
                                        <span class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500">
                                            Next
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm text-gray-700">
                                            Showing <span class="font-medium"><?php echo e($articles->firstItem() ?? 0); ?></span> to <span class="font-medium"><?php echo e($articles->lastItem() ?? 0); ?></span> of <span class="font-medium"><?php echo e($articles->total()); ?></span> results
                                        </p>
                                    </div>
                                    <div>
                                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                            
                                            <?php if($articles->onFirstPage()): ?>
                                                <span class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            <?php else: ?>
                                                <a href="<?php echo e($articles->appends(request()->query())->previousPageUrl()); ?>" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                                                    </svg>
                                                </a>
                                            <?php endif; ?>

                                            
                                            <?php $__currentLoopData = $articles->appends(request()->query())->getUrlRange(1, $articles->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($page == $articles->currentPage()): ?>
                                                    <span class="relative z-10 inline-flex items-center bg-blue-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"><?php echo e($page); ?></span>
                                                <?php else: ?>
                                                    <a href="<?php echo e($url); ?>" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0"><?php echo e($page); ?></a>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            
                                            <?php if($articles->hasMorePages()): ?>
                                                <a href="<?php echo e($articles->appends(request()->query())->nextPageUrl()); ?>" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                                    </svg>
                                                </a>
                                            <?php else: ?>
                                                <span class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            <?php endif; ?>
                                        </nav>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    <?php endif; ?>
                    <?php else: ?>
                        <!-- No Results -->
                        <div class="text-center py-12">
                            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">
                                <?php if($query): ?>
                                    Tidak ada hasil ditemukan untuk "<?php echo e($query); ?>"
                                <?php else: ?>
                                    Mulai pencarian Anda
                                <?php endif; ?>
                            </h3>
                            <p class="mt-2 text-gray-500">
                                <?php if($query): ?>
                                    Coba gunakan kata kunci yang berbeda atau lebih umum.
                                <?php else: ?>
                                    Ketik kata kunci di kotak pencarian untuk menemukan berita.
                                <?php endif; ?>
                            </p>
                            
                            <?php if($query): ?>
                                <!-- Search Suggestions -->
                                <div class="mt-8 text-left">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Saran pencarian:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <h5 class="text-sm font-medium text-gray-600 mb-2">Kategori populer:</h5>
                                            <div class="flex flex-wrap gap-2">
                                                <?php $__currentLoopData = $categories->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="<?php echo e(route('search')); ?>?q=<?php echo e($category->name); ?>" 
                                                   class="inline-block bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs px-3 py-1 rounded-full transition-colors">
                                                    <?php echo e($category->name); ?>

                                                </a>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="text-sm font-medium text-gray-600 mb-2">Tag populer:</h5>
                                            <div class="flex flex-wrap gap-2">
                                                <?php $__currentLoopData = $popularTags->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="<?php echo e(route('search')); ?>?q=<?php echo e($tag->name); ?>" 
                                                   class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs px-3 py-1 rounded-full transition-colors">
                                                    #<?php echo e($tag->name); ?>

                                                </a>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Popular Searches -->
                                <div class="mt-8 text-left">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Pencarian populer:</h4>
                                    <div class="flex flex-wrap justify-center gap-2">
                                        <a href="<?php echo e(route('search')); ?>?q=politik" class="inline-block bg-blue-100 hover:bg-blue-200 text-blue-700 text-sm px-4 py-2 rounded-full transition-colors">Politik</a>
                                        <a href="<?php echo e(route('search')); ?>?q=ekonomi" class="inline-block bg-green-100 hover:bg-green-200 text-green-700 text-sm px-4 py-2 rounded-full transition-colors">Ekonomi</a>
                                        <a href="<?php echo e(route('search')); ?>?q=olahraga" class="inline-block bg-yellow-100 hover:bg-yellow-200 text-yellow-700 text-sm px-4 py-2 rounded-full transition-colors">Olahraga</a>
                                        <a href="<?php echo e(route('search')); ?>?q=teknologi" class="inline-block bg-purple-100 hover:bg-purple-200 text-purple-700 text-sm px-4 py-2 rounded-full transition-colors">Teknologi</a>
                                        <a href="<?php echo e(route('search')); ?>?q=kesehatan" class="inline-block bg-red-100 hover:bg-red-200 text-red-700 text-sm px-4 py-2 rounded-full transition-colors">Kesehatan</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-1" aria-label="Search sidebar">
                <div class="lg:sticky lg:top-24 space-y-6">
                    <!-- Popular Articles -->
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="bg-blue-600 text-white px-4 py-3 font-bold text-sm">
                            TERPOPULER
                        </div>
                        <div class="p-4 space-y-3">
                            <?php $__currentLoopData = $popularArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $popular): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-start space-x-3 pb-3 <?php echo e(!$loop->last ? 'border-b border-gray-100' : ''); ?>">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    <?php echo e($index + 1); ?>

                                </span>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 leading-tight hover:text-blue-600">
                                        <a href="<?php echo e(route('article.show', $popular->slug)); ?>">
                                            <?php echo e(Str::limit($popular->title, 80)); ?>

                                        </a>
                                    </h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo e($popular->category->name ?? 'Politik'); ?> • <?php echo e($popular->published_at->format('d M Y')); ?>

                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 font-bold">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                KATEGORI
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="space-y-1">
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('category.show', $category->slug)); ?>" 
                                   class="flex justify-between items-center py-2.5 px-3 hover:bg-blue-50 rounded-lg transition-all duration-200 group">
                                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600"><?php echo e($category->name); ?></span>
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full group-hover:bg-blue-100 group-hover:text-blue-600 transition-all">
                                        <?php echo e($category->articles_count); ?>

                                    </span>
                                </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Tags -->
                    <?php if($popularTags->count() > 0): ?>
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 font-bold">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                TAG POPULER
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $popularTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('search')); ?>?q=<?php echo e($tag->name); ?>" 
                                   class="inline-block bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs px-3 py-1.5 rounded-full transition-all duration-200 hover:shadow-sm font-medium">
                                    #<?php echo e($tag->name); ?>

                                    <span class="text-gray-500 ml-1">(<?php echo e($tag->articles_count); ?>)</span>
                                </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </aside>
            </div>
    </main>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput.closest('form');
            let searchTimeout;
            let suggestionsContainer;

            // Create suggestions container
            function createSuggestionsContainer() {
                if (suggestionsContainer) return;
                
                suggestionsContainer = document.createElement('div');
                suggestionsContainer.className = 'absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-b-lg shadow-lg z-50 max-h-64 overflow-y-auto hidden';
                suggestionsContainer.style.marginTop = '-1px';
                
                const inputContainer = searchInput.parentElement;
                inputContainer.style.position = 'relative';
                inputContainer.appendChild(suggestionsContainer);
            }

            // Show suggestions
            function showSuggestions(data) {
                if (!suggestionsContainer) createSuggestionsContainer();
                
                suggestionsContainer.innerHTML = '';
                
                if (data.articles.length === 0 && data.categories.length === 0) {
                    suggestionsContainer.classList.add('hidden');
                    return;
                }

                // Add articles
                if (data.articles.length > 0) {
                    const articlesHeader = document.createElement('div');
                    articlesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    articlesHeader.textContent = 'Artikel';
                    suggestionsContainer.appendChild(articlesHeader);

                    data.articles.forEach(article => {
                        const item = document.createElement('a');
                        item.href = `/article/${article.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-gray-900">${article.title}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                // Add categories
                if (data.categories.length > 0) {
                    const categoriesHeader = document.createElement('div');
                    categoriesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    categoriesHeader.textContent = 'Kategori';
                    suggestionsContainer.appendChild(categoriesHeader);

                    data.categories.forEach(category => {
                        const item = document.createElement('a');
                        item.href = `/category/${category.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-blue-600">Kategori: ${category.name}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                suggestionsContainer.classList.remove('hidden');
            }

            // Hide suggestions
            function hideSuggestions() {
                if (suggestionsContainer) {
                    suggestionsContainer.classList.add('hidden');
                }
            }

            // Fetch suggestions
            function fetchSuggestions(query) {
                if (query.length < 2) {
                    hideSuggestions();
                    return;
                }

                fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => showSuggestions(data))
                    .catch(() => hideSuggestions());
            }

            // Search input event listeners
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length >= 2) {
                    searchTimeout = setTimeout(() => fetchSuggestions(query), 300);
                } else {
                    hideSuggestions();
                }
            });

            searchInput.addEventListener('focus', function() {
                const query = this.value.trim();
                if (query.length >= 2) {
                    fetchSuggestions(query);
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchForm.contains(e.target)) {
                    hideSuggestions();
                }
            });

            // Keyboard navigation
            searchInput.addEventListener('keydown', function(e) {
                if (!suggestionsContainer || suggestionsContainer.classList.contains('hidden')) return;
                
                const items = suggestionsContainer.querySelectorAll('a');
                let currentIndex = -1;
                
                items.forEach((item, index) => {
                    if (item.classList.contains('bg-blue-100')) {
                        currentIndex = index;
                        item.classList.remove('bg-blue-100');
                    }
                });

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'Enter' && currentIndex >= 0) {
                    e.preventDefault();
                    items[currentIndex].click();
                } else if (e.key === 'Escape') {
                    hideSuggestions();
                    searchInput.blur();
                }
            });
        });
    </script>
</body>
</html><?php /**PATH /app/resources/views/pages/search.blade.php ENDPATH**/ ?>