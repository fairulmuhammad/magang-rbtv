<?php

/**
 * White Box Testing — Analisis Jalur Logika (Path Coverage)
 *
 * Metode yang Dianalisis:
 *   M1: ArticleWorkflowService::transition() — V(G) = 9
 *   M2: ArticleWorkflowService::sendWorkflowNotification() via transition() — V(G) = 5
 *
 * Setiap test dirancang untuk memaksa eksekusi melewati
 * satu jalur independen spesifik dalam Control Flow Graph.
 */

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Notifications\DatabaseNotification;

// =============================================================
// M1 — ArticleWorkflowService::transition()
// Control Flow: policy check → set timestamps → save → notify → audit
// V(G) = E - N + 2 = 11 - 4 + 2 = 9
// =============================================================

// WB-PT-M1-P1: Jalur — Transisi tidak sah → AuthorizationException
test('WB-PT-M1-P1: unauthorized transition throws AuthorizationException', function () {
    // Arrange — writer mencoba publish (hak hanya admin)
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'user_id'         => $writer->id,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act & Assert — jalur: policy gagal → throw AuthorizationException
    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);
});

// WB-PT-M1-P2: Jalur — Submitted → submitted_at terisi
test('WB-PT-M1-P2: transition to Submitted sets submitted_at timestamp', function () {
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::Draft->value,
        'status'          => 'draft',
        'submitted_at'    => null,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === Submitted → submitted_at = now()
    $updated = $service->transition($article, WorkflowStatus::Submitted, $writer);

    expect($updated->submitted_at)->not->toBeNull();
    expect($updated->workflow_status)->toBe(WorkflowStatus::Submitted->value);
});

// WB-PT-M1-P3: Jalur — UnderReview → reviewed_at dan reviewed_by terisi
test('WB-PT-M1-P3: transition to UnderReview sets reviewed_at and reviewed_by', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
        'reviewed_at'     => null,
        'reviewed_by'     => null,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === UnderReview → set reviewed_at & reviewed_by
    $updated = $service->transition($article, WorkflowStatus::UnderReview, $editor);

    expect($updated->reviewed_at)->not->toBeNull();
    expect($updated->reviewed_by)->toBe($editor->id);
});

// WB-PT-M1-P4: Jalur — RevisionRequested dengan catatan → revision_notes tersimpan
test('WB-PT-M1-P4: transition to RevisionRequested with notes stores revision_notes', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status'          => 'draft',
    ]);
    $notes   = 'Perbaiki paragraf pembuka dan verifikasi sumber data.';
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === RevisionRequested && revisionNotes != null
    $updated = $service->transition($article, WorkflowStatus::RevisionRequested, $editor, $notes);

    expect($updated->revision_notes)->toBe($notes);
    expect($updated->revision_notes_updated_at)->not->toBeNull();
});

// WB-PT-M1-P5: Jalur — RevisionRequested tanpa catatan → revision_notes tidak berubah
test('WB-PT-M1-P5: transition to RevisionRequested without notes does not update revision_notes', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status'          => 'draft',
        'revision_notes'  => 'catatan lama',
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === RevisionRequested && revisionNotes === null
    $updated = $service->transition($article, WorkflowStatus::RevisionRequested, $editor, null);

    expect($updated->revision_notes)->toBe('catatan lama');
});

// WB-PT-M1-P6: Jalur — ApprovedByEditor → approved_at dan approved_by terisi
test('WB-PT-M1-P6: transition to ApprovedByEditor sets approved_at and approved_by', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'approved_at'     => null,
        'approved_by'     => null,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === ApprovedByEditor → set approved_at & approved_by
    $updated = $service->transition($article, WorkflowStatus::ApprovedByEditor, $editor);

    expect($updated->approved_at)->not->toBeNull();
    expect($updated->approved_by)->toBe($editor->id);
});

// WB-PT-M1-P7: Jalur — Published → status='published', published_at terisi
test('WB-PT-M1-P7: transition to Published sets status and published_at', function () {
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
        'published_at'    => null,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === Published → status = 'published', published_at = now()
    $updated = $service->transition($article, WorkflowStatus::Published, $admin);

    expect($updated->status)->toBe('published');
    expect($updated->published_at)->not->toBeNull();
    expect($updated->workflow_status)->toBe(WorkflowStatus::Published->value);
});

