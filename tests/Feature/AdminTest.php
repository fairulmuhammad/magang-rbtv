<?php

use App\Models\User;

test('admin can access admin panel', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertStatus(200);
});

test('editor can access admin panel', function () {
    $editor = User::factory()->create(['role' => 'editor']);

    $this->actingAs($editor)
        ->get('/admin')
        ->assertStatus(200);
});

test('writer can access admin panel', function () {
    $writer = User::factory()->create(['role' => 'writer']);

    $this->actingAs($writer)
        ->get('/admin')
        ->assertStatus(200);
});

test('public user cannot access admin panel', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get('/admin')
        ->assertStatus(403);
});

test('guest cannot access admin panel', function () {
    $this->get('/admin')
        ->assertRedirect('/admin/login');
});
