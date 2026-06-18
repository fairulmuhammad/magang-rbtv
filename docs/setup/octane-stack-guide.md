# Kabar Jogja — Octane Stack Guide
> **Stack:** FrankenPHP + Laravel Octane (Worker Mode)
> **Compose file:** `docker-compose.octane.yml`
> **Setup script:** `start-octane.sh`
> **DB import script:** `import-database-octane.sh`

---

## 📌 Overview

This guide covers everything you need to operate the **Octane stack** — the production-grade
alternative to the normal dev stack (`docker-compose.yml`).

### Key Difference from the Dev Stack

| | Dev Stack | Octane Stack |
|---|---|---|
| **File** | `docker-compose.yml` | `docker-compose.octane.yml` |
| **Server** | `php artisan serve` | FrankenPHP worker mode |
| **Octane** | ❌ No | ✅ Yes |
| **Queue Worker** | ❌ No dedicated service | ✅ Separate `worker` container |
| **Code edits** | Live (volume mount) | Requires rebuild |
| **App URL** | http://localhost:8087 | http://localhost:8090 |
| **phpMyAdmin** | http://localhost:8088 | http://localhost:8091 |
| **MySQL port** | 3308 | 3309 |
| **Redis port** | 6380 | 6381 |

> Both stacks can run **simultaneously** — they use different container names, ports,
> networks, and volumes. They don't interfere with each other.

---

## 🚀 Starting & Stopping

### Start the Octane stack (Automated — Recommended)

You can set up and start the entire Octane stack, including database waiting, DB import, schema fixes, and seeding with:
```bash
bash start-octane.sh
```

### Start the Octane stack (Manual)

```bash
# First time (or after any code change) — builds the image and starts all containers
docker compose -f docker-compose.octane.yml up -d --build

# Subsequent starts without code changes — faster, skips rebuild
docker compose -f docker-compose.octane.yml up -d
```

### Stop the Octane stack

```bash
# Stop containers but keep volumes (data is preserved)
docker compose -f docker-compose.octane.yml down

# Stop AND delete all data (DB, Redis volumes wiped clean)
docker compose -f docker-compose.octane.yml down -v
```

### Check what's running

```bash
docker compose -f docker-compose.octane.yml ps
```

---

## 🔄 The Golden Rule: Rebuild After Code Changes

> ⚠️ **This is the most important difference from the dev stack.**

Because the Octane stack has **no volume mounts**, code is baked into the Docker image
at build time. Any file you edit on your local machine will **not** be picked up until
you rebuild and restart the container.

### Workflow for code changes

```bash
# 1. Edit your code (PHP, Blade, config, etc.)
# ... make your changes ...

# 2. Rebuild the app (and worker) image
docker compose -f docker-compose.octane.yml build app worker

# 3. Restart the containers with the new image
docker compose -f docker-compose.octane.yml up -d app worker

# OR do steps 2 and 3 in one command:
docker compose -f docker-compose.octane.yml up -d --build app worker
```

> **Tip:** You don't need to rebuild `db`, `redis`, or `phpmyadmin` — they're
> third-party images and don't contain your code.

---

## 🗄️ Database Operations

All database commands are run via `docker exec` into the **`magang-octane-app`** container.

### Run migrations

```bash
# Run all pending migrations
docker exec magang-octane-app php artisan migrate

# Run migrations and force (skip confirmation prompt — useful in scripts)
docker exec magang-octane-app php artisan migrate --force

# Check migration status
docker exec magang-octane-app php artisan migrate:status
```

### Rollback migrations

```bash
# Rollback the last batch
docker exec magang-octane-app php artisan migrate:rollback

# Rollback a specific number of steps
docker exec magang-octane-app php artisan migrate:rollback --step=3

# Rollback everything (fresh slate)
docker exec magang-octane-app php artisan migrate:reset

# Fresh migration (drop all tables and re-run from scratch)
docker exec magang-octane-app php artisan migrate:fresh --force
```

### Seeding

This project has the following seeders in `database/seeders/`:

