# 📘 Development Guideline: Kabar Jogja CMS (Phase 2)

**Document Version**: 2.0  
**Target**: AI Development Agent & Engineering Team  
**Context**: Post-MVP development roadmap for Laravel 12 + Filament CMS  
**Author**: Development Team  
**Last Updated**: February 2026

## 🛠 Technology Stack Context

* **Framework**: Laravel 12.x
* **Language**: PHP 8.4
* **Admin Panel**: Filament 4.x
* **Frontend**: Blade + Tailwind CSS 4 + Vite
* **Database**: MySQL 8.0
* **Testing**: PestPHP (preferred) or PHPUnit
* **CI/CD**: GitHub Actions

---

## 📅 Roadmap Overview (CORRECTED)

| Phase | Focus Area | Duration | Key Deliverables |
| --- | --- | --- | --- |
| **Phase 1** | **Security & QA Foundation** | Week 1-4 | Automated Tests (70%+), CI/CD, Rate Limiting, **2FA for Admin/Editor**, Security Audit |
| **Phase 2** | **Performance & Optimization** | Week 5-8 | Full-Text Search, Image Optimization, CDN Integration, Lazy Loading |
| **Phase 3** | **Core Enhancements** | Week 9-12 | Frontend Polish, SEO Improvements, Analytics Integration, Sitemap |
| **Phase 4** | **Optional User Engagement** | Week 13-16 | **OAuth for Readers**, Comment System, Newsletter, Email Notifications |

**⚠️ CRITICAL DISTINCTION**:
- **Admin/Editor/Author** = Email + Password + 2FA (Phase 1)
- **Public Readers** = OAuth (Google/Facebook) (Phase 4 - Optional)

---

## ⚠️ CRITICAL: Database Strategy

### DO NOT Migrate Database

```diff
- ❌ DO NOT: Migrate to Firebase/Supabase/PostgreSQL
+ ✅ DO: Keep MySQL 8.0 and add OAuth columns as needed
```

**Why Keep MySQL**:

| Aspect | Current (MySQL 8.0) | Firebase | Supabase |
|--------|---------------------|----------|----------|
| **Data Model** | ✅ Relational (perfect for CMS) | ❌ NoSQL (not ideal) | ✅ Relational |
| **Eloquent ORM** | ✅ Native support | ❌ Need SDK | ⚠️ Need adapter |
| **Filament Compatible** | ✅ Perfect | ❌ Not supported | ⚠️ Limited |
| **Migration Effort** | 0 days | 2-4 weeks | 1-2 weeks |
| **Risk** | None | High | Medium |
| **Cost** | $30/mo | $25/mo + egress | $25/mo |

**For OAuth Implementation**:
```php
// Simply add columns to existing users table
Schema::table('users', function (Blueprint $table) {
    $table->string('google_id')->nullable()->unique();
    $table->string('facebook_id')->nullable()->unique();
    $table->string('avatar')->nullable();
    $table->string('provider')->nullable(); // 'google', 'facebook', 'email'
});
// NO separate social_identities table needed!
```

---

## 🚀 Phase 1: Security & Quality Assurance (Critical Priority)

**Objective**: Establish a stable, secure, and testable codebase before adding new features.

### 1.1 Automated Testing Implementation

* **Goal**: Achieve 70% code coverage focusing on critical paths.
* **Tool**: PestPHP (recommended for syntax simplicity) or PHPUnit.
* **Scope**:
* **Unit Tests**: Test Models (`Article`, `Category`, `User`) and Policies.
* **Feature Tests**: Test HTTP endpoints, Form submissions, and Authentication flows.
* **RBAC Tests**: Verify `Admin` vs `Editor` vs `Author` permissions.


* **Agent Instruction**:
* Generate test files in `tests/Feature` and `tests/Unit`.
* Ensure `php artisan test` passes with green status.



### 1.2 Security Hardening

* **Rate Limiting**:
* **Action**: Apply `throttle:60,1` middleware to public routes (Search, Comments).
* **Action**: Apply stricter throttling to Login/Register routes.


