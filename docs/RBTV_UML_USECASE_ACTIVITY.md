# Diagram Sistem RBTV - Comprehensive Documentation
## (UML, Use Case, Activity, Sequence & Critical Analysis)

> **Versi:** 2.0 — Detail & Menyeluruh  
> **Tanggal:** 22 Desember 2025  
> **Sistem:** Laravel 11 + Filament Admin + RBAC + Ads + Analytics

Dokumen ini menyajikan **analisis kritis dan menyeluruh** terhadap aplikasi berita RBTV yang sedang dibangun. Semua diagram disusun berdasarkan **codebase aktual** (policies, migrations, controllers, models, views) dengan fokus pada **detail teknis, security, dan business logic**.

---

## 📋 Executive Summary

**RBTV News Application** adalah Content Management System (CMS) berbasis Laravel untuk portal berita online dengan fitur:

1. **Public News Portal** - Pembaca dapat melihat artikel, search, filter by kategori/tag
2. **Role-Based Access Control (RBAC)** - 3 level user: Admin, Editor, Writer
3. **Advertisement Management** - Pengelolaan iklan dengan tracking CTR (views/clicks)
4. **Analytics System** - Tracking page views & user behavior
5. **Editorial Workflow** - Draft → Review → Publish dengan approval hierarchy

**Tech Stack:**
- Framework: Laravel 11
- Admin Panel: Filament 3.x
- Database: MySQL/MariaDB
- Authentication: Laravel Breeze / Filament Auth
- Frontend: Blade + Tailwind CSS + Alpine.js

---

## 1️⃣ UML — Entity Relationship & Class Diagram (DETAIL)

Diagram ini menampilkan **struktur database lengkap** dengan:
- **Semua kolom** dari migrations (termasuk indexes, foreign keys, constraints)
- **Business methods** dari Eloquent models
- **Policy methods** untuk authorization
- **Cascade rules** dan referential integrity

### 1.1 Database Schema (PlantUML)

```plantuml
@startuml RBTV_Database_Schema
!define TABLE(x) class x << (T,#FFAAAA) >>
!define PK(x) <u>x</u>
!define FK(x) <i>x</i>
!define UNIQUE(x) {unique} x
!define INDEX(x) {index} x

skinparam linetype ortho
skinparam backgroundColor #FEFEFE
skinparam classBackgroundColor #FFFFFF
skinparam classBorderColor #333333

' === USERS TABLE ===
TABLE(users) {
  PK(id): bigint auto_increment
  --
  name: varchar(255) NOT NULL
  UNIQUE(email): varchar(255) NOT NULL
  email_verified_at: timestamp NULL
  password: varchar(255) NOT NULL
  role: enum('admin','editor','writer') DEFAULT 'writer'
  remember_token: varchar(100) NULL
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  UNIQUE INDEX (email)
  --
  **Business Rules:**
  • Default role = 'writer'
  • Email must be unique
  • Password hashed with bcrypt
}

' === ARTICLES TABLE ===
TABLE(articles) {
  PK(id): bigint auto_increment
  --
  FK(user_id): bigint NOT NULL
  FK(category_id): bigint NOT NULL
  INDEX(title): varchar(255) NOT NULL
  UNIQUE(slug): varchar(255) NOT NULL
  excerpt: text NULL
  content: longtext NOT NULL
  featured_image_url: varchar(255) NULL
  status: enum('draft','published','archived') DEFAULT 'draft'
  INDEX(published_at): timestamp NULL
  INDEX(is_featured): boolean DEFAULT false
  INDEX(is_popular): boolean DEFAULT false
  is_trending: boolean DEFAULT false
  INDEX(display_priority): int DEFAULT 0
  INDEX(view_count): bigint DEFAULT 0
  views_count: int DEFAULT 0
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  UNIQUE INDEX (slug)
  INDEX (user_id)
  INDEX (category_id)
  INDEX (published_at)
  INDEX (is_featured)
  INDEX (view_count)
  COMPOSITE INDEX (status, published_at)
  --
  **Foreign Keys:**
  user_id → users(id) ON DELETE CASCADE
  category_id → categories(id) ON DELETE CASCADE
  --
  **Business Rules:**
  • Slug auto-generated from title
  • Only published + published_at <= now visible to public
  • display_priority: 0-100 (higher = more prominent)
  • Writer can only edit own articles
  • Editor/Admin can publish
}

' === CATEGORIES TABLE ===
TABLE(categories) {
  PK(id): bigint auto_increment
  --
  UNIQUE(name): varchar(255) NOT NULL
  UNIQUE(slug): varchar(255) NOT NULL
  description: text NULL
  color: varchar(7) DEFAULT '#3B82F6'
  is_active: boolean DEFAULT true
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  UNIQUE INDEX (name)
  UNIQUE INDEX (slug)
  INDEX (slug)
  --
  **Business Rules:**
  • Slug auto-generated from name
  • Color in hex format (#RRGGBB)
  • Inactive categories hidden from public
}

' === TAGS TABLE ===
TABLE(tags) {
  PK(id): bigint auto_increment
  --
  UNIQUE(name): varchar(255) NOT NULL
  UNIQUE(slug): varchar(255) NOT NULL
  description: text NULL
  color: varchar(7) DEFAULT '#10B981'
  is_active: boolean DEFAULT true
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  UNIQUE INDEX (name)
  UNIQUE INDEX (slug)
  --
  **Business Rules:**
  • Slug auto-generated from name
  • Any user can create tags
  • Only admin/editor can edit/delete
}

' === ARTICLE_TAG (Many-to-Many Pivot) ===
TABLE(article_tag) {
  FK(article_id): bigint NOT NULL
  FK(tag_id): bigint NOT NULL
  --
  **Indexes:**
  COMPOSITE PRIMARY KEY (article_id, tag_id)
  --
  **Foreign Keys:**
  article_id → articles(id) ON DELETE CASCADE
  tag_id → tags(id) ON DELETE CASCADE
}

' === ANALYTICS TABLE ===
TABLE(analytics) {
  PK(id): bigint auto_increment
  --
  FK(article_id): bigint NOT NULL
  ip_address: varchar(255) NOT NULL
  user_agent: text NOT NULL
  viewed_at: timestamp DEFAULT CURRENT_TIMESTAMP
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  INDEX (article_id)
  INDEX (viewed_at)
  --
  **Foreign Keys:**
  article_id → articles(id) ON DELETE CASCADE
  --
  **Business Rules:**
  • Record created on every article view
  • Used for view counting & analytics
  • No unique constraint (multiple views allowed)
}

' === ADS TABLE ===
TABLE(ads) {
  PK(id): bigint auto_increment
  --
  title: varchar(255) NOT NULL
  image_url: varchar(255) NOT NULL
  link_url: varchar(255) NOT NULL
  position: enum('header','sidebar','footer','inline_content')
  status: enum('active','inactive') DEFAULT 'active'
  clicks: int DEFAULT 0
  views: int DEFAULT 0
  last_clicked_at: timestamp NULL
  created_at: timestamp NULL
  updated_at: timestamp NULL
  --
  **Indexes:**
  PRIMARY KEY (id)
  INDEX (position)
  INDEX (status)
  --
  **Business Rules:**
  • Only admin/editor can manage
  • Position determines placement
  • CTR = (clicks/views) * 100
  • Cached for 5 minutes
}

' === RELATIONSHIPS ===
users "1" -- "0..*" articles : "authors"
categories "1" -- "0..*" articles : "categorizes"
articles "1" -- "0..*" analytics : "tracks"
articles "0..*" -- "0..*" tags : "tagged with"
(articles, tags) .. article_tag

note right of users
  **RBAC Implementation:**
  ├─ admin: Full system access
  ├─ editor: Content management
  └─ writer: Create & edit own articles
  
  **Policies Applied:**
  • UserPolicy (view, create, update, delete, assignRole)
  • ArticlePolicy (publish, feature, changeAuthor)
  • CategoryPolicy, TagPolicy, AdPolicy
end note

note bottom of articles
  **Article Lifecycle:**
  1. Writer creates (status=draft)
  2. Editor reviews & publishes
  3. Analytics tracks views
  4. Can be featured/popular/trending
  
  **Security:**
  • Writer CANNOT publish own articles
  • Only admin can change authorship
  • Soft delete not implemented (hard delete)
end note

note right of ads
  **Ad Tracking Mechanism:**
  • View: Tracked via IntersectionObserver (50% visible)
  • Click: GET /ad/click/{id} → increment + redirect
  • Async tracking (afterResponse queue)
  • No duplicate view tracking per session
end note

@enduml
```

