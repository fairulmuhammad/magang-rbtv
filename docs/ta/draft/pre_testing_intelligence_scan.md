# Pre-Testing Intelligence Scan — Kabar Jogja
**Repository:** fairulmuhammad/magang-rbtv | Branch: server
**Scan Date:** 2026-05-12
**Purpose:** Master reference document for all subsequent test case generation

---

## SECTION 1 — TESTABLE ENDPOINTS

### 1A. Public Web Routes (routes/web.php) — No Authentication Required

| # | Method | URI | Controller@Method | Middleware | Expected Behavior |
|---|--------|-----|-------------------|------------|-------------------|
| 1 | GET | `/` | `HomeController@index` | — | Render halaman beranda: featured articles, breaking news ticker, category sections, popular/latest articles, popular tags. |
| 2 | GET | `/kabar-jogja` | Closure (view) | — | Render static view `pages.kabar-jogja-home`. |
| 3 | GET | `/search?q={query}` | `HomeController@search` | — | Cari artikel berdasarkan judul, excerpt, kategori, tag. Kembalikan halaman hasil pencarian dengan paginasi (5/halaman). |
| 4 | GET | `/article/{slug}` | `ArticleController@show` | — | Tampilkan detail artikel. Abort 404 jika status bukan `published`. Tambahkan `views_count`, catat Analytics. |
| 5 | GET | `/category/{slug}` | `ArticleController@category` | — | Tampilkan daftar artikel berdasarkan kategori dengan paginasi (12/halaman). |
| 6 | GET | `/tag/{slug}` | `ArticleController@tag` | — | Tampilkan daftar artikel berdasarkan tag dengan paginasi (12/halaman). |
| 7 | GET | `/ad/click/{id}` | `AdClickController@click` | — | Rekam klik iklan berdasarkan ID, redirect ke URL tujuan iklan. |
| 8 | POST | `/ad/view/{id}` | `AdClickController@view` | — | Rekam tayangan (impression) iklan berdasarkan ID. |

### 1B. API Routes (Inline dalam web.php — Prefix: /api)

| # | Method | URI | Handler | Middleware | Validation Rules | Expected Behavior |
|---|--------|-----|---------|------------|-----------------|-------------------|
| 9 | GET | `/api/headlines` | Closure | — | — | Kembalikan JSON 5 artikel `published` terbaru (field: title, slug). |
| 10 | GET | `/api/search-suggestions?q={query}` | Closure | — | `q` min length 2 | Kembalikan JSON saran artikel (max 5) + kategori (max 3) yang cocok dengan `q`. Jika `q` < 2 char, return `suggestions: []`. |
| 11 | POST | `/api/analytics/read-complete` | Closure | — | `article_id`: required\|exists:articles,id; `read_percentage`: required\|numeric\|min:0\|max:100 | Simpan data analytics keterbacaan artikel. Return `{"success": true}`. |

### 1C. Debug Route (Harus dihapus sebelum production)

| # | Method | URI | Handler | Notes |
|---|--------|-----|---------|-------|
| 12 | GET | `/intelligent-fix` | Closure | ⚠️ DANGER: Mengekspos schema kolom tabel `articles` dan riwayat migrasi dalam teks biasa. Tidak ada proteksi middleware. |

### 1D. Admin Panel Routes (Filament — Prefix: /admin)

> Seluruh rute Filament diproteksi oleh autentikasi sesi Filament dan dibatasi oleh kebijakan (Policies) RBAC per resource.

| # | URI Pattern | Resource | Middleware | Aksi yang Tersedia |
|---|-------------|----------|------------|-------------------|
| 13 | `/admin` | Dashboard | `auth` (Filament) | Dasbor ringkasan sistem. |
| 14 | `/admin/articles` | `Articles` | `auth` + Policy | List, view, create, edit, delete artikel. Status workflow dikendalikan di sini. |
| 15 | `/admin/categories` | `Categories` | `auth` + Policy | CRUD kategori. |
| 16 | `/admin/tags` | `Tags` | `auth` + Policy | CRUD tag. |
| 17 | `/admin/users` | `Users` | `auth` + Policy | CRUD pengguna (kemungkinan hanya admin). |
| 18 | `/admin/ads` | `Ads` | `auth` + Policy | CRUD iklan. |