| Seeder | What it does |
|---|---|
| `DatabaseSeeder` | Runs all seeders |
| `RolePermissionSeeder` | Seeds roles & permissions |
| `UserSeeder` | Seeds demo/admin users |
| `UserRoleSeeder` | Assigns roles to users |
| `CategorySeeder` | Seeds article categories |
| `ArticleSeeder` | Seeds sample articles |
| `AdSeeder` | Seeds advertisement data |

```bash
# Run all seeders
docker exec magang-octane-app php artisan db:seed --force

# Run a specific seeder
docker exec magang-octane-app php artisan db:seed --class=RolePermissionSeeder --force
docker exec magang-octane-app php artisan db:seed --class=UserSeeder --force
docker exec magang-octane-app php artisan db:seed --class=CategorySeeder --force
docker exec magang-octane-app php artisan db:seed --class=ArticleSeeder --force

# Fresh migration + seed in one command
docker exec magang-octane-app php artisan migrate:fresh --seed --force
```

### Import a SQL dump (the `import-database.sh` way)

> ⚠️ **Important:** `import-database.sh` is hardcoded to target `magang-server-db`
> (the dev stack container). It will **not work directly** with the Octane stack.
> Use the adapted commands below instead.

The project expects the SQL file at `database/import/server_latest_export.sql`
(this is what `import-database.sh` uses internally).

```bash
# Step 1 — Make sure your dump file is placed here:
#   database/import/server_latest_export.sql

# Step 2 — Strip any mysqldump warning header and import into the Octane DB
sed '1{/^mysqldump: \[Warning\]/d;}' database/import/server_latest_export.sql \
  | docker exec -i magang-octane-db mysql -uroot -psecret magang_news_new

# Step 3 — Verify the import succeeded (check row counts)
docker exec magang-octane-db mysql -uroot -psecret magang_news_new -e "
  SELECT 'Articles' as Table_Name, COUNT(*) as Count FROM articles
  UNION ALL SELECT 'Categories', COUNT(*) FROM categories
  UNION ALL SELECT 'Tags', COUNT(*) FROM tags
  UNION ALL SELECT 'Users', COUNT(*) FROM users
  UNION ALL SELECT 'Ads', COUNT(*) FROM ads;
"
```

> The `--force` safety guard in `import-database.sh` (which checks existing article
> count before overwriting) is skipped here. Be careful not to import into a database
> that already has data you want to keep.

---

## 🔧 Cache & Optimization

### Clearing caches (use this after config or route changes)

```bash
# Clear everything (config, route, view, cache)
docker exec magang-octane-app php artisan optimize:clear

# Clear individual caches
docker exec magang-octane-app php artisan config:clear
docker exec magang-octane-app php artisan route:clear
docker exec magang-octane-app php artisan view:clear
docker exec magang-octane-app php artisan cache:clear
```

### Rebuilding caches (for production — speeds up the app)

```bash
# Cache config, routes, views all at once
docker exec magang-octane-app php artisan optimize

# Individual caching
docker exec magang-octane-app php artisan config:cache
docker exec magang-octane-app php artisan route:cache
docker exec magang-octane-app php artisan view:cache
```

> ⚠️ After running `optimize` (caching), you MUST rebuild the image for changes to take
> effect, because the cache files are inside the container.

### Reload Octane workers (apply code changes without full restart)

```bash
# Signal Octane to reload all workers gracefully
docker exec magang-octane-app php artisan octane:reload
```

> This is faster than a full `down + up`, but only works for PHP/Blade changes.
> Config or `.env` changes still require a full rebuild.

---

## 👷 Queue Worker

The `magang-octane-worker` container handles all queued jobs automatically.
You generally don't need to manage it manually, but here are useful commands:

```bash
# Check worker logs
docker compose -f docker-compose.octane.yml logs -f worker

# Restart the worker (e.g., after deploying new code)
docker compose -f docker-compose.octane.yml restart worker

# Manually dispatch a job check (for debugging)
docker exec magang-octane-app php artisan queue:monitor redis:default

# Clear all failed jobs
docker exec magang-octane-app php artisan queue:flush

# Retry all failed jobs
docker exec magang-octane-app php artisan queue:retry all
```

---

## 📋 Artisan Tinker & Shell Access

### Open an interactive Tinker shell (Laravel REPL)

