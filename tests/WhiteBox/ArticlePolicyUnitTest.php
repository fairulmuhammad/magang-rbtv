<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Policies\ArticlePolicy;

/**
 * PENGUJIAN UNIT: KELAS KEBIJAKAN ARTIKEL (ARTICLE POLICY)
 * File ini menguji Policy secara terisolasi tanpa HTTP.
 */

// [WB-UT-POL-001] & [WB-UT-POL-002] & [WB-UT-POL-003]
test('[WB-UT-POL-001] & [WB-UT-POL-002] & [WB-UT-POL-003] policy view memisahkan hak lihat berdasarkan kepemilikan dan peran', function () {
    $writerA = User::factory()->create(['role' => 'writer']);
    $writerB = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    
    $article = Article::factory()->create(['user_id' => $writerA->id]);
    $policy = new ArticlePolicy();

    expect($policy->view($writerA, $article))->toBeTrue();
    expect($policy->view($writerB, $article))->toBeFalse();
    expect($policy->view($editor, $article))->toBeTrue();
});

// [WB-UT-POL-004] & [WB-UT-POL-005]
test('[WB-UT-POL-004] & [WB-UT-POL-005] policy update menjamin writer hanya mengedit artikel miliknya sendiri', function () {
    $writerA = User::factory()->create(['role' => 'writer']);
    $writerB = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writerA->id]);
    
    $policy = new ArticlePolicy();

    expect($policy->update($writerA, $article))->toBeTrue();
    expect($policy->update($writerB, $article))->toBeFalse();
});

// [WB-UT-POL-006] & [WB-UT-POL-007]
test('[WB-UT-POL-006] & [WB-UT-POL-007] policy submit hanya membolehkan penulis asli', function () {
    $owner = User::factory()->create(['role' => 'writer']);
    $editor = User::factory()->create(['role' => 'editor']);
    
    $article = Article::factory()->create([
        'user_id' => $owner->id,
        'workflow_status' => WorkflowStatus::Draft->value
    ]);
    
    $policy = new ArticlePolicy();

    expect($policy->submit($owner, $article))->toBeTrue();
    expect($policy->submit($editor, $article))->toBeFalse();
});

// [WB-UT-POL-008] & [WB-UT-POL-009]
test('[WB-UT-POL-008] & [WB-UT-POL-009] policy publish terkunci eksklusif hanya untuk admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);
    
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value
    ]);
    
    $policy = new ArticlePolicy();

    expect($policy->publish($admin, $article))->toBeTrue();
    expect($policy->publish($editor, $article))->toBeFalse();
});
