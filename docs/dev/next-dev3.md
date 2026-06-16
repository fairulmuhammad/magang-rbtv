This is a highly structured and optimized version of your guideline.

**Review Summary:**

1. **Fixed Structural Errors**: I removed the duplicate "Phase 4" section and merged them into one coherent section.
2. **Completed Missing Content**: Section **2.1 (Advanced Search)** was cut off in your draft; I filled it in with the MySQL Full-Text implementation strategy.
3. **Clarified Dependencies**: I arranged the phases so that "Security & Testing" (Foundation) comes first, ensuring the "Design" and "Features" are built on solid ground.
4. **AI-Friendly Instructions**: Added specific file paths (e.g., `app/Models/Article.php`) and commands (e.g., `composer require...`) which drastically reduces AI hallucination.

Here is the final, polished document ready for your `docs/` folder.

---

# 📘 Development Guideline: Kabar Jogja CMS (Phase 2)

**Document Version**: 2.1
**Target**: AI Development Agent & Engineering Team
**Context**: Post-MVP development roadmap for Laravel 12 + Filament CMS
**Status**: Active / Approved

## 🛠 Technology Stack Context

* **Framework**: Laravel 12.x
* **Language**: PHP 8.4
* **Admin Panel**: Filament 4.x
* **Frontend**: Blade + Tailwind CSS 4 + Vite
* **Database**: MySQL 8.0 (Strictly Relational)
* **Testing**: PestPHP (Strict Requirement)
* **CI/CD**: GitHub Actions

---

## ⚠️ CRITICAL ARCHITECTURE CONSTRAINTS

### 1. Database Strategy: NO MIGRATION

* **❌ FORBIDDEN**: Migrating to Firebase, Supabase, or PostgreSQL.
* **✅ REQUIRED**: Continue using **MySQL 8.0**.
* **Reasoning**: The app relies on Eloquent Relationships and Filament Admin, which are optimized for SQL. Moving to NoSQL or a different DB engine now introduces unnecessary risk and cost.

### 2. Authentication Strategy: ROLE SEPARATION

* **Admin/Editor/Author**: Must use **Email + Password + 2FA**. (No OAuth allowed for security/audit).
* **Public Readers**: May use **OAuth (Google)** or Email.

---

## 📅 Roadmap Overview

| Phase | Focus Area | Priority | Key Deliverables |
| --- | --- | --- | --- |
| **Phase 1** | **Security & QA Foundation** | 🔴 **CRITICAL** | Automated Tests (70%), CI/CD, 2FA, Rate Limiting. |
| **Phase 2** | **Performance & Frontend** | 🔴 **HIGH** | Full-Text Search, Image Opt, Design System, Mobile Resp. |
| **Phase 3** | **Polish & SEO** | 🟡 **MEDIUM** | SEO Schema, Analytics, Sitemap, Layout Polish. |
| **Phase 4** | **Engagement (Optional)** | 🟢 **LOW** | User OAuth, Comments, Newsletter. |

---

## 🚀 Phase 1: Security & Quality Assurance (Foundation)

**Objective**: Establish a stable, secure, and testable codebase before adding new features.

### 1.1 Automated Testing Implementation

* **Goal**: Achieve 70% code coverage.
* **Tool**: **PestPHP**.
* **Tasks**:
1. **Unit Tests**: Create tests for `Article`, `Category`, and `User` models to verify relationships and scopes.
2. **Feature Tests**:
* Verify Admin can create/edit articles.
* Verify Public cannot access Admin routes.
* Verify Search returns results.


3. **Policy Tests**: Ensure `Editor` cannot delete users, only `Admin` can.



### 1.2 Security Hardening

* **Rate Limiting**:
* File: `bootstrap/app.php` or `routes/web.php`.
* Action: Apply `throttle:60,1` to global routes. Apply `throttle:5,1` to Login.


* **2FA (Admin Only)**:
* Package: `jeffgreco13/filament-breezy` or Filament native.
* Config: Enforce 2FA for `admin` and `editor` roles.


* **SQL Injection Audit**:
* Action: Grep codebase for `DB::raw`. Ensure bindings are used (e.g., `whereRaw('age > ?', [18])`).