@enduml
```

### 1.2 Eloquent Model Class Diagram (OOP Design)

Diagram ini fokus pada **class structure** dari Eloquent models, termasuk methods, scopes, accessors, dan business logic.

```plantuml
@startuml RBTV_Model_Classes
skinparam classAttributeIconSize 0
skinparam backgroundColor #FEFEFE

class User << Authenticatable >> {
  # fillable: array
  # hidden: array
  # casts: array
  --
  +articles(): HasMany
  +isAdmin(): bool
  +isEditor(): bool
  +isWriter(): bool
  --
  **Properties:**
  • name: string
  • email: string
  • password: string (hashed)
  • role: enum
  • email_verified_at: timestamp
  • remember_token: string
}

class Article << Model >> {
  # fillable: array
  # casts: array
  # appends: array
  --
  **Relationships:**
  +user(): BelongsTo
  +category(): BelongsTo
  +tags(): BelongsToMany
  +analytics(): HasMany
  --
  **Scopes:**
  +scopePublished(Builder): Builder
  +scopeFeatured(Builder): Builder
  +scopePopular(Builder): Builder
  +scopeTrending(Builder): Builder
  +scopeByPriority(Builder): Builder
  --
  **Accessors/Mutators:**
  +getFeaturedImageUrlAttribute(value): ?string
  +getViewCountAttribute(): int
  +getImagePlaceholderAttribute(): string
  +hasValidImageAttribute(): bool
  --
  **Lifecycle Hooks:**
  +boot(): void {static}
    ├─ creating: auto-generate slug, set user_id
    └─ updating: update slug if title changed
  --
  **Properties:**
  • title, slug, content, excerpt
  • featured_image_url, status
  • published_at, is_featured
  • is_popular, is_trending
  • display_priority, views_count
}

class Category << Model >> {
  # fillable: array
  --
  +articles(): HasMany
  +getRouteKeyName(): string
  --
  **Lifecycle Hooks:**
  +boot(): void {static}
    ├─ creating: auto-generate slug
    └─ updating: update slug if name changed
  --
  **Properties:**
  • name, slug, description
  • color, is_active
}

class Tag << Model >> {
  # fillable: array
  --
  +articles(): BelongsToMany
  +getRouteKeyName(): string
  --
  **Lifecycle Hooks:**
  +boot(): void {static}
    ├─ creating: auto-generate slug
    └─ updating: update slug if name changed
  --
  **Properties:**
  • name, slug, description
  • color, is_active
}

class Analytics << Model >> {
  # fillable: array
  # casts: array
  --
  +article(): BelongsTo
  +recordView(articleId, ip, userAgent): Analytics {static}
  --
  **Properties:**
  • article_id, ip_address
  • user_agent, viewed_at
}

class Ad << Model >> {
  # fillable: array
  # casts: array
  # appends: array
  --
  **Scopes:**
  +scopeActive(Builder): Builder
  +scopePosition(Builder, position): Builder
  --
  **Static Methods:**
  +getByPosition(position): Collection {static}
  +getCachedByPosition(position): Collection {static}
  +getPositions(): array {static}
  +getStatuses(): array {static}
  --
  **Instance Methods:**
  +incrementViews(): void
  +incrementClicks(): void
  +getClickThroughRate(): float
  +getFormattedCtr(): string
  --
  **Accessors:**
  +getFullImageUrlAttribute(): ?string
  --
  **Properties:**
  • title, image_url, link_url
  • position, status
  • clicks, views, last_clicked_at
}

' Relationships
User "1" -- "0..*" Article
Category "1" -- "0..*" Article
Article "0..*" -- "0..*" Tag
Article "1" -- "0..*" Analytics

' Policies (separate layer)
class ArticlePolicy << Policy >> {
  +viewAny(User): bool
  +view(User, Article): bool
  +create(User): bool
  +update(User, Article): bool
  +delete(User, Article): bool
  +restore(User, Article): bool
  +forceDelete(User, Article): bool
  --
  **Custom Permissions:**
  +publish(User, Article): bool
  +feature(User, Article): bool
  +changeAuthor(User, Article): bool
  +bulkActions(User): bool
}

class UserPolicy << Policy >> {
  +viewAny(User): bool
  +view(User, User): bool
  +create(User): bool
  +update(User, User): bool
  +delete(User, User): bool
  +assignRole(User, User): bool
}

class CategoryPolicy << Policy >> {
  +viewAny(User): bool
  +create(User): bool
  +update(User, Category): bool
  +delete(User, Category): bool
}

class TagPolicy << Policy >> {
  +viewAny(User): bool
  +create(User): bool
  +update(User, Tag): bool
  +delete(User, Tag): bool
}

class AdPolicy << Policy >> {
  +viewAny(User): bool
  +create(User): bool
  +update(User, Ad): bool
  +delete(User, Ad): bool
}

Article ..> ArticlePolicy : "authorized by"
User ..> UserPolicy : "authorized by"
Category ..> CategoryPolicy : "authorized by"
Tag ..> TagPolicy : "authorized by"
Ad ..> AdPolicy : "authorized by"

