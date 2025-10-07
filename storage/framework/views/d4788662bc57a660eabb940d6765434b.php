<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($article->title); ?> - Kabar Jogja</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo e($article->excerpt ?? Str::limit(strip_tags($article->content), 160)); ?>">
    <meta name="keywords" content="<?php echo e($article->tags->pluck('name')->implode(', ')); ?>">
    <meta name="author" content="<?php echo e($article->user->name); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo e($article->title); ?>">
    <meta property="og:description" content="<?php echo e($article->excerpt ?? Str::limit(strip_tags($article->content), 160)); ?>">
    <meta property="og:image" content="<?php echo e($article->featured_image_url); ?>">
    <meta property="og:url" content="<?php echo e(request()->url()); ?>">
    <meta property="og:type" content="article">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($article->title); ?>">
    <meta name="twitter:description" content="<?php echo e($article->excerpt ?? Str::limit(strip_tags($article->content), 160)); ?>">
    <meta name="twitter:image" content="<?php echo e($article->featured_image_url); ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo e(request()->url()); ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $article->title,
        'author' => [
            '@type' => 'Person',
            'name' => $article->user->name
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Kabar Jogja',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('logo.png')
            ]
        ],
        'datePublished' => $article->published_at->toISOString(),
        'dateModified' => $article->updated_at->toISOString(),
        'description' => $article->excerpt ?? Str::limit(strip_tags($article->content), 160),
        'image' => $article->featured_image_url,
        'articleSection' => $article->category->name,
        'keywords' => $article->tags->pluck('name')->implode(', ')
    ]); ?>

    </script>
