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
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedInteger('articles_count')->default(0)->after('is_active');
            $table->index('articles_count', 'categories_articles_count_index');
        });

        DB::statement(
            'UPDATE categories SET articles_count = (SELECT COUNT(*) FROM articles WHERE articles.category_id = categories.id)'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_articles_count_index');
            $table->dropColumn('articles_count');
        });
    }
};