* **2FA (Two-Factor Authentication)**:
* **Action**: Implement 2FA for Admin Panel users (Filament).
* **Library**: Use `jeffgreco13/filament-breezy` or native Filament 2FA plugin.


* **Content Security Policy (CSP)**:
* **Action**: Configure headers to prevent XSS. Use `spatie/laravel-csp`.


* **SQL Injection Audit**:
* **Action**: Review all raw queries (`DB::raw`, `whereRaw`). Ensure all user inputs are parameterized.



### 1.3 CI/CD Pipeline

* **Goal**: Automate testing and deployment preparation.
* **Tool**: GitHub Actions.
* **Workflow**:
* Trigger on `push` to `main` and `develop`.
* Steps: Checkout Code -> Setup PHP 8.4 -> Install Dependencies -> Run Tests -> Run Pint (Linter).
* **Agent Instruction**: Create `.github/workflows/laravel.yml`.



---

## ⚡ Phase 2: Performance & Optimization

**Objective**: Speed up the application and improve discovery.

**Duration**: 4 weeks (Week 5-8)  
**Priority**: 🔴 **HIGH** - Critical for user experience and SEO

---

### 2.1 Advanced Search Upgrade


---



---

### 2.4 Frontend Optimization (Design Core)

**Goal**: Standardize UI using the new design system.

**Implementation**:
- Refactor Blade Layouts (`layouts/app.blade.php`)
- Ensure Tailwind CSS 4 configuration is optimized (JIT)
- Standardize Typography, Color Palette, and Spacing
- Ensure Mobile Responsiveness for all public pages



---

**Phase 2 Deliverables**:
```
□ Comment system fully functional
□ Comment moderation in Filament admin
□ Email notifications working (queued)
□ Newsletter subscription implemented
□ Frontend layouts standardized
□ Mobile responsiveness verified
□ All features tested (70%+ coverage maintained)
```

---

## 🎨 Phase 3: Core Enhancements

**Objective**: Polish the application and improve discoverability.

**Duration**: 4 weeks (Week 9-12)  
**Priority**: 🔴 **HIGH** - Critical for growth and SEO

---

### 3.1 Frontend Polish & Standardization

**Goal**: Consistent, professional UI across all pages.

**Implementation**:

#### Blade Layout Refactoring
```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Kabar Jogja - Berita Terkini')">
    
    {{-- SEO Meta Tags --}}
    @stack('meta')
    
    <title>@yield('title', config('app.name'))</title>
    
    {{-- Preload critical assets --}}
    <link rel="preload" href="{{ asset('css/app.css') }}" as="style">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    @include('partials.header')
    
    <main class="min-h-screen">
        @yield('content')
    </main>
    
    @include('partials.footer')
</body>
</html>
```

#### Design System Variables
```css
/* resources/css/app.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  :root {
    /* Color Palette */
    --color-primary: 239 68 68; /* red-500 */
    --color-secondary: 107 114 128; /* gray-500 */
    
    /* Typography */
    --font-sans: 'Inter', system-ui, sans-serif;
    --font-heading: 'Poppins', sans-serif;
  }
}
```

**Tasks**:
- ✅ Standardize typography (font sizes, weights, line heights)
- ✅ Consistent color palette across all pages
- ✅ Mobile-first responsive design
- ✅ Dark mode support (optional)
- ✅ Accessibility improvements (ARIA labels, keyboard navigation)

---

### 3.2 SEO Improvements

**Goal**: Improve search engine visibility and organic traffic.

**Implementation**:

#### 1. Dynamic Meta Tags
```blade
{{-- resources/views/articles/show.blade.php --}}
@section('meta')
    <meta property="og:title" content="{{ $article->title }}">
    <meta property="og:description" content="{{ $article->summary }}">
    <meta property="og:image" content="{{ $article->image_url }}">
    <meta property="og:type" content="article">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article->title }}">
@endsection
```

