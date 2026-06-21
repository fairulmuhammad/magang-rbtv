<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Notifications\DatabaseNotification;

/**
 * PENGUJIAN FEATURE: WORKFLOW NOTIFICATION (NOTIFIKASI INTERNAL)
 * Mensimulasikan alur kerja editorial dengan fokus pada pengiriman notifikasi ke user yang bersangkutan.
 * FT-WN: FEATURE TEST WORKFLOW NOTIFICATION
 */


function workflowNotificationForUser(User $user, string $title): DatabaseNotification
{
    return DatabaseNotification::query()
        ->where('notifiable_id', $user->id)
        ->where('data->title', $title)
        ->latest('id')
        ->firstOrFail();
}

// [BB-FT-WN-001]
test('[BB-FT-WN-001] submit notification reaches supervisors and redaktur with the expected payload', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $editor = User::factory()->create(['role' => 'editor']);
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::Draft->value,
        'status' => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Submitted, $writer);

    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(0);
    expect(DatabaseNotification::query()->where('notifiable_id', $editor->id)->count())->toBe(1);
    expect(DatabaseNotification::query()->where('notifiable_id', $admin->id)->count())->toBe(1);

    $editorNotification = workflowNotificationForUser($editor, '📧 Article submitted for review');
    $adminNotification = workflowNotificationForUser($admin, '📧 Article submitted for review');

    expect($editorNotification->data['body'])->toBe("{$writer->name} submitted: {$article->title}");
    expect($adminNotification->data['body'])->toBe("{$writer->name} submitted: {$article->title}");
});

// [BB-FT-WN-002]
test('[BB-FT-WN-002] revision request notification includes the editor feedback for the author', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status' => 'draft',
    ]);
    $notes = 'Please verify the lead and fix the quotes.';

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::RevisionRequested, $editor, $notes);

    $notification = workflowNotificationForUser($writer, '✏️ Revision requested');

    expect($notification->data['body'])->toContain($notes);
    expect($notification->data['body'])->toContain($article->title);
    expect($notification->data['body'])->toContain($editor->name);
});

// [BB-FT-WN-003]
test('[BB-FT-WN-003] final review notification only reaches redaktur', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::ApprovedByEditor->value,
        'status' => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::FinalReview, $editor);

    expect(DatabaseNotification::query()->where('notifiable_id', $admin->id)->count())->toBe(1);
    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(0);

    $notification = workflowNotificationForUser($admin, '📋 Article in final review');

    expect($notification->data['body'])->toBe("{$editor->name} sent for final review: {$article->title}");
});

// [BB-FT-WN-004]
test('[BB-FT-WN-004] publish notification reaches the author and editorial staff except the actor', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $writer = User::factory()->create(['role' => 'writer']);
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status' => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Published, $admin);

    expect(DatabaseNotification::query()->where('notifiable_id', $admin->id)->count())->toBe(0);
    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::query()->where('notifiable_id', $editor->id)->count())->toBe(1);

    $writerNotification = workflowNotificationForUser($writer, '🚀 Article published');
    $editorNotification = workflowNotificationForUser($editor, '🚀 Article published');

    expect($writerNotification->data['body'])->toBe("{$admin->name} published: {$article->title}");
    expect($editorNotification->data['body'])->toBe("{$admin->name} published: {$article->title}");
});

// [BB-FT-WN-005]
test('[BB-FT-WN-005] archive notification reaches the author and editorial staff except the actor', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $writer = User::factory()->create(['role' => 'writer']);
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::Published->value,
        'status' => 'published',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Archived, $admin);

    expect(DatabaseNotification::query()->where('notifiable_id', $admin->id)->count())->toBe(0);
    expect(DatabaseNotification::query()->where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::query()->where('notifiable_id', $editor->id)->count())->toBe(1);

    $writerNotification = workflowNotificationForUser($writer, '📦 Article archived');
    $editorNotification = workflowNotificationForUser($editor, '📦 Article archived');

    expect($writerNotification->data['body'])->toBe("{$admin->name} archived: {$article->title}");
    expect($editorNotification->data['body'])->toBe("{$admin->name} archived: {$article->title}");
});