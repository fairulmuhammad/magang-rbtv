# 📰 Kabar Jogja - News Portal

Kabar Jogja is a modern, full-stack news portal web application built with Laravel and Filament Admin Panel (v3) for RBTV (Radio Republik Televisi) Jogja.

---

## 🐳 Quick Start with Docker

This application is fully containerized using Docker. Follow these steps to set up and run the application locally.

### 1. Clone & Configure Environment

```bash
# Clone the repository
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv

# Copy environment template
cp .env.example .env
```

Open `.env` and verify the database configuration matches the Docker Compose setup:
```env
DB_CONNECTION=mysql
DB_HOST=magang-server-db
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=secret
```

### 2. Spin Up Containers

Start the containers in the background using Docker Compose:
```bash
docker compose up -d
```

### 3. Initialize the Application

Run the setup commands sequentially inside the running PHP container (`magang-server-app`):

```bash
# Install PHP Composer dependencies
docker compose exec app composer install

# Install NPM dependencies
docker compose exec app npm install

# Build frontend production assets
docker compose exec app npm run build

# Generate app key
docker compose exec app php artisan key:generate

# Run database migrations and seed default data
docker compose exec app php artisan migrate --seed
```

---

## 🌐 Service Endpoints

Once the containers are running, you can access the following services:

- **Public Frontend**: [http://localhost:8087](http://localhost:8087)
- **Filament Admin Panel**: [http://localhost:8087/admin](http://localhost:8087/admin)
- **phpMyAdmin**: [http://localhost:8088](http://localhost:8088)
- **Redis Port**: `6380` (Internal: `6379`)
- **MySQL Port**: `3308` (Internal: `3306`)

---

## 🔑 Default Accounts & Credentials

The database seeder initializes the following accounts:

### 1. System Administrator
- **Email**: `admin@rbtv.com`
- **Password**: `admin123`
- *Alternative*: `admin@example.com` / `password`

### 2. Editor
- **Email**: `editor@rbtv.com`
- **Password**: `editor123`

---

## 🛠️ Common Docker Commands

Here are some helpful commands for managing the application container:

| Task | Command |
|---|---|
| Stop all services | `docker compose down` |
| View service logs | `docker compose logs -f` |
| Access PHP container shell | `docker compose exec app sh` |
| Run Pest / PHPUnit tests | `docker compose exec app php artisan test` |
| Reset database & re-seed | `docker compose exec app php artisan migrate:fresh --seed` |
| Run Laravel Scheduler | `docker compose exec app php artisan schedule:work` |
| Run Vite Dev Server | `docker compose exec app npm run dev` |
