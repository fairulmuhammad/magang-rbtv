<?php

use App\Models\User;

test('UserFactory membuat pengguna dengan atribut bertipe benar', function () {
    // Arrange & Act
    $user = User::factory()->make();

    // Assert
    expect($user->name)->toBeString()->not->toBeEmpty();
    expect($user->email)->toBeString()->toContain('@');
    expect($user->email_verified_at)->not->toBeNull();
    expect($user->role)->toBe('writer'); // default role
});

test('UserFactory state unverified menghasilkan email_verified_at null', function () {
    // Arrange & Act
    $user = User::factory()->unverified()->make();

    // Assert
    expect($user->email_verified_at)->toBeNull();
});
