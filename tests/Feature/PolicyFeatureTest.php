<?php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;

// --- Test 1: Hanya admin yang dapat menerbitkan artikel ---
test('hanya admin yang memiliki izin publish artikel', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->draft()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
    ]);

    // Assert
    expect($admin->can('publish', $article))->toBeTrue();
    expect($editor->can('publish', $article))->toBeFalse();
    expect($writer->can('publish', $article))->toBeFalse();
});

// --- Test 2: Writer hanya dapat mengedit artikel miliknya sendiri ---
test('writer hanya dapat mengedit artikel miliknya sendiri', function () {
    // Arrange
    $writer      = User::factory()->create(['role' => 'writer']);
    $otherWriter = User::factory()->create(['role' => 'writer']);
    $ownArticle  = Article::factory()->create(['user_id' => $writer->id]);
    $otherArticle = Article::factory()->create(['user_id' => $otherWriter->id]);

    // Assert
    expect($writer->can('update', $ownArticle))->toBeTrue();
    expect($writer->can('update', $otherArticle))->toBeFalse();
});

// --- Test 3: Editor dapat mengedit artikel siapa pun ---
test('editor dapat mengedit artikel milik penulis mana pun', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id]);

    // Assert
    expect($editor->can('update', $article))->toBeTrue();
});

// --- Test 4: Hanya admin yang dapat menghapus artikel ---
test('hanya admin yang dapat menghapus artikel', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create();

    // Assert
    expect($admin->can('delete', $article))->toBeTrue();
    expect($editor->can('delete', $article))->toBeFalse();
    expect($writer->can('delete', $article))->toBeFalse();
});

// --- Test 5: Hanya admin yang dapat melihat dan membuat pengguna ---
test('hanya admin yang dapat mengelola data pengguna', function () {
    // Arrange
    $admin  = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);

    // Assert — viewAny & create
    expect($admin->can('viewAny', User::class))->toBeTrue();
    expect($editor->can('viewAny', User::class))->toBeFalse();
    expect($admin->can('create', User::class))->toBeTrue();
    expect($editor->can('create', User::class))->toBeFalse();
});

// --- Test 6: Editor tidak dapat menghapus pengguna ---
test('editor tidak dapat menghapus akun pengguna lain', function () {
    // Arrange
    $editor      = User::factory()->create(['role' => 'editor']);
    $targetUser  = User::factory()->create(['role' => 'writer']);

    // Assert
    expect($editor->can('delete', $targetUser))->toBeFalse();
});

// --- Test 7: Admin tidak dapat menghapus akun dirinya sendiri ---
test('admin tidak dapat menghapus akun dirinya sendiri', function () {
    // Arrange
    $admin = User::factory()->create(['role' => 'admin']);

    // Assert — proteksi self-deletion
    expect($admin->can('delete', $admin))->toBeFalse();
});
