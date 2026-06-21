<?php

use App\Models\User;

/**
 * PENGUJIAN UNIT: CUSTOM RBAC LOGIC
 * File ini berfokus membedah (bedah kode) logika fungsi yang ada di dalam model User.php.
 * Memastikan pemetaan (mapping) Role dan Permission sesuai spesifikasi Tesis.
 */

// [WB-UT-USR-001] & [WB-UT-USR-002]
test('[WB-UT-USR-001] & [WB-UT-USR-002] fungsi isAdmin() mengembalikan boolean yang benar berdasarkan peran', function () {
    // Penjelasan: Method utilitas isAdmin() harus benar secara matematis. 
    // Jika rolenya 'admin', maka True. Jika 'writer', maka False.
    
    $admin = User::factory()->create(['role' => 'admin']);
    $writer = User::factory()->create(['role' => 'writer']);

    // Validasi murni pada internal function Model
    expect($admin->isAdmin())->toBeTrue();
    expect($writer->isAdmin())->toBeFalse();
});

// [WB-UT-USR-003] & [WB-UT-USR-004] & [WB-UT-USR-005]
test('[WB-UT-USR-003] & [WB-UT-USR-004] & [WB-UT-USR-005] fungsi hasPermission() mengeksekusi matrik akses Custom RBAC dengan akurat', function () {
    // Penjelasan: Ini adalah inti dari sistem keamanan yang dibuat (tanpa library Spatie).
    // Kita menelusuri hardcoded array permission di dalam file User.php.
    
    $admin = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);
    $writer = User::factory()->create(['role' => 'writer']);

    // 1. Admin berkuasa atas segalanya (Super Privilege)
    // Walaupun 'ARTICLE_PUBLISH' mungkin tidak tertulis spesifik, logika bypass admin akan mengembalikan True.
    expect($admin->hasPermission('article.publish'))->toBeTrue();

    // 2. Editor berhak menyetujui (Approve) tapi tidak berhak mem-publish (Publish)
    expect($editor->hasPermission('article.approve'))->toBeTrue();
    expect($editor->hasPermission('article.publish'))->toBeFalse();

    // 3. Writer hanya berhak membuat (Create) dan mengirim (Submit), tidak berhak meninjau (Review)
    expect($writer->hasPermission('article.submit'))->toBeTrue();
    expect($writer->hasPermission('article.review'))->toBeFalse();
});
