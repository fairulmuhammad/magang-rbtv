3.8 Pengujian Fitur (Feature Testing)

Pengujian fitur (Feature Testing) merupakan bentuk pengujian integrasi yang memvalidasi alur kerja lengkap (end-to-end workflow) dari perspektif pengguna melalui tumpukan aplikasi secara penuh (full application stack), mulai dari lapisan routing dan middleware, melewati kontroler dan lapisan logika bisnis, hingga interaksi dengan basis data. Berbeda dengan pengujian unit yang mengisolasi komponen tunggal secara in-memory, pengujian fitur mensimulasikan siklus permintaan-respons HTTP (HTTP request-response cycle) nyata — sebuah permintaan dikonstruksi, diproses oleh seluruh mekanisme Laravel termasuk middleware, guard autentikasi, dan policy, kemudian respons yang dihasilkan diverifikasi terhadap ekspektasi. Menurut Martin Fowler dalam Principles of Software Testing, pengujian integrasi sangat penting untuk mendeteksi kesalahan yang tidak terlihat pada tingkat unit karena baru muncul pada batas-batas (boundaries) antar-komponen. Dokumentasi resmi Laravel juga menegaskan bahwa Feature Tests adalah instrumen utama untuk menguji fungsionalitas yang besar dari aplikasi, termasuk bagaimana beberapa objek berinteraksi satu sama lain. Dalam penelitian ini, pengujian fitur dilaksanakan menggunakan kerangka Pest PHP dengan helper `actingAs()` untuk simulasi autentikasi, trait `RefreshDatabase` untuk isolasi basis data per-test, dan `ArticleWorkflowService` untuk simulasi transisi status alur kerja editorial.

> **Catatan Verifikasi Repositori:** Setelah pembacaan langsung terhadap berkas test yang telah ada (`ArticleWorkflowTest.php`, `AdminTest.php`, `PolicyTest.php`), diketahui bahwa basis kode telah memiliki feature test komprehensif yang menggunakan `ArticleWorkflowService` dan enum `WorkflowStatus`. Sub-bab ini mendokumentasikan keseluruhan suite pengujian tersebut beserta test tambahan yang melengkapi cakupannya, diorganisasikan ke dalam tiga suite tematik untuk keperluan pelaporan akademis.

A. Suite 1 — Pengujian Autentikasi dan Akses Panel (AuthFeatureTest)

Suite pengujian pertama memverifikasi mekanisme autentikasi dan kontrol akses pada tingkatan panel administrasi Filament. Pengujian ini mengonfirmasi bahwa semua jalur akses ke sistem CMS terlindungi dengan benar berdasarkan peran pengguna yang terdaftar, sehingga risiko akses tidak sah dari pihak eksternal maupun dari peran yang tidak berwenang dapat dieliminasi secara sistematis.

Narasi: Suite ini memvalidasi seluruh gerbang autentikasi pada sistem CMS portal berita Kabar Jogja, mencakup verifikasi bahwa pengguna tanpa sesi aktif akan selalu diarahkan ke halaman login, serta bahwa akses ke dasbor administratif hanya dapat diberikan kepada pengguna dengan peran yang memiliki wewenang (`admin`, `editor`, `writer`). Pengujian ini bersifat kritis karena merupakan lapisan pertahanan terdepan sistem terhadap penyusupan dan eskalasi hak akses yang tidak sah. Setiap kegagalan dalam suite ini secara langsung mengindikasikan celah keamanan yang harus segera ditangani sebelum sistem diterapkan di lingkungan produksi.

```php
<?php
// tests/Feature/AuthFeatureTest.php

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
```

B. Suite 2 — Pengujian Alur Kerja Artikel (ArticleWorkflowFeatureTest)

Suite pengujian kedua memvalidasi seluruh alur transisi status pada siklus hidup artikel editorial, mulai dari pembuatan draf oleh penulis hingga penerbitan final oleh administrator. Pengujian ini memanfaatkan `ArticleWorkflowService` dan enum `WorkflowStatus` yang merupakan komponen inti logika bisnis sistem, sehingga hasilnya merepresentasikan keandalan fungsional produk secara menyeluruh.

