<?php

use App\Models\Article;
use Illuminate\Support\Str;

/**
 * PENGUJIAN UNIT: MODEL ARTIKEL
 * File ini menguji integritas data dan query pada Model Article secara langsung.
 * Ini memastikan bahwa sebelum data disentuh oleh Controller atau UI, Model telah menjaga konsistensi.
 */

// [WB-UT-MOD-001]
test('[WB-UT-MOD-001] boot method secara otomatis meng-generate slug saat artikel dibuat', function () {
    // Penjelasan: Di dalam file Article.php, terdapat fungsi boot() -> creating() yang 
    // mengubah Title menjadi Slug URL-friendly secara otomatis. Kita uji apakah fitur ini bekerja.
    
    $title = "Kabar Jogja Terkini: Gunung Merapi Erupsi";
    
    // Kita sengaja membuat artikel tanpa mengoper nilai 'slug'
    $article = Article::factory()->create([
        'title' => $title
    ]);

    // Kita expect (harapkan) sistem meng-intersep dan mengisi slug secara otomatis
    expect($article->slug)->toBe(Str::slug($title));
});

// [WB-UT-MOD-002]
test('[WB-UT-MOD-002] scopePublished() hanya mengembalikan artikel dengan status published', function () {
    // Penjelasan: Untuk mencegah Data Leak (artikel draft bocor ke publik), kita membuat
    // fungsi scopePublished() yang berfungsi sebagai filter mutlak di level Database Builder.
    
    // Kita buat 2 artikel dengan status berbeda
    $draftArticle = Article::factory()->create(['status' => 'draft']);
    $publishedArticle = Article::factory()->create(['status' => 'published']);

    // Mengeksekusi filter (Local Scope)
    $results = Article::published()->get();

    // Harapan: Hasil Query HANYA mengandung artikel yang sudah di-publish, dan mengabaikan draft
    expect($results->contains($publishedArticle))->toBeTrue();
    expect($results->contains($draftArticle))->toBeFalse();
});
