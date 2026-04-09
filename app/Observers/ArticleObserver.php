<?php

namespace App\Observers;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ArticleObserver
{
    /**
     * Handle the Article "created" event.
     */
    public function created(Article $article): void
    {
        $this->notifyEditorsAndAdminsAboutNewArticle($article);
    }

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
     * Send a database notification to all editors/admins when a new article is created.
     */
    private function notifyEditorsAndAdminsAboutNewArticle(Article $article): void
    {
        $authorName = $article->user?->name ?? 'Unknown author';

        $recipients = User::query()
            ->whereKeyNot($article->user_id)
            ->where(function ($query): void {
                $query->whereIn('role', ['admin', 'editor'])
                    ->orWhereHas('roles', function ($rolesQuery): void {
                        $rolesQuery->whereIn('name', ['admin', 'editor']);
                    });
            })
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::make()
            ->title('New article created')
            ->body("{$authorName} created: {$article->title}")
            ->icon('heroicon-o-document-plus')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label('Review article')
                    ->url(ArticleResource::getUrl('edit', ['record' => $article])),
            ])
            ->sendToDatabase($recipients);
    }
}
