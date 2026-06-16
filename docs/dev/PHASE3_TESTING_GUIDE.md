# Phase 3 Testing Guide - Revision Notes Feature

## Overview
Phase 3 adds revision notes capability to articles, allowing admins to document editorial changes and revision history.

## Features Implemented

### 1. **Revision Notes Field**
- Added `revision_notes` LONGTEXT column to `articles` table
- Optional field for storing editorial comments
- Only visible/editable by admin users
- Persists across article updates

### 2. **Filament Admin Panel Integration**
- New "Revision Notes" textarea field in Article form
- Positioned below main content field
- Character limit recommendations in UI
- Markdown support for formatting

### 3. **API Response Updates**
- `GET /api/articles` includes `revision_notes` in response
- `GET /api/articles/{id}` includes `revision_notes` field
- API properly casts field based on model definition

---

## Manual Testing Checklist

### ✅ Setup & Verification

**Step 1: Verify Database Migration**
```bash
# Access the database via phpMyAdmin
# URL: http://localhost:8081/phpmyadmin
# Login with default credentials

# Or use MySQL directly:
docker exec magang-server-db mysql -uroot -proot magang -e "DESCRIBE articles;"
```
Expected: Should see `revision_notes LONGTEXT` column in articles table

**Step 2: Verify Test Users Exist**
```bash
docker exec magang-server-db mysql -uroot -proot magang -e "SELECT id, name, email, role FROM users LIMIT 5;"
```
Expected output should include:
- 1 Admin user
- 1 Editor user
- Regular users

**Step 3: Clear Application Cache**
```bash
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan config:cache
```

---

### 🧪 Functional Testing

#### Test 1: Admin Creating Article with Revision Notes

1. **Login to Admin Panel**
   - URL: `http://localhost:8081/admin`
   - Use admin credentials:
     - Email: `admin@example.com`
     - Password: `password`

2. **Create New Article**
   - Navigate to: Articles → Create
   - Fill required fields:
     - **Title**: "Test Article Phase 3"
     - **Slug**: "test-article-phase3"
     - **Content**: "This is test content"
     - **Category**: Select any category
     - **Status**: Published
   
3. **Add Revision Notes**
   - Find "Revision Notes" textarea (below Content field)
   - Enter: "Phase 3 testing - Added revision notes feature"
   - Click Save

4. **Verify Save**
   - Article should save successfully
   - Redirect to article detail view
   - Revision notes should be visible in the form

#### Test 2: Edit Article & Update Revision Notes

1. **Edit Existing Article**
   - Go to: Articles → Select any article
   - Click Edit button

2. **Modify Revision Notes**
   - Clear existing revision notes
   - Add: "Updated revision notes - Testing edit functionality"
   - Update main content slightly
   - Click Save

3. **Verify**
   - Changes should persist
   - No errors in response

#### Test 3: Permission Testing (Editor Role)

1. **Logout Admin, Login as Editor**
   - Email: `editor@example.com`
   - Password: `password`

2. **Navigate to Articles**
   - Try to access: `http://localhost:8081/admin/articles`

3. **Expected Behavior**
   - Editor CANNOT edit revision notes field
   - OR editor sees read-only revision notes
   - Depends on permission configuration

#### Test 4: API Response Verification

1. **Check API Response**
   ```bash
   # Get list of articles
   curl -s http://localhost:8081/api/articles | jq '.data[0] | {id, title, revision_notes}' 2>/dev/null || curl http://localhost:8081/api/articles | grep -o '"revision_notes":"[^"]*"'
   
   # Get specific article
   curl -s http://localhost:8081/api/articles/1 | jq '.data | {id, title, revision_notes}'
   ```

2. **Expected Response**
   - `revision_notes` field appears in JSON
   - Field contains either null or string value
   - Proper JSON formatting

---

### 🔍 Database Verification

**Verify Column Exists**
```bash
# Via command line
docker exec magang-server-db mysql -uroot -proot magang \
  -e "SELECT COLUMN_NAME, COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='articles' AND COLUMN_NAME='revision_notes';"
```

Expected Output:
```
COLUMN_NAME     COLUMN_TYPE
revision_notes  longtext
```

**Check Data Persistence**
```bash
# View stored revision notes
docker exec magang-server-db mysql -uroot -proot magang \
  -e "SELECT id, title, revision_notes FROM articles WHERE revision_notes IS NOT NULL LIMIT 5;"
```

---

### 🛠️ Troubleshooting

#### Issue: Revision Notes Field Not Appearing

**Solution 1: Clear Cache**
```bash
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan config:cache
docker exec magang-server-app php artisan view:clear
```

**Solution 2: Verify Migration Ran**
```bash
docker exec magang-server-app php artisan migrate:status | grep revision_notes
```

**Solution 3: Rebuild Assets** (if UI is broken)
```bash
docker exec magang-server-app npm run build
```

#### Issue: Cannot Save Article with Revision Notes

**Check 1: Model Fillable**
```bash
docker exec magang-server-app php artisan tinker
>>> Article::first()->getFillable()
```
Must include `revision_notes`

**Check 2: Database Column**
```bash
docker exec magang-server-db mysql -uroot -proot magang \
  -e "DESC articles;" | grep revision_notes
```

#### Issue: API Response Missing Revision Notes

**Check 1: Verify Resource Class**
```bash
grep -n "revision_notes" app/Http/Resources/ArticleResource.php
```
Must be included in resource definition

**Check 2: API Response**
```bash
curl -s http://localhost:8081/api/articles/1 | jq '.data | keys' | grep revision_notes
```

---

### 📊 Test Summary Report

| Test | Status | Notes |
|------|--------|-------|
| Database Migration | ✓ / ✗ | Column exists: YES/NO |
| Admin Create | ✓ / ✗ | Can create article with notes: YES/NO |
| Admin Edit | ✓ / ✗ | Can update notes: YES/NO |
| Permission Control | ✓ / ✗ | Editor restricted: YES/NO |
| API Response | ✓ / ✗ | Field in response: YES/NO |
| Data Persistence | ✓ / ✗ | Data saved correctly: YES/NO |

---

## Files Modified

### Backend
- `database/migrations/2024_04_28_add_revision_notes_to_articles_table.php` - Migration file
- `app/Models/Article.php` - Model fillable & casts
- `app/Filament/Resources/ArticleResource.php` - Form field
- `app/Http/Resources/ArticleResource.php` - API response

### Configuration
- No additional configuration required
- Uses existing database connection

---

## Post-Testing Cleanup

**Clear Test Data** (optional)
```bash
# Remove test articles
docker exec magang-server-db mysql -uroot -proot magang \
  -e "DELETE FROM articles WHERE title LIKE 'Test Article%';"
```

**Reset Database** (if needed)
```bash
docker exec magang-server-app php artisan migrate:refresh --seed
```

---

## Success Criteria

✅ All tests pass when:
1. Migration successfully adds `revision_notes` column
2. Admin can create/edit articles with revision notes
3. Revision notes persist in database
4. API includes `revision_notes` in response
5. Editor role respects permission constraints
6. No validation errors occur

---

**Testing Date**: _____________  
**Tested By**: _____________  
**Result**: PASS / FAIL  
**Notes**: _________________________________
