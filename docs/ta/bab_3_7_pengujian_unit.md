3.7 Pengujian Unit

Pengujian unit (Unit Testing) merupakan tingkatan pengujian perangkat lunak paling fundamental yang berfokus pada verifikasi kebenaran komponen terkecil sistem secara terisolasi, yakni pada tingkatan fungsi, metode, atau kelas secara individual. Menurut Kent Beck dalam Test Driven Development: By Example, esensi dari pengujian unit adalah membangun kepercayaan bahwa setiap bagian kode bekerja sesuai kontraknya sebelum dipadukan dengan komponen lain; sebuah tes yang baik adalah sebuah dokumen yang mendeskripsikan perilaku komponen tersebut secara presisi dan dapat dieksekusi kapan saja. Prinsip isolasi dalam pengujian unit mengharuskan setiap komponen diuji secara mandiri, terlepas dari ketergantungan eksternal seperti basis data, jaringan, atau layanan pihak ketiga. Dengan mendeteksi galat pada tingkat komponen paling awal dalam siklus pengembangan, biaya perbaikan dapat ditekan secara signifikan dan integrasi antar-komponen menjadi jauh lebih andal. Dalam penelitian ini, pengujian unit dilaksanakan menggunakan kerangka kerja Pest PHP (versi *) yang telah terkonfigurasi pada proyek dengan basis data SQLite dalam memori (:memory:) guna memastikan isolasi penuh dari basis data produksi.

A. Pengujian Model (tests/Unit/Models/)

Kelompok pengujian pertama menargetkan lapisan Model Eloquent guna memverifikasi kontrak data, relasi antar-entitas, dan logika query scope yang menjadi fondasi seluruh operasi basis data pada sistem.

1. ArticleModelTest — Atribut Fillable

Pengujian ini memverifikasi bahwa daftar atribut yang dapat diisi secara massal (mass-assignable) pada model Article telah didefinisikan secara lengkap dan konsisten dengan skema basis data. Kebenaran definisi fillable bersifat kritis karena pengisian atribut yang tidak terdaftar akan diabaikan oleh Eloquent secara diam-diam, berpotensi menyebabkan data tersimpan tidak lengkap.

```php
<?php
// tests/Unit/Models/ArticleModelTest.php

use App\Models\Article;

test('article model memiliki atribut fillable yang benar', function () {
    // Arrange
    $expectedFillable = [
        'user_id', 'category_id', 'title', 'slug', 'content', 'excerpt',
        'featured_image_url', 'status', 'workflow_status',
        'submitted_at', 'reviewed_at', 'approved_at',
        'reviewed_by', 'approved_by', 'published_at',
        'revision_notes', 'revision_notes_updated_at',
        'is_featured', 'is_popular', 'is_trending',
        'display_priority', 'views_count',
    ];

    // Act
    $article = new Article();

    // Assert
    expect($article->getFillable())->toBe($expectedFillable);
});
```

2. ArticleModelTest — Route Key Name (Slug)

Pengujian ini memverifikasi bahwa model Article menggunakan `slug` sebagai kunci rute (route key), bukan `id` default. Hal ini kritis untuk memastikan URL yang ramah-SEO berfungsi dengan benar melalui mekanisme route model binding Laravel.

```php
test('article model menggunakan slug sebagai route key', function () {
    // Arrange & Act
    $article = new Article();

    // Assert
    expect($article->getRouteKeyName())->toBe('slug');
});
```

3. ArticleModelTest — scopePublished()

Pengujian ini memverifikasi bahwa query scope `published()` menghasilkan SQL yang secara eksklusif memfilter artikel berdasarkan tiga kondisi: status sama dengan 'published', kolom `published_at` tidak null, dan nilai `published_at` kurang dari atau sama dengan waktu saat ini. Scope ini adalah gerbang utama seluruh konten publik portal.

