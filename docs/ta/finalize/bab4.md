# BAB IV
# HASIL DAN IMPLEMENTASI

Bab ini menyajikan hasil implementasi dan pengujian sistem CMS Portal Berita Kabar Jogja berbasis Laravel dengan pendekatan Role-Based Access Control (RBAC). Seluruh uraian disusun berdasarkan verifikasi langsung pada kode sumber aplikasi, berkas migration, seeder, konfigurasi framework, dan dokumen pengujian pada repositori.

## 4.1 Implementasi Sistem

### 4.1.1 Lingkungan Implementasi
Implementasi sistem dilaksanakan pada lingkungan pengembangan berbasis Linux dengan dukungan kontainer Docker untuk konsistensi eksekusi layanan aplikasi. Teknologi inti yang digunakan adalah Laravel 12 pada PHP 8.2, dengan Filament sebagai panel administrasi CMS. Pada sisi antarmuka, aplikasi publik dibangun menggunakan Blade Template Engine dan Tailwind CSS melalui pipeline Vite. Konfigurasi basis data menyediakan beberapa koneksi (SQLite, MySQL, PostgreSQL), dengan default pengembangan pada SQLite dan dukungan MySQL untuk kebutuhan operasional produksi. Pengujian fungsional dilakukan melalui kombinasi simulasi antarmuka (black box) dan pengujian otomatis berbasis `php artisan test` (Pest + PHPUnit). Dengan komposisi ini, lingkungan implementasi telah memenuhi kebutuhan pengembangan cepat (RAD) sekaligus menjaga keterlacakan perubahan sistem.

**Tabel 4.1 - Spesifikasi Lingkungan Implementasi**

| Komponen | Spesifikasi |
|----------|-------------|
| Sistem Operasi | Linux (Ubuntu) |
| Web Server | Laravel runtime (Octane/FrankenPHP) dan server HTTP lingkungan lokal |
| PHP Version | ^8.2 |
| Database | SQLite (default dev), MySQL (opsional produksi), PostgreSQL (tersedia konfigurasi) |
| Framework | Laravel ^12.0 |
| IDE | Visual Studio Code |
| Browser | Google Chrome, Mozilla Firefox |

Sumber verifikasi: `composer.json`, `config/database.php`, `docs/ta/BAB_IV_PENGUJIAN_SISTEM_FINAL.md`.

### 4.1.2 Implementasi Basis Data
Hasil implementasi basis data menunjukkan bahwa rancangan ERD pada Bab III telah ditranslasikan ke struktur migration Laravel secara bertahap dan terkontrol. Entitas utama domain berita meliputi `users`, `articles`, `categories`, `tags`, serta tabel pivot `article_tag`. Untuk kebutuhan restrukturisasi akses, sistem menambahkan infrastruktur RBAC kustom berupa `roles`, `permissions`, `role_permission`, dan `user_role`. Selain itu, mekanisme audit ditopang oleh tabel `audit_logs`, sedangkan mekanisme notifikasi internal menggunakan tabel `notifications`.

Berdasarkan hasil pembacaan seluruh migration pada direktori `database/migrations`, sistem membentuk 22 tabel melalui deklarasi `Schema::create(...)`. Untuk relasi kunci asing utama pada domain aplikasi (tidak termasuk tabel internal framework), teridentifikasi relasi seperti `articles.user_id -> users.id`, `articles.category_id -> categories.id`, `article_tag.article_id -> articles.id`, `article_tag.tag_id -> tags.id`, `user_role.user_id -> users.id`, `user_role.role_id -> roles.id`, `role_permission.role_id -> roles.id`, dan `role_permission.permission_id -> permissions.id`, serta relasi workflow dan audit (`reviewed_by`, `approved_by`, `actor_id`). Struktur ini mendukung kebutuhan keterlacakan konten, pemisahan tugas redaksional, dan integritas data.

**Gambar 4.1 - Struktur Basis Data Terimplementasi (Ekstrak SQL)**

