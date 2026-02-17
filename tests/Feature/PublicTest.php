<?php

use App\Models\Article;

test('homepage is accessible', function () {
    $this->get('/')
        ->assertStatus(200);
});

test('search page is accessible', function () {
    $this->get('/search')
        ->assertStatus(200);
});

test('search returns results', function () {
    Article::factory()->create(['title' => 'Laravel Testing']);
    
    $this->get('/search?q=Laravel')
        ->assertStatus(200)
        ->assertSee('Laravel Testing');
});

test('article page is accessible', function () {
    $article = Article::factory()->create();

    $this->get('/article/' . $article->slug)
        ->assertStatus(200)
        ->assertSee($article->title);
});
