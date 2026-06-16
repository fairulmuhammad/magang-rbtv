# Development Setup Guide

## Problem
On Ubuntu Server (Laptop B), code changes don't reflect in the running container without rebuilding or copying files manually.

## Root Cause
- Only `storage/`, `public/`, and `.env` were mounted
- All source code (`app/`, `resources/`, `routes/`) was baked into the Docker image during build
- PHP opcache was caching files with 2-second revalidation delay

## Solution Implemented

### 1. Development Override (`docker-compose.override.yml`)
- Mounts entire project directory for instant edits
- Excludes `vendor/` and `node_modules/` to preserve container installations
- Enables file watcher polling for Vite/Tailwind (required for remote filesystems)

### 2. PHP Development Config (`docker/conf/php-dev.ini`)
- Disables opcache completely for instant PHP changes
- Increases error visibility
- Disables realpath cache

## How to Use

### First Time Setup
```bash
# Stop old containers
docker compose down

# Remove old container if it exists with different name
docker rm -f magang-app-new 2>/dev/null || true

# Start with new configuration (override is auto-loaded)
docker compose up -d --build

# Clear Laravel caches once
docker compose exec app php artisan optimize:clear
```

### Daily Development
```bash
# Start containers
docker compose up -d

# Edit files on host - changes appear instantly!
vim resources/views/pages/home.blade.php

# Refresh browser - changes visible immediately

# If you change .env or config files, clear config cache:
docker compose exec app php artisan config:clear
```

### For Frontend Development (Vite/Tailwind)
```bash
# Install dependencies if not already done
docker compose exec app npm install

# Run dev server with polling enabled (already set via CHOKIDAR_USEPOLLING)
docker compose exec app npm run dev

# Or run on host if you have Node.js installed
npm run dev
```

### View Logs
```bash
docker compose logs -f app
```

### Rebuild Image (only when Dockerfile or composer.json changes)
```bash
docker compose build app
docker compose up -d
```

## What Changed

### Before (Production-like)
- Source code copied at build time
- Changes required: `docker compose down && docker compose up -d --build`
- Delay: 30-60 seconds per change

### After (Development-optimized)
- Source code mounted from host
- Changes visible: Immediately on file save
- Delay: 0 seconds (instant refresh)

## Differences: Laptop A (WSL) vs Laptop B (Ubuntu Server)

### Why Laptop A worked:
- Likely had more volumes mounted OR you were editing inside WSL filesystem
- Docker Desktop for Windows/WSL2 has optimized file sharing

### Why Laptop B didn't work:
- Standard `docker-compose.yml` only mounted 3 directories
- Source code was in the image, not mounted
- Required manual `docker cp` to update files

### Now both work the same way:
- Full source mount via `docker-compose.override.yml`
- Instant changes on both environments

## Troubleshooting

### Changes still not appearing?
```bash
# Clear all Laravel caches
docker compose exec app php artisan optimize:clear

# Restart container
docker compose restart app

# Hard refresh browser (Ctrl+Shift+R)
```

### Vendor or node_modules issues?
```bash
# Reinstall inside container
docker compose exec app composer install
docker compose exec app npm install
```

### Permission issues?
```bash
# Fix storage permissions
docker compose exec app chmod -R 775 storage bootstrap/cache
```

### Opcache still caching?
```bash
# Verify opcache is disabled
docker compose exec app php -i | grep opcache.enable

# Should show: opcache.enable => Off => Off
```

## Production Notes

**Do NOT use `docker-compose.override.yml` in production!**

For production:
1. Remove or rename `docker-compose.override.yml`
2. Use the standard `docker-compose.yml` which builds code into image
3. Enable opcache for performance
4. Use environment-specific configs

The override file is in `.gitignore` (should be added) so it won't be deployed.
