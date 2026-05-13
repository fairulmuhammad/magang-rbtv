<?php

use Illuminate\Support\Facades\Validator;
use App\Models\Article;

test('validasi analytics menolak article_id yang tidak ada', function () {
    // Arrange
    $rules = [
        'article_id'      => 'required|exists:articles,id',
        'read_percentage' => 'required|numeric|min:0|max:100',
    ];

    $data = ['article_id' => 99999, 'read_percentage' => 80];

    // Act
    $validator = Validator::make($data, $rules);

    // Assert
    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('article_id'))->toBeTrue();
});

test('validasi analytics menolak read_percentage di luar rentang 0-100', function () {
    // Arrange
    $article = Article::factory()->create();
    $rules   = [
        'article_id'      => 'required|exists:articles,id',
        'read_percentage' => 'required|numeric|min:0|max:100',
    ];

    // Act — nilai melebihi batas atas
    $overValidator = Validator::make(
        ['article_id' => $article->id, 'read_percentage' => 150],
        $rules
    );

    // Act — nilai negatif
    $underValidator = Validator::make(
        ['article_id' => $article->id, 'read_percentage' => -5],
        $rules
    );

    // Assert
    expect($overValidator->fails())->toBeTrue();
    expect($underValidator->fails())->toBeTrue();
});

test('validasi analytics lulus dengan data yang benar', function () {
    // Arrange
    $article = Article::factory()->create();
    $rules   = [
        'article_id'      => 'required|exists:articles,id',
        'read_percentage' => 'required|numeric|min:0|max:100',
    ];

    $data = ['article_id' => $article->id, 'read_percentage' => 75.5];

    // Act
    $validator = Validator::make($data, $rules);

    // Assert
    expect($validator->passes())->toBeTrue();
});