// WB-PT-M1-P8: Jalur — Archived → status='archived'
test('WB-PT-M1-P8: transition to Archived sets status to archived', function () {
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Published->value,
        'status'          => 'published',
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act — jalur: to === Archived → status = 'archived'
    $updated = $service->transition($article, WorkflowStatus::Archived, $admin);

    expect($updated->status)->toBe('archived');
    expect($updated->workflow_status)->toBe(WorkflowStatus::Archived->value);
});

// WB-PT-M1-P9: Jalur — Audit log selalu dibuat pada setiap transisi berhasil
test('WB-PT-M1-P9: every successful transition creates an audit log entry', function () {
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);
    $service = app(ArticleWorkflowService::class);

    $service->transition($article, WorkflowStatus::Published, $admin);

    $audit = AuditLog::query()
        ->where('action', 'article.workflow.transition')
        ->where('target_id', $article->id)
        ->latest('id')
        ->first();

    expect($audit)->not->toBeNull();
    expect($audit->actor_id)->toBe($admin->id);
    expect($audit->from_status)->toBe(WorkflowStatus::FinalReview->value);
    expect($audit->to_status)->toBe(WorkflowStatus::Published->value);
});

// =============================================================
// M2 — sendWorkflowNotification() dipanggil lewat transition()
// Jalur percabangan berdasarkan nilai $to
// V(G) = 5
// =============================================================

// WB-PT-M2-P1: Jalur — Submitted → notifikasi ke editor & admin, TIDAK ke writer
test('WB-PT-M2-P1: submitted notification sent to supervisors not to the writer', function () {
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::Draft->value,
        'status'          => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Submitted, $writer);

    expect(DatabaseNotification::where('notifiable_id', $writer->id)->count())->toBe(0);
    expect(DatabaseNotification::where('notifiable_id', $editor->id)->count())->toBe(1);
    expect(DatabaseNotification::where('notifiable_id', $admin->id)->count())->toBe(1);
});

// WB-PT-M2-P2: Jalur — RevisionRequested → notifikasi HANYA ke penulis
test('WB-PT-M2-P2: revision notification sent only to the article author', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status'          => 'draft',
    ]);
    $notes = 'Verifikasi sumber kutipan di paragraf 3.';

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::RevisionRequested, $editor, $notes);

    $notification = DatabaseNotification::where('notifiable_id', $writer->id)->latest('id')->first();
    expect($notification)->not->toBeNull();
    expect($notification->data['body'])->toContain($notes);
    expect(DatabaseNotification::where('notifiable_id', $admin->id)->count())->toBe(0);
});

// WB-PT-M2-P3: Jalur — FinalReview → notifikasi HANYA ke admin (redaktur)
test('WB-PT-M2-P3: final review notification reaches only admin users', function () {
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $admin   = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::ApprovedByEditor->value,
        'status'          => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::FinalReview, $editor);

    expect(DatabaseNotification::where('notifiable_id', $admin->id)->count())->toBe(1);
    expect(DatabaseNotification::where('notifiable_id', $writer->id)->count())->toBe(0);
});

// WB-PT-M2-P4: Jalur — Published → notifikasi ke author & editor, tidak ke admin (aktor)
test('WB-PT-M2-P4: publish notification sent to author and editorial staff excluding the actor', function () {
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Published, $admin);

    expect(DatabaseNotification::where('notifiable_id', $admin->id)->count())->toBe(0);
    expect(DatabaseNotification::where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::where('notifiable_id', $editor->id)->count())->toBe(1);
});

// WB-PT-M2-P5: Jalur — Archived → notifikasi ke author & editor, tidak ke admin (aktor)
test('WB-PT-M2-P5: archive notification sent to author and editorial staff excluding the actor', function () {
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::Published->value,
        'status'          => 'published',
    ]);

    app(ArticleWorkflowService::class)->transition($article, WorkflowStatus::Archived, $admin);

    expect(DatabaseNotification::where('notifiable_id', $admin->id)->count())->toBe(0);
    expect(DatabaseNotification::where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::where('notifiable_id', $editor->id)->count())->toBe(1);
});
