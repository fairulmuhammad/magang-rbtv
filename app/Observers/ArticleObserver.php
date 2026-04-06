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
            // Delay optimization while article is still in draft/review flow to keep upload fast.
            if (!$this->shouldOptimizeImage($article)) {
                return;
            }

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

    private function shouldOptimizeImage(Article $article): bool
    {
        $status = $article->workflow_status ?? $article->status ?? 'draft';

        return in_array($status, ['approved', 'published', 'archived'], true);
    }
}
