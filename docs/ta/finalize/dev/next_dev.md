# Next Developer Handoff: Multi-Language Filament Dashboard

**Date:** 2026-06-29 (Updated: 2026-06-29 23:34)  
**Status:** ~60% → 85% complete (BLOCKING ISSUE)  
**Feature:** Per-user language switching (English / Bahasa Indonesia) for Filament admin dashboard.

---

## Current State

### ✅ COMPLETED

#### 1. Database & User Model (UNCHANGED)
- **Migration:** `database/migrations/2026_04_04_000141_add_locale_to_users_table.php`
  - Added `locale` column (varchar(5), default 'en') to `users` table.
  - Run with: `docker exec magang-server-app php artisan migrate --force`
- **User Model:** `app/Models/User.php`
  - Added `'locale'` to `$fillable` array.
  - Added cast: `'locale' => 'string'`.

#### 2. Middleware & Routing (UNCHANGED)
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

#### 3. Language Switcher UI (UNCHANGED)
- **Topbar Component:** `resources/views/filament/admin/topbar/language-switcher.blade.php`
  - Dropdown with EN/ID toggle + checkmark on current language.
  - Form POSTs to `route('filament.admin.locale.switch')`.
  - Shows globe icon in topbar.
- **Controller:** `app/Http/Controllers/LocaleController.php`
  - `switch()` method: validates locale, updates `auth()->user()->locale`, flashes success message, redirects back.

#### 4. Dashboard Widgets (✅ ALL TRANSLATED — Verified Working)
All widget strings now use `__('key')` helpers, and these work correctly in the browser:
- `app/Filament/Widgets/StatsOverviewWidget.php` ✅
- `app/Filament/Widgets/ArticlesChartWidget.php` ✅
- `app/Filament/Widgets/LatestArticlesWidget.php` ✅
- `app/Filament/Widgets/WriterWorkflowWidget.php` ✅
- `app/Filament/Widgets/SupervisorWorkflowWidget.php` ✅
- `app/Filament/Widgets/RedakturWorkflowWidget.php` ✅

#### 5. Articles Resource — ALL files updated with `__('key')` calls
- `app/Filament/Resources/Articles/Schemas/ArticleForm.php` ✅
  - All labels replaced: `workflow_status`, `revision_notes`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `author` (user_id), `status`, `publish_date`, `featured_article`, `popular_article`, `trending_article`, `display_priority`, `tags`
  - Placeholders and helper texts also translated
- `app/Filament/Resources/Articles/Tables/ArticlesTable.php` ✅
  - All column labels, filter labels, action button labels, bulk action labels, notification titles translated
- `app/Filament/Resources/Articles/ArticleResource.php` ✅
  - Added `getNavigationLabel()`, `getModelLabel()`, `getPluralModelLabel()` methods returning `__('key')`
- `app/Filament/Resources/Articles/Pages/CreateArticle.php` ✅
  - "Save Draft" → `__('save_draft')`, "Submit to Editor" → `__('submit_to_editor')`, notification title translated
- `app/Filament/Resources/Articles/Pages/EditArticle.php` ✅
  - All action labels and notification titles translated
- `app/Filament/Resources/Articles/Pages/ListArticles.php` ✅ (No hardcoded strings — minor duplicate import fixed)

#### 6. Users Resource — ALL files updated with `__('key')` calls
- `app/Filament/Resources/Users/Schemas/UserForm.php` ✅
  - Labels: `email_address`, `confirm_password`, role options (`admin`, `editor`, `writer`), `language`
- `app/Filament/Resources/Users/Tables/UsersTable.php` ✅
  - Labels: `email_address`, `created_at`, `updated_at`
- `app/Filament/Resources/Users/UserResource.php` ✅
  - Added `getNavigationLabel()`, `getModelLabel()`, `getPluralModelLabel()` methods
- `app/Filament/Resources/Users/Pages/CreateUser.php` ✅ (No hardcoded strings)
- `app/Filament/Resources/Users/Pages/EditUser.php` ✅ (No hardcoded strings)
- `app/Filament/Resources/Users/Pages/ListUsers.php` ✅ (No hardcoded strings)

