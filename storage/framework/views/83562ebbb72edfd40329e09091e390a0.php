<?php $__env->startSection('title', $category->name . ' - Kabar Jogja'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Top Ad Banner -->
    <div class="mb-8">
        <?php if (isset($component)) { $__componentOriginala232349f3af5cf46de34906f655448df = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala232349f3af5cf46de34906f655448df = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ad-banner-iab','data' => ['position' => 'inline_content','size' => 'leaderboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ad-banner-iab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['position' => 'inline_content','size' => 'leaderboard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $attributes = $__attributesOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__attributesOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $component = $__componentOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__componentOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Main Feed -->
        <div class="lg:col-span-2">
            <div class="flex items-center mb-6">
                <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase"><?php echo e($category->name); ?></h2>
            </div>

            <?php if($articles->count() > 0): ?>
                <?php
                    $firstBatch = $articles->take(3);
                    $remaining = $articles->slice(3);
                ?>

                <!-- First 3 Articles - Horizontal Cards -->
                <div class="space-y-6 mb-6">
                    <?php $__currentLoopData = $firstBatch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="flex gap-4 pb-6 border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors rounded-lg p-4">
                            <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="flex-shrink-0">
                                <?php if($article->featured_image_url): ?>
                                    <img src="<?php echo e($article->featured_image_url); ?>" 
                                         class="w-40 h-28 object-cover rounded-lg" 
                                         alt="<?php echo e($article->title); ?>">
                                <?php else: ?>
                                    <div class="w-40 h-28 bg-gradient-to-br from-gray-300 to-gray-400 rounded-lg"></div>
                                <?php endif; ?>
                            </a>
                            <div class="flex-1">
                                <span class="text-blue-600 text-xs font-bold uppercase"><?php echo e($category->name); ?></span>
                                <a href="<?php echo e(route('article.show', $article->slug)); ?>">
                                    <h3 class="font-bold text-base text-gray-900 leading-tight mt-2 mb-2 hover:text-blue-600 transition-colors">
                                        <?php echo e($article->title); ?>

                                    </h3>
                                </a>
                                <div class="text-xs text-gray-500">
                                    <?php echo e($article->published_at->format('d F Y, H:i')); ?> WIB
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="text-right mb-8">
                    <a href="#more" class="text-blue-600 font-bold text-sm hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <h3 class="text-xl font-semibold mb-2">Belum Ada Artikel</h3>
                    <p class="text-gray-600">Belum ada artikel dalam kategori ini</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Sidebar -->
        <aside class="lg:col-span-1">
            <!-- Ad Banner -->
            <div class="mb-6">
                <?php if (isset($component)) { $__componentOriginala232349f3af5cf46de34906f655448df = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala232349f3af5cf46de34906f655448df = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ad-banner-iab','data' => ['position' => 'sidebar','size' => 'medium-rectangle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ad-banner-iab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['position' => 'sidebar','size' => 'medium-rectangle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $attributes = $__attributesOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__attributesOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $component = $__componentOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__componentOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
            </div>

            <!-- Popular Articles with Counter -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-1 h-6 bg-blue-600 mr-3"></div>
                    <h3 class="text-lg font-bold text-gray-900 uppercase">Terpopuler</h3>
                </div>
                <div class="space-y-4 popular-counter-list">
                    <?php $__currentLoopData = $popularArticles->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex gap-3 group">
                            <span class="flex-shrink-0 text-3xl font-bold text-gray-300 leading-none"><?php echo e($index + 1); ?></span>
                            <div class="flex-1">
                                <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="block">
                                    <h4 class="font-semibold text-sm text-gray-900 leading-tight hover:text-blue-600 transition-colors line-clamp-3">
                                        <?php echo e($article->title); ?>

                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($article->published_at->diffForHumans()); ?></p>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="text-right mt-4">
                    <a href="#" class="text-blue-600 font-bold text-xs hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Mid-Content Ad Banner -->
    <?php if($articles->count() > 3): ?>
        <div class="my-8">
            <?php if (isset($component)) { $__componentOriginala232349f3af5cf46de34906f655448df = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala232349f3af5cf46de34906f655448df = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ad-banner-iab','data' => ['position' => 'inline_content','size' => 'leaderboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ad-banner-iab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['position' => 'inline_content','size' => 'leaderboard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $attributes = $__attributesOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__attributesOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala232349f3af5cf46de34906f655448df)): ?>
<?php $component = $__componentOriginala232349f3af5cf46de34906f655448df; ?>
<?php unset($__componentOriginala232349f3af5cf46de34906f655448df); ?>
<?php endif; ?>
        </div>

        <!-- Second Section: More Articles -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Left Column: More Feed -->
            <div class="lg:col-span-2">
                <div class="flex items-center mb-6">
                    <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase"><?php echo e($category->name); ?></h2>
                </div>

                <div class="space-y-6 mb-6">
                    <?php $__currentLoopData = $remaining->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="flex gap-4 pb-6 border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors rounded-lg p-4">
                            <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="flex-shrink-0">
                                <?php if($article->featured_image_url): ?>
                                    <img src="<?php echo e($article->featured_image_url); ?>" 
                                         class="w-40 h-28 object-cover rounded-lg" 
                                         alt="<?php echo e($article->title); ?>">
                                <?php else: ?>
                                    <div class="w-40 h-28 bg-gradient-to-br from-gray-300 to-gray-400 rounded-lg"></div>
                                <?php endif; ?>
                            </a>
                            <div class="flex-1">
                                <span class="text-blue-600 text-xs font-bold uppercase"><?php echo e($category->name); ?></span>
                                <a href="<?php echo e(route('article.show', $article->slug)); ?>">
                                    <h3 class="font-bold text-base text-gray-900 leading-tight mt-2 mb-2 hover:text-blue-600 transition-colors">
                                        <?php echo e($article->title); ?>

                                    </h3>
                                </a>
                                <div class="text-xs text-gray-500">
                                    <?php echo e($article->published_at->format('d F Y, H:i')); ?> WIB
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="text-right mb-8">
                    <a href="#more" class="text-blue-600 font-bold text-sm hover:text-blue-700 inline-flex items-center">
                        Lihat lainnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Column: Sidebar Repeat -->
            <aside class="lg:col-span-1">
                <!-- Popular Articles with Counter -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-6">
                        <div class="w-1 h-6 bg-blue-600 mr-3"></div>
                        <h3 class="text-lg font-bold text-gray-900 uppercase">Terpopuler</h3>
                    </div>
                    <div class="space-y-4 popular-counter-list">
                        <?php $__currentLoopData = $popularArticles->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex gap-3 group">
                                <span class="flex-shrink-0 text-3xl font-bold text-gray-300 leading-none"><?php echo e($index + 1); ?></span>
                                <div class="flex-1">
                                    <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="block">
                                        <h4 class="font-semibold text-sm text-gray-900 leading-tight hover:text-blue-600 transition-colors line-clamp-3">
                                            <?php echo e($article->title); ?>

                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1"><?php echo e($article->published_at->diffForHumans()); ?></p>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="text-right mt-4">
                        <a href="#" class="text-blue-600 font-bold text-xs hover:text-blue-700 inline-flex items-center">
                            Lihat lainnya 
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    <?php endif; ?>

    <!-- Berita Lainnya Section: 3-column Grid -->
    <?php if($articles->count() > 6): ?>
        <div class="mt-12">
            <div class="flex items-center mb-6">
                <div class="w-1 h-8 bg-blue-600 mr-3"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase">Berita Lainnya</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $remaining->skip(3)->take(9); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="block">
                            <div class="relative aspect-video overflow-hidden bg-gray-100">
                                <?php if($article->featured_image_url): ?>
                                    <img src="<?php echo e($article->featured_image_url); ?>" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                         alt="<?php echo e($article->title); ?>">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold text-sm text-gray-900 leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    <?php echo e($article->title); ?>

                                </h4>
                                <div class="text-xs text-gray-500">
                                    <?php echo e($article->published_at->format('d F Y, H:i')); ?> WIB
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <?php if($articles->hasPages()): ?>
                <div class="mt-8">
                    <?php echo e($articles->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/pages/category.blade.php ENDPATH**/ ?>