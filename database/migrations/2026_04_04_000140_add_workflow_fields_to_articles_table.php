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
        $driver = Schema::getConnection()->getDriverName();

        Schema::table('articles', function (Blueprint $table) use ($driver) {
            $workflowStatus = $table->enum('workflow_status', [
                'draft',
                'submitted',
                'reviewed',
                'revisions',
                'approved',
                'published',
                'archived',
            ])->default('draft');

            if ($driver === 'mysql') {
                $workflowStatus->after('status');
            }

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('workflow_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'workflow_status',
                'submitted_at',
                'reviewed_at',
                'approved_at',
                'reviewed_by',
                'approved_by',
            ]);
        });
    }
};