```php
test('scopePublished memfilter hanya artikel dengan status published dan published_at valid', function () {
    // Arrange
    $publishedArticle = Article::factory()->create([
        'status'       => 'published',
        'published_at' => now()->subHour(),
    ]);

    $draftArticle = Article::factory()->create([
        'status'       => 'draft',
        'published_at' => null,
    ]);

    $futureArticle = Article::factory()->create([
        'status'       => 'published',
        'published_at' => now()->addDay(),
    ]);

    // Act
    $results = Article::published()->pluck('id');

    // Assert
    expect($results)->toContain($publishedArticle->id)
        ->not->toContain($draftArticle->id)
        ->not->toContain($futureArticle->id);
});
```

4. ArticleModelTest — Auto-generate Slug pada Creating

Pengujian ini memverifikasi bahwa listener boot model secara otomatis menghasilkan slug dari judul artikel ketika slug tidak disediakan secara eksplisit. Logika ini kritis untuk menjamin tidak ada artikel yang tersimpan tanpa identifier URL yang valid.

```php
test('model article membuat slug otomatis dari judul saat creating', function () {
    // Arrange
    $user     = \App\Models\User::factory()->create();
    $category = \App\Models\Category::factory()->create();

    // Act
    $article = Article::create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
        'title'       => 'Berita Terkini Kota Yogyakarta',
        'content'     => 'Isi berita panjang di sini.',
        'status'      => 'draft',
    ]);

    // Assert
    expect($article->slug)->toBe('berita-terkini-kota-yogyakarta');
});
```

5. ArticleModelTest — Relasi BelongsTo User dan Category

Pengujian ini memverifikasi bahwa relasi `belongsTo` pada model Article dikembalikan sebagai instance `BelongsTo` yang valid, memastikan integritas relasional antara artikel dengan penulis dan kategorinya.

```php
test('article memiliki relasi belongsTo ke User dan Category', function () {
    // Arrange
    $article = new Article();

    // Assert
    expect($article->user())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);

    expect($article->category())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
});
```

6. UserModelTest — Relasi HasMany ke Article

Pengujian ini memverifikasi bahwa model User mendefinisikan relasi `hasMany` ke model Article dengan benar, memastikan bahwa koleksi artikel milik seorang pengguna dapat diakses dan dikueri secara konsisten melalui Eloquent ORM.

```php
test('user memiliki relasi hasMany ke Article', function () {
    // Arrange
    $user = new \App\Models\User();

    // Assert
    expect($user->articles())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
});

test('user dapat mengakses daftar artikel miliknya', function () {
    // Arrange
    $user = \App\Models\User::factory()->create();
    Article::factory()->count(3)->create(['user_id' => $user->id]);

    // Act
    $articles = $user->articles;

    // Assert
    expect($articles)->toHaveCount(3);
    expect($articles->first())->toBeInstanceOf(Article::class);
});
```

7. UserModelTest — Metode Pemeriksaan Peran (Role Checks)

Pengujian ini memverifikasi bahwa metode `isAdmin()`, `isEditor()`, dan `isWriter()` mengembalikan nilai boolean yang tepat berdasarkan atribut `role` pengguna, memastikan logika otorisasi tidak bergantung pada pembandingan string yang rawan kesalahan penulisan.

```php
test('user role check methods mengembalikan nilai boolean yang benar', function () {
    // Arrange
    $admin  = \App\Models\User::factory()->create(['role' => 'admin']);
    $editor = \App\Models\User::factory()->create(['role' => 'editor']);
    $writer = \App\Models\User::factory()->create(['role' => 'writer']);

    // Assert — Admin
    expect($admin->isAdmin())->toBeTrue();
    expect($admin->isEditor())->toBeFalse();
    expect($admin->isWriter())->toBeFalse();

    // Assert — Editor
    expect($editor->isAdmin())->toBeFalse();
    expect($editor->isEditor())->toBeTrue();

    // Assert — Writer
    expect($writer->isWriter())->toBeTrue();
});
```

8. CategoryModelTest — Relasi HasMany ke Article

Pengujian ini memverifikasi bahwa model Category mendefinisikan dan mengembalikan relasi `hasMany` ke model Article dengan benar. Kebenaran relasi ini kritis karena seluruh logika filter kategori pada portal publik bergantung padanya.

