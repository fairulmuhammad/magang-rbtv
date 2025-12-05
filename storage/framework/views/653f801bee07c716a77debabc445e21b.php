<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['position']));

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

foreach (array_filter((['position']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Use cached results to avoid intermittent DB variability and reduce load
    $ads = \App\Models\Ad::getCachedByPosition($position);
?>

<?php if($ads->count() > 0): ?>
    <div class="ad-container-professional <?php echo e($position); ?>">
        <?php if($position === 'sidebar'): ?>
            <?php $__currentLoopData = $ads->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ad-item-professional sidebar-ad group">
                <div class="ad-label">
                    <span class="ad-badge">Advertisement</span>
                </div>
                <a href="<?php echo e(route('ad.click', $ad->id)); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link"
                   title="<?php echo e($ad->title); ?>"
                   data-ad-id="<?php echo e($ad->id); ?>"
                   data-ad-position="<?php echo e($position); ?>">
                    <div class="ad-image-wrapper">
                            <img src="<?php echo e($ad->full_image_url); ?>" 
                                alt="<?php echo e($ad->title); ?>"
                                class="ad-image"
                                loading="eager"
                                onerror="this.onerror=null;this.src='<?php echo e(asset('images/ijul 1.png')); ?>';">
                        <div class="ad-overlay">
                            <svg class="ad-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </div>
                    </div>
                    <?php if($ad->title): ?>
                    <div class="ad-content">
                        <h4 class="ad-title"><?php echo e(Str::limit($ad->title, 40)); ?></h4>
                        <p class="ad-cta">Learn More →</p>
                    </div>
                    <?php endif; ?>
                </a>
                <div class="ad-footer">
                    <span class="ad-info-text">Sponsored Content</span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        <?php elseif($position === 'header'): ?>
            <?php $__currentLoopData = $ads->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ad-item-professional header-ad group">
                <div class="ad-label-inline">
                    <span class="ad-badge-small">AD</span>
                </div>
                <a href="<?php echo e(route('ad.click', $ad->id)); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link-inline"
                   title="<?php echo e($ad->title); ?>"
                   data-ad-id="<?php echo e($ad->id); ?>"
                   data-ad-position="<?php echo e($position); ?>">
                    <img src="<?php echo e($ad->full_image_url); ?>" 
                        alt="<?php echo e($ad->title); ?>"
                        class="ad-image-header"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='<?php echo e(asset('images/ijul 1.png')); ?>';">
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        <?php elseif($position === 'footer'): ?>
            <?php $__currentLoopData = $ads->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ad-item-professional footer-ad">
                <div class="ad-label-center">
                    <span class="ad-badge-small">ADVERTISEMENT</span>
                </div>
                <a href="<?php echo e(route('ad.click', $ad->id)); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer sponsored"
                   class="ad-link-block"
                   title="<?php echo e($ad->title); ?>"
                   data-ad-id="<?php echo e($ad->id); ?>"
                   data-ad-position="<?php echo e($position); ?>">
                    <img src="<?php echo e($ad->full_image_url); ?>" 
                        alt="<?php echo e($ad->title); ?>"
                        class="ad-image-footer"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='<?php echo e(asset('images/ijul 1.png')); ?>';">
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        <?php elseif($position === 'inline_content'): ?>
            <?php $__currentLoopData = $ads->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ad-item-professional inline-ad group">
                <div class="ad-content-wrapper">
                    <div class="ad-label-top">
                        <span class="ad-badge-inline">Sponsored</span>
                    </div>
                    <a href="<?php echo e(route('ad.click', $ad->id)); ?>" 
                       target="_blank" 
                       rel="noopener noreferrer sponsored"
                       class="ad-link-card"
                       title="<?php echo e($ad->title); ?>"
                       data-ad-id="<?php echo e($ad->id); ?>"
                       data-ad-position="<?php echo e($position); ?>">
                        <div class="ad-card">
                            <div class="ad-image-container">
                                  <img src="<?php echo e($ad->full_image_url); ?>" 
                                      alt="<?php echo e($ad->title); ?>"
                                      class="ad-image-content"
                                      loading="eager"
                                      onerror="this.onerror=null;this.src='<?php echo e(asset('images/ijul 1.png')); ?>';">
                                <div class="ad-hover-overlay">
                                    <span class="ad-hover-text">View Offer</span>
                                </div>
                            </div>
                            <?php if($ad->title): ?>
                            <div class="ad-card-body">
                                <h3 class="ad-card-title"><?php echo e($ad->title); ?></h3>
                                <p class="ad-card-cta">Click to learn more →</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <!-- Placeholder for empty ad slots -->
    <?php if($position === 'sidebar'): ?>
    <div class="ad-placeholder sidebar-placeholder">
        <div class="ad-placeholder-icon">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="ad-placeholder-title">Ad Space Available</p>
        <p class="ad-placeholder-size">300x250</p>
    </div>
    <?php elseif($position === 'header'): ?>
    <div class="ad-placeholder header-placeholder">
        <p class="ad-placeholder-title">Header Ad Space</p>
        <p class="ad-placeholder-size">728x90</p>
    </div>
    <?php elseif($position === 'footer'): ?>
    <div class="ad-placeholder footer-placeholder">
        <p class="ad-placeholder-title">Footer Ad Space</p>
        <p class="ad-placeholder-size">Full Width Banner</p>
    </div>
    <?php elseif($position === 'inline_content'): ?>
    <div class="ad-placeholder inline-placeholder">
        <div class="ad-placeholder-icon">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="ad-placeholder-title">Advertisement Slot</p>
        <p class="ad-placeholder-size">Sponsored content will appear here</p>
    </div>
    <?php endif; ?>
<?php endif; ?>

<?php if($ads->count() > 0): ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track ad views when they come into viewport
    const adElements = document.querySelectorAll('a[data-ad-id]');
    const viewedAds = new Set();
    
    if (adElements.length > 0 && 'IntersectionObserver' in window) {
        const adObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio >= 0.5) {
                    const adId = entry.target.getAttribute('data-ad-id');
                    
                    if (!viewedAds.has(adId)) {
                        viewedAds.add(adId);
                        
                        // Track view via AJAX (non-blocking, fire-and-forget)
                        fetch(`/ad/view/${adId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            keepalive: true  // Continue even if page navigates away
                        }).catch(() => {}); // Silently fail, don't block UI
                        
                        // Stop observing once tracked
                        adObserver.unobserve(entry.target);
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px'
        });
        
        adElements.forEach(el => adObserver.observe(el));
    }
    
    // Track ad clicks with analytics
    adElements.forEach(adLink => {
        adLink.addEventListener('click', function(e) {
            const adId = this.getAttribute('data-ad-id');
            const position = this.getAttribute('data-ad-position');
            
            // Analytics tracking (if available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'ad_click', {
                    'ad_id': adId,
                    'ad_position': position
                });
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH /app/resources/views/components/ad-banner.blade.php ENDPATH**/ ?>