note right of ArticlePolicy
  **Authorization Rules:**
  • viewAny/view: All authenticated
  • create: All authenticated
  • update: Admin/Editor (any), Writer (own only)
  • delete: Admin/Editor only
  • publish: Admin/Editor only
  • feature: Admin/Editor only
  • changeAuthor: Admin only
  • bulkActions: Admin/Editor only
end note

note bottom of User
  **User Roles & Hierarchy:**
  admin > editor > writer
  
  Each role has specific
  permissions defined in:
  • Policies (model-level)
  • Gates (app-level)
  • Middleware (route-level)
end note

@enduml
```

---

---

## 2️⃣ Use Case Diagram (DETAIL dengan RBAC)

Diagram ini menggambarkan **semua aktor** dan **use case** dengan aturan RBAC yang detail, termasuk:
- **Preconditions** dan **Postconditions**
- **Extends** dan **Includes** relationships
- **Alternative flows** dan **error scenarios**

### 2.1 System Boundary & Actors

**Primary Actors:**
1. **Pengunjung (Guest)** - Visitor tanpa autentikasi
2. **Writer** - Content creator (role='writer')
3. **Editor** - Content manager (role='editor')
4. **Admin** - System administrator (role='admin')

**Secondary Actors:**
5. **Browser/Client** - User agent untuk async tracking
6. **Laravel Scheduler** - Cron jobs untuk cache clearing

```plantuml
@startuml RBTV_UseCase_Detailed
```plantuml
@startuml RBTV_UseCase_Detailed
left to right direction
skinparam backgroundColor #FEFEFE
skinparam actorStyle awesome

' ===== ACTORS =====
actor "Pengunjung\n(Guest)" as Guest #LightBlue
actor "Writer" as Writer #LightGreen
actor "Editor" as Editor #LightYellow
actor "Admin" as Admin #LightCoral
actor "Browser\n(Async)" as Browser #LightGray

' ===== SYSTEM BOUNDARY =====
rectangle "RBTV News Portal" as PublicSite #AliceBlue {
  
  ' === PUBLIC USE CASES ===
  usecase (UC1: Lihat Beranda) as UC1
  usecase (UC2: Baca Artikel) as UC2
  usecase (UC3: Cari Artikel) as UC3
  usecase (UC4: Lihat Kategori) as UC4
  usecase (UC5: Lihat Tag) as UC5
  usecase (UC6: Lihat Iklan) as UC6
  usecase (UC7: Klik Iklan) as UC7
  
  ' === TRACKING (SYSTEM-GENERATED) ===
  usecase (UC8: Track View Artikel) as UC8 #Technology
  usecase (UC9: Track View Iklan) as UC9 #Technology
  usecase (UC10: Track Klik Iklan) as UC10 #Technology
}

rectangle "RBTV Admin Panel\n(Filament)" as AdminPanel #LightYellow {
  
  ' === AUTHENTICATION ===
  usecase (UC11: Login Admin Panel) as UC11
  usecase (UC12: Logout) as UC12
  
  ' === ARTICLE MANAGEMENT ===
  usecase (UC13: Kelola Artikel) as UC13
  usecase (UC14: Buat Artikel Baru) as UC14
  usecase (UC15: Edit Artikel Sendiri) as UC15
  usecase (UC16: Edit Artikel Siapa Saja) as UC16
  usecase (UC17: Hapus Artikel) as UC17
  usecase (UC18: Publish Artikel) as UC18
  usecase (UC19: Feature Artikel) as UC19
  usecase (UC20: Set Display Priority) as UC20
  usecase (UC21: Ganti Author Artikel) as UC21
  usecase (UC22: Bulk Actions Artikel) as UC22
  
  ' === CONTENT MANAGEMENT ===
  usecase (UC23: Kelola Kategori) as UC23
  usecase (UC24: Buat Kategori) as UC24
  usecase (UC25: Edit Kategori) as UC25
  usecase (UC26: Hapus Kategori) as UC26
  
  usecase (UC27: Kelola Tag) as UC27
  usecase (UC28: Buat Tag) as UC28
  usecase (UC29: Edit Tag) as UC29
  usecase (UC30: Hapus Tag) as UC30
  
  usecase (UC31: Kelola Iklan) as UC31
  usecase (UC32: Buat Iklan) as UC32
  usecase (UC33: Edit Iklan) as UC33
  usecase (UC34: Hapus Iklan) as UC34
  usecase (UC35: Lihat CTR Iklan) as UC35
  
  ' === USER MANAGEMENT (ADMIN ONLY) ===
  usecase (UC36: Kelola User) as UC36 #Coral
  usecase (UC37: Buat User Baru) as UC37 #Coral
  usecase (UC38: Edit User) as UC38 #Coral
  usecase (UC39: Hapus User) as UC39 #Coral
  usecase (UC40: Assign Role) as UC40 #Coral
  
  ' === ANALYTICS & REPORTING ===
  usecase (UC41: Lihat Analytics Artikel) as UC41
  usecase (UC42: Lihat Dashboard Stats) as UC42
}

' ===== PUBLIC SITE RELATIONSHIPS =====
Guest --> UC1
Guest --> UC2
Guest --> UC3
Guest --> UC4
Guest --> UC5
Guest --> UC6
Guest --> UC7

' Tracking (triggered by system)
UC2 ..> UC8 : <<include>>
UC6 ..> UC9 : <<include>>
UC7 ..> UC10 : <<include>>
Browser --> UC9 : "IntersectionObserver"

' ===== ADMIN PANEL ACCESS =====
' All roles can login
Writer --> UC11
Editor --> UC11
Admin --> UC11

' ===== ARTICLE MANAGEMENT (RBAC) =====
' UC13 is parent use case
UC13 <.. UC14 : <<include>>
UC13 <.. UC15 : <<include>>
UC13 <.. UC16 : <<include>>
UC13 <.. UC17 : <<include>>

' Writer permissions
Writer --> UC13
Writer --> UC14 : "can create"
Writer --> UC15 : "own articles only"

' Editor permissions
Editor --> UC13
Editor --> UC14 : "can create"
Editor --> UC15 : "can edit own"
Editor --> UC16 : "can edit any"
Editor --> UC17 : "can delete"
Editor --> UC18 : "can publish"
Editor --> UC19 : "can feature"
Editor --> UC20 : "can set priority"
Editor --> UC22 : "bulk operations"

' Admin permissions
Admin --> UC13
Admin --> UC14 : "can create"
Admin --> UC16 : "can edit any"
Admin --> UC17 : "can delete"
Admin --> UC18 : "can publish"
Admin --> UC19 : "can feature"
Admin --> UC20 : "can set priority"
Admin --> UC21 : "can change author"
Admin --> UC22 : "bulk operations"

' ===== CATEGORY MANAGEMENT (RBAC) =====
UC23 <.. UC24 : <<include>>
UC23 <.. UC25 : <<include>>
UC23 <.. UC26 : <<include>>

Writer --> UC23 : "view only"
Editor --> UC23
Editor --> UC24
Editor --> UC25
Admin --> UC23
Admin --> UC24
Admin --> UC25
Admin --> UC26 : "delete only"

' ===== TAG MANAGEMENT (RBAC) =====
UC27 <.. UC28 : <<include>>
UC27 <.. UC29 : <<include>>
UC27 <.. UC30 : <<include>>

Writer --> UC27
Writer --> UC28 : "can create"
Editor --> UC27
Editor --> UC28
Editor --> UC29
Admin --> UC27
Admin --> UC28
Admin --> UC29
Admin --> UC30 : "delete only"

' ===== AD MANAGEMENT (RBAC) =====
UC31 <.. UC32 : <<include>>
UC31 <.. UC33 : <<include>>
UC31 <.. UC34 : <<include>>
UC31 <.. UC35 : <<include>>

Editor --> UC31
Editor --> UC32
Editor --> UC33
Editor --> UC35 : "view CTR"
Admin --> UC31
Admin --> UC32
Admin --> UC33
Admin --> UC34 : "delete only"
Admin --> UC35

' ===== USER MANAGEMENT (ADMIN ONLY) =====
UC36 <.. UC37 : <<include>>
UC36 <.. UC38 : <<include>>
UC36 <.. UC39 : <<include>>
UC36 <.. UC40 : <<include>>

Admin --> UC36
Admin --> UC37
Admin --> UC38
Admin --> UC39 : "except self"
Admin --> UC40

' ===== ANALYTICS =====
Writer --> UC41 : "own articles only"
Editor --> UC41 : "all articles"
Admin --> UC41 : "all articles"
Admin --> UC42

' ===== NOTES =====
note right of UC11
  **Precondition:**
  • User has account with role
  
  **Authentication:**
  • Filament default auth
  • Email + password
  
  **Success:**
  • Redirected to dashboard
  
  **Failure:**
  • Invalid credentials: error message
  • No role: access denied
end note

note bottom of UC18
  **Publish Workflow:**
  1. Writer creates draft
  2. Editor/Admin reviews
  3. Set status = 'published'
  4. Set published_at = now()
  
  **RBAC Rules:**
  ✅ Admin: can publish
  ✅ Editor: can publish
  ❌ Writer: CANNOT publish
  
  **Policy:** ArticlePolicy::publish()
end note

note bottom of UC36
  **User Management:**
  ⚠️ ADMIN ONLY ⚠️
  
  **Rules:**
  • Can create users with any role
  • Can edit any user
  • Cannot delete self
  • Can assign/change roles
  
  **Policy:** UserPolicy
  **Middleware:** AdminMiddleware
end note

note right of UC8
  **Auto-tracking:**
  Triggered on every article view
  
  **Data Collected:**
  • article_id
  • ip_address
  • user_agent
  • viewed_at (timestamp)
  
  **Storage:** analytics table
  
  **Performance:**
  • Non-blocking increment
  • Uses DB::raw for speed
end note

note left of UC9
  **Client-side tracking:**
  • IntersectionObserver API
  • 50% visibility threshold
  • Fire once per ad per session
  
  **Request:**
  POST /ad/view/{id}
  
  **Processing:**
  • afterResponse() queue
  • Non-blocking
  • Fail silently
end note

@enduml
```

