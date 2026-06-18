# Kabar Jogja — Developer Setup Guide (Dev Stack)
> **Stack:** FrankenPHP / standard PHP + Laravel (Development Mode)
> **Compose file:** `docker-compose.yml`
> **Setup script:** `start.sh`
> **DB import script:** `import-database.sh`

---

## 📌 Overview

This guide covers everything you need to operate the **Development stack** (Dev Stack) — the primary setup optimized for live coding, real-time styling updates, and rapid feature development.

### Key Difference from the Octane Stack

| | Dev Stack | Octane Stack |
|---|---|---|
| **File** | `docker-compose.yml` | `docker-compose.octane.yml` |
| **Server** | Standard PHP Server | FrankenPHP worker mode |
| **Octane** | ❌ No | ✅ Yes |
| **Queue Worker** | ❌ No dedicated service | ✅ Separate `worker` container |
| **Code edits** | Live (instant volume mount) | Requires rebuild |
| **App URL** | http://localhost:8087 | http://localhost:8090 |
| **phpMyAdmin** | http://localhost:8088 | http://localhost:8091 |
| **MySQL port** | 3308 | 3309 |
| **Redis port** | 6380 | 6381 |

> Both stacks can run **simultaneously** — they use different container names, ports,
> networks, and volumes. They don't interfere with each other.

---

## ⚙️ Initial Environment Setup

For beginners, setting up the local configuration files is the first step before running the containers.

### Step 1: Copy Environment Template
Create your local environment file by copying the template:
```bash
cp .env.example .env
```

### Step 2: Configure `.env` Settings
Open the newly created `.env` file in your text editor and ensure the database and redis parameters match the development containers:

```env
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8087

DB_CONNECTION=mysql
DB_HOST=magang-server-db          # Must match the DB container name in docker-compose.yml
DB_PORT=3306                       # Internal MySQL port inside the network
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=secret

REDIS_HOST=magang-server-redis    # Must match the Redis container name
REDIS_PORT=6379                   # Internal Redis port
```

---

## 🚀 Starting & Stopping

### Start the Dev stack (Automated — Recommended)

You can set up and start the entire development stack, including database waiting, DB import, schema fixes, seeding, and publishing assets with a single command:
```bash
bash start.sh
```

### Start the Dev stack (Manual)

```bash
# Start all containers in the background
docker compose up -d

# Build the containers and start (required if Dockerfile changes)
docker compose up -d --build
```

### Stop the Dev stack

```bash
# Stop containers but keep volumes (preserves database changes)
docker compose down

# Stop AND wipe all data (removes database volume to start fresh)
docker compose down -v
```

### Check what's running

```bash
docker compose ps
```

---

## 🔄 Live Editing & Assets (How It Works)

Unlike the Octane stack where code is baked directly into the Docker image, the Dev stack is designed for **instant feedback**:

1. **Volume Mounts**: The local project directory is mounted into the container via the `volumes` section of `docker-compose.yml`. Any code you save locally (PHP, Blade, controllers, config) is immediately loaded.
2. **No Caching by Default**: The development configuration disables OPCache and configuration caching, ensuring changes appear instantly on page reload.
3. **Frontend Hot Reload (Vite/Tailwind)**:
   To run the hot reload server for styling and script modifications:
   ```bash
   # Install npm packages inside the container (if not already done)
   docker compose exec app npm install

   # Start the Vite development server
   docker compose exec app npm run dev
   ```

---

## 🗄️ Database Operations

All database commands are run via `docker exec` into the **`magang-server-app`** container.

### Run migrations

```bash
# Run all pending migrations
docker exec magang-server-app php artisan migrate

# Run migrations and force (skip confirmation prompt)
docker exec magang-server-app php artisan migrate --force

# Check migration status
docker exec magang-server-app php artisan migrate:status
```

### Rollback migrations

```bash
# Rollback the last batch
docker exec magang-server-app php artisan migrate:rollback

# Rollback everything (fresh slate)
docker exec magang-server-app php artisan migrate:reset

# Fresh migration (drop all tables and re-run migrations from scratch)
docker exec magang-server-app php artisan migrate:fresh --force
```

### Seeding

```bash
# Run all seeders (DatabaseSeeder)
docker exec magang-server-app php artisan db:seed --force

# Run a specific seeder
docker exec magang-server-app php artisan db:seed --class=RolePermissionSeeder --force
docker exec magang-server-app php artisan db:seed --class=UserSeeder --force
```

### Import a SQL dump (the `import-database.sh` way)

The project expects a SQL backup file at `server_latest_export.sql` in the project root (or `database/import/server_latest_export.sql` inside the containers).

```bash
# Run the automated import script targeting the dev DB:
bash import-database.sh --force
```

---

## 🔧 Cache & Configuration Management

While developing, you occasionally need to clear or reload cached configurations.

```bash
# Clear all Laravel caches (config, route, view, application cache)
docker exec magang-server-app php artisan optimize:clear

# Clear specific caches
docker exec magang-server-app php artisan config:clear
docker exec magang-server-app php artisan cache:clear
```

---

## 📋 Artisan Tinker & Shell Access

### Open an interactive Tinker shell (Laravel REPL)

```bash
docker exec -it magang-server-app php artisan tinker
```

### Open a bash shell inside the app container

```bash
docker exec -it magang-server-app bash
```

### Open a MySQL shell

```bash
docker exec -it magang-server-db mysql -uroot -psecret magang_news_new
```

---

## 📜 Viewing Logs

```bash
# View all container logs in real time
docker compose logs -f

# View logs for the app service only
docker compose logs -f app

# Watch Laravel application logs inside the container
docker exec magang-server-app tail -f storage/logs/laravel.log
```

---

## 🩺 Troubleshooting

### Changes still not appearing?
Usually, this is due to browser cache or Laravel configuration cache:
```bash
# 1. Clear all Laravel caches
docker exec magang-server-app php artisan optimize:clear

# 2. Hard refresh your browser (Ctrl + Shift + R)
```

### Permission issues?
If Laravel writes files (like logs or compiled views) and throws permissions errors:
```bash
docker exec magang-server-app chmod -R 775 storage bootstrap/cache
```

### Vite manifest not found (`ViteManifestNotFoundException`)
If you see an error about `manifest.json` not found (e.g. at `/app/public/build/manifest.json`), it means the assets have not been compiled yet. Run:
```bash
# 1. Install npm packages inside the container
docker exec -it magang-server-app npm install

# 2. Build assets once
docker exec -it magang-server-app npm run build
```

### Port already in use
If starting the containers fails with a "port already in use" message, verify if other services or the Octane stack are running on ports 8087, 8088, 3308, or 6380:
```bash
sudo lsof -i :8087   # Check app port
sudo lsof -i :3308   # Check MySQL port
```

### Wipe and Setup Fresh
To delete all local data, rebuild containers, and start completely fresh:
```bash
docker compose down -v   # Removes volumes
bash start.sh
```
