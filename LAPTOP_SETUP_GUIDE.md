# Laptop Setup Guide

Complete guide to setup this project on your laptop for performance testing.

## Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & npm
- Git
- Redis (optional, for caching)

---

## Step 1: Pull Latest Code

```bash
# If repo doesn't exist on laptop yet:
cd ~/projects  # or your preferred directory
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv
git checkout server

# If repo already exists:
cd /path/to/magang-rbtv
git fetch origin
git checkout server
git pull origin server
```

---

## Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

---

## Step 3: Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env` file for your laptop:

```env
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

# If you have Redis installed:
CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# If no Redis, use file cache:
# CACHE_DRIVER=file
# SESSION_DRIVER=file
```

---

## Step 4: Database Setup

### Create Database

```bash
mysql -u root -p -e "CREATE DATABASE magang_news_new CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Import Server Database Export

```bash
# The database export is included in the repo
mysql -u root -p magang_news_new < database/import/server_latest_export.sql
```

**Note:** This file is 40MB and contains all current articles and data from the server.

**Important:** The export was created on December 15, 2025 and includes:
- All database tables and structure
- 63 articles with featured images
- 9 ads with images
- All categories, tags, and analytics data

---

## Step 5: Clear Caches & Setup Storage

```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Create storage symlink (CRITICAL - without this, images won't be accessible)
php artisan storage:link
```

**Verify Storage Link:**
```bash
# Check if symlink was created successfully
ls -la public/storage
# Should show: public/storage -> ../storage/app/public

# Verify images are accessible
ls -l storage/app/public/articles/ | head -5
ls -l storage/app/public/ads/ | head -5
```

---

## Step 6: Build Frontend Assets

```bash
# Development build
npm run dev

# Or production build
npm run build
```

---

## Step 7: Start Application

### Option A: PHP Built-in Server
```bash
php artisan serve
# Access: http://localhost:8000
```

### Option B: Docker (if preferred)
```bash
docker-compose up -d
# Access: http://localhost:8081
```

---

## Performance Testing Checklist

### 1. Browser Settings
- Use same browser on both machines (Chrome/Firefox)
- Set zoom to 100%
- Clear browser cache before testing
- Disable browser extensions

### 2. Test Pages
- Homepage: `/`
- Category page: `/category/politik`
- Article page: `/article/[any-slug]`

### 3. Metrics to Record

**Page Load Time:**
- Open DevTools (F12) → Network tab
- Hard refresh (Ctrl+Shift+R)
- Record "Load" time at bottom

**Database Queries:**
- Enable Laravel Telescope: `/telescope`
- Check "Requests" section
- Note query count and duration

**Memory Usage:**
- Check DevTools → Performance → Memory

**Cache Performance:**
- First load (cold cache)
- Second load (warm cache)
- Compare hit rates

### 4. System Specs to Document

**Server:**
```bash
# Run these on server
lscpu | grep "Model name"
free -h
php -v
mysql --version
redis-cli --version
```

**Laptop:**
```bash
# Run these on laptop
lscpu | grep "Model name"  # Linux
system_profiler SPHardwareDataType  # macOS
free -h  # Linux
php -v
mysql --version
redis-cli --version  # if installed
```

---

## Troubleshooting

### Issue: Storage permission errors
```bash
chmod -R 775 storage bootstrap/cache
```

### Issue: Missing Redis extension
Either:
1. Install Redis: `pecl install redis`
2. Or change `.env`: `CACHE_DRIVER=file`

### Issue: Database connection failed
- Check MySQL is running: `sudo systemctl status mysql`
- Verify credentials in `.env`
- Check MySQL user permissions

### Issue: Port 8000 already in use
```bash
# Use different port
php artisan serve --port=8080
```

---

## Quick Performance Test Script

Create `test-performance.sh`:

```bash
#!/bin/bash
echo "Testing Homepage..."
curl -w "@curl-format.txt" -o /dev/null -s http://localhost:8000/

echo "Testing Category Page..."
curl -w "@curl-format.txt" -o /dev/null -s http://localhost:8000/category/politik

echo "Testing Article Page..."
curl -w "@curl-format.txt" -o /dev/null -s http://localhost:8000/article/your-article-slug
```

Create `curl-format.txt`:

```
    time_namelookup:  %{time_namelookup}s\n
       time_connect:  %{time_connect}s\n
    time_appconnect:  %{time_appconnect}s\n
   time_pretransfer:  %{time_pretransfer}s\n
      time_redirect:  %{time_redirect}s\n
 time_starttransfer:  %{time_starttransfer}s\n
                    ----------\n
         time_total:  %{time_total}s\n
```

Run: `bash test-performance.sh`

---

## Database & Storage Notes

### Database Export
- **Export Date:** December 15, 2025 at 15:26
- **Size:** 40MB
- **Tables:** users, articles, categories, tags, ads, analytics, sessions, cache
- **Articles Count:** ~80+ articles with full content
- **Images in DB:** 63 article images + 9 ad images

### Storage Images (Included in Git Repository)
- **Total Size:** 14MB (tracked in git since Dec 15, 2025)
- **Article Images:** 78 files (9.6MB) in `storage/app/public/articles/`
- **Ad Images:** 16 files (4.3MB) in `storage/app/public/ads/`
- **Format:** JPG, JPEG, PNG, GIF

**Important:** All images are now tracked in git repository. After cloning, you should have:
```bash
# Verify images were cloned
find storage/app/public/articles -type f ! -name ".gitignore" | wc -l
# Should show: 78

find storage/app/public/ads -type f ! -name ".gitignore" | wc -l
# Should show: 16
```

If images are missing after cloning, run:
```bash
git pull origin server --force
```

---

## Next Steps After Setup

1. Test application works correctly
2. Run performance tests (both cold & warm cache)
3. Compare results with server metrics
4. Document findings

---

## Need Help?

- Check Laravel logs: `storage/logs/laravel.log`
- Check database connection: `php artisan tinker` then `DB::connection()->getPdo();`
- Verify all services: `php artisan about`