### 2.2 Use Case Specifications (Sample Detail)

**UC2: Baca Artikel**

| Aspect | Description |
|--------|-------------|
| **Actor** | Pengunjung (Guest) |
| **Precondition** | Artikel harus berstatus "published" dan published_at <= now() |
| **Trigger** | User klik artikel dari beranda/search/kategori |
| **Normal Flow** | 1. System cek status artikel<br>2. System render halaman artikel<br>3. System record analytics (include UC8)<br>4. System increment view_count<br>5. System tampilkan iklan (include UC6)<br>6. User membaca artikel |
| **Postcondition** | Analytics tercatat, view_count bertambah |
| **Alternative Flow** | A1: Artikel tidak published → 404 Not Found<br>A2: Artikel archived → 404 Not Found |
| **Exception** | E1: Database error → Tampilkan error page<br>E2: Image not found → Show placeholder |
| **Business Rules** | • Hanya artikel published yang visible<br>• published_at harus <= current time<br>• View tracking tidak bisa dinonaktifkan |

**UC18: Publish Artikel**

| Aspect | Description |
|--------|-------------|
| **Actor** | Editor, Admin |
| **Precondition** | User authenticated dengan role editor/admin |
| **Trigger** | User mengubah status artikel menjadi "published" |
| **Normal Flow** | 1. System cek policy ArticlePolicy::publish()<br>2. System validasi input<br>3. System set status = 'published'<br>4. System set published_at = now() (jika null)<br>5. System save artikel<br>6. System clear cache homepage<br>7. System tampilkan success message |
| **Postcondition** | Artikel visible di public site |
| **Alternative Flow** | A1: Writer mencoba publish → 403 Forbidden (disabled di form)<br>A2: published_at di masa depan → Artikel belum tampil |
| **Exception** | E1: Validation error → Tampilkan error message<br>E2: Policy denied → 403 Access Denied |
| **Business Rules** | • Hanya admin/editor yang bisa publish<br>• Writer TIDAK bisa publish artikel sendiri<br>• Setelah publish, artikel langsung tampil (jika published_at <= now) |

---

## 3️⃣ Activity Diagram (DETAIL dengan Error Handling)

Karena sistem RBTV punya beberapa alur penting, activity diagram dipecah menjadi 3 alur paling utama agar jelas dan “menyeluruh”:
- A) Pengunjung membaca artikel (termasuk analytics + ad view tracking)
- B) Pengunjung melakukan pencarian
- C) Workflow editorial: writer membuat draft → editor/admin review → publish/feature

### 3A — Activity: Baca Artikel + Analytics + Iklan

> Mengacu pada: route `GET /article/{slug}` + `Analytics::recordView()` + komponen ad banner yang melakukan `POST /ad/view/{id}` via `IntersectionObserver`.

```plantuml
@startuml
skinparam style strictuml

start
:Pengunjung membuka halaman detail artikel
GET /article/{slug};

if (status artikel == "published" ?) then (ya)
  :Server render halaman artikel;
  :Record analytics view;
  :Increment counter view;

  fork
    :Browser menampilkan konten;
  fork again
    :Komponen iklan tampil (header/sidebar/inline/footer);
    if (IntersectionObserver tersedia?) then (ya)
      :Saat iklan >= 50% terlihat;
      :POST /ad/view/{id} (AJAX keepalive);
      :Server enqueue afterResponse;
      :Update views ad (increment);
    else (tidak)
      :Tidak ada tracking view otomatis;
    endif
  end fork

  if (Pengunjung klik iklan?) then (ya)
    :GET /ad/click/{id};
    :Server increment clicks + last_clicked_at;
    :Redirect ke link_url;
  else (tidak)
    :Tetap di halaman artikel;
  endif

  :Selesai membaca / navigasi ke halaman lain;
  stop
else (tidak)
  :404 Not Found;
  stop
endif
@enduml
```