---

## SECTION 2 — FORM INPUTS & VALIDATION RULES

### 2A. Analytics Read-Complete Endpoint

| Field | Tipe | Aturan Validasi | Contoh Valid | Contoh Tidak Valid |
|-------|------|-----------------|--------------|-------------------|
| `article_id` | integer | `required`, `exists:articles,id` | `1` | `9999` (tidak ada), kosong |
| `read_percentage` | numeric | `required`, `numeric`, `min:0`, `max:100` | `75.5` | `150`, `-5`, `"abc"`, kosong |

**Success Response:** `HTTP 200` → `{"success": true}`
**Failure Response:** `HTTP 422` → JSON validation errors

### 2B. Search Query (Parameter URL)

| Field | Tipe | Aturan | Behavior |
|-------|------|--------|---------|
| `q` | string | opsional | Kosong = tampilkan semua artikel published. Diisi = filter by title LIKE, excerpt LIKE, category name LIKE, tag name LIKE. |

**Note:** Tidak ada validasi server-side eksplisit di `HomeController@search` — `q` hanya di-`trim()`.

### 2C. Search Suggestions Endpoint (Parameter URL)

| Field | Aturan Implicit | Behavior |
|-------|----------------|---------|
| `q` | min panjang: 2 karakter | `strlen($q) < 2` → return `{"suggestions": []}` |

### 2D. Filament Admin Forms (Article Resource)

Berdasarkan analisis Filament Resource, form artikel CMS kemungkinan mencakup field berikut:

| Field | Validasi (Inferred) | Keterangan |
|-------|---------------------|-----------|
| `title` | required, string | Judul artikel |
| `slug` | required, unique:articles | Di-generate otomatis dari title |
| `content` | required | Isi berita (Rich Text Editor) |
| `excerpt` | nullable, string | Ringkasan artikel |
| `category_id` | required, exists:categories,id | Relasi ke kategori |
| `status` | required, in:draft,submitted,approved,rejected,published | Status workflow |
| `featured_image_url` | nullable, string/url | URL gambar featured |
| `is_featured` | boolean | Flag tampil di beranda |
| `is_popular` | boolean | Flag populer |
| `published_at` | nullable, datetime | Waktu tayang |

---

## SECTION 3 — AUTHENTICATION GATES

### 3A. Middleware Classes yang Teridentifikasi

| Middleware | File | Logika Otorisasi |
|------------|------|-----------------|
| `AdminMiddleware` | `app/Http/Middleware/AdminMiddleware.php` | Cek `Auth::check()` → redirect `/admin/login` jika gagal. Cek `Auth::user()->isAdmin()` → `abort(403)` jika bukan admin. |
| `EditorMiddleware` | `app/Http/Middleware/EditorMiddleware.php` | Pola serupa AdminMiddleware, memeriksa apakah user memiliki role editor. |
| `RoleMiddleware` | `app/Http/Middleware/RoleMiddleware.php` | Parameter-based: `handle($request, $next, ...$roles)`. Loop setiap `$role`, cocokkan dengan `$user->role`. Jika tidak cocok → `abort(403, 'Required role: X or Y')`. |
| Filament Auth | Built-in Filament | Semua rute `/admin/*` memerlukan sesi Filament yang valid. Unauthenticated → redirect ke `/admin/login`. |

### 3B. Peta Rute vs. Middleware

| Route Group | Middleware Aktif | Role yang Diizinkan | Aksi jika Unauthorized |
|-------------|-----------------|---------------------|------------------------|
| `/` hingga `/tag/*` (publik) | Tidak ada | Semua (termasuk guest) | N/A |
| `/api/*` (inline) | Tidak ada (kecuali CSRF untuk POST) | Semua | `HTTP 422` jika validasi gagal |
| `/intelligent-fix` | Tidak ada | ⚠️ Semua — tidak terproteksi | N/A |
| `/admin/*` | Filament Auth Guard | User terotentikasi + Policy per resource | Redirect ke `/admin/login` |
| `AdminMiddleware` (jika digunakan) | `AdminMiddleware` | Role `admin` | Redirect `/admin/login` → `abort(403)` |
| `RoleMiddleware` (jika digunakan) | `RoleMiddleware:admin,editor` | Role sesuai parameter | `abort(403)` |

