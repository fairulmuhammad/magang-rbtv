<?php

use App\Models\User;

test('admin check works correctly', function () {
    $admin = User::factory()->make(['role' => 'admin']);
    $editor = User::factory()->make(['role' => 'editor']);
    $writer = User::factory()->make(['role' => 'writer']);
    
    expect($admin->isAdmin())->toBeTrue();
    expect($editor->isAdmin())->toBeFalse();
    expect($writer->isAdmin())->toBeFalse();
});

test('editor check works correctly', function () {
    $editor = User::factory()->make(['role' => 'editor']);
    $admin = User::factory()->make(['role' => 'admin']);
    
    expect($editor->isEditor())->toBeTrue();
    expect($admin->isEditor())->toBeFalse();
});

test('writer check works correctly', function () {
    $writer = User::factory()->make(['role' => 'writer']);
    $admin = User::factory()->make(['role' => 'admin']);
    
    expect($writer->isWriter())->toBeTrue();
    expect($admin->isWriter())->toBeFalse();
});
