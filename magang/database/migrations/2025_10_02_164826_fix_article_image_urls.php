<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Article;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix existing articles with full URLs to use relative paths
        $articles = Article::whereNotNull('featured_image_url')->get();
        
        foreach ($articles as $article) {
            $currentUrl = $article->getAttributes()['featured_image_url']; // Get raw value
            
            if (str_starts_with($currentUrl, 'http')) {
                // Extract the relative path from full URL
                $path = parse_url($currentUrl, PHP_URL_PATH);
                $relativePath = str_replace('/storage/', '', $path);
                
                // Update without triggering model events to avoid accessor
                $article->updateQuietly(['featured_image_url' => $relativePath]);
                
                echo "Updated article {$article->id}: {$article->title} -> {$relativePath}\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally convert back to full URLs if needed
        $articles = Article::whereNotNull('featured_image_url')->get();
        
        foreach ($articles as $article) {
            $currentPath = $article->getAttributes()['featured_image_url'];
            
            if (!str_starts_with($currentPath, 'http')) {
                $fullUrl = url('storage/' . $currentPath);
                $article->updateQuietly(['featured_image_url' => $fullUrl]);
            }
        }
    }
};