---

## SECTION 4 — DATABASE SEEDERS & FACTORIES

### 4A. Factory Classes

| Factory | Model | Data yang Dihasilkan |
|---------|-------|---------------------|
| `UserFactory` | `User` | Nama fake, email unik, password ter-hash (`password`), email_verified_at = now(). State: `unverified()` tersedia. |
| `CategoryFactory` | `Category` | Nama kategori fake (word), slug di-generate dari nama. |
| `ArticleFactory` | `Article` | Judul = `fake()->sentence()`, slug otomatis, content = 3 paragraf, status = `published`, published_at = `now()->subMinute()`, is_featured/is_popular/is_trending = 10% chance true. **States:** `.draft()` → status='draft', published_at=null; `.archived()` → status='archived'. |

### 4B. Seeder Classes

| Seeder | Deskripsi Data yang Di-seed |
|--------|---------------------------|
| `DatabaseSeeder` | Orchestrator utama — memanggil semua seeder lain secara berurutan. |
| `CategorySeeder` | Membuat kategori berita statis (misal: Politik, Ekonomi, Olahraga, dll). |
| `UserSeeder` | Membuat akun pengguna default untuk setiap peran (admin, editor, writer, user). |
| `RolePermissionSeeder` | Membuat 4 Role (admin, editor, writer, user) beserta seluruh Permission-nya dan menghubungkan keduanya via pivot table. |
| `UserRoleSeeder` | Menugaskan role kepada user yang telah di-seed. |
| `ArticleSeeder` | Membuat artikel-artikel sampel dalam berbagai status workflow (draft, submitted, approved, published). |
| `AdSeeder` | Membuat data iklan contoh untuk pengujian modul ad tracking. |

---

## SECTION 5 — EXISTING TEST FILES

### 5A. Struktur Direktori tests/

```
tests/
├── CreatesApplication.php     (Trait bootstrap aplikasi untuk testing)
├── Pest.php                   (Konfigurasi global Pest: helpers, datasets, hooks)
├── TestCase.php               (Base TestCase class)
├── Feature/
│   ├── AdminArticleTest.php   ✅ Ada
│   ├── AdminTest.php          ✅ Ada
│   ├── ArticleWorkflowTest.php ✅ Ada
│   ├── AuditLogTest.php       ✅ Ada
│   ├── ExampleTest.php        (Default Laravel — belum di-kustomisasi)
│   ├── PolicyTest.php         ✅ Ada
│   ├── PublicTest.php         ✅ Ada
│   ├── WorkflowMigrationRollbackTest.php ✅ Ada
│   └── WorkflowNotificationTest.php      ✅ Ada
└── Unit/
    ├── ExampleTest.php        (Default Laravel)
    └── Models/                (Direktori ada, isi belum teridentifikasi)
```

### 5B. Inferensi Cakupan Test Berdasarkan Nama File

| File | Cakupan yang Diinferensikan |
|------|-----------------------------|
| `AdminArticleTest.php` | CRUD artikel melalui panel admin (Filament). Kemungkinan: buat artikel, edit artikel, hapus artikel, filter by status. |
| `AdminTest.php` | Akses ke panel admin: autentikasi berhasil, redirect tanpa auth, otorisasi role. |
| `ArticleWorkflowTest.php` | Skenario alur kerja: draft → submit → approve/reject → publish. |
| `AuditLogTest.php` | Verifikasi bahwa setiap CRUD artikel menciptakan rekaman audit log. |
| `PolicyTest.php` | Pengujian Laravel Policy: writer hanya bisa edit artikel miliknya, editor bisa edit semua, dll. |
| `PublicTest.php` | Pengujian endpoint publik: homepage dapat diakses, artikel tampil, pencarian berfungsi. |
| `WorkflowMigrationRollbackTest.php` | Pengujian bahwa migrasi basis data bisa di-rollback tanpa merusak data. |
| `WorkflowNotificationTest.php` | Pengujian bahwa notifikasi dikirim saat status artikel berubah (misal: email ke editor saat article di-submit). |

> **Catatan:** Metode spesifik di dalam file-file ini belum dibaca. File-file ini merupakan **pre-existing coverage** yang perlu diverifikasi isinya sebelum menulis test case baru untuk menghindari duplikasi.

