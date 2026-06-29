# Next Developer Handoff: Multi-Language Filament Dashboard

**Date:** 2026-06-29  
**Status:** In Progress (60% complete)  
**Feature:** Per-user language switching (English / Bahasa Indonesia) for Filament admin dashboard.

---

## Current State

### ✅ COMPLETED

#### 1. Database & User Model
- **Migration:** `database/migrations/2026_04_04_000141_add_locale_to_users_table.php`
  - Added `locale` column (varchar(5), default 'en') to `users` table.
  - Run with: `docker exec magang-server-app php artisan migrate --force`

- **User Model:** `app/Models/User.php`
  - Added `'locale'` to `$fillable` array.
  - Added cast: `'locale' => 'string'`.

#### 2. Middleware & Routing
- **Middleware:** `app/Http/Middleware/SetUserLocale.php`
  - Reads `auth()->user()->locale` on each request.
  - Sets app locale via `App::setLocale()`.
  - Enables automatic Filament UI translation switching.

- **Middleware Registration:** `bootstrap/app.php`
  - Registered `'locale'` alias.

- **Filament Admin Panel:** `app/Providers/Filament/AdminPanelProvider.php`
  - Added `SetUserLocale::class` to middleware stack (line 129).
  - Registered locale switch route in `boot()` method (lines 32-36).
  - Registered topbar render hooks for language switcher (lines 38-47).

- **Web Routes:** `routes/web.php`
  - All routes wrapped with `locale` middleware.
  - Route: `POST /admin/locale/switch` → `LocaleController@switch` (name: `filament.admin.locale.switch`).

#### 3. Language Switcher UI
- **Topbar Component:** `resources/views/filament/admin/topbar/language-switcher.blade.php`
  - Dropdown with EN/ID toggle + checkmark on current language.
  - Form POSTs to `route('filament.admin.locale.switch')`.
  - Shows globe icon in topbar.

- **Controller:** `app/Http/Controllers/LocaleController.php`
  - `switch()` method: validates locale, updates `auth()->user()->locale`, flashes success message, redirects back.

#### 4. Translation Files (Base Structure)
- **English:** `lang/en/messages.php` (110+ keys)
- **Indonesian:** `lang/id/messages.php` (110+ keys)

Keys include:
- Common UI: `save`, `cancel`, `delete`, `edit`, `create`, `search`, `filter`, `actions`, `status`, `date`, `name`, `email`, `role`, `language`.
- Articles: `articles`, `title`, `content`, `category`, `tag`, `author`, `published_at`, `draft`, `published`, `submitted`, `revision_requested`, `approved`, `archived`.
- Workflow: `workflow`, `submit`, `review`, `approve`, `reject`, `request_revision`, `revision_notes`, `final_review`.
- Users: `users`, `admin`, `editor`, `writer`.
- Dashboard Widgets: `total_articles`, `published_articles`, `draft_articles`, `categories`, `total_users`, `todays_articles`, `views`, `latest_articles`, `not_published`.
- Workflow Queues: `writer_queue`, `writer_queue_desc`, `supervisor_queue`, `supervisor_queue_desc`, `redaktur_queue`, `redaktur_queue_desc`.

#### 5. Dashboard Widgets (Partially Translated)
All widget strings now use `__('key')` helpers:
- `app/Filament/Widgets/StatsOverviewWidget.php` ✅
- `app/Filament/Widgets/ArticlesChartWidget.php` ✅
- `app/Filament/Widgets/LatestArticlesWidget.php` ✅
- `app/Filament/Widgets/WriterWorkflowWidget.php` ✅
- `app/Filament/Widgets/SupervisorWorkflowWidget.php` ✅
- `app/Filament/Widgets/RedakturWorkflowWidget.php` ✅

---

### ⚠️ IN PROGRESS (40% remaining)

#### 1. Articles Resource (Create/Edit/List Pages)
**Files to update:**
- `app/Filament/Resources/Articles/Schemas/ArticleForm.php`
  - Lines 17-182: Replace hardcoded labels like `'Workflow Status'` → `__('workflow_status')`, `'Revision Notes'` → `__('revision_notes')`, `'Title'` → `__('title')`, `'Excerpt'` → `__('excerpt')`, `'Content'` → `__('content')`, `'Featured Image'` → `__('featured_image')`, `'Category'` → `__('category')`, `'Author'` → `__('author')`, `'Publish Date'` → `__('published_at')`, `'Featured Article'` → `__('featured_article')`, etc.
  - Add missing keys to `lang/en/messages.php` and `lang/id/messages.php`.

- `app/Filament/Resources/Articles/Pages/CreateArticle.php`
  - Update page title, heading, subtitle if present.

- `app/Filament/Resources/Articles/Pages/EditArticle.php`
  - Update page title, heading, subtitle if present.

- `app/Filament/Resources/Articles/Pages/ListArticles.php`
  - Update page title, heading, subtitle if present.