#### 2. XML Sitemap Generator
```php
// routes/web.php
Route::get('sitemap.xml', [SitemapController::class, 'index']);

// app/Http/Controllers/SitemapController.php
public function index()
{
    $articles = Article::where('status', 'published')
        ->orderBy('updated_at', 'desc')
        ->get();
        
    return response()->view('sitemap', compact('articles'))
        ->header('Content-Type', 'text/xml');
}
```

#### 3. Schema.org Structured Data
```blade
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "{{ $article->title }}",
  "datePublished": "{{ $article->published_at->toIso8601String() }}"
}
</script>
```

---

### 3.3 Analytics Integration

**Goal**: Track user behavior and measure success metrics.

**Tools**: Google Analytics 4 (free)

**Implementation**:
```blade
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

**Phase 3 Deliverables**:
```
☑ Frontend design system implemented
☑ All pages mobile-responsive
☑ Open Graph & Twitter Cards working
☑ XML Sitemap auto-generated
☑ Schema.org structured data on articles
☑ Google Analytics 4 integrated
☑ Lighthouse SEO Score > 90
☑ Tests maintained at 70%+ coverage
```

---

## 💬 Phase 4: Optional User Engagement Features

**Objective**: Enable user interaction and community building.

**Duration**: 4 weeks (Week 13-16)  
**Priority**: 🟡 **MEDIUM/LOW** - Optional features to improve engagement

**⚠️ IMPORTANT**: These features are OPTIONAL. Implement only if:
- Phases 1-3 are 100% complete
- Tests are passing at 70%+ coverage
- Performance metrics are met
- Team has bandwidth

---

### 4.1 Comment System Implementation

```blade
{{-- OAuth Buttons --}}
<div class="space-y-3">
    <a href="{{ route('social.redirect', 'google') }}" 
       class="flex items-center justify-center w-full px-4 py-3 border rounded-lg hover:bg-gray-50">
        {{-- Google Icon SVG --}}
        Continue with Google
    </a>
    
    <a href="{{ route('social.redirect', 'facebook') }}"
       class="flex items-center justify-center w-full px-4 py-3 bg-blue-600 text-white rounded-lg">
        {{-- Facebook Icon SVG --}}
        Continue with Facebook
    </a>
</div>

<div class="text-center text-sm text-gray-500 my-4">Or use email</div>

{{-- Email/Password Login (for existing users) --}}
<form method="POST" action="{{ route('login') }}">
    @csrf
    {{-- email & password fields --}}
</form>
```

**Phase 4 Deliverables** (ALL OPTIONAL):
```
☐ Comment system implemented (if needed)
☐ Comment moderation working in Filament
☐ Email notifications configured (if SMTP ready)
☐ Newsletter subscription working (if email ready)
☐ Google OAuth implemented (if user demand exists)
☐ Facebook OAuth working (optional)
☐ OAuth users CANNOT access admin panel
☐ Tests for all features (70%+ coverage maintained)
```

**⚠️ REPEAT**: Only implement Phase 4 if Phases 1-3 are 100% complete and stable.

---

## 💬 Phase 4: Optional User Engagement Features

**Objective**: Enable user interaction and community building.

**Duration**: 4 weeks (Week 13-16)  
**Priority**: 🟡 **MEDIUM/LOW** - Optional features to improve engagement

**⚠️ IMPORTANT**: These features are OPTIONAL. Implement only if:
- Phases 1-3 are 100% complete
- Tests are passing at 70%+ coverage
- Performance metrics are met
- Team has bandwidth

---

### 4.1 Comment System Implementation

**Goal**: Allow readers to comment on articles.

**Why Optional**: Comments require moderation effort and can be added later.

**Implementation**:

#### Database Migration
```php
// database/migrations/xxxx_create_comments_table.php
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
    
    // Guest comment support
    $table->string('author_name')->nullable();
    $table->string('author_email')->nullable();
    
    $table->text('content');
    $table->enum('status', ['pending', 'approved', 'spam'])->default('pending');
    
    // Threading support (optional)
    $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade');
    
    $table->timestamps();
    
    // Indexes for performance
    $table->index(['article_id', 'status']);
});
```

**Features**:
- ✅ Guest comments (name + email required)
- ✅ Authenticated user comments (auto-fill from profile)
- ✅ Comment moderation in Filament admin
- ✅ Spam filtering (optional: Akismet integration)
- ✅ Reply/threading support

---

### 4.2 Email Notification System

**Goal**: Send transactional emails for important events.

**Why Optional**: Email requires SMTP setup and ongoing maintenance.

**Queue**: Redis driver for async processing.

**Implementation**:

#### Mail Configuration
```bash
# .env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@kabarjogja.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@kabarjogja.com
MAIL_FROM_NAME="${APP_NAME}"