#### 7. Categories Resource (Phase 2) — All files updated
- `app/Filament/Resources/Categories/CategoryResource.php` ✅
- `app/Filament/Resources/Categories/Schemas/CategoryForm.php` ✅
- `app/Filament/Resources/Categories/Tables/CategoriesTable.php` ✅
- Pages: No hardcoded strings

#### 8. Tags Resource (Phase 2) — All files updated
- `app/Filament/Resources/Tags/TagResource.php` ✅
- `app/Filament/Resources/Tags/Schemas/TagForm.php` ✅
- `app/Filament/Resources/Tags/Tables/TagsTable.php` ✅
- Pages: No hardcoded strings

#### 9. Translation Files — Fully populated
- **English:** `lang/en/messages.php` — 150+ keys covering all UI areas
- **Indonesian:** `lang/id/messages.php` — 150+ matching keys
- New keys added per resource: ArticleForm fields, table columns/filters, workflow actions, notification titles, category/tag labels, user fields

---

### 🔴 BLOCKING ISSUE: Translation keys NOT resolving to translated values

**Symptom:** When testing in the browser via `http://100.89.251.20:8087/admin` (with locale switched to ID), the dashboard widgets are translated correctly, BUT the Article/User/Category/Tag resource pages show raw translation **key names** instead of translated values. For example:

| Expected (ID) | Actual Displayed |
|---|---|
| "Judul" | "title" |
| "Ringkasan" | "excerpt" |
| "Konten" | "content" |
| "Simpan Draf" | "save_draft" |
| "Kirim ke Editor" | "submit_to_editor" |
| "Deskripsi singkat artikel (opsional)" | "excerpt_helper" |

**This affects ALL resource forms and tables** (Articles, Users, Categories, Tags) but NOT the dashboard widgets (StatsOverviewWidget, LatestArticlesWidget, etc.).

#### Root Cause Analysis

1. **Translation file format:** Translation files use the **`messages.php`** file (i.e., `lang/en/messages.php`, `lang/id/messages.php`). In Laravel, when using `__('key')` without a namespace, it looks for a **JSON translation file** (`lang/en.json`, `lang/id.json`) first. If no JSON file exists, it falls back to the default `messages.php` namespace.

2. **Verified behavior in CLI/Tinker:**
   ```php
   __('excerpt')           // returns "excerpt" (key name as fallback)
   __('messages.excerpt')  // returns "Excerpt" (correct translated value)
   __('total_articles')    // returns "Total Articles" (works correctly!)
   __('messages.total_articles') // returns "Total Articles" (works)
   ```

3. **Why dashboard widgets work but resources don't:**
   - Dashboard widgets use `__('total_articles')` and it works → means the `messages` namespace IS being resolved as default for those specific calls.
   - Resource files use `__('excerpt')` and it fails → likely Filament's internal rendering context doesn't auto-resolve the `messages` namespace.
   - **Possible cause 1:** Laravel's `trans()` helper vs `__()` helper behavior differs in Filament's Livewire component context.
   - **Possible cause 2:** OpCache caching old PHP files (confirmed: OpCache is **Enabled** on the container).
   - **Possible cause 3:** The `SetUserLocale` middleware doesn't run for Livewire/Filament internal AJAX requests.

4. **OpCache confirmed enabled:**
   ```bash
   docker exec magang-server-app php -r "echo opcache_get_status(false)['opcache_enabled'] ? 'Enabled' : 'Disabled';"
   # Output: Enabled
   ```
   - OpCache was cleared via `opcache_reset()` but the old compiled files may still be cached.
   - The container runs PHP 8.x with OpCache enabled, meaning PHP files are cached after first execution.
   - `php artisan optimize:clear` does NOT clear OpCache by default.

#### Attempted Fixes (with limited success)

