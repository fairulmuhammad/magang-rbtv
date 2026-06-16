# 🚀 Complete Setup & Deployment Guide - Kabar Jogja

This guide provides two comprehensive approaches for setting up the Kabar Jogja News Portal application, whether you're receiving the files via USB transfer or cloning from Git repository.

---

## 📋 Table of Contents

1. [System Requirements](#system-requirements)
2. [Approach 1: USB/Manual File Transfer](#approach-1-usbmanual-file-transfer)
3. [Approach 2: Git Repository Clone](#approach-2-git-repository-clone)
4. [Development Environment Setup](#development-environment-setup)
5. [Production Deployment](#production-deployment)
6. [Troubleshooting](#troubleshooting)
7. [Maintenance](#maintenance)

---

## 📌 Important: Database Setup Options

Throughout this guide, you'll have **two options** for database setup:

### Option A: Import Existing Database (Recommended)
✅ **Use this if you want to start with sample data and existing content**

The project includes a database export file: `database/server_latest_export.sql`

This contains:
- Pre-configured tables and structure
- Sample articles and content
- Existing admin user(s)
- Categories and settings

### Option B: Fresh Database
✅ **Use this if you want to start completely fresh**

You'll:
- Run migrations to create empty tables
- Optionally seed with basic sample data
- Create your own admin user
- Build content from scratch

💡 **Recommendation**: Use Option A (import existing database) for faster setup and to see how the application works with real content.

---

## System Requirements

Before starting, ensure your development machine or server meets these requirements:

### Development Environment
- **Operating System**: Windows 10/11, macOS 10.15+, or Linux (Ubuntu 20.04+)
- **PHP**: 8.2 or higher
- **Composer**: 2.6 or higher (PHP dependency manager)
- **Node.js**: 18.x or higher (for frontend assets)
- **npm**: 9.x or higher (comes with Node.js)
- **Database**: MySQL 8.0+ or MariaDB 10.3+
- **Git**: 2.30+ (for Approach 2)
- **Docker**: 24.x+ and Docker Compose 2.x+ (optional, for containerized development)

### Production Server
- **PHP**: 8.2 or higher with required extensions
- **Web Server**: Nginx 1.18+ or Apache 2.4+ with mod_rewrite
- **Database**: MySQL 8.0+ or MariaDB 10.3+
- **SSL Certificate**: Required for HTTPS
- **Minimum RAM**: 2GB (4GB recommended)
- **Disk Space**: 5GB minimum

### Required PHP Extensions
```
php-cli
php-common
php-curl
php-mbstring
php-mysql
php-xml
php-zip
php-bcmath
php-json
php-gd
php-fileinfo
php-tokenizer
```

---

## Approach 1: USB/Manual File Transfer

This approach is ideal when you receive the application files via USB drive or download as a ZIP archive.

### Step 1: Obtain and Extract Files

**If you have a ZIP file:**
1. Copy the ZIP file from USB drive to your computer (e.g., `Desktop` or `Documents`)
2. Right-click the ZIP file and select "Extract All" (Windows) or double-click (macOS/Linux)
3. Extract to a location like `C:\Projects\kabar-jogja` (Windows) or `~/Projects/kabar-jogja` (macOS/Linux)

**If you have a folder:**
1. Copy the entire project folder from USB drive
2. Place it in your desired location (e.g., `C:\Projects\kabar-jogja`)

### Step 2: Verify File Structure

Open the extracted folder and verify these key files and directories exist:
```
kabar-jogja/
├── app/                  # Application core files
├── bootstrap/            # Framework bootstrap
├── config/              # Configuration files
├── database/            # Migrations and seeders
├── public/              # Web server document root
├── resources/           # Views, CSS, JS source files
├── routes/              # Application routes
├── storage/             # File storage and logs
├── vendor/              # PHP dependencies (may be empty)
├── .env.example         # Environment template
├── artisan              # Laravel command-line tool
├── composer.json        # PHP dependencies list
├── package.json         # Node.js dependencies list
├── docker-compose.yml   # Docker configuration
└── README.md            # Project information
```

### Step 3: Install PHP and Required Tools

**Windows:**
1. Download PHP from https://windows.php.net/download/
2. Extract to `C:\php`
3. Add `C:\php` to system PATH
4. Download Composer from https://getcomposer.org/download/
5. Run Composer installer
6. Download Node.js from https://nodejs.org/ (LTS version)
7. Run Node.js installer

**macOS:**
```bash
# Install Homebrew (if not installed)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP
brew install php@8.2

# Install Composer
brew install composer

# Install Node.js
brew install node@18
```

**Linux (Ubuntu/Debian):**
```bash
# Update package list
sudo apt update

# Install PHP and extensions
sudo apt install -y php8.2 php8.2-cli php8.2-common php8.2-curl \
  php8.2-mbstring php8.2-mysql php8.2-xml php8.2-zip php8.2-bcmath \
  php8.2-gd php8.2-fileinfo php8.2-tokenizer

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs
```

### Step 4: Install MySQL Database

**Windows:**
1. Download MySQL Installer from https://dev.mysql.com/downloads/installer/
2. Run installer and select "Developer Default"
3. Set root password (remember this!)
4. Complete installation

**macOS:**
```bash
# Install MySQL
brew install mysql

# Start MySQL service
brew services start mysql

# Secure installation
mysql_secure_installation
```

**Linux:**
```bash
# Install MySQL
sudo apt install -y mysql-server

# Start MySQL service
sudo systemctl start mysql
sudo systemctl enable mysql

# Secure installation
sudo mysql_secure_installation
```

### Step 5: Setup Database

You have **two options** for database setup:

#### Option A: Import Existing Database (Recommended)

If you received the project with sample data, import the provided database:

```bash
# Login to MySQL (enter root password when prompted)
mysql -u root -p
```

In MySQL prompt:
```sql
-- Create database
CREATE DATABASE kabarjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'kabarjogja_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja_user'@'localhost';
FLUSH PRIVILEGES;

-- Use the database
USE kabarjogja;

-- Import the database file
source /path/to/kabar-jogja/database/server_latest_export.sql;

EXIT;
```

**Or use command line:**
```bash
# Windows
mysql -u root -p kabarjogja < C:\Projects\kabar-jogja\database\server_latest_export.sql

# macOS/Linux
mysql -u root -p kabarjogja < ~/Projects/kabar-jogja/database/server_latest_export.sql
```

✅ **Skip to Step 6** if you imported the database.

#### Option B: Create Fresh Database

If you want to start with an empty database:

```bash
# Login to MySQL
mysql -u root -p
```

In MySQL prompt:
```sql
CREATE DATABASE kabarjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kabarjogja_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

⚠️ **Note:** If using fresh database, you'll need to run migrations in Step 10.

### Step 6: Configure Environment

1. Open your project folder in terminal/command prompt:
   ```bash
   cd C:\Projects\kabar-jogja    # Windows
   cd ~/Projects/kabar-jogja     # macOS/Linux
   ```

2. Copy environment example file:
   ```bash
   # Windows (Command Prompt)
   copy .env.example .env
   
   # Windows (PowerShell)
   Copy-Item .env.example .env
   
   # macOS/Linux
   cp .env.example .env
   ```

3. Open `.env` file in text editor (Notepad++, VS Code, nano, etc.) and configure:

   ```env
   APP_NAME="Kabar Jogja"
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8087
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kabarjogja
   DB_USERNAME=kabarjogja_user
   DB_PASSWORD=your_secure_password
   
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

4. Save and close the file

### Step 7: Install PHP Dependencies

In your project folder terminal:

```bash
# Install all PHP packages
composer install
```

This will download all required PHP libraries into the `vendor/` folder. Wait for completion (may take 2-5 minutes).

### Step 8: Install Node.js Dependencies

```bash
# Install all Node.js packages
npm install
```

This will download frontend dependencies into `node_modules/` folder (may take 3-10 minutes).

### Step 9: Generate Application Key

```bash
# Generate unique application encryption key
php artisan key:generate
```

This automatically updates the `APP_KEY` in your `.env` file.

### Step 10: Run Database Migrations

**Only if you chose Option B (Fresh Database) in Step 5:**

```bash
# Create all database tables
php artisan migrate
```

Type `yes` when prompted to confirm.

**If you imported the existing database (Option A), skip this step** - your tables already exist!

### Step 11: Seed Initial Data (Optional)

**Only if you chose Option B (Fresh Database):**

```bash
# Populate database with sample data
php artisan db:seed
```

**If you imported the existing database (Option A), skip this step** - you already have data!

### Step 12: Create Storage Symbolic Link

```bash
# Link public storage for file uploads
php artisan storage:link
```

### Step 13: Build Frontend Assets

```bash
# Compile CSS and JavaScript
npm run build
```

### Step 14: Start Development Server

**Option A: Using Docker (Recommended)**

1. Ensure Docker Desktop is installed and running
2. Start all services:
   ```bash
   docker-compose up -d
   ```
3. Access application at: http://localhost:8087

**Option B: Using PHP Built-in Server**

```bash
# Start server
php artisan serve --host=0.0.0.0 --port=8000
```

Access at: http://localhost:8000

### Step 15: Create Admin User

**If you imported the existing database (Option A):**

You can use the existing admin credentials provided with the database export.

**If you created a fresh database (Option B):**

```bash
# Create Filament admin user
php artisan make:filament-user
```

Enter details when prompted:
- Name: Your Name
- Email: admin@example.com
- Password: (secure password)

### Step 16: Verify Installation

1. Open browser and visit http://localhost:8087 (Docker) or http://localhost:8000 (PHP server)
2. You should see the Kabar Jogja homepage
3. Visit http://localhost:8087/admin to access admin panel
4. Login with your admin credentials

✅ **Setup Complete!** You can now start developing.

---

## Approach 2: Git Repository Clone

This approach is ideal for developers who want to track changes and contribute to the project.

### Step 1: Install Prerequisites

Follow **Step 3** and **Step 4** from Approach 1 to install:
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL

Additionally, install Git:

**Windows:**
1. Download Git from https://git-scm.com/download/win
2. Run installer with default options

**macOS:**
```bash
brew install git
```

**Linux:**
```bash
sudo apt install -y git
```

### Step 2: Configure Git

```bash
# Set your identity
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Verify configuration
git config --list
```

### Step 3: Clone Repository

1. Choose a directory for your project:
   ```bash
   # Windows
   cd C:\Projects
   
   # macOS/Linux
   cd ~/Projects
   ```

2. Clone the repository:

   **If repository is public:**
   ```bash
   git clone https://github.com/YOUR-USERNAME/kabar-jogja.git
   cd kabar-jogja
   ```

   **If repository is private (requires authentication):**
   ```bash
   git clone https://github.com/YOUR-USERNAME/kabar-jogja.git
   # Enter GitHub username and password/token when prompted
   cd kabar-jogja
   ```

   **Using SSH (if you have SSH keys set up):**
   ```bash
   git clone git@github.com:YOUR-USERNAME/kabar-jogja.git
   cd kabar-jogja
   ```

3. Verify clone:
   ```bash
   # Check current branch
   git branch
   
   # View repository status
   git status
   ```

### Step 4: Complete Application Setup

Now follow **Steps 5-16** from Approach 1:
- Step 5: Create Database
- Step 6: Configure Environment
- Step 7: Install PHP Dependencies
- Step 8: Install Node.js Dependencies
- Step 9: Generate Application Key
- Step 10: Run Database Migrations
- Step 11: Seed Initial Data
- Step 12: Create Storage Link
- Step 13: Build Frontend Assets
- Step 14: Start Development Server
- Step 15: Create Admin User
- Step 16: Verify Installation

### Step 5: Working with Git (Daily Development)

**Before starting work:**
```bash
# Get latest changes from repository
git pull origin main
```

**After making changes:**
```bash
# Check what files changed
git status

# Add specific files
git add path/to/file.php

# Or add all changes
git add .

# Commit with descriptive message
git commit -m "Add feature: article category filter"

# Push to repository
git push origin main
```

**Creating a feature branch:**
```bash
# Create and switch to new branch
git checkout -b feature/article-comments

# Make your changes...

# Commit changes
git add .
git commit -m "Implement article comments feature"

# Push branch to repository
git push origin feature/article-comments
```

### Step 6: Updating Your Local Copy

When team members make changes:

```bash
# Get latest changes
git fetch origin

# Merge changes into your current branch
git pull origin main

# If dependencies changed, update them
composer install
npm install

# If database changed, run migrations
php artisan migrate

# Rebuild frontend assets
npm run build
```

---

## Development Environment Setup

### Using Docker (Recommended for Development)

Docker provides an isolated, consistent environment across different operating systems. This means your development environment will work exactly the same on Windows, macOS, or Linux.

#### Why Use Docker?

✅ **Consistency**: Same environment for all developers  
✅ **Isolation**: No conflicts with other projects  
✅ **Easy Setup**: No need to install PHP, MySQL, Redis separately  
✅ **Clean**: Remove everything easily without affecting your system  
✅ **Production-like**: Similar to production server environment

#### Prerequisites

Before starting, ensure you have:

1. **Docker Desktop** installed and running
   - Windows: https://docs.docker.com/desktop/install/windows-install/
   - macOS: https://docs.docker.com/desktop/install/mac-install/
   - Linux: https://docs.docker.com/desktop/install/linux-install/

2. **System Requirements**:
   - 8GB RAM minimum (16GB recommended)
   - 20GB free disk space
   - CPU with virtualization support enabled

3. **Verify Docker Installation**:
   ```bash
   docker --version
   docker-compose --version
   ```

#### Understanding the Docker Setup

The project uses `docker-compose.yml` which defines three services:

1. **app** (magang-server-app): PHP application with FrankenPHP
   - Runs Laravel application
   - Exposed on port 8087
   - Contains all your PHP code

2. **db** (magang-server-db): MySQL 8.0 database
   - Stores all application data
   - Exposed on port 3308 (to avoid conflict with local MySQL on 3306)
   - Data persists in Docker volume

3. **redis** (magang-server-redis): Redis cache server
   - Used for caching and sessions
   - Exposed on port 6380
   - Improves application performance

#### Step 1: Prepare Environment Configuration

Navigate to your project directory:

```bash
# Windows
cd C:\Projects\kabar-jogja

# macOS/Linux
cd ~/Projects/kabar-jogja
```

Copy the environment example file:

```bash
# macOS/Linux
cp .env.example .env

# Windows (Command Prompt)
copy .env.example .env

# Windows (PowerShell)
Copy-Item .env.example .env
```

Edit `.env` file with a text editor and update these Docker-specific values:

```env
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8087

# Database configuration for Docker
DB_CONNECTION=mysql
DB_HOST=magang-server-db          # Container name, NOT localhost
DB_PORT=3306                       # Internal port, NOT 3308
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=secret

# Cache and Session
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

# Redis configuration (optional)
REDIS_HOST=magang-server-redis    # Container name
REDIS_PASSWORD=null
REDIS_PORT=6379
```

💡 **Important Notes:**
- Use container names (e.g., `magang-server-db`) not `localhost` for inter-container communication
- Use internal ports (3306, 6379) inside containers
- Use external ports (3308, 6380) when connecting from your host machine

#### Step 2: Start Docker Containers

Start all services in detached mode (background):

```bash
docker-compose up -d
```

**What happens during startup:**
1. Downloads Docker images if not present (first time only, ~2-5 minutes)
2. Builds custom application image based on Dockerfile
3. Creates network for containers to communicate
4. Starts MySQL database container
5. Starts Redis cache container
6. Starts application container
7. Creates persistent volumes for data

**Monitor the startup process:**

```bash
# Watch logs in real-time
docker-compose logs -f

# Watch specific service
docker-compose logs -f app

# Press Ctrl+C to stop watching (containers keep running)
```

**Verify all containers are running:**

```bash
docker-compose ps
```

Expected output:
```
NAME                   STATUS    PORTS
magang-server-app      Up        0.0.0.0:8087->8080/tcp
magang-server-db       Up        0.0.0.0:3308->3306/tcp
magang-server-redis    Up        0.0.0.0:6380->6379/tcp
```

#### Step 3: Install Application Dependencies

Now install PHP and Node.js dependencies inside the container:

**Enter the application container:**

```bash
docker exec -it magang-server-app bash
```

You're now inside the container. Your prompt will change to something like `root@abc123:/app#`

**Inside the container, run these commands:**

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Build frontend assets (CSS/JS)
npm run build

# Generate application encryption key
php artisan key:generate

# Create symbolic link for file uploads
php artisan storage:link
```

**Setup Database - Choose one option:**

**Option A: Import Existing Database (Recommended)**

If you want to start with sample content:

```bash
# Import the database (password: secret)
mysql -h magang-server-db -u root -psecret magang_news_new < /app/database/server_latest_export.sql
```

✅ This imports:
- Database structure
- Sample articles
- Categories
- Existing admin users
- All settings

**Option B: Fresh Database**

If you want to start from scratch:

```bash
# Run migrations to create tables
php artisan migrate

# Seed with basic sample data
php artisan db:seed
```

**Exit the container:**

```bash
exit
```

You're back to your host machine terminal.

#### Step 4: Create or Access Admin User

**If you imported existing database:**

Use the admin credentials provided with the database export.

**If you created fresh database:**

```bash
# Create admin user (run from host machine)
docker exec -it magang-server-app php artisan make:filament-user
```

Follow the prompts:
- Name: Your Name
- Email: admin@example.com
- Password: Choose secure password

#### Step 5: Access Your Application

Open your browser and visit:

- **Frontend Homepage**: http://localhost:8087
- **Admin Panel**: http://localhost:8087/admin
- **Admin Login**: Use credentials from Step 4

**Database Access (Optional):**

Connect using database management tools:
- **Host**: localhost or 127.0.0.1
- **Port**: 3308 (NOT 3306!)
- **Username**: root
- **Password**: secret
- **Database**: magang_news_new

**Recommended Tools:**
- TablePlus
- DBeaver
- MySQL Workbench
- phpMyAdmin (can be added to docker-compose.yml)

#### Managing Docker Environment

**View Container Status:**

```bash
# List running containers
docker-compose ps

# Detailed container info
docker ps

# Check container resource usage
docker stats
```

**View Container Logs:**

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f db
docker-compose logs -f redis

# Last 100 lines
docker-compose logs --tail=100 app

# Since specific time
docker-compose logs --since 2024-12-28 app
```

**Execute Commands in Container:**

```bash
# Run single command
docker exec -it magang-server-app php artisan list

# Clear cache
docker exec -it magang-server-app php artisan cache:clear

# Run migrations
docker exec -it magang-server-app php artisan migrate

# Create new migration
docker exec -it magang-server-app php artisan make:migration create_posts_table

# Interactive shell
docker exec -it magang-server-app bash
```

**Restart Services:**

```bash
# Restart all services
docker-compose restart

# Restart specific service
docker-compose restart app

# Rebuild and restart
docker-compose up -d --build
```

**Stop Services:**

```bash
# Stop all containers (keeps data)
docker-compose stop

# Stop and remove containers (keeps data)
docker-compose down

# Stop, remove containers AND delete all data (fresh start)
docker-compose down -v
```

⚠️ **Warning:** `docker-compose down -v` deletes all database data!

**Clean Up Resources:**

```bash
# Remove unused containers
docker container prune

# Remove unused images
docker image prune

# Remove unused volumes
docker volume prune

# Remove everything unused
docker system prune -a
```

#### Daily Development Workflow

**Starting Your Day:**

```bash
# 1. Navigate to project
cd ~/Projects/kabar-jogja

# 2. Start containers
docker-compose up -d

# 3. Check everything is running
docker-compose ps

# 4. Start coding!
```

**Making Code Changes:**

- PHP files: Changes reflect immediately (hot reload)
- Blade templates: Changes reflect immediately
- CSS/JS: Need to rebuild assets

**Rebuild Frontend Assets (when CSS/JS changes):**

```bash
# Development build (faster, watch for changes)
docker exec -it magang-server-app npm run dev

# Production build (optimized)
docker exec -it magang-server-app npm run build
```

**Run Artisan Commands:**

```bash
# Clear cache
docker exec -it magang-server-app php artisan cache:clear

# Create controller
docker exec -it magang-server-app php artisan make:controller ArticleController

# Run specific migration
docker exec -it magang-server-app php artisan migrate --path=/database/migrations/2024_12_28_create_posts.php

# Laravel Tinker (interactive shell)
docker exec -it magang-server-app php artisan tinker
```

**End of Day:**

```bash
# Option 1: Keep containers running (recommended)
# Just close your terminal - containers keep running

# Option 2: Stop containers (saves resources)
docker-compose stop

# Option 3: Stop and remove (clean slate next time)
docker-compose down
```

#### Troubleshooting Docker Development

**Port Already in Use:**

```bash
# Find what's using port 8087
# Linux/macOS:
lsof -i :8087

# Windows (PowerShell):
Get-Process -Id (Get-NetTCPConnection -LocalPort 8087).OwningProcess

# Solution: Change port in docker-compose.yml
ports:
  - "8088:8080"  # Use 8088 instead
```

**Cannot Connect to Database:**

```bash
# Verify database container is running
docker-compose ps

# Check database logs
docker-compose logs db

# Test connection from app container
docker exec -it magang-server-app mysql -h magang-server-db -u root -psecret -e "SHOW DATABASES;"
```

**Container Keeps Restarting:**

```bash
# Check logs for errors
docker-compose logs app

# Common issues:
# - Port conflict
# - Invalid .env configuration
# - Missing dependencies
```

**Composer/NPM Install Fails:**

```bash
# Clear cache and retry
docker exec -it magang-server-app rm -rf vendor node_modules
docker exec -it magang-server-app composer clear-cache
docker exec -it magang-server-app npm cache clean --force

# Reinstall
docker exec -it magang-server-app composer install
docker exec -it magang-server-app npm install
```

**Need to Start Fresh:**

```bash
# Nuclear option - remove everything and start over
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d

# Then reinstall dependencies (see Step 3)
```

**Performance Issues:**

```bash
# Check resource usage
docker stats

# Allocate more resources in Docker Desktop:
# Settings > Resources > Adjust CPU/Memory

# Enable file sharing for better performance:
# Settings > Resources > File Sharing
```

#### Advanced Docker Tips

**Running Background Tasks:**

```bash
# Queue worker
docker exec -d magang-server-app php artisan queue:work

# Schedule runner (for cron jobs)
docker exec -d magang-server-app php artisan schedule:work
```

**Database Backups:**

```bash
# Backup database
docker exec magang-server-db mysqldump -u root -psecret magang_news_new > backup.sql

# Restore database
docker exec -i magang-server-db mysql -u root -psecret magang_news_new < backup.sql
```

**Access MySQL CLI:**

```bash
# From host machine
docker exec -it magang-server-db mysql -u root -psecret magang_news_new

# Inside container
docker exec -it magang-server-db bash
mysql -u root -psecret
```

**Multiple Environments:**

```bash
# Copy docker-compose.yml
cp docker-compose.yml docker-compose.dev.yml

# Edit ports to avoid conflicts
# Run with specific file
docker-compose -f docker-compose.dev.yml up -d
```

### Using Local PHP Server (Alternative)

If you prefer not using Docker:

#### Step 1: Start Database

Ensure MySQL is running on your machine.

#### Step 2: Update Environment

Edit `.env`:
```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kabarjogja
DB_USERNAME=kabarjogja_user
DB_PASSWORD=your_password
```

#### Step 3: Start Development Server

```bash
# In one terminal - Start Laravel
php artisan serve --host=0.0.0.0 --port=8000

# In another terminal - Watch for asset changes (optional)
npm run dev
```

Access at: http://localhost:8000

---

## Production Deployment

### Pre-Deployment Checklist

Before deploying to production server:

- [ ] Local testing completed successfully
- [ ] All features working as expected
- [ ] Database migrations tested
- [ ] Environment variables documented
- [ ] SSL certificate ready (for HTTPS)
- [ ] Backup strategy planned
- [ ] Server access credentials available

### Method 1: Shared Hosting (cPanel)

Ideal for small to medium traffic websites with managed hosting.

#### Step 1: Prepare Production Files

On your local machine:

```bash
# Navigate to project
cd /path/to/kabar-jogja

# Build production assets
npm run build

# Create deployment archive
# Windows PowerShell:
Compress-Archive -Path * -DestinationPath kabarjogja-deploy.zip -Force

# macOS/Linux:
tar -czf kabarjogja-deploy.tar.gz \
  --exclude='.git' \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='.env' \
  --exclude='storage/logs/*' \
  .
```

#### Step 2: Upload to Server

1. Login to **cPanel**
2. Open **File Manager**
3. Navigate to your domain directory (e.g., `public_html` or `domains/yourdomain.com`)
4. Upload `kabarjogja-deploy.zip` or `kabarjogja-deploy.tar.gz`
5. Right-click the archive → **Extract**
6. Delete the archive file after extraction

#### Step 3: Setup Production Database

1. In cPanel, go to **MySQL Databases**
2. **Create New Database**:
   - Database Name: `kabarjogja`
   - Click "Create Database"
3. **Create Database User**:
   - Username: `kabarjogja_admin`
   - Password: Generate strong password (save it securely!)
   - Click "Create User"
4. **Grant Privileges**:
   - Select user `kabarjogja_admin`
   - Select database `kabarjogja`
   - Grant **ALL PRIVILEGES**
   - Click "Add"

5. **Import Database (Choose one option):**

   **Option A: Import Existing Database (Recommended)**
   
   If you have the database export file:
   
   - Go to **phpMyAdmin** in cPanel
   - Select `kabarjogja` database
   - Click **Import** tab
   - Click **Choose File**
   - Upload `database/server_latest_export.sql`
   - Click **Go** to import
   
   Or via SSH/Terminal:
   ```bash
   mysql -u kabarjogja_admin -p kabarjogja < /path/to/database/server_latest_export.sql
   ```

   **Option B: Fresh Database**
   
   You'll run migrations later in Step 10.

#### Step 4: Configure Production Environment

1. In **File Manager**, navigate to your project directory
2. Find `.env.example` file
3. Right-click → **Copy** → Name it `.env`
4. Right-click `.env` → **Edit**
5. Update with production values:

```env
APP_NAME="Kabar Jogja"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpanel_username_kabarjogja
DB_USERNAME=cpanel_username_kabarjogja_admin
DB_PASSWORD=your_database_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Kabar Jogja"
```

6. Save and close

#### Step 5: Install Dependencies via SSH/Terminal

Access via **SSH** or cPanel **Terminal**:

```bash
# Navigate to project
cd public_html/yourdomain.com

# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# If composer command not found, try:
/usr/local/bin/composer install --optimize-autoloader --no-dev

# Or if you have composer.phar in your home directory:
php ~/composer.phar install --optimize-autoloader --no-dev
```

#### Step 6: Configure Web Server Document Root

**Option A: Using Subdomain/Addon Domain (Recommended)**

1. In cPanel, go to **Domains**
2. Find your domain
3. Click **Manage**
4. Change **Document Root** to: `/home/username/public_html/yourdomain.com/public`
5. Click **Save**

**Option B: Main Domain Setup**

If project is in `public_html`:

```bash
cd /home/username/public_html

# Move public directory contents to root
mv public/* ./
mv public/.htaccess ./
rm -rf public/

# Edit index.php
nano index.php
```

Update paths in `index.php`:
```php
<?php
// Change these two lines:
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
```

#### Step 7: Generate Application Key

```bash
php artisan key:generate
```

This updates `APP_KEY` in `.env` automatically.

#### Step 8: Setup File Permissions

```bash
# Set proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod 644 .env

# If needed, change ownership
chown -R username:username storage
chown -R username:username bootstrap/cache
```

#### Step 9: Create Storage Link

```bash
php artisan storage:link
```

#### Step 10: Run Database Migrations

**Only if you chose fresh database (Option B in Step 3):**

```bash
# Create all tables
php artisan migrate --force

# Seed initial data (optional)
php artisan db:seed --force
```

**If you imported existing database (Option A), skip this step!**

#### Step 11: Optimize for Production

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize Composer autoloader
composer dump-autoload --optimize
```

#### Step 12: Setup Scheduled Tasks (Cron)

1. In cPanel, go to **Cron Jobs**
2. Add new cron job:
   - Minute: `*`
   - Hour: `*`
   - Day: `*`
   - Month: `*`
   - Weekday: `*`
   - Command:
     ```
     cd /home/username/public_html/yourdomain.com && php artisan schedule:run >> /dev/null 2>&1
     ```

#### Step 13: Enable HTTPS

1. In cPanel, go to **SSL/TLS Status**
2. Find your domain
3. Click **Run AutoSSL** (if available)
4. Wait for certificate installation

**Force HTTPS** - Edit `.htaccess` in public directory:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Existing Laravel rules
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

#### Step 14: Access Administrator Account

**If you imported existing database:**

Use the admin credentials provided with the database export.

**If you created fresh database:**

```bash
php artisan make:filament-user
```

Enter:
- Name: Admin Name
- Email: admin@yourdomain.com
- Password: Secure password

#### Step 15: Verify Deployment

1. Visit https://yourdomain.com
2. Check homepage loads correctly
3. Visit https://yourdomain.com/admin
4. Login with admin credentials
5. Test creating content
6. Verify file uploads work
7. Check all features

✅ **Production deployment complete!**

---

### Method 2: VPS/Cloud Server (Ubuntu)


Ideal for high-traffic websites and full server control.

#### Step 1: Initial Server Setup

Connect to your server via SSH:

```bash
ssh root@your_server_ip
```

Update system packages:

```bash
# Update package lists
apt update && apt upgrade -y

# Install essential utilities
apt install -y software-properties-common curl wget git unzip zip
```

#### Step 2: Install PHP 8.2

```bash
# Add PHP repository
add-apt-repository ppa:ondrej/php -y
apt update

# Install PHP and required extensions
apt install -y php8.2-fpm php8.2-cli php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip php8.2-gd \
  php8.2-intl php8.2-soap php8.2-tokenizer php8.2-fileinfo

# Verify installation
php -v
```

#### Step 3: Install MySQL 8.0

```bash
# Install MySQL
apt install -y mysql-server

# Start and enable MySQL
systemctl start mysql
systemctl enable mysql

# Secure MySQL installation
mysql_secure_installation
```

Answer prompts:
- Set root password: **Yes** (choose strong password)
- Remove anonymous users: **Yes**
- Disallow root login remotely: **Yes**
- Remove test database: **Yes**
- Reload privilege tables: **Yes**

Create and setup application database:

```bash
# Login to MySQL
mysql -u root -p
```

Run SQL commands:

```sql
CREATE DATABASE kabarjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kabarjogja'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**Import existing database (if available):**

```bash
# If you have the database export file
mysql -u kabarjogja -p kabarjogja < /var/www/kabarjogja/database/server_latest_export.sql
```

**Or proceed with fresh database** and run migrations later.

#### Step 4: Install Composer

```bash
# Download and install Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer

# Verify installation
composer --version
```

#### Step 5: Install Node.js and npm

```bash
# Install Node.js 18.x LTS
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs

# Verify installation
node -v
npm -v
```

#### Step 6: Install Nginx

```bash
# Install Nginx
apt install -y nginx

# Start and enable Nginx
systemctl start nginx
systemctl enable nginx

# Verify installation
systemctl status nginx
```

#### Step 7: Deploy Application Files

**Option A: Clone from Git Repository**

```bash
# Create application directory
mkdir -p /var/www/kabarjogja
cd /var/www/kabarjogja

# Clone repository
git clone https://github.com/YOUR-USERNAME/kabar-jogja.git .
```

**Option B: Upload via SCP/SFTP**

On your local machine:

```bash
# Create deployment archive
tar -czf kabarjogja.tar.gz \
  --exclude='.git' \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='.env' \
  .

# Upload to server
scp kabarjogja.tar.gz root@your_server_ip:/var/www/

# On server, extract
cd /var/www
tar -xzf kabarjogja.tar.gz -C kabarjogja
rm kabarjogja.tar.gz
```

#### Step 8: Configure Application

```bash
cd /var/www/kabarjogja

# Copy environment file
cp .env.example .env

# Edit environment
nano .env
```

Update with production values:

```env
APP_NAME="Kabar Jogja"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kabarjogja
DB_USERNAME=kabarjogja
DB_PASSWORD=secure_password_here

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

Save and exit (Ctrl+X, Y, Enter).

#### Step 9: Install Dependencies and Setup

```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies and build assets
npm install
npm run build

# Generate application key
php artisan key:generate

# Create storage link
php artisan storage:link

# Run migrations (only if you didn't import existing database)
php artisan migrate --force

# Seed database (optional, only for fresh database)
php artisan db:seed --force

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer dump-autoload --optimize
```

#### Step 10: Set Proper Permissions

```bash
# Change ownership to web server user
chown -R www-data:www-data /var/www/kabarjogja

# Set directory permissions
find /var/www/kabarjogja -type d -exec chmod 755 {} \;

# Set file permissions
find /var/www/kabarjogja -type f -exec chmod 644 {} \;

# Set writable directories
chmod -R 775 /var/www/kabarjogja/storage
chmod -R 775 /var/www/kabarjogja/bootstrap/cache
```

#### Step 11: Configure Nginx

Create Nginx server block:

```bash
nano /etc/nginx/sites-available/kabarjogja
```

Add configuration:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/kabarjogja/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    index index.php index.html;
    charset utf-8;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_proxied any;
    gzip_comp_level 6;
    gzip_types text/plain text/css text/xml text/javascript 
               application/json application/javascript application/xml+rss;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static files
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Save and enable site:

```bash
# Create symbolic link
ln -s /etc/nginx/sites-available/kabarjogja /etc/nginx/sites-enabled/

# Test configuration
nginx -t

# Restart Nginx
systemctl restart nginx
```

#### Step 12: Install SSL Certificate

```bash
# Install Certbot
apt install -y certbot python3-certbot-nginx

# Obtain and install certificate
certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Follow prompts:
# - Enter email address
# - Agree to terms
# - Choose to redirect HTTP to HTTPS (recommended)

# Test auto-renewal
certbot renew --dry-run
```

#### Step 13: Setup Scheduled Tasks (Cron)

```bash
# Edit crontab for www-data user
crontab -e -u www-data
```

Add line:

```
* * * * * cd /var/www/kabarjogja && php artisan schedule:run >> /dev/null 2>&1
```

Save and exit.

#### Step 14: Setup Queue Worker (Optional)

If using queues, install Supervisor:

```bash
# Install Supervisor
apt install -y supervisor

# Create worker configuration
nano /etc/supervisor/conf.d/kabarjogja-worker.conf
```

Add:

```ini
[program:kabarjogja-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/kabarjogja/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/kabarjogja/storage/logs/worker.log
stopwaitsecs=3600
```

Start worker:

```bash
supervisorctl reread
supervisorctl update
supervisorctl start kabarjogja-worker:*
```

#### Step 15: Configure Firewall

```bash
# Install UFW firewall
apt install -y ufw

# Allow SSH (important!)
ufw allow 22/tcp

# Allow HTTP and HTTPS
ufw allow 80/tcp
ufw allow 443/tcp

# Enable firewall
ufw enable

# Check status
ufw status
```

#### Step 16: Access Admin User

**If you imported existing database:**

Use the admin credentials provided with the database export.

**If you created fresh database:**

```bash
cd /var/www/kabarjogja
sudo -u www-data php artisan make:filament-user
```

#### Step 17: Final Verification

1. Visit https://yourdomain.com
2. Check homepage displays correctly
3. Visit https://yourdomain.com/admin
4. Login and test admin panel
5. Create test article
6. Verify all features work

✅ **VPS deployment complete!**

---

## Troubleshooting

### Common Issues and Solutions

#### Database Connection Failed

**Symptoms:**
- Error: "SQLSTATE[HY000] [2002] Connection refused"
- Cannot connect to database

**Solutions:**

1. **Check database service is running:**
   ```bash
   # MySQL
   systemctl status mysql
   
   # If not running, start it:
   systemctl start mysql
   ```

2. **Verify credentials in `.env`:**
   ```bash
   # Open .env file
   nano .env
   
   # Check these values match your database:
   # DB_HOST=127.0.0.1 (or localhost)
   # DB_PORT=3306
   # DB_DATABASE=kabarjogja
   # DB_USERNAME=your_username
   # DB_PASSWORD=your_password
   ```

3. **Test database connection:**
   ```bash
   # Try connecting with mysql client
   mysql -h 127.0.0.1 -u your_username -p kabarjogja
   ```

4. **Clear cached config:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

---

#### Storage/Permission Errors

**Symptoms:**
- "The stream or file could not be opened"
- "Permission denied" errors
- Cannot upload files

**Solutions:**

```bash
# Fix ownership (Linux/VPS)
chown -R www-data:www-data storage bootstrap/cache

# Fix permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# On cPanel/shared hosting
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Recreate storage link
php artisan storage:link
```

---

#### 500 Internal Server Error

**Symptoms:**
- Blank white page
- "Whoops, something went wrong"
- HTTP 500 error

**Solutions:**

1. **Check error logs:**
   ```bash
   # Laravel log
   tail -f storage/logs/laravel.log
   
   # Nginx error log (VPS)
   tail -f /var/log/nginx/error.log
   
   # Apache error log (cPanel)
   tail -f /usr/local/apache/logs/error_log
   ```

2. **Enable debug mode temporarily:**
   ```env
   # In .env file
   APP_DEBUG=true
   ```
   Visit site to see detailed error, then set back to `false`.

3. **Clear all caches:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

4. **Check `.env` file exists:**
   ```bash
   ls -la .env
   ```

5. **Regenerate application key:**
   ```bash
   php artisan key:generate
   ```

---

#### Assets Not Loading (CSS/JS Missing)

**Symptoms:**
- Page loads but no styling
- JavaScript not working
- 404 errors for CSS/JS files

**Solutions:**

1. **Rebuild assets:**
   ```bash
   npm install
   npm run build
   ```

2. **Check public directory:**
   - Ensure `public/build/` directory exists
   - Verify files are present in `public/build/assets/`

3. **Clear browser cache:**
   - Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)

4. **Check web server configuration:**
   - Ensure document root points to `public/` folder
   - Verify `.htaccess` file exists in `public/` directory

---

#### Composer Install Fails

**Symptoms:**
- "composer: command not found"
- Memory limit errors
- Dependency conflicts

**Solutions:**

1. **Composer not found:**
   ```bash
   # Use full path
   /usr/local/bin/composer install
   
   # Or install composer
   curl -sS https://getcomposer.org/installer | php
   php composer.phar install
   ```

2. **Memory limit error:**
   ```bash
   # Increase memory limit
   php -d memory_limit=-1 /usr/local/bin/composer install
   ```

3. **Dependency conflicts:**
   ```bash
   # Delete vendor and try again
   rm -rf vendor composer.lock
   composer install
   ```

---

#### Migration Errors

**Symptoms:**
- "Table already exists"
- "Column not found"
- Migration fails

**Solutions:**

1. **Fresh migration (WARNING: Deletes all data):**
   ```bash
   php artisan migrate:fresh
   ```

2. **Rollback and re-run:**
   ```bash
   php artisan migrate:rollback
   php artisan migrate
   ```

3. **Check specific migration:**
   ```bash
   php artisan migrate --path=/database/migrations/specific_migration.php
   ```

4. **Skip existing tables:**
   - Edit migration file
   - Wrap table creation in Schema::hasTable() check

---

#### Admin Panel Not Accessible

**Symptoms:**
- 404 error on /admin
- Cannot login
- Infinite redirect

**Solutions:**

1. **Clear route cache:**
   ```bash
   php artisan route:clear
   php artisan route:cache
   ```

2. **Create admin user:**
   ```bash
   php artisan make:filament-user
   ```

3. **Check Filament installation:**
   ```bash
   composer require filament/filament:"^3.0"
   ```

---

#### Docker Container Issues

**Symptoms:**
- Container exits immediately
- Cannot connect to container
- Port already in use

**Solutions:**

1. **Check container status:**
   ```bash
   docker-compose ps
   docker-compose logs app
   ```

2. **Port conflict:**
   ```bash
   # Edit docker-compose.yml, change port
   ports:
     - "8088:8080"  # Instead of 8087:8080
   ```

3. **Rebuild containers:**
   ```bash
   docker-compose down
   docker-compose up -d --build
   ```

4. **Enter container for debugging:**
   ```bash
   docker exec -it magang-server-app bash
   ```

---

#### SSL/HTTPS Issues

**Symptoms:**
- "Not secure" warning
- Certificate errors
- Mixed content warnings

**Solutions:**

1. **Force HTTPS in `.env`:**
   ```env
   APP_URL=https://yourdomain.com
   ```

2. **Add to public/.htaccess:**
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

3. **Renew SSL certificate:**
   ```bash
   certbot renew
   systemctl reload nginx
   ```

---

## Maintenance

### Regular Maintenance Tasks

#### Daily Monitoring

```bash
# Check application logs
tail -f storage/logs/laravel.log

# Check web server logs
tail -f /var/log/nginx/error.log  # Nginx
tail -f /var/log/apache2/error.log  # Apache

# Check disk space
df -h

# Check memory usage
free -m
```

---

#### Weekly Tasks

**Update Application:**

```bash
cd /var/www/kabarjogja

# Pull latest changes (if using Git)
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev

# Run new migrations
php artisan migrate --force

# Rebuild assets if needed
npm install
npm run build

# Clear and recache
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Check Queue Workers (if using):**

```bash
# Check supervisor status
supervisorctl status

# Restart workers
supervisorctl restart kabarjogja-worker:*
```

---

#### Monthly Tasks

**Database Backup:**

```bash
# Create backup directory
mkdir -p /backups/database

# Backup database
mysqldump -u root -p kabarjogja > /backups/database/kabarjogja_$(date +%Y%m%d).sql

# Compress backup
gzip /backups/database/kabarjogja_$(date +%Y%m%d).sql

# Keep only last 30 days
find /backups/database -name "*.gz" -mtime +30 -delete
```

**Automated Backup Script:**

Create `/usr/local/bin/backup-kabarjogja.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/backups/kabarjogja"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="kabarjogja"
DB_USER="root"
DB_PASS="your_password"

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/kabarjogja/storage/app

# Delete backups older than 30 days
find $BACKUP_DIR -name "*.gz" -mtime +30 -delete

echo "Backup completed: $DATE"
```

Make executable and schedule:

```bash
chmod +x /usr/local/bin/backup-kabarjogja.sh

# Add to crontab (runs daily at 2 AM)
crontab -e
```

Add line:
```
0 2 * * * /usr/local/bin/backup-kabarjogja.sh >> /var/log/backup.log 2>&1
```

**Security Updates:**

```bash
# Update system packages (Ubuntu/Debian)
apt update
apt upgrade -y

# Check PHP updates
apt list --upgradable | grep php

# Update Composer dependencies
cd /var/www/kabarjogja
composer update --no-dev
```

---

#### Performance Optimization

**Enable OPcache (PHP):**

Edit `/etc/php/8.2/fpm/php.ini`:

```ini
[opcache]
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
```

Restart PHP-FPM:
```bash
systemctl restart php8.2-fpm
```

**Database Optimization:**

```bash
# Login to MySQL
mysql -u root -p

# Optimize tables
USE kabarjogja;
OPTIMIZE TABLE articles, categories, users;

# Analyze tables
ANALYZE TABLE articles, categories, users;
```

**Clear Old Sessions:**

```bash
cd /var/www/kabarjogja
php artisan session:gc
```

---

### Monitoring and Alerts

**Setup Log Rotation:**

Create `/etc/logrotate.d/kabarjogja`:

```
/var/www/kabarjogja/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    notifempty
    create 0640 www-data www-data
}
```

**Monitor Disk Usage:**

```bash
# Check storage usage
du -sh /var/www/kabarjogja/storage/*

# Clear old logs manually if needed
find /var/www/kabarjogja/storage/logs -name "*.log" -mtime +30 -delete
```

**Application Health Check:**

Create simple monitoring script `/usr/local/bin/check-kabarjogja.sh`:

```bash
#!/bin/bash
URL="https://yourdomain.com"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" $URL)

if [ $STATUS -ne 200 ]; then
    echo "Website is down! Status: $STATUS"
    # Send alert (email, SMS, etc.)
    # systemctl restart nginx
fi
```

Schedule check every 5 minutes:
```bash
crontab -e
```

Add:
```
*/5 * * * * /usr/local/bin/check-kabarjogja.sh
```

---

### Restore from Backup

**Restore Database:**

```bash
# Decompress backup
gunzip /backups/database/kabarjogja_20240101.sql.gz

# Restore to database
mysql -u root -p kabarjogja < /backups/database/kabarjogja_20240101.sql
```

**Restore Files:**

```bash
# Extract files
tar -xzf /backups/kabarjogja/files_20240101.tar.gz -C /

# Fix permissions
chown -R www-data:www-data /var/www/kabarjogja/storage
chmod -R 775 /var/www/kabarjogja/storage
```

---

### Updating Production

**Safe Update Procedure:**

1. **Backup first:**
   ```bash
   /usr/local/bin/backup-kabarjogja.sh
   ```

2. **Enable maintenance mode:**
   ```bash
   php artisan down
   ```

3. **Pull updates:**
   ```bash
   git pull origin main
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```

4. **Run migrations:**
   ```bash
   php artisan migrate --force
   ```

5. **Clear caches:**
   ```bash
   php artisan cache:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. **Disable maintenance mode:**
   ```bash
   php artisan up
   ```

7. **Verify:**
   - Check homepage loads
   - Test admin panel
   - Verify key features work

---

## Additional Resources

### Useful Commands Reference

```bash
# Application
php artisan list                    # List all available commands
php artisan about                   # Display application information
php artisan optimize                # Cache config, routes, views
php artisan optimize:clear          # Clear all caches

# Database
php artisan db:show                 # Display database information
php artisan db:table users          # Show table structure
php artisan db:monitor              # Monitor database connections

# Cache
php artisan cache:clear             # Clear application cache
php artisan config:cache            # Cache configuration
php artisan route:cache             # Cache routes
php artisan view:cache              # Cache blade views

# Maintenance
php artisan down                    # Enable maintenance mode
php artisan up                      # Disable maintenance mode
php artisan queue:work              # Process queue jobs
php artisan schedule:run            # Run scheduled tasks

# Development
php artisan tinker                  # Interactive shell
php artisan serve                   # Start dev server
php artisan make:model Article      # Create model
php artisan make:controller         # Create controller
```

---

### Security Best Practices

1. **Keep `.env` secure:**
   - Never commit to Git
   - Use strong passwords
   - Restrict file permissions (chmod 644)

2. **Regular updates:**
   - Keep PHP, MySQL, and system packages updated
   - Update Laravel and dependencies monthly

3. **Firewall configuration:**
   - Only open necessary ports (22, 80, 443)
   - Use fail2ban for SSH protection

4. **Database security:**
   - Use separate database user (not root)
   - Grant only necessary privileges
   - Regular backups

5. **HTTPS everywhere:**
   - Force HTTPS redirects
   - Use strong SSL/TLS ciphers
   - Enable HSTS headers

6. **Monitor logs:**
   - Check logs daily for errors
   - Watch for suspicious activity
   - Setup automated alerts

---

## Support and Documentation

### Official Documentation

- **Laravel**: https://laravel.com/docs
- **Filament**: https://filamentphp.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs

### Getting Help

1. Check application logs: `storage/logs/laravel.log`
2. Check web server logs
3. Review this documentation
4. Search Laravel documentation
5. Contact development team

---

**Document Version**: 2.0  
**Last Updated**: December 28, 2024  
**For**: Kabar Jogja News Portal Application

---

## Quick Reference Card

### Essential Commands

| Task | Command |
|------|---------|
| Start development (Docker) | `docker-compose up -d` |
| Start development (PHP) | `php artisan serve` |
| Install dependencies | `composer install && npm install` |
| Build assets | `npm run build` |
| Run migrations | `php artisan migrate` |
| Create admin user | `php artisan make:filament-user` |
| Clear cache | `php artisan optimize:clear` |
| View logs | `tail -f storage/logs/laravel.log` |

### Important Paths

| Item | Path |
|------|------|
| Application root | `/var/www/kabarjogja` |
| Public directory | `/var/www/kabarjogja/public` |
| Environment file | `.env` |
| Configuration | `config/` |
| Logs | `storage/logs/` |
| Uploads | `storage/app/public/` |
| Nginx config | `/etc/nginx/sites-available/kabarjogja` |

### Default Ports

| Service | Port |
|---------|------|
| HTTP | 80 |
| HTTPS | 443 |
| MySQL | 3306 |
| Docker App | 8087 |
| Docker MySQL | 3308 |
| Redis | 6379 |

---

**End of Documentation**
