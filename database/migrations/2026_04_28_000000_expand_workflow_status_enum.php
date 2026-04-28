<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    /**
     * Run the migrations.
     *
     * Expands workflow_status enum from 7 to 9 canonical states.
     * Maps old states to new states:
     * - reviewed -> under_review
     * - revisions -> revision_requested
     * - approved -> approved_by_editor
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // For MySQL: modify enum column to add new values
            DB::statement("ALTER TABLE articles CHANGE COLUMN workflow_status workflow_status ENUM(
                'draft',
                'submitted',
                'under_review',
                'revision_requested',
                'revised',
                'approved_by_editor',
                'final_review',
                'published',
                'archived'
            ) DEFAULT 'draft'");

            // Map old states to new states
            DB::statement("UPDATE articles SET workflow_status = 'under_review' WHERE workflow_status = 'reviewed'");
            DB::statement("UPDATE articles SET workflow_status = 'revision_requested' WHERE workflow_status = 'revisions'");
            DB::statement("UPDATE articles SET workflow_status = 'approved_by_editor' WHERE workflow_status = 'approved'");
        } elseif ($driver === 'sqlite') {
            // For SQLite: recreate the table with new enum values
            // Note: SQLite doesn't have true enums, so this is more of a documentation step
            // The enum constraint is enforced in Laravel, not at DB level
        } elseif ($driver === 'pgsql') {
            // For PostgreSQL: create new enum type and migrate
            DB::statement("ALTER TYPE workflow_status ADD VALUE 'under_review' AFTER 'submitted'");
            DB::statement("ALTER TYPE workflow_status ADD VALUE 'revision_requested' AFTER 'under_review'");
            DB::statement("ALTER TYPE workflow_status ADD VALUE 'revised' AFTER 'revision_requested'");
            DB::statement("ALTER TYPE workflow_status ADD VALUE 'approved_by_editor' AFTER 'revised'");
            DB::statement("ALTER TYPE workflow_status ADD VALUE 'final_review' AFTER 'approved_by_editor'");

            // Map old states
            DB::statement("UPDATE articles SET workflow_status = 'under_review' WHERE workflow_status = 'reviewed'");
            DB::statement("UPDATE articles SET workflow_status = 'revision_requested' WHERE workflow_status = 'revisions'");
            DB::statement("UPDATE articles SET workflow_status = 'approved_by_editor' WHERE workflow_status = 'approved'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // Revert enum back to original 7 values
            DB::statement("ALTER TABLE articles CHANGE COLUMN workflow_status workflow_status ENUM(
                'draft',
                'submitted',
                'reviewed',
                'revisions',
                'approved',
                'published',
                'archived'
            ) DEFAULT 'draft'");

            // Reverse mapping
            DB::statement("UPDATE articles SET workflow_status = 'reviewed' WHERE workflow_status = 'under_review'");
            DB::statement("UPDATE articles SET workflow_status = 'revisions' WHERE workflow_status = 'revision_requested'");
            DB::statement("UPDATE articles SET workflow_status = 'revisions' WHERE workflow_status = 'revised'");
            DB::statement("UPDATE articles SET workflow_status = 'approved' WHERE workflow_status = 'approved_by_editor'");
            DB::statement("UPDATE articles SET workflow_status = 'approved' WHERE workflow_status = 'final_review'");
        } elseif ($driver === 'pgsql') {
            // Reverse mapping for PostgreSQL
            DB::statement("UPDATE articles SET workflow_status = 'reviewed' WHERE workflow_status = 'under_review'");
            DB::statement("UPDATE articles SET workflow_status = 'revisions' WHERE workflow_status = 'revision_requested'");
            DB::statement("UPDATE articles SET workflow_status = 'revisions' WHERE workflow_status = 'revised'");
            DB::statement("UPDATE articles SET workflow_status = 'approved' WHERE workflow_status = 'approved_by_editor'");
            DB::statement("UPDATE articles SET workflow_status = 'approved' WHERE workflow_status = 'final_review'");
        }
    }
};
