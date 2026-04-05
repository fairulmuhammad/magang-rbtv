# 📰 Kabar Jogja - News Portal

A modern, full-stack news portal web application built with Laravel and Filament admin panel for RBTV (Radio Republik Televisi) Jogja. This project delivers a complete content management system with a beautiful, responsive frontend and powerful admin interface.

![Laravel](https://img.shields.io/badge/Laravel-12.35.1-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.4.14-777BB4?style=flat&logo=php)
![Filament](https://img.shields.io/badge/Filament-4.0-FFAA00?style=flat)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?style=flat&logo=tailwindcss)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?style=flat&logo=docker)

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Tech Stack](#-tech-stack)
- [Features](#-features)
- [Architecture](#-architecture)
- [Installation](#-installation)
- [Usage](#-usage)
- [Development Journey](#-development-journey)
- [File Structure](#-file-structure)
- [Configuration](#-configuration)
- [Troubleshooting](#-troubleshooting)

---

## 🎯 Overview

**Kabar Jogja** is a comprehensive news portal designed to deliver timely news from Yogyakarta and surrounding areas. The application features a dual-interface system:

1. **Public Frontend** - A beautiful, responsive news website for readers
2. **Admin Backend** - A powerful content management system using Filament

### Key Highlights:
- ✅ Full-stack web application (Frontend + Backend + Database)
- ✅ Role-based access control (Admin, Editor, Author)
- ✅ Real-time article management
- ✅ Advanced search with live suggestions
- ✅ Ad management with click tracking
- ✅ Analytics and metrics dashboard
- ✅ Mobile-responsive design
- ✅ Docker containerization for easy deployment

---

## 🛠️ Tech Stack

### Backend
| Technology | Version | Purpose |
|------------|---------|---------|
| **Laravel** | 12.35.1 | PHP Framework - Core application |
| **PHP** | 8.4.14 | Programming Language |
| **FrankenPHP** | Latest | Modern PHP Application Server |
| **MySQL** | 8.0 | Relational Database |
| **Filament** | 4.0.0 | Admin Panel Framework |
| **Livewire** | 3.x | Real-time UI components |

### Frontend
| Technology | Version | Purpose |
|------------|---------|---------|
| **Blade** | Laravel | Templating Engine |
| **Tailwind CSS** | 3.x | Utility-first CSS Framework |
| **Vite** | 5.x | Frontend Build Tool |
| **JavaScript** | ES6+ | Client-side Interactivity |

### DevOps & Tools
| Technology | Purpose |
|------------|---------|
| **Docker** | Containerization |
| **Docker Compose** | Multi-container orchestration |
| **Git** | Version Control |
| **Composer** | PHP Dependency Manager |
| **NPM** | JavaScript Package Manager |

---

## ✨ Features

### 🌐 Public Frontend Features

#### 1. **Homepage**
- **Featured Articles Section** - Hero banner with main article + sub-articles
- **Latest News (TERBARU)** - Recent articles with thumbnails
- **Popular Articles (TERPOPULER)** - Ranked list of trending articles
- **Other Articles (LAINNYA)** - Grid layout of additional content
- **Sticky Sidebar Ads** - Non-intrusive advertisement placement

#### 2. **Article Detail Page**
- **Full Article Content** - Rich text with images and formatting
- **Author Information** - Byline with author details
- **Category & Tags** - Easy navigation to related content
- **Related Articles** - "Baca Juga" section with similar content
- **Social Sharing** - Share buttons for social media
- **View Tracking** - Analytics for article performance

#### 3. **Category Pages**
- **Category-specific Articles** - Filtered article listings
- **Category Description** - Context about each category
- **Sidebar Widgets** - Popular articles within category
- **Pagination** - Easy navigation through articles

#### 4. **Search Functionality**
- **Live Search** - Real-time search suggestions as you type
- **Multi-field Search** - Search in titles, content, tags
- **Category Filter** - Filter search results by category
- **Autocomplete** - Intelligent suggestion dropdown

#### 5. **Navigation System**
- **2-Layer Sticky Header**:
  - **Top Layer**: Logo + Search Bar + Login Button
  - **Bottom Layer**: Home + Category Menu (Blue navigation bar)
- **Always Visible Search** - Accessible from anywhere
- **Responsive Menu** - Mobile-friendly navigation
- **Category Quick Access** - One-click category browsing

### 🔐 Admin Panel Features (Filament)

#### 1. **Article Management**
- **CRUD Operations** - Create, Read, Update, Delete articles
- **Rich Text Editor** - TipTap editor with formatting tools
- **Image Upload** - Featured image management
- **SEO Fields** - Meta descriptions, keywords
- **Scheduling** - Publish/draft status with date scheduling
- **Priority Control** - Display priority (0-100)
- **Featured Flag** - Mark articles as featured
- **Category & Tags** - Multi-select relationships

#### 2. **Category Management**
- **Color Coding** - Visual category identification
- **Active/Inactive Status** - Toggle category visibility
- **Description Fields** - Category context
- **Article Count** - Track articles per category
- **Slug Generation** - URL-friendly identifiers

#### 3. **Tag Management**
- **Tag CRUD** - Full tag lifecycle management
- **Usage Analytics** - See tag popularity
- **Color System** - Visual tag differentiation
- **Bulk Operations** - Efficient tag management

#### 4. **User Management**
- **Role Assignment** - Admin, Editor, Author roles
- **Permission Control** - Granular access control
- **User Profiles** - Name, email, password management
- **Activity Tracking** - Monitor user actions

#### 5. **Ad Management**
- **Ad Placement System** - header, sidebar, inline_content, footer
- **Click Tracking** - Monitor ad performance
- **View Tracking** - Impression analytics
- **Active/Inactive Toggle** - Control ad visibility
- **Custom HTML/Images** - Flexible ad formats

#### 6. **Analytics Dashboard**
- **Article Views** - Track article popularity
- **User Engagement** - Read time, bounce rate
- **Ad Performance** - Clicks and impressions
- **Category Insights** - Performance by category

### 🔒 Security & Access Control

#### Role-Based Permissions:
| Role | Permissions |
|------|-------------|
| **Admin** | Full system access - manage all content, users, and settings |
| **Editor** | Manage all articles, categories, tags - cannot manage users |
| **Author** | Create and edit own articles - limited category access |

---

## 🏗️ Architecture

### Application Flow

```
┌─────────────────────────────────────────────────────────────┐
│                        USER REQUEST                          │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                    FrankenPHP Server                         │
│                    (Port 8080)                               │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                    Laravel Application                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Routes     │→ │ Controllers  │→ │   Models     │      │
│  │  (web.php)   │  │ (Home,       │  │ (Article,    │      │
│  │              │  │  Article)    │  │  Category)   │      │
│  └──────────────┘  └──────────────┘  └──────┬───────┘      │
│                                              │               │
│  ┌──────────────┐  ┌──────────────┐         │               │
│  │    Views     │← │   Blade      │         │               │
│  │ (layouts,    │  │  Components  │         │               │
│  │  pages)      │  │              │         │               │
│  └──────────────┘  └──────────────┘         │               │
└─────────────────────────────────────────────┼───────────────┘
                                              │
                                              ▼
┌─────────────────────────────────────────────────────────────┐
│                    MySQL Database                            │
│                    (Port 3306)                               │
│  ┌──────────┐ ┌───────────┐ ┌──────┐ ┌──────┐              │
│  │ articles │ │categories │ │ tags │ │ users│              │
│  └──────────┘ └───────────┘ └──────┘ └──────┘              │
└─────────────────────────────────────────────────────────────┘
```

### Database Schema

```
┌─────────────┐         ┌──────────────┐         ┌─────────┐
│   articles  │────────→│  categories  │         │  users  │
│             │ M     1 │              │         │         │
│ - id        │         │ - id         │    ┌────│ - id    │
│ - title     │         │ - name       │    │    │ - name  │
│ - slug      │         │ - slug       │    │    │ - email │
│ - content   │         │ - color      │    │    │ - role  │
│ - category_id│        │ - active     │    │    └─────────┘
│ - user_id   │────────────────────────────┘         1
│ - featured_image│                                    │
│ - is_featured  │                                    │ M
│ - priority     │         ┌──────────────┐           │
└────────┬────────┘        │article_tag   │←──────────┘
         │             ┌──→│              │
         │ M           │   │- article_id  │
         └─────────────┘   │- tag_id      │
                   M   1   └──────────────┘
         ┌─────────────┐         1 │
         │    tags     │←──────────┘
         │             │ M
         │ - id        │
         │ - name      │
         │ - slug      │
         │ - color     │
         └─────────────┘
```

---

## 📦 Installation

### Prerequisites

Before installation, ensure you have:

- **Docker** & **Docker Compose** (Recommended)
  - OR -
- **PHP** >= 8.4.14
- **Composer** 2.x
- **Node.js** >= 18.x & **NPM**
- **MySQL** >= 8.0

### Option 1: Docker Installation (Recommended)

1. **Clone the repository**
```bash
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv
```

2. **Copy environment file**
```bash
cp .env.example .env
```

3. **Build and start Docker containers**
```bash
docker-compose up -d
```

4. **Install dependencies inside container**
```bash
docker exec -it magang-app composer install
docker exec -it magang-app npm install
docker exec -it magang-app npm run build
```

5. **Generate application key**
```bash
docker exec -it magang-app php artisan key:generate
```

6. **Run migrations and seeders**
```bash
docker exec -it magang-app php artisan migrate:fresh --seed
```

7. **Create admin user**
```bash
docker exec -it magang-app php artisan make:filament-user
```

8. **Access the application**
- **Frontend**: http://localhost:8080
- **Admin Panel**: http://localhost:8080/admin

### Option 2: Local Installation

1. **Clone the repository**
```bash
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Create environment file**
```bash
cp .env.example .env
```

5. **Configure database in .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=your_password
```

6. **Generate application key**
```bash
php artisan key:generate
```

7. **Run migrations**
```bash
php artisan migrate:fresh --seed
```

8. **Build frontend assets**
```bash
npm run build
```

9. **Create admin user**
```bash
php artisan make:filament-user
```

10. **Start development server**
```bash
php artisan serve
```

11. **Access the application**
- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin

---

## 🤝 Contributing & Forking

### For Contributors

Thank you for considering contributing to Kabar Jogja! Here's how to get started:

#### Step 1: Fork the Repository

1. **Go to GitHub**: https://github.com/fairulmuhammad/magang-rbtv
2. **Click "Fork"** button (top-right corner)
3. **Select your account** to create a fork

#### Step 2: Clone Your Fork

```bash
# Clone your forked repository
git clone https://github.com/YOUR-USERNAME/magang-rbtv.git
cd magang-rbtv

# Add upstream remote to sync with original repo
git remote add upstream https://github.com/fairulmuhammad/magang-rbtv.git

# Verify remotes
git remote -v
# origin    https://github.com/YOUR-USERNAME/magang-rbtv.git (fetch)
# origin    https://github.com/YOUR-USERNAME/magang-rbtv.git (push)
# upstream  https://github.com/fairulmuhammad/magang-rbtv.git (fetch)
# upstream  https://github.com/fairulmuhammad/magang-rbtv.git (push)
```

#### Step 3: Setup Development Environment

**Option A: Using Docker (Recommended)**

```bash
# 1. Copy environment file
cp .env.example .env

# 2. Update .env with your settings
nano .env  # or use your preferred editor

# 3. Start Docker containers
docker-compose up -d

# 4. Install PHP dependencies
docker exec -it magang-app composer install

# 5. Install Node dependencies
docker exec -it magang-app npm install

# 6. Generate application key
docker exec -it magang-app php artisan key:generate

# 7. Run migrations and seeders
docker exec -it magang-app php artisan migrate:fresh --seed

# 8. Build frontend assets
docker exec -it magang-app npm run build
# Or for development with hot reload:
docker exec -it magang-app npm run dev

# 9. Create your admin account
docker exec -it magang-app php artisan make:filament-user
# Follow prompts to set name, email, password

# 10. Access the application
# Frontend: http://localhost:8080
# Admin Panel: http://localhost:8080/admin
```

**Option B: Local Setup (Without Docker)**

```bash
# 1. Copy environment file
cp .env.example .env

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Generate application key
php artisan key:generate

# 5. Setup database
# Create MySQL database named 'magang_news_new'
# Update .env with your database credentials:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=magang_news_new
# DB_USERNAME=your_mysql_username
# DB_PASSWORD=your_mysql_password

# 6. Run migrations and seeders
php artisan migrate:fresh --seed

# 7. Build frontend assets
npm run build
# Or for development:
npm run dev

# 8. Start development server
php artisan serve

# 9. Create admin user
php artisan make:filament-user

# 10. Access the application
# Frontend: http://localhost:8000
# Admin Panel: http://localhost:8000/admin
```

#### Step 4: Create a Feature Branch

```bash
# Always create a new branch for your changes
git checkout -b feature/your-feature-name

# Examples:
# git checkout -b feature/add-comment-system
# git checkout -b fix/category-page-bug
# git checkout -b docs/update-readme
```

#### Step 5: Make Your Changes

1. **Write clean, readable code**
2. **Follow Laravel and PHP coding standards**
3. **Add comments where necessary**
4. **Test your changes thoroughly**

#### Step 6: Commit Your Changes

```bash
# Stage your changes
git add .

# Commit with a descriptive message
git commit -m "feat: Add comment system to articles"

# Commit message conventions:
# feat: New feature
# fix: Bug fix
# docs: Documentation changes
# style: Code style changes (formatting)
# refactor: Code refactoring
# test: Adding tests
# chore: Maintenance tasks
```

#### Step 7: Push to Your Fork

```bash
# Push your feature branch to your fork
git push origin feature/your-feature-name
```

#### Step 8: Create Pull Request

1. **Go to your fork on GitHub**
2. **Click "Compare & pull request"** button
3. **Fill in the PR template**:
   - Title: Clear description of changes
   - Description: What does this PR do?
   - Screenshots: If UI changes
   - Testing: How to test the changes
4. **Submit the pull request**

#### Step 9: Keep Your Fork Updated

```bash
# Fetch latest changes from upstream
git fetch upstream

# Switch to main branch
git checkout main

# Merge upstream changes
git merge upstream/main

# Push updated main to your fork
git push origin main
```

### Contribution Guidelines

#### Code Standards

- **Laravel Best Practices**: Follow Laravel conventions
- **PSR-12**: PHP coding standard
- **Blade Templates**: Use Blade syntax properly
- **Security**: Never commit credentials or sensitive data
- **Comments**: Add comments for complex logic

#### Testing

```bash
# Run tests before submitting PR
php artisan test

# Or with Docker
docker exec -it magang-app php artisan test
```

#### What to Contribute

We welcome contributions in these areas:

- 🐛 **Bug Fixes**: Fix existing issues
- ✨ **New Features**: Add new functionality
- 📝 **Documentation**: Improve docs
- 🎨 **UI/UX**: Enhance user interface
- ⚡ **Performance**: Optimize code
- 🔒 **Security**: Security improvements
- 🌐 **Translations**: Add language support
- ✅ **Tests**: Add test coverage

#### Issues to Work On

1. Check the **Issues** tab on GitHub
2. Look for issues labeled `good first issue` or `help wanted`
3. Comment on the issue to claim it
4. Start working on your solution

---

## 🚀 Deployment to Production

### Deployment Options

This application can be deployed to various hosting platforms:

#### Option 1: cPanel Shared Hosting

**Prerequisites:**
- cPanel hosting with PHP 8.4+ support
- MySQL database access
- SSH access (recommended)
- Composer installed
- Node.js installed (for building assets)

**Step-by-Step Deployment:**

1. **Prepare Your cPanel**

   ```bash
   # Login to cPanel
   # Create MySQL Database:
   # - Go to MySQL Databases
   # - Create database: username_kabarjogja
   # - Create user: username_admin
   # - Add user to database with ALL PRIVILEGES
   ```

2. **Upload Files**

   **Option A: Using Git (Recommended)**
   
   ```bash
   # SSH into your cPanel
   ssh username@yourdomain.com
   
   # Navigate to your domain directory
   cd public_html
   # or cd domains/yourdomain.com
   
   # Clone your repository
   git clone https://github.com/YOUR-USERNAME/magang-rbtv.git .
   
   # Or if already cloned, pull latest
   git pull origin main
   ```
   
   **Option B: Using File Manager/FTP**
   
   - Export your project to .zip
   - Exclude: `.git`, `node_modules`, `vendor`, `.env`
   - Upload via cPanel File Manager or FTP
   - Extract in your domain directory

3. **Configure Environment**

   ```bash
   # Copy environment file
   cp .env.example .env
   
   # Edit .env file
   nano .env  # or use cPanel File Editor
   ```
   
   Update these settings:
   ```env
   APP_NAME="Kabar Jogja"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=username_kabarjogja
   DB_USERNAME=username_admin
   DB_PASSWORD=your_secure_password
   
   # Generate new key after setup
   ```

4. **Install Dependencies**

   ```bash
   # Install PHP dependencies
   composer install --optimize-autoloader --no-dev
   
   # Generate application key
   php artisan key:generate
   
   # Install Node dependencies and build assets
   npm install
   npm run build
   ```

5. **Setup Public Directory**

   cPanel requires the `public` folder as web root. Two options:

   **Option A: Move contents**
   ```bash
   # Move all files one level up
   cd public_html/your-project
   mv public/* ../
   mv public/.htaccess ../
   
   # Update index.php paths
   # Edit public_html/index.php
   # Change: require __DIR__.'/../vendor/autoload.php';
   # To: require __DIR__.'/vendor/autoload.php';
   ```

   **Option B: Change document root (Recommended)**
   - In cPanel, go to **Domains**
   - Click your domain
   - Change **Document Root** to: `/public_html/your-project/public`
   - Save

6. **Set File Permissions**

   ```bash
   # Set correct permissions
   chmod -R 755 storage bootstrap/cache
   chmod -R 775 storage
   chmod 644 .env
   
   # Or via cPanel File Manager:
   # Select storage folder → Permissions → 755
   # Select bootstrap/cache → Permissions → 755
   ```

7. **Run Migrations**

   ```bash
   # Run database migrations
   php artisan migrate --force
   
   # Seed initial data (optional)
   php artisan db:seed --force
   ```

8. **Optimize for Production**

   ```bash
   # Cache configuration
   php artisan config:cache
   
   # Cache routes
   php artisan route:cache
   
   # Cache views
   php artisan view:cache
   
   # Optimize autoloader
   composer dump-autoload --optimize
   ```

9. **Setup Cron Jobs**

   In cPanel → Cron Jobs, add:
   ```bash
   * * * * * cd /home/username/public_html/your-project && php artisan schedule:run >> /dev/null 2>&1
   ```

10. **Create Admin User**

    ```bash
    php artisan make:filament-user
    ```

11. **Configure SSL (HTTPS)**

    - In cPanel, go to **SSL/TLS Status**
    - Enable **AutoSSL** for your domain
    - Or use Let's Encrypt via cPanel

12. **Test Your Deployment**

    - Visit: `https://yourdomain.com`
    - Visit: `https://yourdomain.com/admin`
    - Test all features
    - Check for errors in `storage/logs/laravel.log`

---

#### Option 2: VPS/Cloud Hosting (DigitalOcean, AWS, etc.)

**Prerequisites:**
- Ubuntu/Debian VPS
- Root or sudo access
- Domain pointed to server IP

**Quick Setup Script:**

```bash
# 1. Update system
sudo apt update && sudo apt upgrade -y

# 2. Install required packages
sudo apt install -y nginx mysql-server php8.4-fpm php8.4-mysql \
  php8.4-mbstring php8.4-xml php8.4-bcmath php8.4-curl \
  php8.4-zip php8.4-gd git composer nodejs npm

# 3. Clone repository
cd /var/www
sudo git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv

# 4. Setup permissions
sudo chown -R www-data:www-data /var/www/magang-rbtv
sudo chmod -R 755 storage bootstrap/cache

# 5. Copy and configure .env
cp .env.example .env
nano .env  # Update with your settings

# 6. Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 7. Generate key and setup database
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force

# 8. Configure Nginx
sudo nano /etc/nginx/sites-available/kabarjogja
```

Nginx configuration:
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/magang-rbtv/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Enable site and restart Nginx
sudo ln -s /etc/nginx/sites-available/kabarjogja /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx

# Install SSL with Certbot
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yourdomain.com
```

---

#### Option 3: Docker Production Deployment

**For servers with Docker support:**

```bash
# 1. Clone repository
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv

# 2. Copy and configure environment
cp .env.example .env
nano .env

# 3. Build and start containers
docker-compose -f docker-compose.yml up -d

# 4. Install dependencies
docker exec -it magang-app composer install --optimize-autoloader --no-dev
docker exec -it magang-app npm install && npm run build

# 5. Setup database
docker exec -it magang-app php artisan key:generate
docker exec -it magang-app php artisan migrate --force
docker exec -it magang-app php artisan db:seed --force

# 6. Optimize
docker exec -it magang-app php artisan optimize

# 7. Create admin
docker exec -it magang-app php artisan make:filament-user
```

---

### Post-Deployment Checklist

- [ ] ✅ Environment set to `production`
- [ ] ✅ Debug mode disabled (`APP_DEBUG=false`)
- [ ] ✅ Strong database password set
- [ ] ✅ Application key generated
- [ ] ✅ SSL/HTTPS configured
- [ ] ✅ File permissions correct (755/644)
- [ ] ✅ Cron jobs configured
- [ ] ✅ Assets built and minified
- [ ] ✅ Caches optimized (config, route, view)
- [ ] ✅ Admin user created
- [ ] ✅ Database backed up
- [ ] ✅ Error logging configured
- [ ] ✅ Test all features working
- [ ] ✅ Security headers configured
- [ ] ✅ `.env` file secured (600 permissions)

### Troubleshooting Deployment

**Common Issues:**

1. **500 Internal Server Error**
   ```bash
   # Check logs
   tail -f storage/logs/laravel.log
   
   # Fix permissions
   chmod -R 755 storage bootstrap/cache
   ```

2. **Database Connection Failed**
   ```bash
   # Verify credentials in .env
   # Test connection
   php artisan tinker
   DB::connection()->getPdo();
   ```

3. **Assets Not Loading**
   ```bash
   # Rebuild assets
   npm run build
   
   # Clear cache
   php artisan cache:clear
   php artisan view:clear
   ```

4. **Route Not Found**
   ```bash
   # Clear route cache
   php artisan route:clear
   php artisan route:cache
   ```

---

## 💻 Usage

### For Content Editors/Admins

1. **Login to Admin Panel**
   - Navigate to `/admin/login`
   - Enter credentials created during setup

2. **Creating an Article**
   - Go to **Articles** → **Create**
   - Fill in required fields:
     - Title (auto-generates slug)
     - Content (use rich text editor)
     - Category (select one)
     - Tags (select multiple)
     - Featured Image (upload)
     - Publish Date (schedule or publish now)
   - Set flags: Featured, Popular, Priority
   - Click **Save**

3. **Managing Categories**
   - Go to **Categories**
   - Create new or edit existing
   - Set color code for visual identification
   - Toggle active/inactive status

4. **Managing Users**
   - Go to **Users**
   - Create new users with appropriate roles
   - Edit roles: Admin / Editor / Author

5. **Ad Management**
   - Go to **Ads**
   - Create ad with position: header, sidebar, inline_content, footer
   - Add HTML/Image content
   - Track clicks and views

### For Developers

#### Running in Development Mode

```bash
# Start Vite dev server (hot reload)
npm run dev

# Start Laravel server
php artisan serve

# Or with Docker
docker-compose up
```

#### Clearing Cache

```bash
# Clear all caches
php artisan optimize:clear

# Or individual caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

#### Database Management

```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name

# Create new seeder
php artisan make:seeder TableNameSeeder
```

#### Creating Filament Resources

```bash
# Generate complete resource (Model + Migration + Resource)
php artisan make:filament-resource ModelName --generate

# Generate just resource
php artisan make:filament-resource ModelName
```

---

## 🔧 Development Journey

### What We've Built

Throughout this project, we've implemented and refined numerous features. Here's the comprehensive development timeline:

#### Phase 1: Foundation Setup
- ✅ **Laravel Installation** - Set up Laravel 12 with PHP 8.4
- ✅ **Docker Configuration** - Containerized with FrankenPHP and MySQL
- ✅ **Database Design** - Created normalized schema with relationships
- ✅ **Filament Integration** - Installed and configured admin panel

#### Phase 2: Backend Development
- ✅ **Models & Migrations** - Article, Category, Tag, User, Ad, Analytics
- ✅ **Relationships** - belongsTo, hasMany, belongsToMany implementations
- ✅ **Seeders** - Sample data generation for testing
- ✅ **Policies** - Role-based access control (RBAC)
- ✅ **Controllers** - HomeController, ArticleController, AdClickController
- ✅ **Routes** - Web routes and API endpoints

#### Phase 3: Admin Panel (Filament)
- ✅ **Article Resource** - Full CRUD with rich text editor
- ✅ **Category Resource** - Color-coded management system
- ✅ **Tag Resource** - Tag creation and assignment
- ✅ **User Resource** - Role-based user management
- ✅ **Ad Resource** - Advertisement management with tracking
- ✅ **Custom Fields** - Priority, featured flags, scheduling
- ✅ **Form Validation** - Input validation and sanitization

#### Phase 4: Frontend Development
- ✅ **Layout System** - Master layout with Blade components
- ✅ **Homepage** - Featured articles, latest news, popular section
- ✅ **Article Page** - Full article display with related content
- ✅ **Category Pages** - Filtered article listings
- ✅ **Search Page** - Search results with suggestions
- ✅ **Responsive Design** - Mobile-first Tailwind CSS implementation

#### Phase 5: UI/UX Improvements
- ✅ **Header Redesign** - 2-layer sticky header system
  - Top layer: Logo + Search + Login
  - Bottom layer: Blue navigation menu
- ✅ **Search Optimization** - Always visible, live suggestions
- ✅ **Ad Placement** - Sticky sidebar ads with proper spacing
- ✅ **Code Cleanup** - Removed 90+ lines of unused code
- ✅ **Logo Update** - Text-only logo (removed placeholder image)

#### Phase 6: Bug Fixes & Optimization
- ✅ **Category Page Fix** - Resolved 500 error (recreated corrupted file)
- ✅ **Sticky Positioning** - Fixed header offset (lg:top-24)
- ✅ **Visibility Issues** - Made search/login always visible
- ✅ **Mobile Menu Removal** - Cleaned up unnecessary code
- ✅ **JavaScript Cleanup** - Removed unused event listeners

#### Phase 7: Feature Enhancements
- ✅ **Search Functionality** - Multi-field search with live suggestions
- ✅ **Analytics Integration** - View tracking and metrics
- ✅ **Social Sharing** - Share buttons for articles
- ✅ **Image Fallbacks** - Graceful handling of missing images
- ✅ **SEO Optimization** - Meta tags and Open Graph

### Key Technical Decisions

1. **Why Flat URL Structure?**
   - Decided to keep `/article/{slug}` instead of `/category/{slug}/article/{slug}`
   - **Reason**: Simpler routing, flexibility for category changes, shorter URLs
   - **Trade-off**: Category context in URL vs. URL length

2. **Why 2-Layer Header?**
   - Separates branding/utilities from navigation
   - Improves UX with always-visible search
   - Sticky positioning keeps important elements accessible

3. **Why Sticky Sidebar Ads?**
   - Better ad visibility = improved monetization
   - Non-intrusive placement maintains user experience
   - Proper offset (top-24) accounts for sticky header

4. **Why Filament for Admin?**
   - Rapid development with pre-built components
   - Beautiful, modern UI out of the box
   - Easy customization and extensibility
   - Strong Laravel integration

---

## 📁 File Structure

```
magang-rbtv/
├── app/
│   ├── Console/
│   ├── Filament/
│   │   └── Resources/
│   │       ├── Ads/
│   │       ├── Articles/
│   │       ├── Categories/
│   │       ├── Tags/
│   │       └── Users/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ArticleController.php
│   │   │   └── AdClickController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Article.php
│   │   ├── Category.php
│   │   ├── Tag.php
│   │   ├── User.php
│   │   ├── Ad.php
│   │   └── Analytics.php
│   ├── Policies/
│   │   ├── ArticlePolicy.php
│   │   ├── CategoryPolicy.php
│   │   ├── TagPolicy.php
│   │   └── UserPolicy.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── AuthServiceProvider.php
├── config/
│   ├── app.php
│   ├── database.php
│   ├── filesystems.php
│   └── ...
├── database/
│   ├── migrations/
│   │   ├── 2025_10_02_132351_create_categories_table.php
│   │   ├── 2025_10_02_132403_create_articles_table.php
│   │   ├── 2025_10_02_132419_create_tags_table.php
│   │   ├── 2025_10_02_132448_create_article_tag_table.php
│   │   ├── 2025_10_02_132459_create_ads_table.php
│   │   └── 2025_10_02_132512_create_analytics_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── CategorySeeder.php
│       └── ArticleSeeder.php
├── public/
│   ├── build/
│   ├── css/
│   ├── js/
│   └── images/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php (182 lines - cleaned up)
│       ├── pages/
│       │   ├── home.blade.php
│       │   ├── article.blade.php
│       │   ├── category.blade.php (65 lines - fixed)
│       │   └── search.blade.php
│       └── components/
│           ├── article-card.blade.php
│           └── ad-banner.blade.php
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env
├── .env.example
├── composer.json
├── package.json
├── docker-compose.yml
├── Dockerfile
├── tailwind.config.js
├── vite.config.js
└── README.md
```

### Key Files Explained

#### Backend Files

**`app/Http/Controllers/HomeController.php`**
- Handles homepage logic
- Fetches featured, popular, and other articles
- Implements search functionality

**`app/Http/Controllers/ArticleController.php`**
- Article detail page
- Category filtering
- Tag filtering
- Related articles logic

**`app/Models/Article.php`**
- Article model with relationships
- Scopes: published(), featured(), byPriority()
- Relationships: belongsTo(Category, User), belongsToMany(Tag)

**`routes/web.php`**
- Defines all public routes
- API endpoints for search suggestions
- Ad tracking routes

#### Frontend Files

**`resources/views/layouts/app.blade.php`** (182 lines)
- Master layout template
- 2-layer sticky header system
- Footer with categories and contact
- Cleaned up: removed 90+ lines of unused code

**`resources/views/pages/home.blade.php`** (477 lines)
- Featured articles section
- Latest news (TERBARU)
- Popular articles (TERPOPULER)
- Other articles grid (LAINNYA)
- Sticky sidebar with ads

**`resources/views/pages/category.blade.php`** (65 lines)
- Category-specific article listing
- Fixed from corrupted 323-line version
- Grid layout with sidebar

**`resources/views/pages/article.blade.php`**
- Full article display
- Related articles section
- Social sharing buttons
- Sticky sidebar ads

---

## ⚙️ Configuration

### Environment Variables

Key `.env` configurations:

```env
# Application
APP_NAME="Kabar Jogja"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8080

# Database
DB_CONNECTION=mysql
DB_HOST=magang-db
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=secret

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Filament
FILAMENT_FILESYSTEM_DISK=public
```

### Tailwind Configuration

**`tailwind.config.js`**
- Custom color palette (blue-600 primary)
- Extended spacing utilities
- Custom typography settings

### Docker Configuration

**`docker-compose.yml`**
- **magang-app**: FrankenPHP container (port 8080)
- **magang-db**: MySQL 8.0 container (port 3306)
- Volume mounts for persistent data

---

## 🐛 Troubleshooting

### Common Issues & Solutions

#### 1. Category Page Returns 500 Error
**Problem**: `ParseError: syntax error, unexpected token 'else'`
**Cause**: Corrupted category.blade.php file with duplicate code
**Solution**: 
```bash
# Recreate the file cleanly
docker exec -it magang-app php artisan view:clear
# Then recreate category.blade.php with proper structure
```

#### 2. Search Bar / Login Button Not Visible
**Problem**: Elements hidden due to `hidden md:block` classes
**Solution**: Updated to always visible with responsive sizing:
```html
<!-- Old: hidden md:block -->
<!-- New: always visible -->
<div class="flex-1 max-w-xl mx-4 lg:mx-8">
```

#### 3. Sticky Header Covering Content
**Problem**: Sidebar sticky positioning overlaps with header
**Solution**: Adjusted offset from `top-4` to `top-24`:
```html
<!-- Old: lg:sticky lg:top-4 -->
<!-- New: lg:sticky lg:top-24 -->
```

#### 4. Permission Denied Errors
**Problem**: File permission issues in Docker
**Solution**:
```bash
docker exec -it magang-app chmod -R 775 storage bootstrap/cache
docker exec -it magang-app chown -R www-data:www-data storage bootstrap/cache
```

#### 5. Assets Not Loading
**Problem**: Vite build files not found
**Solution**:
```bash
docker exec -it magang-app npm run build
# Or in development
docker exec -it magang-app npm run dev
```

#### 6. Database Connection Refused
**Problem**: Cannot connect to MySQL container
**Solution**:
```bash
# Check if container is running
docker ps | grep magang-db

# Restart containers
docker-compose restart

# Check logs
docker logs magang-db
```

---

## 📊 Performance Optimization

### Implemented Optimizations

1. **Query Optimization**
   - Eager loading relationships (`with()`)
   - Limited queries (`take()`, pagination)
   - Indexed database columns (slug, published_at)

2. **Asset Optimization**
   - Vite for modern bundling
   - CSS purging with Tailwind
   - Lazy loading images

3. **Caching Strategy**
   - View caching for static pages
   - Query caching for popular articles
   - Config caching in production

4. **Code Cleanup**
   - Removed 90+ lines unused code
   - Eliminated duplicate JavaScript
   - Streamlined Blade templates

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Generate production key: `php artisan key:generate`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Build assets: `npm run build`
- [ ] Clear caches: `php artisan optimize`
- [ ] Set proper file permissions
- [ ] Configure SSL/HTTPS
- [ ] Set up database backups
- [ ] Configure error monitoring (Sentry, Bugsnag)
- [ ] Set up analytics (Google Analytics)

### Docker Production Deployment

```bash
# Build production images
docker-compose -f docker-compose.prod.yml build

# Start services
docker-compose -f docker-compose.prod.yml up -d

# Run migrations
docker exec -it magang-app php artisan migrate --force

# Optimize for production
docker exec -it magang-app php artisan optimize
```

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📝 License

This project is proprietary software developed for RBTV Jogja internship program.

---

## 👨‍💻 Author

**Fairul Muhammad**
- GitHub: [@fairulmuhammad](https://github.com/fairulmuhammad)
- Repository: [magang-rbtv](https://github.com/fairulmuhammad/magang-rbtv)

---

## 🙏 Acknowledgments

- **RBTV Jogja** - For the internship opportunity
- **Laravel Team** - For the amazing framework
- **Filament Team** - For the powerful admin panel
- **Tailwind CSS** - For the utility-first CSS framework
- **Community** - For open-source packages and support

---

## 📞 Support

For questions or issues:
- Create an issue on GitHub
- Contact: redaksi@kabarjogja.rbtvjogja.tv
- Phone: (0274) 123-4567

---

**Last Updated**: October 27, 2025  
**Version**: 1.0.0  
**Status**: Production Ready ✅