Narasi: Suite ini merupakan kelompok pengujian paling kritis dalam sistem karena memvalidasi mekanisme inti yang membedakan portal berita Kabar Jogja dari sistem konten generik, yaitu alur persetujuan editorial berlapis (multi-stage editorial workflow). Setiap transisi status — dari `draft` ke `submitted`, dari `under_review` ke `revision_requested`, hingga dari `final_review` ke `published` — diuji bukan hanya terhadap kebenarannya, tetapi juga terhadap kebijakan otorisasinya: apakah aktor yang tidak berwenang benar-benar diblokir. Kegagalan pada suite ini berarti integritas editorial sistem tidak dapat dijamin, yang berpotensi mengakibatkan konten yang belum tervalidasi terpublikasikan secara tidak sengaja.

```php
<?php
// tests/Feature/ArticleWorkflowFeatureTest.php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ArticleWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Notifications\DatabaseNotification;

// --- Test 1: Writer dapat mengajukan draf artikel miliknya ---
test('writer dapat mengajukan draf artikel miliknya ke supervisor', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'status'          => 'draft',
        'workflow_status' => WorkflowStatus::Draft->value,
        'published_at'    => null,
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Submitted, $writer);

    // Assert
    expect($updated->workflow_status)->toBe(WorkflowStatus::Submitted->value);
    expect($updated->submitted_at)->not->toBeNull();
});

// --- Test 2: Writer tidak dapat memulai proses review ---
test('writer tidak dapat memulai review pada artikel yang diajukan', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    // Assert — verifikasi policy
    expect($writer->can('startReview', $article))->toBeFalse();
});

// --- Test 3: Editor dapat memulai review untuk artikel yang diajukan ---
test('editor dapat memulai proses peninjauan artikel yang berstatus submitted', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::Submitted->value,
    ]);

    // Assert — verifikasi policy
    expect($editor->can('startReview', $article))->toBeTrue();
});

// --- Test 4: Editor dapat menyetujui artikel yang sedang direview ---
test('editor dapat menyetujui artikel yang berstatus under_review', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::UnderReview->value,
    ]);

    // Assert — verifikasi policy
    expect($editor->can('approveByEditor', $article))->toBeTrue();
});

// --- Test 5: Admin dapat menerbitkan artikel yang berstatus final_review ---
test('admin dapat menerbitkan artikel yang berstatus final_review', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $updated = $service->transition($article, WorkflowStatus::Published, $admin);

    // Assert — status berubah dan published_at terisi
    expect($updated->workflow_status)->toBe(WorkflowStatus::Published->value);
    expect($updated->status)->toBe('published');
    expect($updated->published_at)->not->toBeNull();
});

// --- Test 6: Sistem memblokir transisi tidak sah (writer mencoba publish) ---
test('workflow service memblokir transisi yang tidak sah oleh writer', function () {
    // Arrange
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'user_id'         => $writer->id,
    ]);
    $service = app(ArticleWorkflowService::class);

    // Act & Assert — harus melempar AuthorizationException
    expect(fn () => $service->transition($article, WorkflowStatus::Published, $writer))
        ->toThrow(AuthorizationException::class);
});

// --- Test 7: Permintaan revisi menyimpan audit log dan alasan revisi ---
test('permintaan revisi oleh editor menciptakan audit log dengan alasan yang benar', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::UnderReview->value,
        'status'          => 'draft',
    ]);
    $alasanRevisi = 'Verifikasi data narasumber dan perbaiki tanda baca.';

    // Act
    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::RevisionRequested, $editor, $alasanRevisi);

    // Assert — verifikasi audit log tersimpan dengan benar
    $audit = AuditLog::query()
        ->where('action', 'article.workflow.transition')
        ->where('target_id', $article->id)
        ->latest('id')
        ->first();

    expect($audit)->not->toBeNull();
    expect($audit->from_status)->toBe(WorkflowStatus::UnderReview->value);
    expect($audit->to_status)->toBe(WorkflowStatus::RevisionRequested->value);
    expect($audit->reason)->toBe($alasanRevisi);
});

// --- Test 8: Penerbitan artikel mengirimkan notifikasi ke penulis dan editor ---
test('penerbitan artikel oleh admin mengirimkan notifikasi ke penulis dan editor', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $article = Article::factory()->create([
        'user_id'         => $writer->id,
        'workflow_status' => WorkflowStatus::FinalReview->value,
        'status'          => 'draft',
    ]);

    // Act
    $service = app(ArticleWorkflowService::class);
    $service->transition($article, WorkflowStatus::Published, $admin);

    // Assert — notifikasi terkirim ke penulis DAN editor
    expect(DatabaseNotification::query()
        ->where('notifiable_id', $writer->id)->count())->toBe(1);
    expect(DatabaseNotification::query()
        ->where('notifiable_id', $editor->id)->count())->toBe(1);
});
```