</head>
<body class="bg-white">
    <div class="flex overflow-hidden flex-col bg-white">
        <!-- Header -->
        <header class="flex overflow-hidden flex-col justify-center px-44 py-1.5 w-full bg-white min-h-[71px] max-md:px-5 max-md:max-w-full">
            <div class="flex flex-wrap justify-between items-center w-full max-md:max-w-full">
                <!-- Logo -->
                <div class="flex flex-col items-start self-stretch pt-2.5 pb-4 my-auto text-3xl font-bold min-w-60 w-[365px]">
                    <h1><a href="<?php echo e(route('home')); ?>">Kabar Jogja</a></h1>
                </div>

                <!-- Search Bar -->
                <div class="flex justify-between items-center self-stretch my-auto min-w-60 w-[365px]">
                    <div class="flex overflow-hidden flex-col flex-1 shrink justify-center self-stretch py-1 my-auto text-sm text-center bg-white rounded-lg border border-solid basis-[34px] border-neutral-200 min-w-60 text-stone-500">
                        <div class="flex gap-2.5 items-center w-full">
                            <div class="self-stretch my-auto w-[98px]">Cari berita</div>
                        </div>
                    </div>
                    <button class="flex overflow-hidden gap-2.5 justify-center items-center self-stretch px-4 py-1.5 my-auto bg-yellow-600 rounded-lg w-[52px]">
                        <img src="https://api.builder.io/api/v1/image/assets/TEMP/a3039688b466b4ea0565e36660b9dbeeb5056158?placeholderIfAbsent=true&apiKey=ccdc89a7fef245118cff6fee767dd0ce" class="object-contain self-stretch my-auto aspect-square w-[18px]" alt="Search" />
                    </button>
                </div>

                <!-- Login -->
                <div class="flex flex-col flex-1 shrink justify-center items-end self-stretch my-auto text-base font-bold text-center text-white whitespace-nowrap basis-0 min-w-60">
                    <button class="flex overflow-hidden flex-col justify-center px-6 py-1.5 bg-yellow-600 rounded-lg w-[88px] max-md:px-5">
                        <span>Login</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Navigation Categories -->
        <nav class="flex justify-between items-center py-5 pr-96 pl-96 min-h-[55px] max-md:px-5">
            <div class="flex flex-wrap gap-px justify-between items-center self-stretch my-auto h-[19px] min-w-60 w-[691px] max-md:max-w-full">
                <button class="flex gap-2.5 items-center self-stretch my-auto w-5">
                    <img src="https://api.builder.io/api/v1/image/assets/TEMP/e9ecbb316a095ff6bcc2b1f452ba8b5a41830e20?placeholderIfAbsent=true&apiKey=ccdc89a7fef245118cff6fee767dd0ce" class="object-contain self-stretch my-auto w-5 aspect-square" alt="Home" />
                </button>
                <?php $__currentLoopData = $categories->take(7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="flex gap-2.5 justify-center items-center self-stretch px-2.5 py-5 my-auto text-base text-center text-white whitespace-nowrap min-h-[55px] w-[99px]">
                    <span class="self-stretch my-auto"><?php echo e($category->name); ?></span>
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </nav>

    <!-- Breadcrumb -->
    <div class="bg-gray-100 py-3">
        <div class="container mx-auto px-4">
            <nav class="text-sm text-gray-600" aria-label="Breadcrumb">
                <a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Home</a>
                <span class="mx-2">•</span>
                <a href="<?php echo e(route('category.show', $article->category->slug)); ?>" 
                   class="hover:text-blue-600"><?php echo e($article->category->name); ?></a>
                <span class="mx-2">•</span>
                <span class="text-gray-500"><?php echo e(Str::limit($article->title, 50)); ?></span>
            </nav>
        </div>
    </div>

        <!-- Main Content -->
        <main class="flex flex-col items-center px-16 mt-16 w-full max-md:px-5 max-md:mt-10">
            <!-- Top Ad Banner -->
            <div class="flex overflow-hidden flex-col justify-center items-center px-16 py-14 max-w-full text-sm underline bg-gray-200 rounded-lg text-neutral-400 w-[874px] max-md:px-5">
                <div>Ad Banner</div>
            </div>

            <!-- Article Content Container -->
            <div class="mt-12 max-w-full w-[900px] max-md:mt-10">
                <div class="flex gap-5 max-md:flex-col">
                    <!-- Main Article Column -->
                    <div class="w-9/12 max-md:ml-0 max-md:w-full">
                        <article class="flex flex-col w-full max-md:mt-5 max-md:max-w-full">
                            <!-- Article Title -->
                            <h1 class="text-3xl font-bold text-center text-indigo-900 max-md:mr-1 max-md:max-w-full">
                                <?php echo e($article->title); ?>

                            </h1>

                            <!-- Article Meta -->
                            <div class="flex flex-wrap gap-5 justify-between items-start mt-5 text-center max-md:max-w-full">
                                <div class="flex flex-col">
                                    <div class="text-sm text-stone-500">Penulis <?php echo e($article->user->name); ?></div>
                                    <div class="mt-1.5 text-xs text-neutral-400"><?php echo e($article->published_at->format('d M Y • H:i')); ?> WIB</div>
                                </div>
                                <img src="https://api.builder.io/api/v1/image/assets/TEMP/5ef56fb1fa43b86b328bc82d2f3c8ace6f65bd50?placeholderIfAbsent=true&apiKey=ccdc89a7fef245118cff6fee767dd0ce" class="object-contain shrink-0 mt-4 max-w-full aspect-[5.08] w-[122px]" alt="Social sharing" />
                            </div>

                            <!-- Article Image -->
                            <?php if($article->featured_image_url): ?>
                            <img src="<?php echo e($article->featured_image_url); ?>" class="object-contain mt-6 w-full aspect-[1.49] max-md:max-w-full" alt="Article main image" />

                            <!-- Image Caption -->
                            <p class="mt-2.5 text-xs text-black max-md:max-w-full">
                                <?php echo e($article->excerpt ?? 'Gambar artikel dari ' . $article->category->name); ?>

                            </p>
                            <?php endif; ?>

                            <!-- Article Content -->
                            <div class="self-start mt-10 text-base text-black max-md:max-w-full">
                                <?php if($article->excerpt): ?>
                                <p><strong><?php echo e($article->excerpt); ?></strong></p>
                                <br />
                                <?php endif; ?>
                                
                                <?php echo $article->content; ?>

                            </div>

                            <!-- Tags -->
                            <?php if($article->tags->count() > 0): ?>
                            <div class="flex flex-wrap gap-3 self-start mt-10 text-sm text-black">
                                <div class="grow font-bold">Tags</div>
                                <?php $__currentLoopData = $article->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="flex flex-col justify-center px-2.5 py-px bg-gray-200 rounded-lg">
                                    <a href="<?php echo e(route('tag.show', $tag->slug)); ?>"><?php echo e($tag->name); ?></a>
                                </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php endif; ?>

                            <!-- Social Share -->
                            <div class="border-t border-gray-200 pt-6 mt-10">
                                <div class="flex items-center justify-between max-md:flex-col max-md:items-start max-md:gap-4">
                                    <div class="text-sm text-gray-600">
                                        Bagikan artikel ini:
                                    </div>
                                    <div class="flex flex-wrap gap-3">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->url())); ?>" 
                                           target="_blank"
                                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                            Facebook
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(request()->url())); ?>&text=<?php echo e(urlencode($article->title)); ?>" 
                                           target="_blank"
                                           class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition-colors text-sm">
                                            Twitter
                                        </a>
                                        <a href="https://wa.me/?text=<?php echo e(urlencode($article->title . ' - ' . request()->url())); ?>" 
                                           target="_blank"
                                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm">
                                            WhatsApp
                                        </a>
                                        <button onclick="copyToClipboard()" 
                                                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors text-sm">
                                            Copy Link
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Related Articles -->
                            <?php if($relatedArticles->count() > 0): ?>
                            <div class="border-t border-gray-200 pt-6 mt-10">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">Berita Terkait</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <?php $__currentLoopData = $relatedArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex space-x-3">
                                        <div class="flex-shrink-0">
                                            <?php if($related->featured_image_url): ?>
                                            <img src="<?php echo e($related->featured_image_url); ?>" 
                                                 alt="<?php echo e($related->title); ?>"
                                                 loading="lazy"
                                                 onerror="this.src='<?php echo e($related->small_image_placeholder); ?>'; this.onerror=null;"
                                                 class="w-20 h-16 object-cover rounded border border-gray-200">
                                            <?php else: ?>
                                            <div class="w-20 h-16 bg-gray-200 flex items-center justify-center rounded border border-gray-200">
                                                <span class="text-gray-400 text-xs">No Image</span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="text-sm font-semibold text-gray-900 leading-tight mb-1">
                                                <a href="<?php echo e(route('article.show', $related->slug)); ?>" class="hover:text-blue-600">
                                                    <?php echo e($related->title); ?>

                                                </a>
                                            </h4>
                                            <div class="text-xs text-gray-500">
                                                <?php echo e($related->published_at->format('d M Y')); ?>

                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </article>
                    </div>

                    <!-- Sidebar -->
                    <aside class="ml-5 w-3/12 max-md:ml-0 max-md:w-full">
                        <div class="flex flex-col items-start max-md:mt-5">
                            <!-- Side Ad Banner -->
                            <div class="flex overflow-hidden flex-col justify-center px-16 py-72 text-sm underline bg-gray-200 rounded-lg text-neutral-400 max-md:px-5 max-md:py-24">
                                <div class="mb-0 max-md:mb-2.5">Ad Banner</div>
                            </div>

                            <!-- Popular Articles -->
                            <section class="flex flex-col px-4 py-4 mt-14 w-full rounded-lg bg-stone-50 max-md:mt-10">
                                <h2 class="self-start pb-4 text-base font-bold text-black whitespace-nowrap border-yellow-600 border-b-[3px]">
                                    TERPOPULER
                                </h2>
                                <?php $__currentLoopData = $popularArticles->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $popular): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex gap-2.5 mt-6 first:mt-6">
                                    <?php if($popular->featured_image_url): ?>
                                    <img src="<?php echo e($popular->featured_image_url); ?>" class="object-contain shrink-0 self-start w-16 aspect-[1.04]" alt="<?php echo e($popular->title); ?>" />
                                    <?php else: ?>
                                    <div class="w-16 h-16 bg-gray-300 rounded"></div>
                                    <?php endif; ?>
                                    <div class="flex flex-col flex-1 shrink basis-0">
                                        <a href="<?php echo e(route('article.show', $popular->slug)); ?>" class="text-sm font-medium text-black leading-4">
                                            <?php echo e(Str::limit($popular->title, 60)); ?>

                                        </a>
                                        <div class="mt-1.5 text-xs text-stone-500"><?php echo e($popular->published_at->format('d M Y')); ?></div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <div class="self-end mt-9 text-sm font-bold text-indigo-900 max-md:mr-2">
                                    <a href="<?php echo e(route('home')); ?>">Lihat lainnya</a>
                                </div>
                            </section>

                            <!-- Related Articles -->
                            <section class="flex flex-col px-4 py-4 mt-14 ml-3 w-full rounded-lg bg-stone-50 max-md:mt-10 max-md:ml-2.5">
                                <h2 class="self-start pb-4 text-base font-bold text-black whitespace-nowrap border-yellow-600 border-b-[3px]">
                                    TERKAIT
                                </h2>
                                <?php $__currentLoopData = $latestArticles->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $latest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex gap-2.5 mt-6 first:mt-6">
                                    <?php if($latest->featured_image_url): ?>
                                    <img src="<?php echo e($latest->featured_image_url); ?>" class="object-contain shrink-0 self-start w-16 aspect-[1.04]" alt="<?php echo e($latest->title); ?>" />
                                    <?php else: ?>
                                    <div class="w-16 h-16 bg-gray-300 rounded"></div>
                                    <?php endif; ?>
                                    <div class="flex flex-col flex-1 shrink basis-0">
                                        <a href="<?php echo e(route('article.show', $latest->slug)); ?>" class="text-sm font-medium text-black leading-4">
                                            <?php echo e(Str::limit($latest->title, 60)); ?>

                                        </a>
                                        <div class="mt-1.5 text-xs text-stone-500"><?php echo e($latest->published_at->format('d M Y')); ?></div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <div class="self-end mt-9 text-sm font-bold text-indigo-900 max-md:mr-2">
                                    <a href="<?php echo e(route('home')); ?>">Lihat lainnya</a>
                                </div>
                            </section>
                        </div>
                    </aside>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="flex overflow-hidden flex-col items-center px-16 py-16 mt-36 w-full bg-gray-900 max-md:px-5 max-md:mt-10">
        <div class="flex flex-wrap gap-10 items-start max-w-full w-[900px]">
            <div class="flex flex-col min-w-[240px] w-[440px] max-md:max-w-full">
                <img src="<?php echo e(asset('images/logo-footer.png')); ?>" class="object-contain w-40 max-w-full aspect-[4.17]" alt="Portal Berita Indonesia" />
                <p class="mt-4 text-sm leading-6 text-gray-300 max-md:max-w-full">
                    Portal Berita Indonesia adalah website yang menyajikan berita terkini dan terpercaya dari Indonesia dan dunia. Kami berkomitmen memberikan informasi yang akurat, obyektif, dan terkini untuk masyarakat Indonesia.
                </p>
                <div class="flex flex-col mt-6 max-w-full w-[197px]">
                    <h4 class="text-base font-semibold text-white">Ikuti Kami:</h4>
                    <div class="flex gap-4 items-start mt-3">
                        <a href="#" aria-label="Facebook" class="text-white hover:text-gray-300">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" aria-label="Twitter" class="text-white hover:text-gray-300">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" aria-label="Instagram" class="text-white hover:text-gray-300">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-wrap gap-10 items-start min-w-[240px] w-[420px] max-md:max-w-full">
                <div class="flex flex-col text-sm text-gray-300 min-w-[180px]">
                    <h3 class="text-base font-semibold text-white">Kategori</h3>
                    <div class="flex flex-col mt-4 space-y-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('category.show', $category->slug)); ?>" class="hover:text-white transition-colors"><?php echo e($category->name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                
                <div class="flex flex-col text-sm text-gray-300 min-w-[180px]">
                    <h3 class="text-base font-semibold text-white">Informasi</h3>
                    <div class="flex flex-col mt-4 space-y-2">
                        <a href="/tentang-kami" class="hover:text-white transition-colors">Tentang Kami</a>
                        <a href="/kebijakan-privasi" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                        <a href="/syarat-ketentuan" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                        <a href="/kontak" class="hover:text-white transition-colors">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-5 justify-between items-center mt-12 max-w-full text-sm text-gray-400 w-[900px] max-md:mt-10">
            <p>&copy; 2024 Portal Berita Indonesia. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script>
        function copyToClipboard() {
            navigator.clipboard.writeText(window.location.href).then(function() {
                alert('Link berhasil disalin!');
            });
        }

        // Track scroll for reading analytics
        let maxScroll = 0;
        window.addEventListener('scroll', function() {
            const scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            maxScroll = Math.max(maxScroll, scrollPercent);
        });

        // Send analytics when user leaves page
        window.addEventListener('beforeunload', function() {
            if (maxScroll > 80) {
                fetch('/api/analytics/read-complete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        article_id: "<?php echo e($article->id); ?>",
                        read_percentage: maxScroll
                    })
                });
            }
        });
    </script>
                    </article>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\magang\resources\views/pages/article.blade.php ENDPATH**/ ?>