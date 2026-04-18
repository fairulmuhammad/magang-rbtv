<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ArticleObserver
{
    /**
     * Handle the Article "saving" event.
     */
    public function saving(Article $article): void
    {
        if ($article->isDirty('featured_image_url') && !empty($article->featured_image_url)) {
            $path = $article->featured_image_url;

            // Skip if it's a URL
            if (str_starts_with($path, 'http')) {
                return;
            }

            // Remove storage prefix if present
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, 8);
            }

            $disk = Storage::disk('public');
            if ($disk->exists($path)) {
                try {
                    $manager = new ImageManager(new Driver());

                    $image = $manager->read($disk->path($path));

                    // Resize if width > 1200
                    if ($image->width() > 1200) {
                        $image->scale(width: 1200);
                    }

                    // Encode to WebP
                    $encoded = $image->toWebp(quality: 80);

                    // Replace extension with webp
                    $newPath = preg_replace('/\.[^.]+$/', '.webp', $path);

                    // Save
                    $disk->put($newPath, (string) $encoded);

                    // Update model path
                    $article->featured_image_url = $newPath;

                    // Delete old file if different extension
                    if ($path !== $newPath) {
                        $disk->delete($path);
                    }
                } catch (\Exception $e) {
                    // Log error but allow saving
                    Log::error('Image optimization failed: '.$e->getMessage());
                }
            }
        }
    }

    /**
     * Handle the Article "created" event.
     */
    public function created(Article $article): void
    {
        $this->incrementCategoryCount($article->category_id);
        $this->flushCategoryCaches();
    }

    /**
     * Handle the Article "updated" event.
     */
    public function updated(Article $article): void
    {
        if (!$article->wasChanged('category_id')) {
            $this->flushCategoryCaches();

            return;
        }

        $this->decrementCategoryCount($article->getOriginal('category_id'));
        $this->incrementCategoryCount($article->category_id);
        $this->flushCategoryCaches();
    }

    /**
     * Handle the Article "deleted" event.
     */
    public function deleted(Article $article): void
    {
        $this->decrementCategoryCount($article->category_id);
        $this->flushCategoryCaches();
    }

    /**
     * Increment the cached article count for a category.
     */
    private function incrementCategoryCount(?int $categoryId): void
    {
        if (!$categoryId) {
            return;
        }

        
        \App\Models\Category::whereKey($categoryId)->increment('articles_count');
    }

    /**
     * Decrement the cached article count for a category.
     */
    private function decrementCategoryCount(?int $categoryId): void
    {
        if (!$categoryId) {
            return;
        }

        \App\Models\Category::whereKey($categoryId)
            ->where('articles_count', '>', 0)
            ->decrement('articles_count');
    }

    /**
     * Clear category caches so the latest counts are visible immediately.
     */
    private function flushCategoryCaches(): void
    {
        cache()->forget('homepage.categories');
        cache()->forget('article.sidebar.categories');
        cache()->forget('search.sidebar.categories');
    }

}