### 3B — Activity: Pencarian Artikel

> Mengacu pada: route `GET /search?q=...` yang mencari di title/content/excerpt + kategori + tag, lalu paginate.

```plantuml
@startuml
skinparam style strictuml

start
:Pengunjung membuka halaman search;
:Input keyword q;

if (q kosong?) then (ya)
  :Tampilkan UI "Pencarian Berita";
  :Tampilkan panduan/pencarian populer;
  stop
else (tidak)
  :Trim q;
  :Query Article::published;
  :Filter (title/content/excerpt LIKE q);
  :OR kategori.name LIKE q;
  :OR tags.name LIKE q;
  :Order by published_at desc;
  :Paginate 5;

  if (hasil > 0?) then (ya)
    :Render daftar artikel + pagination;
    :Pengunjung bisa klik artikel/kategori;
    stop
  else (tidak)
    :Render "Tidak ada hasil";
    :Tampilkan saran berdasarkan kategori/tag populer;
    stop
  endif
endif
@enduml
```

### 3C — Activity: Workflow Editorial (Draft → Review → Publish)

> Mengacu pada RBAC/Policy yang terdokumentasi:
- Writer: create + edit own, tidak bisa publish/feature
- Editor/Admin: bisa publish + feature + set priority

```plantuml
@startuml
skinparam style strictuml

start
:User login ke /admin (Filament);

if (role == writer ?) then (writer)
  :Buat artikel baru;
  :user_id otomatis = writer;
  :status default = draft;
  :Writer edit konten + tag;
  :Simpan draft;
  note right
  Writer tidak bisa:
  - publish
  - feature
  - set priority
  end note
  :Menunggu review editor/admin;
endif

if (role == editor atau admin ?) then (editor/admin)
  :Buka daftar artikel;
  :Pilih draft writer;
  :Review & edit seperlunya;

  if (Layak publish?) then (ya)
    :Set status = published;
    :Set published_at = now();

    if (Perlu ditampilkan di beranda?) then (ya)
      :Set is_featured=true
      dan/atau display_priority > 0;
    else (tidak)
      :Biarkan tanpa feature/priority;
    endif

@enduml
```

---

## 4️⃣ Sequence Diagram (Detailed Interactions)

Sequence diagrams menggambarkan **interaksi antar komponen** dengan timeline yang jelas.

### 4.1 Sequence: Article View dengan Analytics & Caching

```plantuml
@startuml Sequence_ArticleView
skinparam backgroundColor #FEFEFE
actor Pengunjung
participant Browser
participant "Laravel\nRouter" as Router
participant "Article\nController" as Controller
participant "Article\nModel" as Article
participant "Analytics\nModel" as Analytics
participant "Category\nModel" as Category
participant Database
participant "Cache\nStore" as Cache
participant "Ad\nComponent" as AdComponent

Pengunjung -> Browser: Klik artikel
Browser -> Router: GET /article/{slug}
Router -> Controller: ArticleController@show

Controller -> Article: find by slug
Article -> Database: SELECT * FROM articles\nWHERE slug = ?
Database --> Article: Article record

alt Article not found
  Article --> Controller: null
  Controller --> Browser: 404 Not Found
  Browser --> Pengunjung: Error page
  
else Article found
  Controller -> Controller: Check status == 'published'
  
  alt Status != published
    Controller --> Browser: 404 Not Found
    Browser --> Pengunjung: Error page
    
  else Status == published
    
    ' === PARALLEL PROCESSING ===
    par Analytics Recording
      Controller -> Analytics: recordView(article_id, ip, user_agent)
      Analytics -> Database: INSERT INTO analytics
      Database --> Analytics: success
      
    and View Count Increment
      Controller -> Article: increment('view_count')
      Article -> Database: UPDATE articles\nSET view_count = view_count + 1
      Database --> Article: success
      
    and Load Related Data
      Controller -> Article: load('category', 'user', 'tags')
      Article -> Database: SELECT from categories, users, tags
      Database --> Article: related records
      
    and Load Sidebar Data (Cached)
      Controller -> Cache: remember('sidebar.categories')
      alt Cache HIT
        Cache --> Controller: cached categories
      else Cache MISS
        Controller -> Category: withCount('articles')->get()
        Category -> Database: SELECT with COUNT
        Database --> Category: categories
        Controller -> Cache: store('sidebar.categories', data, 300s)
      end
      
    end par
    
    Controller --> Browser: Render article view
    
    ' === CLIENT-SIDE AD TRACKING ===
    Browser -> AdComponent: Load ads for position
    AdComponent -> AdComponent: Setup IntersectionObserver
    
    loop Every scroll
      Browser -> AdComponent: Check ad visibility
      
      alt Ad 50% visible & not tracked
        AdComponent -> AdComponent: Mark as tracked
        AdComponent ->> Router: POST /ad/view/{id}\n(async, keepalive)
        note right: Fire-and-forget,\nnon-blocking
        
        Router ->> Controller: AdClickController@view
        Controller ->> Database: Enqueue afterResponse\nUPDATE ads SET views++
        
      end
    end
    
    Browser --> Pengunjung: Display article
    
    opt User clicks ad
      Pengunjung -> Browser: Click ad
      Browser -> Router: GET /ad/click/{id}
      Router -> Controller: AdClickController@click
      Controller -> Database: UPDATE ads\nSET clicks++,\nlast_clicked_at = now()
      Controller --> Browser: Redirect to ad URL
      Browser --> Pengunjung: Open advertiser site
    end
    
  end
end

@enduml
```

### 4.2 Sequence: Editorial Workflow (dengan RBAC)