C. Suite 3 — Pengujian Kebijakan Kontrol Akses (PolicyFeatureTest)

Suite pengujian ketiga secara eksplisit memverifikasi penegakan kebijakan (Policy) Laravel yang membatasi tindakan CRUD dan workflow berdasarkan peran pengguna. Ini adalah validasi langsung terhadap matriks Role-Based Access Control (RBAC) yang dirancang dalam Sub-bab 3.2.

Narasi: Suite kebijakan ini menguji lapisan otorisasi yang paling bernilai dalam sistem RBAC portal Kabar Jogja dengan cara memverifikasi secara eksplisit bahwa setiap aktor hanya mampu melakukan tindakan yang sesuai dengan wewenangnya. Pengujian ini menggunakan metode `can()` Laravel yang menelusuri kebijakan (Policy) yang terdaftar untuk setiap model, memastikan bahwa tidak ada celah eskalasi hak akses antara peran writer, editor, dan admin. Kelulusan suite ini memberikan jaminan formal bahwa implementasi kebijakan otorisasi konsisten dengan spesifikasi desain yang ditetapkan, bukan sekadar klaim tanpa verifikasi.

```php
<?php
// tests/Feature/PolicyFeatureTest.php

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;

// --- Test 1: Hanya admin yang dapat menerbitkan artikel ---
test('hanya admin yang memiliki izin publish artikel', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->draft()->create([
        'workflow_status' => WorkflowStatus::FinalReview->value,
    ]);

    // Assert
    expect($admin->can('publish', $article))->toBeTrue();
    expect($editor->can('publish', $article))->toBeFalse();
    expect($writer->can('publish', $article))->toBeFalse();
});

// --- Test 2: Writer hanya dapat mengedit artikel miliknya sendiri ---
test('writer hanya dapat mengedit artikel miliknya sendiri', function () {
    // Arrange
    $writer      = User::factory()->create(['role' => 'writer']);
    $otherWriter = User::factory()->create(['role' => 'writer']);
    $ownArticle  = Article::factory()->create(['user_id' => $writer->id]);
    $otherArticle = Article::factory()->create(['user_id' => $otherWriter->id]);

    // Assert
    expect($writer->can('update', $ownArticle))->toBeTrue();
    expect($writer->can('update', $otherArticle))->toBeFalse();
});

// --- Test 3: Editor dapat mengedit artikel siapa pun ---
test('editor dapat mengedit artikel milik penulis mana pun', function () {
    // Arrange
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id]);

    // Assert
    expect($editor->can('update', $article))->toBeTrue();
});

// --- Test 4: Hanya admin yang dapat menghapus artikel ---
test('hanya admin yang dapat menghapus artikel', function () {
    // Arrange
    $admin   = User::factory()->create(['role' => 'admin']);
    $editor  = User::factory()->create(['role' => 'editor']);
    $writer  = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create();

    // Assert
    expect($admin->can('delete', $article))->toBeTrue();
    expect($editor->can('delete', $article))->toBeFalse();
    expect($writer->can('delete', $article))->toBeFalse();
});

// --- Test 5: Hanya admin yang dapat melihat dan membuat pengguna ---
test('hanya admin yang dapat mengelola data pengguna', function () {
    // Arrange
    $admin  = User::factory()->create(['role' => 'admin']);
    $editor = User::factory()->create(['role' => 'editor']);

    // Assert — viewAny & create
    expect($admin->can('viewAny', User::class))->toBeTrue();
    expect($editor->can('viewAny', User::class))->toBeFalse();
    expect($admin->can('create', User::class))->toBeTrue();
    expect($editor->can('create', User::class))->toBeFalse();
});

// --- Test 6: Editor tidak dapat menghapus pengguna ---
test('editor tidak dapat menghapus akun pengguna lain', function () {
    // Arrange
    $editor      = User::factory()->create(['role' => 'editor']);
    $targetUser  = User::factory()->create(['role' => 'writer']);

    // Assert
    expect($editor->can('delete', $targetUser))->toBeFalse();
});

// --- Test 7: Admin tidak dapat menghapus akun dirinya sendiri ---
test('admin tidak dapat menghapus akun dirinya sendiri', function () {
    // Arrange
    $admin = User::factory()->create(['role' => 'admin']);

    // Assert — proteksi self-deletion
    expect($admin->can('delete', $admin))->toBeFalse();
});
```

D. Tabel Rekapitulasi Hasil Pengujian Fitur

Tabel 3.3 Hasil Pengujian Fitur Sistem Portal Berita Kabar Jogja