```bash
docker exec -it magang-octane-app php artisan tinker
```

### Open a bash shell inside the container

```bash
docker exec -it magang-octane-app bash
```

### Open a MySQL shell

```bash
docker exec -it magang-octane-db mysql -uroot -psecret magang_news_new
```

---

## 📜 Viewing Logs

```bash
# All services at once
docker compose -f docker-compose.octane.yml logs -f

# Just the app (FrankenPHP + Octane)
docker compose -f docker-compose.octane.yml logs -f app

# Just the queue worker
docker compose -f docker-compose.octane.yml logs -f worker

# Laravel application logs (inside the container)
docker exec magang-octane-app tail -f storage/logs/laravel.log
```

---

## 🆚 Complete Cheatsheet: Dev vs Octane

| Task | Dev Stack | Octane Stack |
|---|---|---|
| Start | `docker compose up -d --build` | `docker compose -f docker-compose.octane.yml up -d --build` |
| Stop | `docker compose down` | `docker compose -f docker-compose.octane.yml down` |
| Run migration | `docker exec magang-server-app php artisan migrate` | `docker exec magang-octane-app php artisan migrate` |
| Seed | `docker exec magang-server-app php artisan db:seed --force` | `docker exec magang-octane-app php artisan db:seed --force` |
| Clear cache | `docker exec magang-server-app php artisan optimize:clear` | `docker exec magang-octane-app php artisan optimize:clear` |
| Tinker | `docker exec -it magang-server-app php artisan tinker` | `docker exec -it magang-octane-app php artisan tinker` |
| Shell | `docker exec -it magang-server-app bash` | `docker exec -it magang-octane-app bash` |
| Logs | `docker compose logs -f` | `docker compose -f docker-compose.octane.yml logs -f` |
| After code edit | ✅ Auto (volume mount) | ⚠️ Must rebuild: `--build app worker` |

---

## 🩺 Troubleshooting

### App won't start / Octane error on boot

```bash
# Check what the app container is outputting
docker compose -f docker-compose.octane.yml logs app

# Make sure the DB is healthy before the app starts
docker exec magang-octane-db mysql -uroot -psecret -e "SELECT 1"
```

### "Class not found" or "View not found" after code change

You forgot to rebuild after editing code. Run:

```bash
docker compose -f docker-compose.octane.yml up -d --build app worker
```

### Config changes not applied

Clear and re-cache, then rebuild:

```bash
docker exec magang-octane-app php artisan optimize:clear
docker compose -f docker-compose.octane.yml up -d --build app worker
```

### Port already in use

Check if the dev stack or something else is using the same port:

```bash
sudo lsof -i :8090   # check octane app port
sudo lsof -i :3309   # check octane db port
```

### Wipe the octane stack completely and start fresh

```bash
docker compose -f docker-compose.octane.yml down -v   # removes volumes too
docker compose -f docker-compose.octane.yml up -d --build
docker exec magang-octane-app php artisan migrate --force
docker exec magang-octane-app php artisan db:seed --class=RolePermissionSeeder --force
docker exec magang-octane-app php artisan optimize:clear
```

### Full fresh setup with real exported database (mirrors what `start.sh` does for the dev stack)

Use this when you want to load real production data from a SQL export.
This is now a **one-liner** thanks to the dedicated setup script:

```bash
bash start-octane.sh
```

The script (`start-octane.sh`) does exactly this in order:

| Step | What it runs | Why |
|---|---|---|
| 1 | `docker compose -f docker-compose.octane.yml up -d --build` | Build image + start all containers |
| 2 | Wait loop on `magang-octane-db` | Ensure MySQL is accepting connections |
| 3 | `bash import-database-octane.sh --force` | Import `database/import/server_latest_export.sql` into `magang-octane-db` |
| 4 | `php fix-schema.php` | Patch missing columns + mark all migrations as done |
| 5 | `php artisan db:seed --class=RolePermissionSeeder --force` | Seed roles & permissions on top of imported data |
| 6 | `php artisan optimize:clear` | Clear all caches |

> If `server_latest_export.sql` is not found, the script automatically falls back
> to `php artisan migrate --force` instead of crashing.

