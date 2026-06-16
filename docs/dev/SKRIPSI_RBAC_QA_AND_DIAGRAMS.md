# RBAC, Testing, and UML Notes for Skripsi

This document is a thesis-ready answer sheet based on the current condition of the web app.

## 1) Current Technology Stack

### Application Stack
- **Framework**: Laravel 12
- **PHP**: PHP 8.2+ in composer requirements, with PHP 8.4 used in the Docker image
- **Admin Panel**: Filament 4.x
- **Frontend**: Blade, Tailwind CSS, Vite, JavaScript
- **Runtime / App Server**: FrankenPHP base image, but the default container command still uses `php artisan serve`
- **Database**: MySQL 8.0
- **Cache / Queue Support**: Redis 7
- **Auth / Admin Add-ons**: Filament Breezy, Laravel Octane
- **Testing**: Pest, PHPUnit

### RBAC Stack
- **RBAC approach**: custom RBAC, not Spatie Laravel-Permission
- **Core tables**: `users`, `roles`, `permissions`, `user_role`, `role_permission`
- **Authorization layer**: Laravel Policies, Gates, and custom Middleware
- **Permission source**: `App\Support\Permissions` constants

## 2) Diagrams

### Use Case Diagram

```mermaid
flowchart LR
    Guest([Guest])
    Writer([Writer])
    Editor([Editor])
    Admin([Admin])

    Read((Read Articles))
    Search((Search News))
    Submit((Submit Article))
    Review((Review Article))
    Approve((Approve Article))
    Publish((Publish Article))
    ManageUsers((Manage Users))
    ManageContent((Manage Categories, Tags, Ads))

    Guest --> Read
    Guest --> Search

    Writer --> Submit
    Writer --> Read
    Writer --> Search

    Editor --> Review
    Editor --> Approve
    Editor --> Publish
    Editor --> ManageContent
    Editor --> Read

    Admin --> ManageUsers
    Admin --> ManageContent
    Admin --> Review
    Admin --> Approve
    Admin --> Publish
    Admin --> Read
```

### Activity Diagram

```mermaid
flowchart TD
    A[Writer creates article draft] --> B{Submit to editor?}
    B -- No --> C[Keep as draft]
    B -- Yes --> D[Status becomes submitted]
    D --> E[Editor reviews article]
    E --> F{Needs revision?}
    F -- Yes --> G[Return to revisions]
    G --> A
    F -- No --> H{Approved?}
    H -- No --> G
    H -- Yes --> I[Status becomes approved]
    I --> J[Publish article]
    J --> K[Article appears on public website]
    J --> L[Update published_at and workflow status]
```

### ERD / Database Design

```mermaid
erDiagram
    USERS ||--o{ ARTICLES : writes
    USERS ||--o{ USER_ROLE : has
    ROLES ||--o{ USER_ROLE : assigned
    ROLES ||--o{ ROLE_PERMISSION : grants
    PERMISSIONS ||--o{ ROLE_PERMISSION : contains
    CATEGORIES ||--o{ ARTICLES : groups
    ARTICLES ||--o{ ARTICLE_TAG : linked_by
    TAGS ||--o{ ARTICLE_TAG : linked_by

    USERS {
        bigint id
        string name
        string email
        string password
        string role
    }

    ROLES {
        bigint id
        string name
        string label
        text description
    }

    PERMISSIONS {
        bigint id
        string name
        string label
        string group
        text description
    }

    USER_ROLE {
        bigint id
        bigint user_id
        bigint role_id
    }

    ROLE_PERMISSION {
        bigint id
        bigint role_id
        bigint permission_id
    }

    ARTICLES {
        bigint id
        string title
        string slug
        text content
        bigint user_id
        bigint category_id
        string workflow_status
        timestamp published_at
    }

    CATEGORIES {
        bigint id
        string name
        string slug
    }

    TAGS {
        bigint id
        string name
        string slug
    }

    ARTICLE_TAG {
        bigint article_id
        bigint tag_id
    }
```

### Class Diagram

```mermaid
classDiagram
    class User {
      +isAdmin()
      +isEditor()
      +isWriter()
      +hasRole(role)
      +hasPermission(permission)
      +canAccessPanel(panel)
    }

    class Role {
      +name
      +label
      +description
    }

    class Permission {
      +name
      +label
      +group
      +description
    }

    class ArticlePolicy {
      +viewAny(user)
      +view(user, article)
      +create(user)
      +update(user, article)
      +delete(user, article)
      +publish(user, article)
      +approve(user, article)
      +submit(user, article)
    }

    class AuthServiceProvider {
      +registerPolicies()
      +defineGates()
    }

    class ArticleWorkflowService {
      +transition(article, status, actor)
    }

    User --> Role
    Role --> Permission
    AuthServiceProvider ..> ArticlePolicy
    ArticlePolicy ..> ArticleWorkflowService
    ArticlePolicy ..> User
```

### Flowchart

```mermaid
flowchart TD
    A[Writer opens publish URL manually] --> B{Authenticated?}
    B -- No --> C[Redirect to /admin/login]
    B -- Yes --> D{Has publish permission?}
    D -- No --> E[Return 403 Forbidden]
    D -- Yes --> F{Article status approved?}
    F -- No --> E
    F -- Yes --> G[Publish article through workflow service]
```

## 3) Answers to the Questions

