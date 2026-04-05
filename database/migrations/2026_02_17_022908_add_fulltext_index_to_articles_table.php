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
        // Only apply fulltext index on MySQL/MariaDB
        if (config('database.default') === 'mysql') {
            Schema::table('articles', function (Blueprint $table) {
                $table->fullText(['title', 'content']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only drop fulltext index on MySQL/MariaDB
        if (config('database.default') === 'mysql') {
            Schema::table('articles', function (Blueprint $table) {
                $table->dropFullText(['title', 'content']);
            });
        }
    }
};
