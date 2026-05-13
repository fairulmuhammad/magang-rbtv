<?php

use App\Models\User;

// --- Test 1: Guest diarahkan ke halaman login saat mengakses panel ---
test('guest tidak dapat mengakses panel admin dan diarahkan ke login', function () {
    // Arrange — tidak ada sesi aktif

    // Act
    $response = $this->get('/admin');

    // Assert
    $response->assertRedirect('/admin/login');
});

// --- Test 2: Admin dapat mengakses panel ---
test('pengguna berperan admin dapat mengakses panel administrasi', function () {
    // Arrange
    $admin = User::factory()->create(['role' => 'admin']);

    // Act
    $response = $this->actingAs($admin)->get('/admin');

    // Assert
    $response->assertStatus(200);
});

// --- Test 3: Editor dapat mengakses panel ---
test('pengguna berperan editor dapat mengakses panel administrasi', function () {
    // Arrange
    $editor = User::factory()->create(['role' => 'editor']);

    // Act
    $response = $this->actingAs($editor)->get('/admin');

    // Assert
    $response->assertStatus(200);
});

// --- Test 4: Writer dapat mengakses panel ---
test('pengguna berperan writer dapat mengakses panel administrasi', function () {
    // Arrange
    $writer = User::factory()->create(['role' => 'writer']);

    // Act
    $response = $this->actingAs($writer)->get('/admin');

    // Assert
    $response->assertStatus(200);
});

// --- Test 5: Pengguna biasa (role: user) tidak dapat mengakses panel ---
test('pengguna berperan user biasa tidak dapat mengakses panel administrasi', function () {
    // Arrange
    $publicUser = User::factory()->create(['role' => 'user']);

    // Act
    $response = $this->actingAs($publicUser)->get('/admin');

    // Assert
    $response->assertStatus(403);
});