QUEUE_CONNECTION=redis
```

#### Create Notifications
```php
php artisan make:notification ArticlePublished
php artisan make:notification CommentApproved
php artisan make:notification NewsletterDigest
```

**Email Types**:
1. **ArticlePublished** - Notify subscribers when new article posted
2. **CommentApproved** - Notify commenter when approved
3. **NewsletterDigest** - Weekly digest for subscribers
4. **WelcomeUser** - Welcome email for new registrations (if OAuth enabled)

---

### 4.3 Newsletter Subscription

**Goal**: Build mailing list for recurring traffic.

**Implementation**:
```php
// Migration
Schema::create('newsletter_subscriptions', function (Blueprint $table) {
    $table->id();
    $table->string('email')->unique();
    $table->string('name')->nullable();
    $table->boolean('subscribed')->default(true);
    $table->timestamp('email_verified_at')->nullable();
    $table->string('verification_token')->nullable();
    $table->timestamps();
});
```

---

### 4.4 Public User OAuth (Most Optional)

**Goal**: Enable OAuth login for PUBLIC readers (NOT admin).

**Why Most Optional**: OAuth is convenient but not essential. Can be added in 2027.

**⚠️ IMPORTANT DISTINCTION**:

| User Type | Auth Method | Purpose | Phase |
|-----------|-------------|---------|-------|
| **Admin/Editor/Author** | Email + Password + 2FA | Full CMS access | ✅ Phase 1 (Required) |
| **Public Readers** | OAuth (Google/Facebook) | Comment, Bookmark, Profile | 🟡 Phase 4 (Most Optional) |

#### Why OAuth for Public Users Only?

**Admin/Editor/Author** (Internal team):
- ❌ **NO OAuth** - Security risk if Google/Facebook down
- ✅ **Email + Password + 2FA** - Full control, audit trail, offline access
- ✅ Manually created by super admin
- ✅ Cannot self-register

**Public Readers** (Community):
- ✅ **OAuth Recommended** - Better UX, no password to remember
- ✅ Self-registration allowed
- ✅ Can also use email/password (backup option)
- ✅ Default role: 'reader' (no admin access)

---

#### OAuth Implementation with Laravel Socialite

**Library**: Laravel Socialite (official Laravel package)

**Installation**:
```bash
composer require laravel/socialite
```

**Providers to Support**:
1. ✅ **Google** (highest priority - most popular)
2. ✅ **Facebook** (optional - local audience)
3. ⚠️ **Twitter/X** (optional - low usage in Indonesia)

---

#### Database Migration (Add OAuth Columns)

**⚠️ NO separate `social_identities` table needed!**

Simply add columns to existing `users` table:

```php
// database/migrations/xxxx_add_oauth_columns_to_users_table.php
Schema::table('users', function (Blueprint $table) {
    // OAuth provider IDs
    $table->string('google_id')->nullable()->unique();
    $table->string('facebook_id')->nullable()->unique();
    
    // Provider info
    $table->string('avatar')->nullable();
    $table->string('provider')->nullable(); // 'google', 'facebook', 'email'
    
    // Email verification (OAuth users auto-verified)
    $table->timestamp('email_verified_at')->nullable();
});
```

**Why no separate table?**
- Simple use case: one user = one OAuth provider
- Easier queries and relationships
- Less complexity for this scale

---

#### OAuth Security: Prevent Admin Access

**CRITICAL**: OAuth users can ONLY be readers, never admin/editor/author.

```php
// app/Http/Controllers/Auth/SocialAuthController.php
public function handleProviderCallback(string $provider)
{
    $socialUser = Socialite::driver($provider)->user();
    
    $user = User::where('email', $socialUser->getEmail())->first();
    
    if ($user) {
        // Update OAuth info
        $user->update([
            $provider . '_id' => $socialUser->getId(),
            'avatar' => $socialUser->getAvatar(),
        ]);
    } else {
        // Create new user
        $user = User::create([
            'name' => $socialUser->getName(),
            'email' => $socialUser->getEmail(),
            $provider . '_id' => $socialUser->getId(),
            'role' => 'reader', // ⚠️ CRITICAL: Default to 'reader'!
            'email_verified_at' => now(),
        ]);
    }
    
    Auth::login($user);
    return redirect('/');  
}
```

**Admin Panel Protection**:
```php
// Prevent OAuth users from accessing admin
// app/Filament/Pages/Auth/Login.php
public function authenticate()
{
    $user = parent::authenticate();
    
    // Block OAuth users from admin panel
    if ($user->provider && in_array($user->role, ['admin', 'editor', 'author'])) {
        Auth::logout();
        throw new Exception('Admin accounts cannot use OAuth login.');
    }
    
    return $user;
}
```

---

#### Frontend Login UI (for OAuth)

```blade
{{-- OAuth Buttons --}}
<div class="space-y-3">
    <a href="{{ route('social.redirect', 'google') }}" 
       class="flex items-center justify-center w-full px-4 py-3 border rounded-lg hover:bg-gray-50">
        Continue with Google
    </a>
    
    <a href="{{ route('social.redirect', 'facebook') }}"
       class="flex items-center justify-center w-full px-4 py-3 bg-blue-600 text-white rounded-lg">
        Continue with Facebook
    </a>