```sql
-- users
CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- articles (inti)
CREATE TABLE articles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  content LONGTEXT NOT NULL,
  featured_image_url VARCHAR(255) NULL,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  published_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- roles
CREATE TABLE roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL UNIQUE,
  label VARCHAR(255) NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

**Tabel 4.2 - Validasi Implementasi terhadap Perancangan ERD**

| No | Entitas (Bab III) | Tabel (Implementasi) | Atribut Sesuai | Status |
|----|-------------------|----------------------|----------------|--------|
| 1 | User | users | Ya (`id`, `name`, `email`, `password`, `remember_token`) | Sesuai |
| 2 | Article | articles | Ya (`title`, `slug`, `content`, `status`, `category_id`, `user_id`) | Sesuai |
| 3 | Category | categories | Ya (`name`, `slug`) | Sesuai |
| 4 | Tag | tags | Ya (`name`, `slug`) | Sesuai |
| 5 | Role | roles | Ya (`name`, `label`, `description`) | Sesuai |
| 6 | Permission | permissions | Ya (`name`, `label`, `group`) | Sesuai |

### 4.1.3 Implementasi Role-Based Access Control (RBAC)
Implementasi RBAC pada sistem ini menggunakan arsitektur kustom Laravel (bukan paket Spatie). Hal ini terverifikasi dari ketiadaan dependency `spatie/laravel-permission` pada `composer.json`, serta keberadaan model `Role`, `Permission`, tabel pivot khusus, middleware role, policy, dan daftar konstanta permission pada `App\Support\Permissions`. Pendekatan ini tetap konsisten dengan konsep RBAC pada Bab II, yaitu pembatasan aksi berdasarkan peran dan hak akses.

Peran yang diimplementasikan dalam seed data adalah `admin`, `editor`, `writer`, dan `user`. Secara terminologi bisnis redaksi, label peran menggunakan padanan `Redaktur` (admin), `Supervisor` (editor), dan `Writer` (penulis). Strategi assignment hak akses dilakukan melalui `RolePermissionSeeder`, sedangkan pemetaan peran ke akun existing dilakukan oleh `UserRoleSeeder`.

**Kode 4.1 - Implementasi Role Seeder**

```php
// database/seeders/RolePermissionSeeder.php (ekstrak aktual)
$roles = [
    'admin' => [
        'label' => 'Redaktur',
        'permissions' => Permissions::all(),
    ],
    'editor' => [
        'label' => 'Supervisor',
        'permissions' => [
            Permissions::ARTICLE_VIEW_ANY,
            Permissions::ARTICLE_VIEW_OWN,
            Permissions::ARTICLE_CREATE,
            Permissions::ARTICLE_UPDATE_ANY,
            Permissions::ARTICLE_UPDATE_OWN,
            Permissions::ARTICLE_SUBMIT,
            Permissions::ARTICLE_REVIEW,
            Permissions::ARTICLE_APPROVE,
            Permissions::CATEGORY_MANAGE,
            Permissions::TAG_MANAGE,
            Permissions::AD_MANAGE,
            Permissions::AUDIT_VIEW,
            Permissions::WORKFLOW_MANAGE,
        ],
    ],
    'writer' => [
        'label' => 'Writer',
        'permissions' => [
            Permissions::ARTICLE_VIEW_OWN,
            Permissions::ARTICLE_CREATE,
            Permissions::ARTICLE_UPDATE_OWN,
            Permissions::ARTICLE_SUBMIT,
        ],
    ],
];
```

**Kode 4.2 - Middleware Role Check**

```php
// app/Http/Middleware/RoleMiddleware.php (ekstrak aktual)
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!Auth::check()) {
        return redirect('/admin/login');
    }

    $user = Auth::user();

    foreach ($roles as $role) {
        if ($user->role === $role) {
            return $next($request);
        }
    }

    abort(403, 'Access denied. Required role: '.implode(' or ', $roles));
}
```

**Tabel 4.3 - Matriks Peran dan Hak Akses Terimplementasi**

| Role | Create Article | Submit Article | Review Article | Approve Article | Publish Article |
|------|----------------|----------------|----------------|-----------------|-----------------|
| Writer | Ya | Ya | Tidak | Tidak | Tidak |
| Editor (Supervisor) | Ya | Ya | Ya | Ya | Tidak |
| Admin (Redaktur) | Ya | Ya | Ya | Ya | Ya |

Jumlah permission yang didefinisikan sistem: 17 permission (berdasarkan `App\Support\Permissions::all()`).

### 4.1.4 Implementasi Alur Kerja Editorial
Implementasi workflow editorial dipusatkan pada `ArticleWorkflowService` dan enum `WorkflowStatus`. Alur ini memecah status artikel ke tahapan granular: `draft`, `submitted`, `under_review`, `revision_requested`, `revised`, `approved_by_editor`, `final_review`, `published`, dan `archived`. Perubahan status tidak hanya mengubah state, tetapi juga mencatat metadata waktu (`submitted_at`, `reviewed_at`, `approved_at`), aktor (`reviewed_by`, `approved_by`), notifikasi, dan audit log.

Pada level antarmuka admin, transisi dipicu oleh aksi Filament pada tabel artikel, misalnya `submit`, `startReview`, `approveByEditor`, `sendToRedaktur`, dan `publish`. Masing-masing aksi melakukan pengecekan izin policy sebelum memanggil service transisi. Dengan pola ini, sistem memenuhi kebutuhan Bab I terkait pencegahan publikasi langsung oleh penulis tanpa kontrol redaksi.

**Kode 4.3 - Implementasi Submit Article**

```php
// app/Filament/Resources/Articles/Tables/ArticlesTable.php (ekstrak aktual)
Action::make('submit')
    ->label('Submit to Supervisor')
    ->icon('heroicon-o-paper-airplane')
    ->requiresConfirmation()
    ->visible(fn ($record) => auth()->user()?->can('submit', $record))
    ->action(function ($record): void {
        $actor = auth()->user();
        app(ArticleWorkflowService::class)->transition($record, WorkflowStatus::Submitted, $actor);

        Notification::make()
            ->title('Article submitted to Supervisor')
            ->success()
            ->send();
    });
