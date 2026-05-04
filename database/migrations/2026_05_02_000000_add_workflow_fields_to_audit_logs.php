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
        Schema::table('audit_logs', function (Blueprint $table) {
            // Add workflow-specific fields for easier querying and display
            $table->string('from_status')->nullable()->after('action');
            $table->string('to_status')->nullable()->after('from_status');
            $table->text('reason')->nullable()->after('to_status');
            
            // Add index for workflow transitions
            $table->index(['target_type', 'target_id', 'action']);
            $table->index(['to_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['to_status']);
            $table->dropIndex(['target_type', 'target_id', 'action']);
            $table->dropColumn(['from_status', 'to_status', 'reason']);
        });
    }
};