- `app/Filament/Resources/Articles/Tables/ArticlesTable.php`
  - Replace all `->label('…')` with `__('…')` (e.g., `'Title'` → `__('title')`, `'Category'` → `__('category')`, `'Status'` → `__('status')`, `'Views'` → `__('views')`, `'Author'` → `__('author')`, `'Published At'` → `__('published_at')`).
  - Update heading/description if present.
  - Action buttons: `'Edit'` → `__('edit')`, `'Delete'` → `__('delete')`, `'View'` → `__('view')`.

- `app/Filament/Resources/Articles/ArticleResource.php`
  - Update resource title, navigation label, plural/singular labels.

#### 2. Users Resource (Create/Edit/List Pages)
**Files to update:**
- `app/Filament/Resources/Users/Schemas/UserForm.php`
  - Replace hardcoded labels: `'Name'` → `__('name')`, `'Email'` → `__('email')`, `'Role'` → `__('role')`, `'Password'` → `__('password')`, `'Confirm Password'` → `__('confirm_password')`, etc.
  - Add missing keys to translation files.

- `app/Filament/Resources/Users/Pages/CreateUser.php`
  - Update page title, heading, subtitle.

- `app/Filament/Resources/Users/Pages/EditUser.php`
  - Update page title, heading, subtitle.

- `app/Filament/Resources/Users/Pages/ListUsers.php`
  - Update page title, heading, subtitle.

- `app/Filament/Resources/Users/Tables/UsersTable.php`
  - Replace column labels: `'Name'` → `__('name')`, `'Email'` → `__('email')`, `'Role'` → `__('role')`, `'Created At'` → `__('date')`, etc.
  - Update heading/description if present.
  - Action buttons.

- `app/Filament/Resources/Users/UserResource.php`
  - Update resource title, navigation label, plural/singular labels.

#### 3. Other Resources (Categories, Tags, Ads)
**Optional but recommended for consistency:**
- Apply same pattern to `CategoryResource`, `TagResource`, `AdResource` and their respective forms/tables.

---

## Translation Key Reference

### How to Use Translation Keys

**Pattern:** All UI-visible hardcoded strings should be wrapped in `__('key')` function call.

**Examples:**

```php
// ❌ BEFORE
Stat::make('Total Articles', $totalArticles)
    ->description('All articles in the system')

// ✅ AFTER
Stat::make(__('total_articles'), $totalArticles)
    ->description(__('all_articles_system'))
```

```php
// ❌ BEFORE
TextInput::make('title')
    ->label('Title')
    ->placeholder('Enter article title...')

// ✅ AFTER
TextInput::make('title')
    ->label(__('title'))
    ->placeholder(__('placeholder_article_title'))
```

### Adding New Translation Keys

1. Identify the hardcoded string.
2. Create a key name (lowercase, underscore-separated, descriptive).
3. Add to both `lang/en/messages.php` and `lang/id/messages.php`.

**Example:**
```php
// lang/en/messages.php
'featured_image' => 'Featured Image',
'placeholder_article_title' => 'Enter article title...',

// lang/id/messages.php
'featured_image' => 'Gambar Unggulan',
'placeholder_article_title' => 'Masukkan judul artikel...',
```

---

## Current Translation Files

### `lang/en/messages.php`
**Contains 110+ keys for:**
- Common actions & UI: save, cancel, delete, edit, create, search, filter, actions, status, date, name, email, role, language, login, logout, password, etc.
- Articles: articles, article, title, content, category, tag, author, published_at, draft, published, submitted, revision_requested, approved, archived.
- Workflow: workflow, submit, review, approve, reject, request_revision, revision_notes, final_review, revised.
- Users: users, user, admin, editor, writer.
- Messages: saved_successfully, deleted_successfully, error_occurred, profile_updated_successfully, etc.
- Dashboard Widgets: total_articles, published_articles, draft_articles, categories, total_users, todays_articles, views, latest_articles, not_published, writer_queue, writer_queue_desc, supervisor_queue, supervisor_queue_desc, redaktur_queue, redaktur_queue_desc.

### `lang/id/messages.php`
**Same structure as English, with Bahasa Indonesia translations.**

---

## Testing the Implementation

### Prerequisites
- Container is running: `docker ps | grep magang-server-app` (status: unhealthy is OK, app is functional).
- DB migrations applied: `docker exec magang-server-app php artisan migrate:status | grep locale`.

### Steps
1. **Clear caches:**
   ```bash
   docker exec magang-server-app php artisan config:cache
   docker exec magang-server-app php artisan route:cache
   docker exec magang-server-app php artisan view:clear
   ```

2. **Login to Filament admin:**
   - URL: `http://100.89.251.20:8087/admin`
   - Credentials:
     - Admin: `admin@rbtv.com` / `admin123`
     - Editor: `editor-fairul@rbtv.com` / `Editor123`
     - Writer: `writer-fairul@rbtv.com` / `Writer123`

3. **Test language switcher:**
   - Top-right corner: should show globe icon.
   - Click → dropdown with "EN" / "ID" options.
   - Select "ID" → page reloads in Bahasa Indonesia.
   - Select "EN" → page reloads in English.
   - Check that dashboard widgets, article/user pages, buttons, labels all display in the selected language.