1. ✅ Added all missing `->label(__('key'))` calls to form/table fields
2. ✅ Ran `php artisan optimize:clear` (clears config, cache, routes, views, events, compiled)
3. ✅ Ran `php artisan config:clear` and `php artisan cache:clear`
4. ⚠️ Ran `opcache_reset()` in PHP CLI — may not persist in FPM context
5. ❓ **Not yet tried:** Restarting the PHP-FPM container to force OpCache reset
6. ❓ **Not yet tried:** Using `trans('messages.key')` instead of `__('key')` in resource files
7. ❓ **Not yet tried:** Creating `lang/en.json` and `lang/id.json` files (Laravel JSON translation format)

#### Recommended Fix Path

**Hypothesis:** The issue is a combination of OpCache caching + the `__()` helper not resolving the `messages` namespace in Filament forms/tables context.

**Recommended next steps (in order):**

1. **Restart the PHP-FPM container** to force a full OpCache reset:
   ```bash
   docker restart magang-server-app
   ```
   Then test again in browser.

2. **If that doesn't work, try explicit namespace** in the resource files:
   ```php
   // Change this:
   ->label(__('title'))
   // To this:
   ->label(trans('messages.title'))
   ```
   Test with just ONE file first (e.g., `CategoryForm.php`) to see if the namespace makes a difference.

3. **If namespace approach works,** you need to update ALL resource files to use `trans('messages.key')` instead of `__('key')`. This is a large but mechanical change.

4. **Alternative: Create JSON translation files** as a more robust solution:
   - Create `lang/en.json` with the same key-value pairs
   - Create `lang/id.json` with the same key-value pairs
   - The `__('key')` function looks for JSON files first, so this would allow plain `__('key')` calls to work without namespace

5. **Debug the middleware** for Livewire requests:
   - Check if `SetUserLocale` middleware runs for Filament's Livewire component requests
   - Add `\Illuminate\Support\Facades\Log::info('Locale set to: ' . app()->getLocale(), ['url' => request()->url()]);` in the middleware to verify it runs
   - Check if `locale` middleware alias is properly registered in `bootstrap/app.php`

6. **Check for a cached config** overriding translations:
   - Run `docker exec magang-server-app php artisan config:clear`
   - Check `config/app.php` for any `'locale'` or `'fallback_locale'` overrides

---

## Architecture & Design Decisions (UPDATED)

### Translation File Loading Order in Laravel

Laravel resolves `__('key')` in the following order:

1. **JSON translation files** (`lang/en.json`, `lang/id.json`) — checked first for dot-notated keys
2. **PHP namespace files** (`lang/en/messages.php`) — checked second, accessed as `__('messages.key')`
3. **Fallback** — returns the key string itself if not found in either

**Implication:** Using `__('key')` without namespace only works reliably if:
- A JSON translation file exists with that key, OR
- Laravel's translator has been configured to auto-resolve the default namespace (which happens in some contexts but not all)

**Current state:** We use only PHP files (`messages.php`), so `__('key')` works in some contexts (widgets) but not others (resource forms/tables). The inconsistent behavior suggests a context-dependent namespace resolution.

### Why Use `trans('messages.key')` Instead?
- Explicitly tells Laravel which file to look in
- Works consistently in all contexts (Blade, Livewire, Filament forms/tables)
- More maintainable when multiple translation files exist

### Why Use JSON Translation Files Instead?
- Native Laravel feature: `__('key')` just works
- No namespace prefix needed
- More portable (can be used with JS frontend)
- Standard approach for many Laravel multi-language apps

### Current Files Modified

