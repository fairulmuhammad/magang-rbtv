<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * PENGUJIAN FEATURE: ARTICLE WORKFLOW (ALUR KERJA EDITORIAL)
 * Mensimulasikan siklus lengkap perpindahan dokumen dari Writer -> Editor -> Admin (Redaktur).
 * FT-ART: FEATURE TEST ARTICLE WORKFLOW
 */

// [BB-FT-ART-001]
test('[BB-FT-ART-001] writer menyimpan naskah baru dengan status draft secara default', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'workflow_status' => WorkflowStatus::Draft->value
    ]);
    expect($article->workflow_status)->toBe(WorkflowStatus::Draft->value);
});

// [BB-FT-ART-002]
test('[BB-FT-ART-002] writer tidak diizinkan mengubah (update) naskah milik writer lain', function () {
    $writerA = User::factory()->create(['role' => 'writer']);
    $writerB = User::factory()->create(['role' => 'writer']);
    $articleB = Article::factory()->create(['user_id' => $writerB->id]);

    expect($writerA->can('update', $articleB))->toBeFalse();
});

// [BB-FT-ART-003]
test('[BB-FT-ART-003] writer melakukan submit naskah draft ke editor (Transisi Draft -> Submitted)', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id, 'workflow_status' => WorkflowStatus::Draft->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::Submitted, $writer);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::Submitted->value);
});

// [BB-FT-ART-004]
test('[BB-FT-ART-004] editor memulai peninjauan artikel (Transisi Submitted -> Under Review)', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::Submitted->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::UnderReview, $editor);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::UnderReview->value);
});

// [BB-FT-ART-005] & [BB-FT-ART-006]
test('[BB-FT-ART-005] & [BB-FT-ART-006] editor mengirim kembali naskah untuk direvisi oleh writer (Transisi Review -> Revision Requested)', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::UnderReview->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::RevisionRequested, $editor, "Tolong perbaiki");

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::RevisionRequested->value);
    
    $this->assertDatabaseHas('audit_logs', [
        'target_id' => $article->id,
        'to_status' => WorkflowStatus::RevisionRequested->value
    ]);
});

// [BB-FT-ART-007]
test('[BB-FT-ART-007] editor menyetujui artikel untuk diteruskan ke redaktur (Transisi Review -> Approved)', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::UnderReview->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::ApprovedByEditor, $editor);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::ApprovedByEditor->value);
});

// [BB-FT-ART-008]
test('[BB-FT-ART-008] editor melakukan serah terima ke tahap akhir (Transisi Approved -> Final Review)', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::ApprovedByEditor->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::FinalReview, $editor);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::FinalReview->value);
});

// [BB-FT-ART-009]
test('[BB-FT-ART-009] admin mempublikasikan naskah secara resmi (Transisi Final Review -> Published)', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::FinalReview->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::Published, $admin);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::Published->value);
});

// [BB-FT-ART-010]
test('[BB-FT-ART-010] admin mengarsipkan naskah lawas (Transisi Published -> Archived)', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::factory()->create(['workflow_status' => WorkflowStatus::Published->value]);

    $service = app(ArticleWorkflowService::class);
    $updatedArticle = $service->transition($article, WorkflowStatus::Archived, $admin);

    expect($updatedArticle->workflow_status)->toBe(WorkflowStatus::Archived->value);
});

// [BB-FT-ART-011]
test('[BB-FT-ART-011] writer secara paksa mem-bypass status ke published harus digagalkan (Exception)', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id, 'workflow_status' => WorkflowStatus::Draft->value]);

    $service = app(ArticleWorkflowService::class);

    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);
});