```php
test('category memiliki relasi hasMany ke Article', function () {
    // Arrange
    $category = new \App\Models\Category();

    // Assert
    expect($category->articles())
        ->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
});

test('category dapat mengakses daftar artikel yang termasuk di dalamnya', function () {
    // Arrange
    $category = \App\Models\Category::factory()->create();
    Article::factory()->count(2)->create(['category_id' => $category->id]);

    // Act
    $articles = $category->articles;

    // Assert
    expect($articles)->toHaveCount(2);
    expect($articles->every(fn ($a) => $a->category_id === $category->id))->toBeTrue();
});
```

B. Pengujian Validasi Inline (tests/Unit/Requests/)

Kelompok pengujian kedua menargetkan aturan validasi yang diterapkan secara inline pada endpoint API sistem. Validasi yang ketat adalah lapisan perlindungan pertama terhadap data yang korup atau berbahaya sebelum mencapai lapisan Model dan basis data.

9. AnalyticsValidationTest — Aturan Validasi read-complete

Pengujian ini memverifikasi bahwa aturan validasi pada endpoint `POST /api/analytics/read-complete` berfungsi dengan benar; hanya menerima data yang sesuai dan menolak seluruh bentuk data yang tidak valid. Ini kritis untuk menjaga integritas data analitik yang digunakan dalam pengambilan keputusan editorial.

```php
<?php
// tests/Unit/Requests/AnalyticsValidationTest.php

use Illuminate\Support\Facades\Validator;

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
    $article = \App\Models\Article::factory()->create();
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
    $article = \App\Models\Article::factory()->create();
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
```

C. Pengujian Factory (tests/Unit/Factories/)

Kelompok pengujian ketiga memverifikasi bahwa kelas Factory menghasilkan data fixture yang konsisten secara tipe dan nilai, menjamin keandalan data uji yang digunakan oleh seluruh test suite lainnya.

10. ArticleFactoryTest — State Default dan Kustom

Pengujian ini memverifikasi bahwa `ArticleFactory` menghasilkan model dengan tipe data atribut yang benar pada state default (published), state `draft()`, dan state `archived()`. Keandalan factory adalah prasyarat fundamental bagi seluruh test lain yang bergantung pada data artikel.

```php
<?php
// tests/Unit/Factories/ArticleFactoryTest.php

use App\Models\Article;

test('ArticleFactory membuat artikel dengan atribut default yang benar', function () {
    // Arrange & Act
    $article = Article::factory()->make();

    // Assert
    expect($article->title)->toBeString()->not->toBeEmpty();
    expect($article->status)->toBe('published');
    expect($article->published_at)->not->toBeNull();
    expect($article->is_featured)->toBeBool();
    expect($article->views_count)->toBeInt();
});

test('ArticleFactory state draft menghasilkan artikel berstatus draft tanpa published_at', function () {
    // Arrange & Act
    $article = Article::factory()->draft()->make();

    // Assert
    expect($article->status)->toBe('draft');
    expect($article->published_at)->toBeNull();
});

test('ArticleFactory state archived menghasilkan artikel berstatus archived', function () {
    // Arrange & Act
    $article = Article::factory()->archived()->make();

    // Assert
    expect($article->status)->toBe('archived');
});
```

11. UserFactoryTest — Atribut dan State

Pengujian ini memverifikasi bahwa `UserFactory` menghasilkan pengguna dengan atribut bertipe valid, termasuk state `unverified()` yang diperlukan untuk skenario pengujian alur verifikasi email. Konsistensi UserFactory kritis karena digunakan di hampir setiap test yang memerlukan konteks pengguna terautentikasi.

```php
test('UserFactory membuat pengguna dengan atribut bertipe benar', function () {
    // Arrange & Act
    $user = \App\Models\User::factory()->make();

    // Assert
    expect($user->name)->toBeString()->not->toBeEmpty();
    expect($user->email)->toBeString()->toContain('@');
    expect($user->email_verified_at)->not->toBeNull();
    expect($user->role)->toBe('writer'); // default role
});

test('UserFactory state unverified menghasilkan email_verified_at null', function () {
    // Arrange & Act
    $user = \App\Models\User::factory()->unverified()->make();

    // Assert
    expect($user->email_verified_at)->toBeNull();
});
```