| File | Changes |
|------|---------|
| `lang/en/messages.php` | Added 50+ new translation keys |
| `lang/id/messages.php` | Added 50+ new translation keys |
| `app/Filament/Resources/Articles/Schemas/ArticleForm.php` | All labels → `__('key')` |
| `app/Filament/Resources/Articles/Tables/ArticlesTable.php` | All labels, filters, actions → `__('key')` |
| `app/Filament/Resources/Articles/ArticleResource.php` | Nav/model labels → `__('key')` |
| `app/Filament/Resources/Articles/Pages/CreateArticle.php` | Action labels → `__('key')` |
| `app/Filament/Resources/Articles/Pages/EditArticle.php` | Action labels → `__('key')` |
| `app/Filament/Resources/Users/Schemas/UserForm.php` | Labels → `__('key')` |
| `app/Filament/Resources/Users/Tables/UsersTable.php` | Labels → `__('key')` |
| `app/Filament/Resources/Users/UserResource.php` | Nav/model labels → `__('key')` |
| `app/Filament/Resources/Categories/CategoryResource.php` | Nav/model labels → `__('key')` |
| `app/Filament/Resources/Categories/Schemas/CategoryForm.php` | Labels → `__('key')` |
| `app/Filament/Resources/Categories/Tables/CategoriesTable.php` | Labels → `__('key')` |
| `app/Filament/Resources/Tags/TagResource.php` | Nav/model labels → `__('key')` |
| `app/Filament/Resources/Tags/Schemas/TagForm.php` | Labels → `__('key')` |
| `app/Filament/Resources/Tags/Tables/TagsTable.php` | Labels → `__('key')` |

---

## Recommendations for Next Developer

### BLOCKER FIX (Priority 1)
1. **Restart the container:** `docker restart magang-server-app` then test in browser
2. **If still broken:** Test with explicit `trans('messages.key')` on one file
3. **If explicit namespace works:** Bulk-replace `__('key')` → `trans('messages.key')` in all resource files
4. **If nothing works:** Create `lang/en.json` and `lang/id.json` files as JSON translations
5. **Also check:** If `config/app.php` has `'locale' => 'en'` hardcoded, this could override middleware

### JSON Translation File Approach (Recommended Long-term Fix)
Create `lang/en.json`:
```json
{
    "dashboard": "Dashboard",
    "excerpt": "Excerpt",
    "save_draft": "Save Draft",
    ...
}
```
Create `lang/id.json`:
```json
{
    "dashboard": "Dasbor",
    "excerpt": "Ringkasan",
    "save_draft": "Simpan Draf",
    ...
}
```
Then `__('excerpt')` will work without namespace. Copy all keys from `messages.php` into the JSON files.

### Debugging Steps if Still Broken
1. Add `Log::info()` in `SetUserLocale` middleware to verify it fires
2. Check `bootstrap/cache/config.php` for cached locale settings
3. Verify Livewire doesn't bypass the middleware
4. Test with `php artisan tinker --execute="echo __('excerpt', [], 'id');"` (should return "Ringkasan" if locale works)
5. Clear OpCache via PHP-FPM reload: `kill -USR2 $(pgrep php-fpm)` or restart container

### If Fix Works — Final Steps
1. Run `php artisan optimize:clear`
2. Test all pages in both EN and ID
3. Commit with message: `feat: complete multi-language translation for all Filament resources`
4. Update thesis document (Bab 3/4) with translation feature description

---

## Important Notes for Future Enhancements

### If you need to add a new Resource:
1. Create form/table files as usual.
2. **Before finalizing,** wrap all UI strings in `trans('messages.key')` or `__('key')` (depending on which approach ends up working).
3. Add keys to both `lang/en/messages.php` and `lang/id/messages.php`.
4. Test in both languages.

### If you need to add a new language:
1. Create `lang/fr/messages.php` with all keys translated.
2. Update language switcher view to include FR option.
3. Update `LocaleController@switch` if you want to validate locale codes.

### Known Issues (Unchanged)
- Container status shows `unhealthy` due to pre-existing Redis/Telescope issue. This does NOT affect app functionality. Do NOT run `docker compose down` (prototyping still in use).
- Filament v4.9.4 + Livewire 3.x work with translation keys transparently (no special setup needed beyond `__()` calls).

---

## Testing Credentials
- URL: `http://100.89.251.20:8087/admin`
- Admin: `admin@rbtv.com` / `admin123`
- Editor: `editor-fairul@rbtv.com` / `Editor123`
- Writer: `writer-fairul@rbtv.com` / `Writer123`

---

**Contact:** If the next developer has questions, check this document first, then review git log for recent changes.

**Good luck! 🚀**