4. **Verify persistence:**
   - Switch to ID.
   - Refresh page → should remain in ID.
   - Log out → log back in as same user → should still be in ID.
   - Log in as different user (e.g., Editor) → should default to EN (unless that user previously set ID).

### Known Issues
- Container status shows `unhealthy` due to pre-existing Redis/Telescope issue. This does NOT affect app functionality. Do NOT run `docker compose down` (prototyping still in use).
- Filament v4.9.4 + Livewire 3.x work with translation keys transparently (no special setup needed beyond `__()` calls).

---

## Remaining Work for Next Developer

### Phase 1: Complete Articles & Users Translation (1-2 hours)
1. Open `app/Filament/Resources/Articles/Schemas/ArticleForm.php`.
2. Replace all hardcoded field labels, helper texts, placeholders with `__('key')` calls.
3. Add missing keys to `lang/en/messages.php` and `lang/id/messages.php`.
4. Repeat for `ArticlesTable.php`, `CreateArticle.php`, `EditArticle.php`, `ListArticles.php`.
5. Repeat for all Users resource files (same process).
6. Test via Filament admin: create/edit/list articles and users in both EN and ID.

**Suggested automation:** Use `execute_code` to bulk-replace hardcoded strings in form/table files. Alternatively, manual patching is fine (~30-40 small patches total).

### Phase 2: Optional – Categories, Tags, Ads Translation (30-45 min)
- Apply same pattern to remaining resources for consistency.

### Phase 3: Frontend (Homepage, Article Pages, etc.) – IF REQUIRED
- **Scope note:** Current implementation affects **Filament admin only**. Frontend/public pages are **NOT** translated.
- If frontend translation is required, create separate `lang/en/frontend.php` and `lang/id/frontend.php`, then wrap frontend Blade views with `__('key')` calls.
- **Decision:** User stated this is out of scope for now. Confirm before starting.

### Phase 4: Documentation Updates
- Update thesis document (Bab 3/4) with translation feature description and usage.
- Update Tabel 3.6 (feature list) to include "Multi-language Filament Dashboard (EN/ID)".

---

## Architecture & Design Decisions

### Why Translation Keys Instead of Hardcoded Strings?
- **Scalability:** Easy to add more languages (FR, ES, etc.) without code changes.
- **Maintenance:** All UI strings in one place (`lang/en/messages.php`, `lang/id/messages.php`).
- **User experience:** Seamless language switching without page refresh (via Filament's built-in translation support).

### Middleware Approach (`SetUserLocale`)
- Runs on every request → reads `auth()->user()->locale` → sets app locale.
- Why not session-based? Because locale is persisted in DB; this way, it survives logout/login cycles.
- Why middleware instead of trait? Middleware runs early in request lifecycle; guaranteed to set locale before Filament renders.

### Topbar Language Switcher
- Placed in `TOPBAR_END` render hook → appears top-right, near logout button.
- POST form → `LocaleController@switch` → updates DB → redirects back.
- User sees changes immediately on next page load.

### Translation Key Naming Convention
- Lowercase, underscore-separated: `total_articles`, `writer_queue_desc`.
- Grouped by feature: All article keys start with context (e.g., `article_*`, `workflow_*`).
- Descriptive: `writer_queue_desc` (not just `desc`) for clarity.

---

## Quick Checklist for Next Dev

- [ ] Read this document fully.
- [ ] Review `lang/en/messages.php` and `lang/id/messages.php` to understand key structure.
- [ ] Open `app/Filament/Resources/Articles/Schemas/ArticleForm.php` → identify hardcoded strings.
- [ ] Create/add missing translation keys.
- [ ] Replace strings with `__('key')` calls.
- [ ] Test Articles pages (list, create, edit) in EN and ID.
- [ ] Repeat for Users resource.
- [ ] Run caches: `config:cache`, `route:cache`, `view:clear`.
- [ ] Test via browser: `http://100.89.251.20:8087/admin`.
- [ ] Commit changes with message: `feat: complete multi-language translation for Articles and Users resources`.
- [ ] Update thesis document (Bab 3, Tabel 3.6, feature description).

---

## Important Notes for Future Enhancements

### If you need to add a new Resource (e.g., Comments, Reports, etc.):
1. Create form/table files as usual.
2. **Before finalizing,** wrap all UI strings in `__('key')`.
3. Add keys to both `lang/en/messages.php` and `lang/id/messages.php`.
4. Test in both languages.

### If you need to add a new language (e.g., French):
1. Create `lang/fr/messages.php` with all keys translated.
2. Update language switcher view (`language-switcher.blade.php`) to include FR option.
3. Update `LocaleController@switch` if you want to validate locale codes.

### If translation keys feel incomplete:
- Filament falls back to the key name itself if a translation is missing (e.g., `__('missing_key')` displays as `missing_key`).
- Check Laravel logs or browser console for warnings.
- Add the missing key to both language files immediately.

---

## Contact & Questions

If the next developer has questions:
1. Check this document first.
2. Review the code changes in git (`git log --oneline -- app/Http/Middleware/SetUserLocale.php`, etc.).
3. Look at similar Filament widgets/resources for pattern examples.
4. Test incrementally: make one change, clear caches, test in browser.

**Good luck! 🚀**