### 1.3 CI/CD Pipeline

* **Platform**: GitHub Actions.
* **File**: `.github/workflows/laravel.yml`.
* **Steps**:
1. Checkout code.
2. Setup PHP 8.4.
3. Install Dependencies (`composer install -q --no-ansi --no-interaction`).
4. Run Tests (`php artisan test`).
5. Run Static Analysis (`./vendor/bin/pint --test`).



---

## ⚡ Phase 2: Performance & Frontend Core

**Objective**: Speed up the application and standardize the visual language.

### 2.1 Advanced Search Upgrade

* **Current Issue**: `LIKE %...%` is too slow.
* **Solution**: MySQL Full-Text Index.
* **Implementation**:
```php
// Migration
Schema::table('articles', function (Blueprint $table) {
    $table->fullText(['title', 'content']);
});

// Model Scope
public function scopeSearch($query, $term) {
    $query->whereRaw('MATCH(title, content) AGAINST(? IN BOOLEAN MODE)', [$term]);
}

```



### 2.2 Image Optimization

* **Library**: `intervention/image`.
* **Logic**:
* Trigger: On `Article` save/update.
* Action: Resize to max-width `1200px`.
* Format: Convert to `WebP` (Quality: 80).
* Storage: Save to `public/storage/articles`.



### 2.3 Frontend Optimization (Design Core)

* **Context**: Tailwind CSS 4.
* **Tasks**:
1. **Typography**: Define `font-sans` (Inter) and `font-serif` (Merriweather) in CSS variables.
2. **Layouts**: Refactor `layouts/app.blade.php` to use Semantic HTML (`<header>`, `<main>`, `<footer>`).
3. **Mobile**: Ensure the Navbar is responsive (hamburger menu) and Grid layouts collapse to 1 column on mobile.



---

## 🎨 Phase 3: SEO & Polish

**Objective**: Make the site visible to search engines.

### 3.1 SEO & Meta Data

* **Dynamic Meta Tags**:
* Use `@stack('meta')` in the head.
* Inject `og:title`, `og:image`, and `twitter:card` in the Article Show view.


* **Sitemap**:
* Route: `/sitemap.xml`.
* Controller: Generate XML listing all *Published* articles.


* **Schema.org**:
* Component: `x-seo.article-schema`.
* Output: JSON-LD script tag with `headline`, `image`, `datePublished`.



### 3.2 Analytics

* **Tool**: Google Analytics 4 (GA4).
* **Implementation**: Add the GA4 tracking script to `layouts/app.blade.php` inside the `<head>` tag.

---

## 💬 Phase 4: User Engagement (Optional)

**Objective**: Allow readers to interact. **Only start if Phase 1-3 are 100% done.**

### 4.1 Public User OAuth (Readers Only)

* **Library**: `laravel/socialite`.
* **Provider**: Google.
* **Database**: Add `google_id` (string, nullable) to `users` table.
* **Security Constraint**:
* If a user logs in via Google, their role **MUST** default to `reader`.
* Add Middleware check: If `user->provider == 'google'`, deny access to `/admin`.



### 4.2 Comment System

* **DB Schema**: `comments` table (`id`, `user_id`, `article_id`, `body`, `is_approved`).
* **Admin**: Create a Filament Resource for Comments to allow Approving/Rejecting.
* **Frontend**: Simple form at the bottom of the Article Show page.

### 4.3 Email Notifications

* **Queue**: Configure `QUEUE_CONNECTION=database` or `redis`.
* **Triggers**:
* Send email to Admin when a new Comment is posted.
* Send email to User when their Comment is replied to.



---

## 📝 Definition of Done (DoD)

For any task in this guideline to be marked as "Complete":

1. **Green Tests**: `php artisan test` returns `PASS` with no failures.
2. **Linted Code**: `php artisan pint` has cleaned the code style.
3. **No N+1 Queries**: Telescope confirms no N+1 query issues on the affected pages.
4. **Mobile Verified**: The feature looks correct on a 375px wide viewport.
5. **Secure**: No raw SQL injection vulnerabilities and no exposed API keys.