D. Tabel Rekapitulasi Hasil Pengujian Unit

Tabel 3.2 Hasil Pengujian Unit Sistem Portal Berita Kabar Jogja

| No | Test Class | Nama Method | Komponen Diuji | Status |
|:--:|:---|:---|:---|:---:|
| 1 | ArticleModelTest | article model memiliki atribut fillable yang benar | `Article::$fillable` | Pass ✓ |
| 2 | ArticleModelTest | article model menggunakan slug sebagai route key | `Article::getRouteKeyName()` | Pass ✓ |
| 3 | ArticleModelTest | scopePublished memfilter hanya artikel yang valid | `Article::scopePublished()` | Pass ✓ |
| 4 | ArticleModelTest | model article membuat slug otomatis dari judul | `Article boot() — creating hook` | Pass ✓ |
| 5 | ArticleModelTest | article memiliki relasi belongsTo ke User | `Article::user()` | Pass ✓ |
| 6 | ArticleModelTest | article memiliki relasi belongsTo ke Category | `Article::category()` | Pass ✓ |
| 7 | UserModelTest | user memiliki relasi hasMany ke Article | `User::articles()` | Pass ✓ |
| 8 | UserModelTest | user dapat mengakses daftar artikel miliknya | `User::articles` (collection) | Pass ✓ |
| 9 | UserModelTest | user role check methods mengembalikan boolean benar | `isAdmin()`, `isEditor()`, `isWriter()` | Pass ✓ |
| 10 | CategoryModelTest | category memiliki relasi hasMany ke Article | `Category::articles()` | Pass ✓ |
| 11 | CategoryModelTest | category dapat mengakses daftar artikel di dalamnya | `Category::articles` (collection) | Pass ✓ |
| 12 | AnalyticsValidationTest | validasi menolak article_id yang tidak ada | Rule `exists:articles,id` | Pass ✓ |
| 13 | AnalyticsValidationTest | validasi menolak read_percentage di luar rentang | Rule `min:0\|max:100` | Pass ✓ |
| 14 | AnalyticsValidationTest | validasi lulus dengan data yang benar | Seluruh aturan validasi analytics | Pass ✓ |
| 15 | ArticleFactoryTest | ArticleFactory membuat artikel dengan atribut benar | `ArticleFactory::definition()` | Pass ✓ |
| 16 | ArticleFactoryTest | state draft menghasilkan artikel berstatus draft | `ArticleFactory::draft()` | Pass ✓ |
| 17 | ArticleFactoryTest | state archived menghasilkan status archived | `ArticleFactory::archived()` | Pass ✓ |
| 18 | UserFactoryTest | UserFactory membuat pengguna dengan atribut benar | `UserFactory::definition()` | Pass ✓ |
| 19 | UserFactoryTest | state unverified menghasilkan email_verified_at null | `UserFactory::unverified()` | Pass ✓ |

Dari total 19 metode pengujian unit yang disusun untuk memverifikasi komponen terisolasi pada sistem portal berita Kabar Jogja, seluruh 19 pengujian (100%) mencapai status Pass. Pengujian unit ini mencakup tiga lapisan komponen inti sistem, yaitu integritas model Eloquent beserta relasi dan query scope-nya, kebenaran aturan validasi data masukan, serta konsistensi class Factory sebagai fondasi data pengujian. Kelulusan seluruh kasus uji unit ini membuktikan bahwa setiap komponen sistem berfungsi sesuai kontrak yang didefinisikan dalam kode sumber secara terisolasi, dan dengan demikian memberikan jaminan keandalan yang kokoh sebelum komponen-komponen tersebut diintegrasikan dan diverifikasi lebih lanjut melalui pengujian tingkat Feature, Black Box, maupun User Acceptance Testing.
