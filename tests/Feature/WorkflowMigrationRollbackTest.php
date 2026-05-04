<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

test('workflow article migration can roll back and be re-applied', function () {
    $path = 'database/migrations/2026_04_04_000140_add_workflow_fields_to_articles_table.php';

    expect(Schema::hasColumn('articles', 'workflow_status'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'submitted_at'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'reviewed_at'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'approved_at'))->toBeTrue();

    expect(Artisan::call('migrate:rollback', [
        '--path' => $path,
        '--force' => true,
    ]))->toBe(0);

    expect(Schema::hasColumn('articles', 'workflow_status'))->toBeFalse();
    expect(Schema::hasColumn('articles', 'submitted_at'))->toBeFalse();
    expect(Schema::hasColumn('articles', 'reviewed_at'))->toBeFalse();
    expect(Schema::hasColumn('articles', 'approved_at'))->toBeFalse();

    expect(Artisan::call('migrate', [
        '--path' => $path,
        '--force' => true,
    ]))->toBe(0);

    expect(Schema::hasColumn('articles', 'workflow_status'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'submitted_at'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'reviewed_at'))->toBeTrue();
    expect(Schema::hasColumn('articles', 'approved_at'))->toBeTrue();
});

test('workflow audit log migration can roll back and be re-applied', function () {
    $path = 'database/migrations/2026_05_02_000000_add_workflow_fields_to_audit_logs.php';

    expect(Schema::hasColumn('audit_logs', 'from_status'))->toBeTrue();
    expect(Schema::hasColumn('audit_logs', 'to_status'))->toBeTrue();
    expect(Schema::hasColumn('audit_logs', 'reason'))->toBeTrue();

    expect(Artisan::call('migrate:rollback', [
        '--path' => $path,
        '--force' => true,
    ]))->toBe(0);

    expect(Schema::hasColumn('audit_logs', 'from_status'))->toBeFalse();
    expect(Schema::hasColumn('audit_logs', 'to_status'))->toBeFalse();
    expect(Schema::hasColumn('audit_logs', 'reason'))->toBeFalse();

    expect(Artisan::call('migrate', [
        '--path' => $path,
        '--force' => true,
    ]))->toBe(0);

    expect(Schema::hasColumn('audit_logs', 'from_status'))->toBeTrue();
    expect(Schema::hasColumn('audit_logs', 'to_status'))->toBeTrue();
    expect(Schema::hasColumn('audit_logs', 'reason'))->toBeTrue();
});