```plantuml
@startuml Sequence_Editorial_Workflow
skinparam backgroundColor #FEFEFE
actor Writer
actor Editor
participant "Filament\nAuth" as Auth
participant "Article\nResource" as Resource
participant "Article\nPolicy" as Policy
participant "Article\nModel" as Article
participant Database
participant "Cache\nFacade" as Cache
participant "Event\nDispatcher" as Event

== Writer Creates Draft ==
Writer -> Auth: Login (/admin/login)
Auth -> Auth: Check credentials
Auth --> Writer: Authenticated (role=writer)

Writer -> Resource: Navigate to Articles
Resource -> Policy: canViewAny(writer)
Policy --> Resource: true (all auth users)

Writer -> Resource: Click "Create Article"
Resource -> Policy: canCreate(writer)
Policy --> Resource: true

Resource --> Writer: Show article form\n(with field restrictions)
note right
  Fields disabled for writer:
  - status (forced "draft")
  - is_featured
  - display_priority
  - user_id (auto-set)
end note

Writer -> Resource: Fill & submit form
Resource -> Resource: Validate input
Resource -> Article: Create new article
Article -> Article: boot() hook:\n- generate slug\n- set user_id=writer

Article -> Database: INSERT INTO articles\n(status='draft', user_id=writer->id)
Database --> Article: Article created (id=123)

Article --> Resource: Success
Resource --> Writer: "Draft saved successfully"

== Editor Reviews & Publishes ==
Editor -> Auth: Login (/admin/login)
Auth --> Editor: Authenticated (role=editor)

Editor -> Resource: Filter articles\n(status=draft)
Resource -> Database: SELECT * FROM articles\nWHERE status='draft'
Database --> Resource: List of drafts

Editor -> Resource: Select article (id=123)
Resource -> Policy: canEdit(editor, article)

alt Writer's own article
  Policy -> Policy: Check user_id == article.user_id
  Policy --> Resource: false (different user)
  Policy -> Policy: Check isEditor()
  Policy --> Resource: true ✓
else Admin
  Policy -> Policy: Check isAdmin()
  Policy --> Resource: true ✓
end

Resource --> Editor: Show edit form\n(all fields enabled)

Editor -> Resource: Modify content
Editor -> Resource: Set status='published'
Editor -> Resource: Set is_featured=true
Editor -> Resource: Set display_priority=80
Editor -> Resource: Submit

Resource -> Policy: canUpdate(editor, article)
Policy --> Resource: true

Resource -> Policy: canPublish(editor, article)
Policy --> Resource: true

Resource -> Article: Update article
Article -> Database: UPDATE articles SET\nstatus='published',\npublished_at=now(),\nis_featured=true,\ndisplay_priority=80

par Clear Caches
  Resource -> Cache: forget('homepage.featured_articles')
  Resource -> Cache: forget('homepage.other_articles')
  Resource -> Cache: forget('category.*.articles')
  
and Log Activity (optional)
  Resource -> Event: dispatch(ArticlePublished)
  Event -> Database: INSERT INTO activity_log
  
end par

Resource --> Editor: "Article published successfully"

== Public Visibility ==
activate "Public Site" as Public

Public -> Cache: get('homepage.featured_articles')
Cache -> Database: Query featured articles
Database --> Public: Article (id=123) included

Public --> Pengunjung: Article visible on homepage

@enduml
```

### 4.3 Sequence: Ad Tracking (Client-Side)

```plantuml
@startuml Sequence_AdTracking_ClientSide
skinparam backgroundColor #FEFEFE
actor User
participant Browser
participant "Intersection\nObserver" as Observer
participant "Ad Banner\nComponent" as AdBanner
participant "Tracked\nAds Set" as TrackedSet
participant "Laravel\nBackend" as Backend
participant "Queue\nWorker" as Queue
participant Database

User -> Browser: Scroll page
activate Browser

Browser -> AdBanner: Load ad component
AdBanner -> AdBanner: Get ads for position\n(cached 5 min)
AdBanner -> Observer: Initialize IntersectionObserver\n(threshold: 0.5)

loop Page active
  Browser -> Observer: Scroll event
  Observer -> Observer: Calculate ad visibility
  
  alt Ad >= 50% visible
    Observer -> TrackedSet: Check if ad tracked
    
    alt Not yet tracked
      Observer -> TrackedSet: Add ad ID
      Observer ->> Backend: POST /ad/view/{id}\n(async, keepalive)
      note right
        Fetch options:
        - method: POST
        - keepalive: true
        - headers: CSRF token
        
        Fire-and-forget,
        won't block UI
      end note
      
      Backend ->> Queue: dispatch(function() {...})\n->afterResponse()
      note right
        Job queued but not executed yet,
        response sent immediately
      end note
      
      Backend -->> Observer: HTTP 200 (instant)
      
      deactivate Backend
      
      activate Queue
      Queue -> Database: UPDATE ads\nSET views = views + 1\nWHERE id = ?
      Database --> Queue: Updated
      deactivate Queue
      
    else Already tracked
      Observer -> Observer: Skip (no duplicate)
    end
    
  else Ad < 50% visible
    Observer -> Observer: Do nothing
  end
  
end loop

opt User clicks ad
  User -> Browser: Click ad banner
  Browser -> Backend: GET /ad/click/{id}
  activate Backend
  
  Backend -> Database: UPDATE ads\nSET clicks = clicks + 1,\nlast_clicked_at = now()
  Database --> Backend: Updated
  
  Backend -> Backend: Calculate CTR\n= (clicks/views) * 100
  Backend --> Browser: Redirect to ad URL
  deactivate Backend
  
  Browser -> "Ad Website": Navigate
end

@enduml
```

---

## 5️⃣ Critical System Analysis

Berdasarkan analisis mendalam terhadap codebase, berikut adalah **temuan kritis** terkait sistem RBTV:

### 5.1 🔒 Security Concerns

| Issue | Severity | Description | Recommendation |
|-------|----------|-------------|----------------|
| **No Email Verification** | ⚠️ Medium | User bisa login tanpa verify email | Implement email verification via Laravel |
| **No Rate Limiting** | 🔴 High | Public routes tidak ada throttle | Add throttle middleware untuk search, ad tracking |
| **XSS in Rich Content** | 🔴 High | Article content disimpan sebagai HTML tanpa sanitization | Use HTMLPurifier atau strip_tags sebelum save |
| **No CSRF on Ad View** | ⚠️ Medium | POST /ad/view/{id} dari client-side | Pastikan CSRF token ada di AJAX request |
| **Mass Assignment Risk** | ⚠️ Medium | $fillable terlalu permissif | Review fillable attributes, use $guarded juga |
| **No 2FA** | 🟡 Low | Admin account tidak ada 2FA | Add Filament Shield atau Laravel Fortify |
| **SQL Injection via Search** | 🔴 High | LIKE queries tanpa escape | Laravel Eloquent sudah escape, tapi validate input |
| **File Upload Security** | ⚠️ Medium | Featured image upload tanpa validation strict | Validate MIME type, size, dimensions |

### 5.2 ⚡ Performance Issues

