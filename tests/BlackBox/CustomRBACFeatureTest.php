<?php

use App\Models\User;

/**
 * PENGUJIAN FEATURE: CUSTOM RBAC (INTEGRASI HTTP & MIDDLEWARE)
 * Mengamankan pintu gerbang API dan Route Laravel dari eskalasi hak.
 */

// [BB-FT-RBAC-001]
test('[BB-FT-RBAC-001] writer dicegah membaca daftar user oleh middleware', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    $this->actingAs($writer)->get('/admin/users')->assertForbidden();
});

// [BB-FT-RBAC-002]
test('[BB-FT-RBAC-002] editor dicegah membaca daftar user oleh middleware', function () {
    $editor = User::factory()->create(['role' => 'editor']);
    $this->actingAs($editor)->get('/admin/users')->assertForbidden();
});

// [BB-FT-RBAC-003]
test('[BB-FT-RBAC-003] admin diberi izin membaca daftar user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get('/admin/users')->assertSuccessful();
});

// [BB-FT-RBAC-004]
test('[BB-FT-RBAC-004] admin berhasil mengeksekusi penghapusan user (CRUD Admin)', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $targetUser = User::factory()->create(['role' => 'editor']);

    expect($admin->can('delete', $targetUser))->toBeTrue();
    $targetUser->delete();

    $this->assertDatabaseMissing('users', [
        'id' => $targetUser->id
    ]);
});

// [BB-FT-RBAC-005]
test('[BB-FT-RBAC-005] admin dicegah melakukan manipulasi penghapusan pada akun sendiri', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    expect($admin->can('delete', $admin))->toBeFalse();
});
