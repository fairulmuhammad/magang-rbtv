<?php $__env->startSection('title', $category->name . ' - Kabar Jogja'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="flex text-sm text-gray-500 mb-6">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Beranda</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900"><?php echo e($category->name); ?></span>
    </nav>

    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2"><?php echo e($category->name); ?></h1>
        <?php if($category->description): ?>
            <p class="text-gray-600"><?php echo e($category->description); ?></p>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <?php if($articles->count() > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.article-card','data' => ['article' => $article]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('article-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['article' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($article)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $attributes = $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $component = $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-8">
                    <?php echo e($articles->links()); ?>

                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <h3 class="text-xl font-semibold mb-2">Belum Ada Artikel</h3>
                    <p class="text-gray-600">Belum ada artikel dalam kategori ini</p>
                </div>
            <?php endif; ?>
        </div>

        <aside class="lg:col-span-1">
            <div class="bg-gray-100 rounded-lg p-4 mb-6">
                <?php if (isset($component)) { $__componentOriginal05dc54befcc6d0564df630d9fd35ccf3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal05dc54befcc6d0564df630d9fd35ccf3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ad-banner','data' => ['position' => 'sidebar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ad-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['position' => 'sidebar']); ?>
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

            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">Berita Populer</h3>
                <div class="space-y-4">
                    <?php $__currentLoopData = $popularArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('article.show', $article->slug)); ?>" class="flex space-x-3 hover:bg-gray-50 p-2 rounded">
                            <?php if($article->featured_image_url): ?>
                                <img src="<?php echo e($article->featured_image_url); ?>" alt="<?php echo e($article->title); ?>" class="w-20 h-20 object-cover rounded">
                            <?php else: ?>
                                <div class="w-20 h-20 bg-gray-200 rounded"></div>
                            <?php endif; ?>
                            <div class="flex-1">
                                <h4 class="font-semibold text-sm line-clamp-2 mb-1"><?php echo e($article->title); ?></h4>
                                <p class="text-xs text-gray-500"><?php echo e($article->published_at->format('d M Y')); ?></p>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/pages/category.blade.php ENDPATH**/ ?>