</div>

<div class="text-center text-sm text-gray-500 my-4">Or use email</div>

{{-- Email/Password Login (for existing users) --}}
<form method="POST" action="{{ route('login') }}">
    @csrf
    {{-- email & password fields --}}
</form>
```

**Phase 4 Deliverables** (ALL OPTIONAL):
```
☐ Comment system implemented (if needed)
☐ Comment moderation working in Filament
☐ Email notifications configured (if SMTP ready)
☐ Newsletter subscription working (if email ready)
☐ Google OAuth implemented (if user demand exists)
☐ Facebook OAuth working (optional)
☐ OAuth users CANNOT access admin panel
☐ Tests for all features (70%+ coverage maintained)
```

**⚠️ REPEAT**: Only implement Phase 4 if Phases 1-3 are 100% complete and stable.

---

### 2.2 Image Optimization

**Goal**: Reduce payload size automatically.

**Library**: `intervention/image`

**Installation**:
```bash
composer require intervention/image
```

**Implementation**:
```php
// app/Services/ImageOptimizationService.php
use Intervention\Image\ImageManager;

public function optimize(UploadedFile $image): array
{
    $manager = ImageManager::gd();
    
    // Load image
    $img = $manager->read($image->getRealPath());
    
    // Resize if too large
    if ($img->width() > 1920) {
        $img->scale(width: 1920);
    }
    
    // Generate variants
    $variants = [
        'original' => $img->toWebp(quality: 85),
        'large' => $img->scale(width: 1024)->toWebp(quality: 85),
        'medium' => $img->scale(width: 768)->toWebp(quality: 80),
        'thumb' => $img->scale(width: 300)->toWebp(quality: 75),
    ];
    
    // Save to storage
    foreach ($variants as $size => $webp) {
        Storage::put("images/{$size}/{$filename}", $webp);
    }
    
    return $variants;
}
```

**Features**:
- ✅ Auto-resize to max width (1920px)
- ✅ Convert to **WebP** format (25-35% smaller than JPEG)
- ✅ Generate 4 sizes (original, large, medium, thumb)
- ✅ Progressive quality (85% → 75% for thumbnails)
- ✅ Lazy loading attribute on `<img>` tags

**Result**: 40-60% reduction in image payload.

---

### 2.3 CDN Integration

**Goal**: Serve static assets from edge locations.

**Provider**: Cloudflare (free tier available)

**Configuration**:
```bash
# .env
ASSET_URL=https://cdn.kabarjogja.com
CDN_URL=https://cdn.kabarjogja.com
```

**Setup Steps**:
1. Create Cloudflare account
2. Add domain to Cloudflare DNS
3. Enable CDN caching rules:
   - Cache images: 1 month
   - Cache CSS/JS: 1 week
   - Cache HTML: 5 minutes
4. Enable Brotli compression
5. Enable Auto Minify (CSS, JS, HTML)

**Blade Helper**:
```php
// Use CDN for assets
<img src="{{ asset('images/article.webp') }}" loading="lazy" />
// Outputs: https://cdn.kabarjogja.com/images/article.webp
```

---

### 2.4 Lazy Loading Implementation

**Goal**: Load images only when visible in viewport.

**Implementation**:
```blade
{{-- Native browser lazy loading --}}
<img src="{{ $article->image_url }}" 
     loading="lazy" 
     decoding="async"
     alt="{{ $article->title }}">