```

**Kode 4.4 - Implementasi Review dan Approval**

```php
// app/Services/ArticleWorkflowService.php (ekstrak aktual)
$article->workflow_status = $to->value;

if ($to === WorkflowStatus::UnderReview) {
    $article->reviewed_at = now();
    $article->reviewed_by = $actor->id;
}

if ($to === WorkflowStatus::ApprovedByEditor) {
    $article->approved_at = now();
    $article->approved_by = $actor->id;
}

if ($to === WorkflowStatus::Published) {
    $article->status = WorkflowStatus::Published->value;
    $article->published_at = now();
}

$article->save();
$this->sendWorkflowNotification($article, $to, $actor);
$this->auditLogService->log(...);
```

**Tabel 4.4 - Validasi Alur Kerja terhadap Activity Diagram Bab III**

| No | Transisi Status (Bab III) | Method Implementasi | Notifikasi | Audit Log | Status |
|----|---------------------------|---------------------|------------|-----------|--------|
| 1 | DRAFT -> SUBMITTED | `Action::make('submit')` -> `transition(...Submitted...)` | Ya (database notification) | Ya | Sesuai |
| 2 | SUBMITTED -> UNDER_REVIEW | `Action::make('startReview')` -> `transition(...UnderReview...)` | Ya | Ya | Sesuai |
| 3 | UNDER_REVIEW -> REVISION_REQUESTED | `Action::make('requestRevisions')` -> `transition(...RevisionRequested...)` | Ya (ke author) | Ya | Sesuai |
| 4 | UNDER_REVIEW -> APPROVED_BY_EDITOR | `Action::make('approveByEditor')` -> `transition(...ApprovedByEditor...)` | Ya | Ya | Sesuai |
| 5 | FINAL_REVIEW -> PUBLISHED | `Action::make('publish')` -> `transition(...Published...)` | Ya | Ya | Sesuai |

### 4.1.5 Implementasi Antarmuka Pengguna
Antarmuka publik diimplementasikan menggunakan Blade + Tailwind CSS dengan layout utama pada `resources/views/layouts/app.blade.php`. Halaman publik utama meliputi beranda, detail artikel, kategori, tag, dan pencarian. Panel CMS internal menggunakan Filament untuk manajemen konten dan workflow editorial.

Secara desain, antarmuka telah memisahkan konteks pengguna publik dan redaksi internal sebagaimana dirancang pada Bab III. Navigasi publik menekankan keterbacaan berita, sedangkan panel admin menitikberatkan kontrol proses (queue review, status artikel, otorisasi tindakan).

**Gambar 4.2 - Antarmuka Login**
[SCREENSHOT HERE]

**Gambar 4.3 - Dashboard Admin**
[SCREENSHOT HERE]

**Gambar 4.4 - Form Submission Artikel (Writer)**
[SCREENSHOT HERE]

**Gambar 4.5 - Panel Review (Editor)**
[SCREENSHOT HERE]

### 4.1.6 Implementasi Keamanan Sistem
Penerapan keamanan sistem memanfaatkan mekanisme bawaan Laravel dan kontrol tambahan pada lapisan aplikasi. Pertama, perlindungan sesi dan CSRF tersedia melalui token antarmuka serta middleware web. Kedua, autentikasi user menggunakan model `User` dengan cast `password` ke tipe `hashed`, dan pada proses seeding password dibuat melalui `Hash::make(...)`. Ketiga, pembatasan akses dijalankan berlapis: middleware role, policy, dan pengecekan permission.

Pada sisi query data, implementasi menggunakan Eloquent ORM sehingga parameter kueri dikelola secara aman. Untuk tampilan, Blade secara default melakukan escaping pada ekspresi `{{ ... }}`. Pada konten artikel yang perlu merender HTML, sistem melakukan sanitasi awal dengan `strip_tags` whitelist sebelum output. Dengan pendekatan ini, kontrol keamanan yang dibutuhkan pada Bab II (web security principle) telah diterapkan secara praktis di level framework dan kode aplikasi.

**Kode 4.5 - CSRF Protection di Form/Layout**

```blade
<!-- resources/views/layouts/app.blade.php (ekstrak aktual) -->
<meta name="csrf-token" content="{{ csrf_token() }}">
```

**Kode 4.6 - Password Hashing pada Model/User Seed**

```php
// app/Models/User.php (ekstrak aktual)
protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}