### 2. Confirm tech stack for RBAC

The web app does **not** use Spatie Laravel-Permission. It uses a **custom RBAC implementation** built with Laravel features:
- `users` table with a `role` column
- `roles` table
- `permissions` table
- pivot tables `user_role` and `role_permission`
- Laravel **Policies** for model-level access
- Laravel **Gates** for action-level access
- custom **Middleware** for role checks

### 5. Apakah Anda menggunakan package Spatie Laravel-Permission atau membuat logika RBAC sendiri?

Jawaban yang tepat: **membuat logika RBAC sendiri**.

Alasannya:
- Tidak ada package `spatie/laravel-permission` di dependency project
- Aplikasi memakai model custom `Role`, `Permission`, dan helper permission sendiri
- Tabel utama yang terlibat adalah: `users`, `roles`, `permissions`, `user_role`, dan `role_permission`

### 6. Apakah Anda membuat UML untuk skripsi?

Ya. Diagram yang paling cocok dan sudah disiapkan untuk konteks aplikasi ini adalah:
- Use Case Diagram
- Activity Diagram
- Class Diagram
- ERD / Database Design
- Flowchart workflow editorial

### 7. UI/UX: perbedaan tampilan dashboard Penulis vs Editor

Perbedaannya bukan pada tema besar dashboard, tetapi pada **hak akses dan komponen yang tampil**:
- **Penulis** melihat form yang lebih sederhana
- Field seperti `user_id` disembunyikan atau dikunci
- Field `status`, `is_featured`, `is_popular`, dan `display_priority` dibatasi untuk penulis
- Penulis biasanya hanya melihat aksi seperti **Submit to Editor**
- **Editor** melihat kontrol yang lebih lengkap untuk review, approve, publish, dan pengelolaan artikel
- Editor juga dapat melihat lebih banyak informasi pada tabel dan action bar

### 8. Apakah Anda menulis Middleware khusus atau menggunakan Policy/Gate bawaan Laravel?

Keduanya dipakai, tetapi untuk tujuan yang berbeda:
- **Middleware khusus**: untuk cek role seperti admin/editor/role tertentu
- **Policy**: untuk hak akses per model seperti article dan user
- **Gate**: untuk action-level permission seperti publish, manage users, dan manage ads

Jadi, arsitekturnya adalah **gabungan Middleware + Policy + Gate**.

### 9. Bagaimana memastikan Penulis tidak bisa mengakses URL publish secara paksa?

Dengan **authorization di backend**, bukan hanya menyembunyikan tombol.

Alur pengamanannya:
- Button/action publish hanya muncul jika policy mengizinkan
- `ArticlePolicy::publish()` memeriksa permission `article.publish`
- Bulk action publish juga memakai `Gate::allows('publish-articles')`
- Workflow service tetap mengecek status artikel sebelum transition
- Jika user tidak punya hak, request akan gagal dengan **403 Forbidden** atau authorization exception

Intinya: walaupun URL diketik manual di address bar, server tetap menolak jika policy tidak mengizinkan.

### 10. Metode pengujian apa yang dilakukan?

Metode yang relevan untuk proyek ini adalah:
- **Black Box Testing**
- **User Acceptance Test (UAT)**
- **Feature testing** dengan Pest / PHPUnit untuk validasi behavior aplikasi

Di repo ini juga sudah ada tes feature untuk policy, workflow, dan akses admin, jadi pengujian tidak hanya teori, tetapi sudah ada bentuk otomatisnya.

### 11. Sebutkan 3-5 skenario pengujian penting

Skenario yang paling penting untuk membuktikan workflow sudah benar:
1. **Writer login dan submit article**: artikel berhasil berubah dari draft ke submitted
2. **Writer mencoba publish secara paksa**: sistem menolak dan menampilkan 403 / unauthorized
3. **Editor review dan approve article**: status artikel berubah sesuai workflow
4. **Editor publish article yang sudah approved**: artikel tampil di website publik
5. **Writer tidak bisa mengelola user**: menu dan aksi user management tidak tersedia

### 1. Couple diagram based on current web app

Diagram yang paling relevan untuk web app ini adalah:
- Use Case Diagram
- Activity Diagram
- ERD / Database Design
- Class Diagram
- Flowchart editorial workflow

## 4) Black Box Testing Scenarios

Berikut contoh skenario black box testing yang cocok untuk aplikasi ini:

| No | Scenario | Input | Expected Result |
|---|---|---|---|
| 1 | Guest access admin panel | Open `/admin` without login | Redirect to login page |
| 2 | Writer submit article | Login as writer, click submit | Article becomes `submitted` |
| 3 | Writer force publish URL | Open publish route manually | Request denied / 403 |
| 4 | Editor approve article | Login as editor, review submitted article | Article becomes `approved` |
| 5 | Editor publish approved article | Login as editor, publish approved article | Article becomes `published` |
| 6 | Admin manage users | Login as admin, open user management | User management is accessible |

## 5) Summary Answer for Thesis Defense

If you need a short spoken answer, you can say:

> "This web app uses a custom RBAC system built on Laravel, not Spatie. The system uses roles, permissions, pivot tables, middleware, policies, and gates. Writers, editors, and admins have different access levels, especially in article workflow. For testing, we use black box testing, UAT, and automated feature tests. The UML prepared includes use case, activity, class diagram, ERD, and flowchart."
