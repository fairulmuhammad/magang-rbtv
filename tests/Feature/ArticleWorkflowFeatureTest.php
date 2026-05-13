<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Notifications\DatabaseNotification;

// --- Test 1: Writer dapat mengajukan draf artikel miliknya ---
test('writer dapat mengajukan draf artikel miliknya ke supervisor', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'status'          => 'draft',
        'workflow_status' => WorkflowStatus::Draft->value,
        'published_at'    => null,
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Submitted, $writer);

    // Assert
    expect($updated->workflow_status)->toBe(WorkflowStatus::Submitted->value);
    expect($updated->submitted_at)->not->toBeNull();
});

// --- Test 2: Writer tidak dapat memulai review ---
test('writer tidak dapat memulai review pada artikel yang diajukan', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    // Assert — verifikasi policy
    expect($writer->can('startReview', $article))->toBeFalse();
});

// --- Test 3: Editor dapat memulai review untuk artikel yang diajukan ---
test('editor dapat memulai proses peninjauan artikel yang berstatus submitted', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    // Assert — verifikasi policy
    expect($editor->can('startReview', $article))->toBeTrue();
});

// --- Test 4: Editor dapat menyetujui artikel yang sedang direview ---
test('editor dapat menyetujui artikel yang berstatus under_review', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
    ]);

    // Assert — verifikasi policy
    expect($editor->can('approveByEditor', $article))->toBeTrue();
});

// --- Test 5: Admin dapat menerbitkan artikel yang berstatus final_review ---
test('admin dapat menerbitkan artikel yang berstatus final_review', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Published, $admin);

    // Assert — status berubah dan published_at terisi
    expect($updated->workflow_status)->toBe(WorkflowStatus::Published->value);
    expect($updated->status)->toBe('published');
    expect($updated->published_at)->not->toBeNull();
});

// --- Test 6: Sistem memblokir transisi tidak sah (writer mencoba publish) ---
test('workflow service memblokir transisi yang tidak sah oleh writer', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'user_id'         => $writer->id,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act & Assert — harus melempar AuthorizationException
    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);
});

// --- Test 7: Permintaan revisi menyimpan audit log dan alasan revisi ---
test('permintaan revisi oleh editor menciptakan audit log dengan alasan yang benar', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status'          => 'draft',
    ]);
    $alasanRevisi = 'Verifikasi data narasumber dan perbaiki tanda baca.';

    // Act
    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::RevisionRequested, $editor, $alasanRevisi);

    // Assert — verifikasi audit log tersimpan dengan benar
    $audit = AuditLog::query()
        ->where('action', 'article.workflow.transition')
        ->where('target_id', $article->id)
        ->latest('id')
        ->first();

    expect($audit)->not->toBeNull();
    expect($audit->from_status)->toBe(WorkflowStatus::UnderReview->value);
    expect($audit->to_status)->toBe(WorkflowStatus::RevisionRequested->value);
    expect($audit->reason)->toBe($alasanRevisi);
});

// --- Test 8: Penerbitan artikel mengirimkan notifikasi ke penulis dan editor ---
test('penerbitan artikel oleh admin mengirimkan notifikasi ke penulis dan editor', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::Published, $admin);

    // Assert — notifikasi terkirim ke penulis DAN editor
    expect(DatabaseNotification::query()
        ->where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::query()
        ->where('notifiable_id', $editor->id)->count())->toBe(1);
});