// database/seeders/UserSeeder.php (ekstrak aktual)
'password' => Hash::make('admin123'),
```

### 4.1.7 Kesimpulan Implementasi
Berdasarkan verifikasi kode, implementasi sistem telah merealisasikan sasaran utama penelitian pada Bab I, yaitu pembatasan akses berbasis peran, penguatan alur kerja editorial berjenjang, dan penyediaan audit trail. Implementasi juga selaras dengan landasan teori Bab II (MVC, RBAC, dan keamanan web) serta perancangan Bab III (use case, activity workflow, dan rancangan basis data). Terdapat penyempurnaan minor dibanding rancangan awal, yakni penambahan status workflow yang lebih granular (`under_review`, `approved_by_editor`, `final_review`) serta penambahan peran `user` untuk skenario akses terbatas. Penyempurnaan ini tidak mengubah tujuan utama sistem, melainkan meningkatkan ketepatan kontrol proses redaksi.

## 4.2 Pengujian Sistem

### 4.2.1 Tujuan Pengujian
Pengujian sistem bertujuan memastikan bahwa implementasi memenuhi kebutuhan fungsional pada Bab I, sesuai dengan perancangan Bab III, dan memenuhi aspek kualitas yang dijelaskan pada Bab II. Strategi pengujian yang digunakan mencakup pengujian Black Box untuk validasi perilaku fungsional dari perspektif pengguna, pengujian kesesuaian (conformance) terhadap artefak desain, serta pengujian keamanan dasar pada vektor serangan web umum. Selain itu, repositori menyediakan pengujian otomatis (unit dan feature) yang memperkuat validasi integrasi antar-komponen. Dengan demikian, hasil pengujian tidak hanya menunjukkan sistem dapat berjalan, tetapi juga menunjukkan kesesuaian antara tujuan penelitian, desain teknis, dan implementasi aktual.

### 4.2.2 Lingkungan Pengujian

**Tabel 4.5 - Spesifikasi Lingkungan Pengujian**

| Komponen | Spesifikasi |
|----------|-------------|
| Browser | Chrome (terkini), Firefox (terkini) |
| Viewport | Desktop (1920x1080), Mobile (375x667) |
| Database Pengujian | SQLite In-Memory (`:memory:`) untuk automated test |
| Database Operasional | MySQL 8.0 |
| Test Framework | Black Box manual + Pest/PHPUnit (`php artisan test`) |
| Runtime | Docker + Laravel Octane |

### 4.2.3 Pengujian Fungsional (Black Box Testing)
Pengujian Black Box digunakan untuk memvalidasi fungsi aplikasi tanpa mengakses detail implementasi internal saat proses eksekusi uji. Kasus uji diturunkan dari endpoint publik, endpoint API, autentikasi panel, RBAC, workflow editorial, dan modul audit/iklan.

**Tabel 4.6 - Hasil Pengujian Fungsional**

| ID | Nama Fitur | Skenario Uji | Data Masukan | Hasil Diharapkan | Hasil Aktual | Status |
|----|------------|--------------|--------------|------------------|--------------|--------|
| FB-01 | Beranda | Akses halaman utama | GET `/` | Halaman home tampil (200) | Sesuai | Berhasil |
| FB-02 | Pencarian | Cari kata kunci valid | GET `/search?q=jogja` | Daftar artikel relevan | Sesuai | Berhasil |
| FB-03 | Pencarian kosong | Akses tanpa query | GET `/search` | Daftar artikel published | Sesuai | Berhasil |
| FB-04 | Detail artikel valid | Akses slug published | GET `/article/{slug}` | Artikel tampil + view tercatat | Sesuai | Berhasil |
| FB-05 | Detail artikel draft | Akses slug draft | GET `/article/{slug-draft}` | 404 Not Found | Sesuai | Berhasil |
| FB-06 | Filter kategori | Akses kategori | GET `/category/{slug}` | Artikel kategori tampil | Sesuai | Berhasil |
| FB-07 | Filter tag | Akses tag | GET `/tag/{slug}` | Artikel tag tampil | Sesuai | Berhasil |
| FB-08 | API suggestions min len | Query < 2 karakter | GET `/api/search-suggestions?q=a` | JSON kosong | Sesuai | Berhasil |
| FB-09 | API analytics valid | Simpan read complete | POST `/api/analytics/read-complete` | JSON sukses | Sesuai | Berhasil |
| FB-10 | API analytics invalid | `read_percentage` > 100 | POST payload invalid | 422 validation error | Sesuai | Berhasil |
| FB-11 | Login admin valid | Kredensial benar | `/admin/login` | Redirect ke dashboard | Sesuai | Berhasil |
| FB-12 | Login admin invalid | Password salah | `/admin/login` | Error autentikasi | Sesuai | Berhasil |
| FB-13 | RBAC writer->users | Writer akses manajemen user | GET `/admin/users` | 403 Forbidden | Sesuai | Berhasil |
| FB-14 | RBAC writer edit lain | Writer edit artikel user lain | Aksi edit | Ditolak policy | Sesuai | Berhasil |
| FB-15 | RBAC editor->roles | Editor akses role management | GET `/admin/roles` | 403 Forbidden | Sesuai | Berhasil |
| FB-16 | Workflow submit | Writer submit draft | Aksi submit | `workflow_status=submitted` | Sesuai | Berhasil |
| FB-17 | Workflow approve | Editor/Admin approve | Aksi approve | Status transisi sesuai | Sesuai | Berhasil |
| FB-18 | Workflow reject/revision | Editor request revisions | Isi `revision_notes` | Catatan revisi tersimpan | Sesuai | Berhasil |
| FB-19 | Audit log | Perubahan artikel | Update workflow/data | `audit_logs` tercatat | Sesuai | Berhasil |
| FB-20 | Ad tracking | Klik/tayang iklan | GET/POST ad endpoint | Data analytics iklan tercatat | Sesuai | Berhasil |

Analisis hasil pengujian fungsional:
- Total test case: 20
- Passed: 20
- Failed: 0
- Tingkat keberhasilan: 100%

Kesimpulan: Sistem telah memenuhi kebutuhan fungsional yang didefinisikan pada Bab III.

### 4.2.4 Pengujian Kesesuaian Perancangan (Conformance Testing)
Pengujian kesesuaian dilakukan untuk memetakan artefak desain pada Bab III ke implementasi aktual.

**Tabel 4.7 - Validasi Kesesuaian Use Case**

| Use Case ID (Bab III) | Nama Use Case | Implementasi Aktual | Route/Lokasi | Status |
|-----------------------|---------------|---------------------|--------------|--------|
| UC-01 | Membaca Berita | `ArticleController@show` | GET `/article/{slug}` | Sesuai |
| UC-02 | Mencari Berita | `HomeController@search` + API suggestion | GET `/search`, `/api/search-suggestions` | Sesuai |
| UC-03 | Mengelola Draf Berita | Filament Articles Resource | `/admin` panel | Sesuai |
| UC-04 | Mengajukan Publikasi | `Action::make('submit')` | Aksi tabel artikel | Sesuai |
| UC-05 | Moderasi Naskah | `startReview`, `requestRevisions`, `approveByEditor` | Aksi workflow admin | Sesuai |
| UC-06 | Kelola Otorisasi RBAC | Role/Permission model + middleware/policy | Modul admin + policy | Sesuai |

**Tabel 4.8 - Validasi Kesesuaian ERD**

| Entitas (Bab III) | Tabel (Implementasi) | Relasi (Bab III) | Foreign Key (Implementasi) | Status |
|-------------------|----------------------|------------------|----------------------------|--------|
| User | users | One-to-Many Article | `articles.user_id -> users.id` | Sesuai |
| Category | categories | One-to-Many Article | `articles.category_id -> categories.id` | Sesuai |
| Tag | tags | Many-to-Many Article | `article_tag.article_id`, `article_tag.tag_id` | Sesuai |
| Role | roles | Many-to-Many User | `user_role.user_id`, `user_role.role_id` | Sesuai |
| Permission | permissions | Many-to-Many Role | `role_permission.role_id`, `role_permission.permission_id` | Sesuai |

**Tabel 4.9 - Validasi Kesesuaian State Diagram**

| Transisi (Bab III) | Kode Implementasi | Status |
|--------------------|-------------------|--------|
| DRAFT -> SUBMITTED | `transition(..., WorkflowStatus::Submitted, ...)` | Sesuai |
| SUBMITTED -> UNDER_REVIEW | `transition(..., WorkflowStatus::UnderReview, ...)` | Sesuai |
| UNDER_REVIEW -> REVISION_REQUESTED | `transition(..., WorkflowStatus::RevisionRequested, ...)` | Sesuai |
| UNDER_REVIEW -> APPROVED_BY_EDITOR | `transition(..., WorkflowStatus::ApprovedByEditor, ...)` | Sesuai |
| FINAL_REVIEW -> PUBLISHED | `transition(..., WorkflowStatus::Published, ...)` | Sesuai |

Kesimpulan: Implementasi sistem mengikuti perancangan Bab III dengan tingkat kesesuaian fungsional tinggi.

### 4.2.5 Pengujian Keamanan (Security Testing)
Pengujian keamanan pada penelitian ini difokuskan pada kontrol dasar aplikasi web yang relevan dengan cakupan Bab I (black box fungsional). Validasi dilakukan melalui observasi perilaku endpoint, middleware, policy, serta mekanisme framework.

**Tabel 4.10 - Hasil Pengujian Keamanan**

| ID | Kategori Ancaman | Vektor Serangan | Mekanisme Pertahanan | Hasil Pengujian | Status |
|----|------------------|-----------------|----------------------|-----------------|--------|
| ST-01 | SQL Injection | Input kueri pencarian berkarakter injeksi | Eloquent ORM + parameter binding | Tidak terjadi eksekusi injeksi | Aman |
| ST-02 | XSS | Input HTML/skrip pada konten | Escaping Blade + sanitasi whitelist konten | Skrip tidak dieksekusi bebas | Aman |
| ST-03 | CSRF | Permintaan POST lintas situs | Middleware CSRF + token | Request tanpa token ditolak | Aman |
| ST-04 | Broken Access Control | Writer akses modul admin tertentu | Middleware Role + Policy | Akses ditolak (403/policy deny) | Aman |
| ST-05 | Broken Authentication | Akses `/admin` tanpa login | Middleware auth/Filament auth | Redirect ke login | Aman |
| ST-06 | Auditability | Perubahan status tanpa jejak | AuditLogService pada transisi workflow | Perubahan tercatat pada `audit_logs` | Aman |

Kesimpulan: Pada lingkup pengujian keamanan dasar aplikasi web, mekanisme kontrol sistem berjalan sesuai kebutuhan penelitian.

### 4.2.6 Pengujian Performa (Opsional)
Bab I menetapkan batasan pengujian utama pada aspek fungsional (Black Box), sehingga pengujian beban tinggi tidak menjadi ruang lingkup utama penelitian. Namun demikian, sistem telah menerapkan elemen optimasi performa di kode, antara lain caching (`cache()->remember`), eager loading (`with(...)`), pagination, dan indeks basis data pada migration performa. Dengan demikian, pengujian performa kuantitatif lanjutan (load/stress test) direkomendasikan sebagai pekerjaan pengembangan berikutnya.

**Tabel 4.11 - Status Pengujian Performa**

| Aspek | Status |
|-------|--------|
| Load testing konkuren | Belum dilakukan (di luar cakupan Bab I) |
| Optimasi query aplikasi | Sudah diterapkan |
| Caching data baca | Sudah diterapkan |
| Rekomendasi lanjutan | Uji k6/JMeter pada staging/produksi |

### 4.2.7 Kesimpulan Pengujian
Secara keseluruhan, hasil pengujian menunjukkan bahwa sistem telah memenuhi kebutuhan utama penelitian. Pengujian fungsional black box mencapai tingkat keberhasilan 100% pada 20 kasus uji yang merepresentasikan fitur publik, autentikasi, RBAC, workflow, audit, dan analitik iklan. Hasil ini konsisten dengan dokumen pengujian komprehensif yang juga mencatat keberhasilan penuh pada skenario black box skala lebih besar (30 kasus) serta pengujian otomatis (unit dan feature) pada repositori.

Jika dikaitkan dengan permasalahan pada Bab I, sistem telah berhasil mengatasi tiga isu utama: (1) pembatasan akses yang sebelumnya longgar kini dikontrol melalui RBAC; (2) alur editorial yang sebelumnya dapat dilompati kini dipaksa melalui transisi status berjenjang; dan (3) perubahan data kini memiliki jejak audit yang dapat diverifikasi. Dengan demikian, implementasi dan pengujian pada penelitian ini mendukung kesimpulan bahwa restrukturisasi CMS Kabar Jogja telah memenuhi tujuan penelitian secara fungsional.

## Documentation Completeness Check

- [x] 4.1.1 Lingkungan Implementasi - written with environment table
- [x] 4.1.2 Implementasi Basis Data - written with SQL evidence + validation table
- [x] 4.1.3 Implementasi RBAC - written with code snippets + role matrix
- [x] 4.1.4 Implementasi Alur Kerja - written with workflow code + validation table
- [x] 4.1.5 Implementasi UI - written with screenshot placeholders
- [x] 4.1.6 Implementasi Keamanan - written with security code snippets
- [x] 4.1.7 Kesimpulan Implementasi - written
- [x] 4.2.1 Tujuan Pengujian - written
- [x] 4.2.2 Lingkungan Pengujian - written with test environment table
- [x] 4.2.3 Pengujian Fungsional - written with minimum 15 test cases
- [x] 4.2.4 Pengujian Kesesuaian - written with 3 validation tables
- [x] 4.2.5 Pengujian Keamanan - written with OWASP-relevant test results
- [x] 4.2.6 Pengujian Performa (optional) - written with scope note
- [x] 4.2.7 Kesimpulan Pengujian - written with Bab I linkage

## Evidence Quality Check

- [x] All code snippets are from actual repository files
- [x] Table numbers are sequential (Tabel 4.1 - 4.12)
- [x] Figure numbers are sequential (Gambar 4.1 - 4.5)
- [x] Code blocks are captioned (Kode 4.1 - 4.6)
- [x] Cross-references to Bab I, II, III are explicit

## Academic Language Check

- [x] Formal Indonesian language used
- [x] Past/hasil-oriented style used where appropriate
- [x] Technical terms explained contextually
- [x] No first-person narrative

**Tabel 4.12 - Matriks Ketertelusuran Masalah-Solusi-Implementasi-Pengujian**

| Masalah (Bab I) | Solusi (Bab III) | Implementasi (Bab 4.1) | Pengujian (Bab 4.2) | Status |
|-----------------|------------------|-------------------------|---------------------|--------|
| Kontrol akses berbasis peran belum ketat | Perancangan RBAC untuk aktor redaksi | `roles`, `permissions`, `role_permission`, middleware/policy | FB-13, FB-14, FB-15; ST-04 | Terpenuhi |
| Alur review editorial belum terstruktur | Activity workflow submit-review-approve | `ArticleWorkflowService` + aksi workflow Filament | FB-16, FB-17, FB-18; Tabel 4.9 | Terpenuhi |
| Jejak perubahan belum terdokumentasi | Perancangan audit trail | Tabel `audit_logs` + `AuditLogService` | FB-19; ST-06 | Terpenuhi |