---

## SECTION 6 — ROLE MATRIX (RBAC)

### 6A. Definisi Peran (dari RolePermissionSeeder.php)

| Role (Name) | Label Tampilan | Deskripsi Fungsional |
|-------------|----------------|---------------------|
| `admin` | Redaktur | Superuser — memiliki semua permission tanpa terkecuali. |
| `editor` | Supervisor | Dapat me-review dan menyetujui artikel, mengelola konten dan iklan, melihat audit log. |
| `writer` | Writer | Hanya dapat membuat dan mengubah artikel milik sendiri, serta mengajukannya. |
| `user` | User | Hanya dapat melihat artikel yang sudah diterbitkan. |

### 6B. Permission Matrix

| Permission | Admin | Editor | Writer | User |
|------------|:-----:|:------:|:------:|:----:|
| `article.view_any` | ✅ | ✅ | ❌ | ✅ |
| `article.view_own` | ✅ | ✅ | ✅ | ❌ |
| `article.create` | ✅ | ✅ | ✅ | ❌ |
| `article.update_any` | ✅ | ✅ | ❌ | ❌ |
| `article.update_own` | ✅ | ✅ | ✅ | ❌ |
| `article.delete_any` | ✅ | ❌ | ❌ | ❌ |
| `article.delete_own` | ✅ | ❌ | ❌ | ❌ |
| `article.submit` | ✅ | ✅ | ✅ | ❌ |
| `article.review` | ✅ | ✅ | ❌ | ❌ |
| `article.approve` | ✅ | ✅ | ❌ | ❌ |
| `category.manage` | ✅ | ✅ | ❌ | ❌ |
| `tag.manage` | ✅ | ✅ | ❌ | ❌ |
| `user.manage` | ✅ | ❌ | ❌ | ❌ |
| `role.manage` | ✅ | ❌ | ❌ | ❌ |
| `ad.manage` | ✅ | ✅ | ❌ | ❌ |
| `audit.view` | ✅ | ✅ | ❌ | ❌ |
| `workflow.manage` | ✅ | ✅ | ❌ | ❌ |

> **Catatan:** Permission `article.delete_any` dan `article.delete_own` hanya dimiliki oleh `admin` (karena `editor` tidak mendapatkan permission delete di seeder). Perlu diverifikasi ulang dengan membaca class `App\Support\Permissions` untuk daftar lengkap.

### 6C. Ringkasan Aksi Diizinkan & Dibatasi per Aktor

| Aktor | Aksi Diizinkan | Aksi Dibatasi |
|-------|---------------|---------------|
| **Guest (Publik)** | Baca artikel published, cari berita, filter kategori/tag, klik iklan, lihat API headlines | Akses `/admin/*`, edit/hapus/buat artikel, lihat artikel draft/submitted |
| **Writer** | Buat artikel baru, edit artikel milik sendiri, submit draf ke editor, lihat artikel milik sendiri | Edit artikel orang lain, approve/reject artikel, kelola kategori/tag/user/role/iklan, lihat audit log |
| **Editor (Supervisor)** | Semua aksi writer + review dan approve/reject semua artikel, kelola kategori/tag/iklan, lihat audit log, workflow management | Hapus artikel (any/own), kelola user & role |
| **Admin (Redaktur)** | Semua permission dalam sistem tanpa terkecuali, termasuk hapus artikel, kelola user, assign role | — (tidak ada pembatasan) |

---

## CATATAN PENTING UNTUK SKENARIO PENGUJIAN

1. **Rute `/intelligent-fix` tidak terproteksi** — harus diidentifikasi sebagai security gap dalam pengujian.
2. **Tidak ada `routes/api.php` terpisah** — semua endpoint API didefinisikan inline dalam `web.php` dengan prefix `/api`.
3. **Tidak ada FormRequest class terpisah** — validasi dilakukan inline menggunakan `request()->validate()` dalam closure route.
4. **`ArticleController`** tidak memiliki validasi artikel draft/submitted saat diakses publik — hanya cek `status !== 'published'` → abort(404). Ini adalah perilaku yang harus diuji.
5. **Test coverage sudah cukup luas** — 8 file Feature test dan 1 direktori Unit/Models sudah ada. Perlu baca isi file untuk menghindari duplikasi test case.
