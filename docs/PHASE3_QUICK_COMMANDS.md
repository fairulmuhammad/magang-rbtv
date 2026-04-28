# Phase 3 Quick Testing Commands

## Copy-Paste Commands for Testing

### ✅ Database Verification

**Check revision_notes column exists**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SHOW COLUMNS FROM articles WHERE Field='revision_notes';"
```

**View all articles with revision notes**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, title, revision_notes FROM articles LIMIT 10;"
```

**Count articles with revision notes set**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT COUNT(*) as articles_with_notes FROM articles WHERE revision_notes IS NOT NULL;"
```

---

### 🔍 API Testing

**Get all articles (includes revision_notes)**:
```bash
curl -s http://localhost:8087/api/articles | jq '.'
```

**Get specific article**:
```bash
curl -s http://localhost:8087/api/articles/1 | jq '.data'
```

**Pretty print revision_notes from first article**:
```bash
curl -s http://localhost:8087/api/articles | jq '.data[0] | {id, title, revision_notes}'
```

**Check API response headers**:
```bash
curl -i http://localhost:8087/api/articles | head -20
```

---

### ⚙️ Application Health Check

**View recent app logs**:
```bash
docker logs magang-server-app --tail 50
```

**Check if migration ran**:
```bash
docker exec magang-server-app php artisan migrate:status | grep revision
```

**Verify app can connect to database**:
```bash
docker exec magang-server-app php artisan tinker <<EOF
\$articles = App\Models\Article::first();
\$articles
EOF
```

---

### 🔄 Cache & Config Management

**Clear all caches**:
```bash
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan config:cache
docker exec magang-server-app php artisan view:clear
```

**Rebuild cache for production** (not needed for testing):
```bash
docker exec magang-server-app php artisan config:cache
docker exec magang-server-app php artisan route:cache
docker exec magang-server-app php artisan view:cache
```

---

### 🗄️ Direct Database Queries

**Show full articles table structure**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new -e "DESC articles;"
```

**Get all revision notes**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, title, LENGTH(revision_notes) as notes_length, revision_notes FROM articles WHERE revision_notes IS NOT NULL;"
```

**Update an article's revision notes** (example):
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "UPDATE articles SET revision_notes='Test revision notes for article 1' WHERE id=1;"
```

**Verify update**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, title, revision_notes FROM articles WHERE id=1;"
```

---

### 📊 Testing Data Generation

**Get IDs of first 5 articles** (for manual testing):
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, title FROM articles LIMIT 5;"
```

**Get all users** (for login testing):
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, name, email, role FROM users LIMIT 10;"
```

**Check admin users exist**:
```bash
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT id, name, email FROM users WHERE role='admin';"
```

---

### 🐳 Container Management

**Show running containers**:
```bash
docker ps --filter="name=magang"
```

**View app container details**:
```bash
docker inspect magang-server-app | grep -A5 '"State"'
```

**Restart containers** (if needed):
```bash
docker-compose down
docker-compose up -d
```

**Check container logs in real-time**:
```bash
docker logs -f magang-server-app --tail 50
```

---

### 🚀 Manual Testing via Browser

**Admin Panel URL**: `http://localhost:8087/admin`  
**Login Credentials**:
- Email: `admin@example.com`
- Password: `password`

**Steps**:
1. Open http://localhost:8087/admin in browser
2. Login with above credentials
3. Navigate to: Articles (in sidebar)
4. Click any article to edit
5. Look for "Revision Notes" field
6. Add text: "Test notes - Phase 3 verification"
7. Click Save
8. Verify article updates without errors

---

### 📝 Complete Testing Workflow

**Run all verification commands**:
```bash
echo "=== Checking database column ==="
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SHOW COLUMNS FROM articles WHERE Field='revision_notes';"

echo -e "\n=== Checking API response ==="
curl -s http://localhost:8087/api/articles | jq '.data[0] | {id, title, revision_notes}'

echo -e "\n=== Checking app logs ==="
docker logs magang-server-app --tail 10

echo -e "\n=== Database article count ==="
docker exec magang-server-db mysql -uroot -psecret magang_news_new \
  -e "SELECT COUNT(*) as total_articles FROM articles;"

echo -e "\n=== All checks complete ==="
```

---

## Success Indicators

✅ **All tests pass if you see**:
- `revision_notes | text | YES`  (from DESC articles)
- `"revision_notes": null` or `"revision_notes": "string value"` (from API)
- No errors in app logs
- Admin panel loads without errors
- Can save articles with revision notes

---

## Troubleshooting Commands

**If revision_notes column doesn't exist**:
```bash
# Re-run migration
docker exec magang-server-app php artisan migrate --force
```

**If API returns error**:
```bash
# Check Laravel errors
docker logs magang-server-app | grep -i error

# Clear cache and try again
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan config:cache
```

**If admin panel shows error**:
```bash
# Restart app container
docker-compose restart app

# Or rebuild
docker-compose down && docker-compose up -d
```

---

## Testing Checklist

- [ ] Database column exists
- [ ] API returns revision_notes field
- [ ] Admin panel accessible
- [ ] Can create article with revision notes
- [ ] Can edit article revision notes
- [ ] Revision notes persist after save
- [ ] No validation errors
- [ ] No database errors in logs

---

**Last Updated**: April 28, 2026  
**Status**: Ready for Testing
