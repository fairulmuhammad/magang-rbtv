<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds revision_notes column to track Supervisor feedback on requested revisions.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->text('revision_notes')->nullable()->after('workflow_status');
            $table->timestamp('revision_notes_updated_at')->nullable()->after('revision_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['revision_notes', 'revision_notes_updated_at']);
        });
    }
};