| Issue | Impact | Description | Solution |
|-------|--------|-------------|----------|
| **N+1 Query Problem** | 🔴 High | Homepage load banyak artikel + kategori tanpa eager loading di beberapa tempat | Strict use of ->with() di semua queries |
| **No Query Result Caching** | ⚠️ Medium | Cache hanya 5-10 menit, bisa lebih agresif | Increase cache TTL untuk data yang jarang berubah |
| **Missing Database Indexes** | 🔴 High | Beberapa foreign keys belum punya index | DONE (migrasi index sudah ada) ✓ |
| **Analytics Table Growth** | 🔴 High | Table analytics akan sangat besar tanpa cleanup | Implement archiving/partitioning atau aggregate ke summary table |
| **No CDN for Images** | ⚠️ Medium | Featured images served dari Laravel storage | Integrate dengan CDN (Cloudflare, AWS CloudFront) |
| **Synchronous Ad Tracking** | 🟡 Low | Ad view increment via afterResponse (sudah optimal) | ✓ Sudah optimal |
| **No Redis** | ⚠️ Medium | Cache menggunakan file driver | Migrate ke Redis untuk better concurrency |
| **Missing View Count Denormalization** | ⚠️ Medium | view_count vs analytics COUNT(*) inconsistent | Choose one: either denormalized column OR computed |

### 5.3 🐛 Business Logic Gaps

| Issue | Type | Description | Fix |
|-------|------|-------------|-----|
| **Writer Cannot Publish Own** | ⚠️ Design | Writer tergantung editor, bisa bottleneck | Consider "pending review" state dengan auto-publish timer |
| **No Article Versioning** | 🟡 Feature | Edit artikel langsung overwrite, tidak ada history | Add revisions table atau use Laravel package (spatie/laravel-activitylog) |
| **No Soft Delete** | ⚠️ Design | Hard delete artikel = analytics hilang | Implement SoftDeletes trait |
| **No Comment System** | 🟡 Feature | Artikel tidak bisa dikomentari | Add comments table + moderation |
| **No SEO Metadata** | ⚠️ Feature | Meta description, keywords, OG tags manual | Add SEO fields atau auto-generate dari excerpt |
| **No Scheduled Publishing** | 🟡 Feature | published_at di masa depan tidak auto-publish | Add Laravel scheduler untuk auto-publish |
| **No Image Optimization** | ⚠️ Medium | Uploaded images tidak di-resize/compress | Integrate Intervention Image atau Spatie Media Library |
| **No Multilanguage** | 🟡 Feature | Hanya satu bahasa | Use Laravel Localization jika perlu |

### 5.4 📊 Scalability Concerns

| Component | Current Limit | Bottleneck | Scale Solution |
|-----------|---------------|------------|----------------|
| **Database** | Single MySQL | Write bottleneck pada analytics table | • Read replicas<br>• Partition analytics by month<br>• Move to time-series DB (InfluxDB) |
| **File Storage** | Local disk | Limited space, no redundancy | • S3 atau Wasabi<br>• CDN integration |
| **Cache** | File-based | Slow, no sharing across servers | • Redis cluster<br>• Memcached |
| **Session** | Database | Query overhead | • Redis sessions<br>• Cookie sessions |
| **Queue** | Sync (inline) | Blocks response pada ad tracking | • Redis queue<br>• Laravel Horizon |
| **Search** | LIKE queries | Slow pada table besar | • Laravel Scout + Algolia<br>• Elasticsearch |

### 5.5 🛠️ Code Quality Issues

```php
// ❌ ISSUE 1: Inconsistent view counting
// Article model has BOTH view_count column AND analytics COUNT()
public function getViewCountAttribute()
{
    return $this->analytics()->count(); // Query setiap kali diakses
}
// FIX: Use denormalized column OR remove accessor

// ❌ ISSUE 2: No validation in Policy
public function update(User $user, Article $article): bool
{
    if ($user->isWriter()) {
        return $user->id === $article->user_id; // Vulnerable to race condition
    }
}
// FIX: Add DB transaction

// ❌ ISSUE 3: Cache key collision risk
cache()->remember('homepage.featured_articles', 300, ...);
// FIX: Add app version/deployment ID ke cache key

// ❌ ISSUE 4: No error handling pada Ad tracking
$ad->incrementViews(); // Silent fail jika ad tidak ada
// FIX: Add try-catch atau check existence

// ❌ ISSUE 5: Slug collision possible
static::creating(function ($article) {
    $article->slug = Str::slug($article->title); // Tidak unique jika title sama
});
// FIX: Add counter suffix atau UUID
```

### 5.6 ✅ Good Practices (Yang Sudah Benar)

1. ✅ **Policy-Based Authorization** - Comprehensive policies untuk semua models
2. ✅ **Eloquent Relationships** - Properly defined dengan foreign keys
3. ✅ **Route Model Binding** - Menggunakan slug untuk SEO-friendly URLs
4. ✅ **Middleware Aliasing** - Clean middleware registration
5. ✅ **Eager Loading** - Sudah pakai ->with() di banyak tempat
6. ✅ **Database Indexes** - Performance indexes sudah ada
7. ✅ **Fillable/Guarded** - Mass assignment protection aktif
8. ✅ **Accessors/Mutators** - Image URL handling yang proper
9. ✅ **Scopes** - Reusable query scopes (published, featured, dll)
10. ✅ **Async Ad Tracking** - afterResponse() untuk non-blocking

---

## 6️⃣ Deployment Architecture (Recommendation)

```plantuml
@startuml Deployment_Architecture
skinparam backgroundColor #FEFEFE

cloud "Internet" {
}

node "CDN Layer" {
  [Cloudflare CDN]
}

node "Load Balancer" {
  [Nginx / HAProxy]
}

node "Application Servers" {
  [Laravel App 1] as App1
  [Laravel App 2] as App2
  [Laravel App 3] as App3
}

node "Background Workers" {
  [Queue Worker 1] as Q1
  [Queue Worker 2] as Q2
  [Laravel Scheduler] as Scheduler
}

database "Database Cluster" {
  [MySQL Primary] as DBPrimary
  [MySQL Replica 1] as DBReplica1
  [MySQL Replica 2] as DBReplica2
}

database "Cache Layer" {
  [Redis Master] as RedisMaster
  [Redis Slave] as RedisSlave
}

cloud "Object Storage" {
  [S3 / Wasabi]
}

cloud "Search Engine" {
  [Elasticsearch]
}

cloud "Monitoring" {
  [Sentry - Error Tracking]
  [New Relic - APM]
  [Grafana - Metrics]
}

Internet --> [Cloudflare CDN]
[Cloudflare CDN] --> [Nginx / HAProxy]
[Nginx / HAProxy] --> App1
[Nginx / HAProxy] --> App2
[Nginx / HAProxy] --> App3

App1 --> DBPrimary : writes
App1 --> DBReplica1 : reads
App1 --> RedisMaster : cache/sessions
App1 --> [S3 / Wasabi] : media
App1 --> [Elasticsearch] : search

App2 --> DBPrimary
App2 --> DBReplica2
App2 --> RedisMaster

App3 --> DBPrimary
App3 --> DBReplica1
App3 --> RedisMaster

DBPrimary --> DBReplica1 : replication
DBPrimary --> DBReplica2 : replication

RedisMaster --> RedisSlave : replication

Q1 --> DBPrimary
Q1 --> RedisMaster
Q2 --> DBPrimary

Scheduler --> DBPrimary
Scheduler --> RedisMaster

App1 --> [Sentry - Error Tracking]
App1 --> [New Relic - APM]
App1 --> [Grafana - Metrics]

note right of [Cloudflare CDN]
  Features:
  • Static assets caching
  • DDoS protection
  • SSL termination
  • Image optimization
end note

note right of DBPrimary
  Optimization:
  • InnoDB engine
  • Query caching OFF
  • Proper indexes
  • Regular ANALYZE
  
  Analytics table:
  • Monthly partitions
  • Archive old data
end note

note right of RedisMaster
  Usage:
  • Session storage
  • Cache store
  • Queue backend
  • Pub/sub for events
end note

@enduml
```

