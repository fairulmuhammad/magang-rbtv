<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Index for slug lookups (article.show route)
            if (!$this->indexExists('articles', 'articles_slug_index')) {
                $table->index('slug', 'articles_slug_index');
            }

            // Index for published_at ordering (most queries sort by this)
            if (!$this->indexExists('articles', 'articles_published_at_index')) {
                $table->index('published_at', 'articles_published_at_index');
            }

            // Index for is_featured queries (featured articles section)
            if (!$this->indexExists('articles', 'articles_is_featured_index')) {
                $table->index('is_featured', 'articles_is_featured_index');
            }

            // Index for category_id joins
            if (!$this->indexExists('articles', 'articles_category_id_index')) {
                $table->index('category_id', 'articles_category_id_index');
            }

            // Index for views_count ordering (popular articles)
            if (!$this->indexExists('articles', 'articles_views_count_index')) {
                $table->index('views_count', 'articles_views_count_index');
            }

            // Composite index for published status + date (most common query pattern)
            if (!$this->indexExists('articles', 'articles_status_published_at_index')) {
                $table->index(['status', 'published_at'], 'articles_status_published_at_index');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            // Index for slug lookups
            if (!$this->indexExists('categories', 'categories_slug_index')) {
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
            if ($this->indexExists('articles', 'articles_slug_index')) {
                $table->dropIndex('articles_slug_index');
            }
            if ($this->indexExists('articles', 'articles_published_at_index')) {
                $table->dropIndex('articles_published_at_index');
            }
            if ($this->indexExists('articles', 'articles_is_featured_index')) {
                $table->dropIndex('articles_is_featured_index');
            }
            if ($this->indexExists('articles', 'articles_category_id_index')) {
                $table->dropIndex('articles_category_id_index');
            }
            if ($this->indexExists('articles', 'articles_views_count_index')) {
                $table->dropIndex('articles_views_count_index');
            }
            if ($this->indexExists('articles', 'articles_status_published_at_index')) {
                $table->dropIndex('articles_status_published_at_index');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if ($this->indexExists('categories', 'categories_slug_index')) {
                $table->dropIndex('categories_slug_index');
            }
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            $result = DB::selectOne(
                'SELECT COUNT(1) AS aggregate FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                [$table, $index]
            );

            return (int) ($result->aggregate ?? 0) > 0;
        }

        if ($driver === 'sqlite') {
            $indexes = DB::select("PRAGMA index_list('{$table}')");

            foreach ($indexes as $item) {
                if (($item->name ?? null) === $index) {
                    return true;
                }
            }

            return false;
        }

        return false;
    }
};
