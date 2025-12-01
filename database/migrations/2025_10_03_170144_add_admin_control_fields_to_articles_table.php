<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status');
            $table->boolean('is_popular')->default(false)->after('is_featured');
            $table->boolean('is_trending')->default(false)->after('is_popular');
            $table->integer('display_priority')->default(0)->after('is_trending');
            $table->integer('views_count')->default(0)->after('display_priority');
            $table->text('excerpt')->nullable()->after('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['is_featured', 'is_popular', 'is_trending', 'display_priority', 'views_count', 'excerpt']);
        });
    }
};
