<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class GenerateSampleImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:generate-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sample images for articles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $articles = Article::whereNull('featured_image_url')
                          ->orWhere('featured_image_url', '')
                          ->get();

        $this->info("Found {$articles->count()} articles without images");

        // Sample news image URLs
        $sampleImages = [
            'https://picsum.photos/800/400?random=1',
            'https://picsum.photos/800/400?random=2',
            'https://picsum.photos/800/400?random=3',
            'https://picsum.photos/800/400?random=4',
            'https://picsum.photos/800/400?random=5',
            'https://picsum.photos/800/400?random=6',
            'https://picsum.photos/800/400?random=7',
            'https://picsum.photos/800/400?random=8',
        ];

        foreach ($articles as $index => $article) {
            $imageUrl = $sampleImages[$index % count($sampleImages)];
            $filename = 'article_' . $article->id . '_' . time() . '.jpg';
            $path = 'articles/' . $filename;
            
            try {
                // Download image
                $imageContent = file_get_contents($imageUrl);
                
                if ($imageContent !== false) {
                    // Save to storage
                    Storage::disk('public')->put($path, $imageContent);
                    
                    // Update article
                    $article->update(['featured_image_url' => $path]);
                    
                    $this->line("✓ Generated image for: {$article->title}");
                } else {
                    $this->error("✗ Failed to download image for: {$article->title}");
                }
            } catch (\Exception $e) {
                $this->error("✗ Error processing {$article->title}: " . $e->getMessage());
            }
        }

        $this->info('Image generation complete!');
    }
}