---

## 7️⃣ Recommended Improvements (Priority Order)

### 🔴 Critical (Do Now)

1. **Implement XSS Protection**
   ```php
   // In ArticleForm validation
   'content' => ['required', 'string', new NoScriptTag],
   
   // Or use HTMLPurifier
   $article->content = clean($request->content);
   ```

2. **Add Rate Limiting**
   ```php
   // routes/web.php
   Route::middleware('throttle:60,1')->group(function () {
       Route::get('/search', [HomeController::class, 'search']);
       Route::post('/ad/view/{id}', [AdClickController::class, 'view']);
   });
   ```

3. **Analytics Table Archiving**
   ```php
   // database/migrations/add_analytics_partitioning.php
   Schema::create('analytics_summary', function (Blueprint $table) {
       $table->foreignId('article_id');
       $table->date('date');
       $table->integer('views_count');
       $table->primary(['article_id', 'date']);
   });
   
   // app/Console/Commands/ArchiveAnalytics.php
   Artisan::command('analytics:archive', function () {
       // Aggregate daily analytics ke summary table
       // Delete raw analytics > 30 days
   })->daily();
   ```

4. **Add Soft Deletes**
   ```php
   use Illuminate\Database\Eloquent\SoftDeletes;
   
   class Article extends Model
   {
       use SoftDeletes;
   }
   
   // Migration
   $table->softDeletes();
   ```

### ⚠️ High Priority (This Sprint)

5. **Migrate to Redis**
   ```env
   CACHE_DRIVER=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

6. **Implement Laravel Horizon** (Queue monitoring)
7. **Add Image Optimization** (Spatie Media Library)
8. **Implement SEO Fields** (meta description, keywords, OG tags)
9. **Add Activity Logging** (Spatie Laravel Activitylog)

### 🟡 Medium Priority (Next Month)

10. **Implement Full-Text Search** (Laravel Scout + Meilisearch)
11. **Add Article Versioning** (Revisions table)
12. **Implement Scheduled Publishing** (Laravel Scheduler)
13. **Add Comment System** (comments table + moderation)
14. **Implement CDN Integration** (S3 + CloudFront)

### 🟢 Low Priority (Future Considerations)

15. **Add Multilanguage Support**
16. **Implement Newsletter System**
17. **Add Social Sharing Metrics**
18. **Implement A/B Testing untuk Ads**
19. **Add Advanced Analytics Dashboard**
20. **Implement GraphQL API** (untuk mobile app)

---

## 8️⃣ Testing Recommendations

### Unit Tests Needed

```php
// tests/Unit/ArticlePolicyTest.php
it('allows admin to publish any article', function () {
    $admin = User::factory()->admin()->create();
    $article = Article::factory()->create();
    
    expect($admin->can('publish', $article))->toBeTrue();
});

it('denies writer from publishing own article', function () {
    $writer = User::factory()->writer()->create();
    $article = Article::factory()->for($writer)->create();
    
    expect($writer->can('publish', $article))->toBeFalse();
});

// tests/Unit/AdTrackingTest.php
it('increments ad views correctly', function () {
    $ad = Ad::factory()->create(['views' => 100]);
    
    $ad->incrementViews();
    
    expect($ad->fresh()->views)->toBe(101);
});

it('calculates CTR correctly', function () {
    $ad = Ad::factory()->create(['views' => 1000, 'clicks' => 50]);
    
    expect($ad->getClickThroughRate())->toBe(5.0);
});
```

### Feature Tests Needed

```php
// tests/Feature/ArticleWorkflowTest.php
it('prevents writer from publishing directly', function () {
    $writer = User::factory()->writer()->create();
    $this->actingAs($writer);
    
    $response = $this->post('/admin/articles', [
        'title' => 'Test Article',
        'content' => 'Content',
        'status' => 'published', // Try to bypass
    ]);
    
    // Should create as draft instead
    expect(Article::latest()->first()->status)->toBe('draft');
});

// tests/Feature/AnalyticsTest.php
it('records view when article is accessed', function () {
    $article = Article::factory()->published()->create();
    
    $response = $this->get(route('article.show', $article));
    
    expect($article->analytics()->count())->toBe(1);
    expect($article->fresh()->view_count)->toBe(1);
});
```

---

## 9️⃣ Cara Merender Diagram

### Opsi 1: VS Code Extension
1. Install extension: `PlantUML` oleh jebbs
2. Install Java JRE/JDK (required)
3. Install Graphviz (optional, untuk layout lebih bagus)
4. Buka file ini di VS Code
5. Press `Alt+D` untuk preview

### Opsi 2: Online Renderer
1. Kunjungi: https://www.plantuml.com/plantuml/uml/
2. Copy-paste blok `@startuml ... @enduml`
3. Klik render

### Opsi 3: CLI
```bash
# Install PlantUML
brew install plantuml  # Mac
apt install plantuml   # Ubuntu

# Render to PNG
plantuml diagram.puml -tpng

# Render to SVG (recommended for docs)
plantuml diagram.puml -tsvg
```

---

## 🎯 Kesimpulan

Aplikasi RBTV adalah **News CMS yang solid** dengan:

**✅ Strengths:**
- RBAC implementation yang comprehensive
- Clean architecture dengan Policies
- Good use of Laravel best practices
- Performance optimization (indexes, caching, eager loading)
- Async ad tracking untuk better UX

**⚠️ Needs Improvement:**
- Security hardening (XSS, rate limiting, email verification)
- Scalability preparation (Redis, read replicas, CDN)
- Analytics table growth management
- Testing coverage

**🎯 Next Steps:**
1. Address critical security issues ASAP
2. Implement analytics archiving before table gets too large
3. Migrate to Redis for better performance
4. Add comprehensive test suite
5. Plan for horizontal scaling when traffic grows

**📈 Projected Capacity:**
- Current: ~10K daily visitors (single server)
- With Redis + optimizations: ~50K daily visitors
- With full architecture (load balancer + replicas): ~500K+ daily visitors

---

*Dokumentasi ini disusun berdasarkan analisis mendalam terhadap codebase aktual RBTV News Application. Semua diagram menggunakan PlantUML format untuk kemudahan maintenance dan version control.*