{{-- Responsive images with srcset --}}
<img srcset="{{ asset('images/thumb/' . $article->image) }} 300w,
             {{ asset('images/medium/' . $article->image) }} 768w,
             {{ asset('images/large/' . $article->image) }} 1024w"
     sizes="(max-width: 768px) 100vw, 768px"
     src="{{ asset('images/large/' . $article->image) }}"
     loading="lazy"
     alt="{{ $article->title }}">
```

**Result**: First Contentful Paint improves by 30-40%.

**Phase 2 Deliverables**:
```
☑ MySQL Full-Text search implemented
☑ Search response time < 100ms
☑ Image optimization service working
☑ All uploads auto-converted to WebP
☑ 4 image sizes generated automatically
☑ CDN integrated and tested
☑ Lazy loading on all images
☑ Page load time < 1 second
☑ Lighthouse Performance Score > 90
☑ Tests maintained at 70%+ coverage
```

---

### 4.3 CDN Integration (Optional)

**Goal**: Serve assets from edge locations.

**Provider**: Cloudflare (free tier available)

**Configuration**:
```bash
# .env
ASSET_URL=https://cdn.kabarjogja.com
```





---

## 📝 Definition of Done (DoD) for AI Agent

For a task to be considered **COMPLETE**, the Agent must ensure:

1. ✅ **Code compiles** without syntax errors
2. ✅ **Tests pass**: Corresponding automated tests are green (70%+ coverage maintained)
3. ✅ **No regression**: Existing features still work
4. ✅ **Documented**: Code is commented, and major changes noted in `CHANGELOG.md`
5. ✅ **Security checked**: No new vulnerabilities introduced
6. ✅ **Performance verified**: No significant performance degradation
7. ✅ **Code style**: Passes Laravel Pint linter
8. ✅ **Reviewed**: PR approved (if working with team)

---

## ⚠️ Critical Warnings

### 1. DO NOT Migrate Database
```
❌ DO NOT: Migrate to Firebase/Supabase/PostgreSQL
✅ DO: Keep MySQL 8.0 and add columns as needed

Why:
- Current schema perfectly optimized for CMS
- Migration = 2-4 weeks effort + high risk
- MySQL 8.0 has all needed features
- Eloquent ORM + Filament = native MySQL support
```

### 2. DO NOT Use OAuth for Admin
```
❌ DO NOT: Implement OAuth login for Admin/Editor/Author
✅ DO: Use Email + Password + 2FA for internal team

Why:
- Admin accounts = manually created, not self-registered
- OAuth = external dependency (Google down = cannot login)
- 2FA provides superior security for privileged accounts
- Audit trail clearer with email-based auth
```

### 3. DO NOT Skip Testing
```
❌ DO NOT: Add features without tests
✅ DO: Write tests BEFORE merging to main

Why:
- No tests = regression bugs guaranteed
- 70% coverage = minimum for production stability
- CI/CD catches bugs before deployment
- Refactoring impossible without test safety net
```

---