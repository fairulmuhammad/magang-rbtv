<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Index for slug lookups (article.show route)
            if (!Schema::hasColumn('articles', 'slug')) {
                $table->index('slug', 'articles_slug_index');
            }
            
            // Index for published_at ordering (most queries sort by this)
            if (!Schema::hasColumn('articles', 'published_at')) {
                $table->index('published_at', 'articles_published_at_index');
            }
            
            // Index for is_featured queries (featured articles section)
            if (!Schema::hasColumn('articles', 'is_featured')) {
                $table->index('is_featured', 'articles_is_featured_index');
            }
            
            // Index for category_id joins
            if (!Schema::hasColumn('articles', 'category_id')) {
                $table->index('category_id', 'articles_category_id_index');
            }
            
            // Index for view_count ordering (popular articles)
            if (!Schema::hasColumn('articles', 'view_count')) {
                $table->index('view_count', 'articles_view_count_index');
            }
            
            // Composite index for published status + date (most common query pattern)
            $table->index(['status', 'published_at'], 'articles_status_published_at_index');
        });
        
        Schema::table('categories', function (Blueprint $table) {
            // Index for slug lookups
            if (!Schema::hasColumn('categories', 'slug')) {
                $table->index('slug', 'categories_slug_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_slug_index');
            $table->dropIndex('articles_published_at_index');
            $table->dropIndex('articles_is_featured_index');
            $table->dropIndex('articles_category_id_index');
            $table->dropIndex('articles_view_count_index');
            $table->dropIndex('articles_status_published_at_index');
        });
        
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_slug_index');
        });
    }
};