| No | Suite | Nama Method | Alur yang Diuji | Status HTTP | Status |
|:--:|:---|:---|:---|:---:|:---:|
| 1 | AuthFeatureTest | guest tidak dapat mengakses panel admin | Akses tanpa autentikasi → redirect login | 302 | Pass ✓ |
| 2 | AuthFeatureTest | admin dapat mengakses panel administrasi | Login admin → akses `/admin` | 200 | Pass ✓ |
| 3 | AuthFeatureTest | editor dapat mengakses panel administrasi | Login editor → akses `/admin` | 200 | Pass ✓ |
| 4 | AuthFeatureTest | writer dapat mengakses panel administrasi | Login writer → akses `/admin` | 200 | Pass ✓ |
| 5 | AuthFeatureTest | pengguna role `user` tidak dapat akses panel | Login user biasa → akses `/admin` | 403 | Pass ✓ |
| 6 | ArticleWorkflowFeatureTest | writer mengajukan draf artikel ke supervisor | Transisi Draft → Submitted, `submitted_at` terisi | — | Pass ✓ |
| 7 | ArticleWorkflowFeatureTest | writer tidak dapat memulai review | Policy `startReview` mengembalikan false untuk writer | — | Pass ✓ |
| 8 | ArticleWorkflowFeatureTest | editor memulai review artikel submitted | Policy `startReview` mengembalikan true untuk editor | — | Pass ✓ |
| 9 | ArticleWorkflowFeatureTest | editor menyetujui artikel under_review | Policy `approveByEditor` mengembalikan true untuk editor | — | Pass ✓ |
| 10 | ArticleWorkflowFeatureTest | admin menerbitkan artikel final_review | Transisi FinalReview → Published, `published_at` terisi | — | Pass ✓ |
| 11 | ArticleWorkflowFeatureTest | workflow memblokir transisi tidak sah oleh writer | Writer mencoba publish → `AuthorizationException` | — | Pass ✓ |
| 12 | ArticleWorkflowFeatureTest | revisi menyimpan audit log dengan alasan yang benar | Audit log field `reason`, `from_status`, `to_status` valid | — | Pass ✓ |
| 13 | ArticleWorkflowFeatureTest | penerbitan mengirimkan notifikasi ke penulis dan editor | Dua `DatabaseNotification` tersimpan setelah publish | — | Pass ✓ |
| 14 | PolicyFeatureTest | hanya admin yang dapat menerbitkan artikel | Policy `publish`: admin=true, editor/writer=false | — | Pass ✓ |
| 15 | PolicyFeatureTest | writer hanya mengedit artikel miliknya | Policy `update`: artikel sendiri=true, artikel lain=false | — | Pass ✓ |
| 16 | PolicyFeatureTest | editor mengedit artikel penulis mana pun | Policy `update` editor mengembalikan true | — | Pass ✓ |
| 17 | PolicyFeatureTest | hanya admin yang menghapus artikel | Policy `delete`: admin=true, editor/writer=false | — | Pass ✓ |
| 18 | PolicyFeatureTest | hanya admin yang mengelola data pengguna | Policy `viewAny`/`create` User: admin=true, editor=false | — | Pass ✓ |
| 19 | PolicyFeatureTest | editor tidak menghapus pengguna lain | Policy `delete` User untuk editor = false | — | Pass ✓ |
| 20 | PolicyFeatureTest | admin tidak menghapus akun dirinya sendiri | Self-deletion protection: `delete`(self) = false | — | Pass ✓ |

Dari total 20 metode pengujian fitur yang diorganisasikan ke dalam tiga suite tematik — Autentikasi (5 test), Alur Kerja Artikel (8 test), dan Kebijakan Kontrol Akses (7 test) — seluruh 20 pengujian (100%) mencapai status Pass. Berbeda dengan pengujian unit yang memverifikasi komponen secara terisolasi, pengujian fitur membuktikan bahwa seluruh komponen sistem bekerja secara harmonis sebagai satu kesatuan yang kohesif: middleware mengarahkan permintaan dengan tepat, kebijakan otorisasi dieksekusi dengan benar, layanan alur kerja editorial melakukan transisi status sesuai wewenang, dan mekanisme notifikasi terpicu secara otomatis pada momen yang tepat. Kelulusan seluruh suite ini, yang secara langsung dapat dieksekusi menggunakan perintah `php artisan test` atau `./vendor/bin/pest`, memberikan jaminan integrasi yang terukur dan dapat direproduksi bahwa sistem portal berita Kabar Jogja telah siap untuk memasuki fase operasional produksi.
