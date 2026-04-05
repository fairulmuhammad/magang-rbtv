<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['position', 'size' => 'auto']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['position', 'size' => 'auto']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Get ads for this position
    $ads = \App\Models\Ad::getCachedByPosition($position);
    
    // Define IAB standard sizes and their properties
    $adSizes = [
        'leaderboard' => ['width' => 728, 'height' => 90, 'class' => 'ad-leaderboard'],
        'super-leaderboard' => ['width' => 970, 'height' => 90, 'class' => 'ad-super-leaderboard'],
        'medium-rectangle' => ['width' => 300, 'height' => 250, 'class' => 'ad-medium-rectangle'],
        'large-rectangle' => ['width' => 336, 'height' => 280, 'class' => 'ad-large-rectangle'],
        'half-page' => ['width' => 300, 'height' => 600, 'class' => 'ad-half-page'],
        'mobile-banner' => ['width' => 320, 'height' => 50, 'class' => 'ad-mobile-banner'],
    ];
    
    // Auto-detect size based on position if not specified
    if ($size === 'auto') {
        $size = match($position) {
            'header' => 'leaderboard',
            'footer' => 'super-leaderboard',
            'sidebar' => 'medium-rectangle',
            'sidebar-secondary' => 'medium-rectangle',
            'inline_content' => 'leaderboard',
            'article_top' => 'large-rectangle',
            'article_mid' => 'medium-rectangle',
            'article_bottom' => 'leaderboard',
            default => 'medium-rectangle',
        };
    }
    
    $currentSize = $adSizes[$size] ?? $adSizes['medium-rectangle'];
    $isSticky = in_array($position, ['sidebar', 'sidebar-secondary']);
    $lazyLoad = !in_array($position, ['header', 'sidebar']); // Load header & sidebar immediately
?>

<?php if($ads->count() > 0): ?>
    <?php $ad = $ads->first() ?>
    
    <div class="ad-wrapper-iab <?php echo e($currentSize['class']); ?> <?php echo e($isSticky ? 'ad-sticky-container' : ''); ?>" data-ad-position="<?php echo e($position); ?>">
        <!-- Ad Label -->
        <div class="ad-label-iab">
            <span>Advertisement</span>
        </div>
        
        <!-- Ad Content -->
        <a href="<?php echo e(route('ad.click', $ad->id)); ?>" 
           target="_blank" 
           rel="noopener noreferrer sponsored"
           class="ad-link-iab"
           data-ad-id="<?php echo e($ad->id); ?>">
            <div class="ad-image-container-iab" style="width: <?php echo e($currentSize['width']); ?>px; height: <?php echo e($currentSize['height']); ?>px;">
                <img src="<?php echo e($ad->full_image_url); ?>" 
                     alt="<?php echo e($ad->title); ?>"
                     class="ad-image-iab"
                     <?php echo e($lazyLoad ? 'loading="lazy"' : 'loading="eager"'); ?>

                     onerror="this.onerror=null;this.src='<?php echo e(asset('images/placeholder-ad.png')); ?>';">
            </div>
        </a>
    </div>
<?php else: ?>
    <!-- Placeholder when no ads available -->
    <div class="ad-wrapper-iab <?php echo e($currentSize['class']); ?> ad-placeholder" data-ad-position="<?php echo e($position); ?>">
        <div class="ad-label-iab">
            <span>Advertisement</span>
        </div>
        <div class="ad-image-container-iab" style="width: <?php echo e($currentSize['width']); ?>px; height: <?php echo e($currentSize['height']); ?>px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 14px;">
            Ad Space: <?php echo e($currentSize['width']); ?>×<?php echo e($currentSize['height']); ?>

        </div>
    </div>
<?php endif; ?>
<?php /**PATH /app/resources/views/components/ad-banner-iab.blade.php ENDPATH**/ ?>