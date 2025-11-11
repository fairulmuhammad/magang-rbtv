# 🚀 Deployment Guide - Kabar Jogja

Complete guide for deploying Kabar Jogja News Portal to various hosting platforms.

---

## 📋 Table of Contents

1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [cPanel Deployment](#cpanel-deployment)
3. [VPS/Cloud Deployment](#vpscloud-deployment)
4. [Docker Production](#docker-production)
5. [Troubleshooting](#troubleshooting)
6. [Maintenance](#maintenance)

---

## Pre-Deployment Checklist

Before deploying to production, ensure:

### Server Requirements

- **PHP**: 8.4 or higher
- **Database**: MySQL 8.0+ or MariaDB 10.3+
- **Composer**: Latest version
- **Node.js**: 18.x or higher
- **Web Server**: Nginx or Apache with mod_rewrite
- **SSL Certificate**: For HTTPS (recommended)
- **SSH Access**: For easier deployment

### Application Requirements

- [ ] All dependencies installed (`composer.json`, `package.json`)
- [ ] Environment variables configured (`.env`)
- [ ] Database migrations ready
- [ ] Frontend assets built (`npm run build`)
- [ ] Application tested locally
- [ ] Backup of current data (if upgrading)

---

## cPanel Deployment

### Method 1: Manual Upload (For Beginners)

#### Step 1: Prepare Your Files

```bash
# On your local machine
cd magang-rbtv

# Build production assets
npm run build

# Create deployment archive (exclude unnecessary files)
zip -r kabarjogja-deploy.zip . \
  -x "*.git*" \
  -x "*node_modules*" \
  -x "*vendor*" \
  -x "*.env" \
  -x "*_archive*" \
  -x "*storage/logs/*" \
  -x "*database/import/*"
```

#### Step 2: Upload to cPanel

1. **Login to cPanel**
2. **Go to File Manager**
3. **Navigate to your domain directory**
   - Usually `public_html` or `domains/yourdomain.com`
4. **Upload** `kabarjogja-deploy.zip`
5. **Extract** the archive
6. **Delete** the .zip file after extraction

#### Step 3: Create Database

1. **Go to MySQL Databases** in cPanel
2. **Create Database**:
   - Name: `username_kabarjogja`
   - Click "Create Database"
3. **Create User**:
   - Username: `username_admin`
   - Password: Generate strong password
   - Click "Create User"
4. **Add User to Database**:
   - Select user and database
   - Grant **ALL PRIVILEGES**
   - Click "Add"
5. **Save credentials** (you'll need them later)

#### Step 4: Configure Environment

1. **Go to File Manager**
2. **Navigate to your project directory**
3. **Copy `.env.example` to `.env`**
4. **Edit `.env` file** (click Edit)

```env
APP_NAME="Kabar Jogja"
APP_ENV=production
APP_KEY=  # Will be generated in next step
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=username_kabarjogja  # Your database name
DB_USERNAME=username_admin       # Your database user
DB_PASSWORD=your_secure_password # Your database password

SESSION_DRIVER=file
SESSION_LIFETIME=120

CACHE_DRIVER=file
QUEUE_CONNECTION=sync

MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=your_email@yourdomain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

5. **Save** the file
6. **Set permissions**: Right-click → Permissions → 644

#### Step 5: Install PHP Dependencies

**Using Terminal/SSH** (Recommended):

```bash
# SSH into your server
ssh username@yourdomain.com

# Navigate to project
cd public_html  # or your project path

# Install dependencies
composer install --optimize-autoloader --no-dev

# If composer not found, use full path:
/usr/local/bin/composer install --optimize-autoloader --no-dev

# Or use php composer.phar if composer.phar is available
php composer.phar install --optimize-autoloader --no-dev
```

**Using cPanel Terminal** (if SSH not available):
1. Go to **Terminal** in cPanel
2. Run same commands as above

#### Step 6: Setup Public Directory

**Option A: Subdomain/Addon Domain** (Recommended)

1. **Go to Domains** in cPanel
2. **Select your domain**
3. **Change Document Root** to: `/public_html/your-project/public`
4. **Save**

**Option B: Main Domain in public_html**

```bash
# If project is directly in public_html
cd public_html

# Move public folder contents to root
shopt -s dotglob  # Include hidden files
mv public/* ./
mv public/.htaccess ./

# Edit index.php to fix paths
nano index.php
```

Change in `index.php`:
```php
// From:
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// To:
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
```

#### Step 7: Generate Application Key

```bash
php artisan key:generate
```

This will automatically update your `.env` file with `APP_KEY`.

#### Step 8: Run Database Migrations

```bash
# Run migrations
php artisan migrate --force

# Optional: Seed initial data
php artisan db:seed --force
```

#### Step 9: Set File Permissions

**Via Terminal:**
```bash
chmod -R 755 storage bootstrap/cache
chmod 644 .env
```

**Via cPanel File Manager:**
1. Select `storage` folder → Permissions → 755
2. Select `bootstrap/cache` folder → Permissions → 755
3. Select `.env` file → Permissions → 644

#### Step 10: Optimize Application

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

#### Step 11: Setup Cron Jobs

1. **Go to Cron Jobs** in cPanel
2. **Add New Cron Job**:
   - Common Settings: **Every Minute**
   - Or manually: `* * * * *`
   - Command:
     ```bash
     cd /home/username/public_html && php artisan schedule:run >> /dev/null 2>&1
     ```
   - Replace `/home/username/public_html` with your actual path

#### Step 12: Enable SSL/HTTPS

**Using AutoSSL** (if available):
1. **Go to SSL/TLS Status** in cPanel
2. **Find your domain**
3. **Click "Run AutoSSL"**
4. Wait for certificate generation

**Using Let's Encrypt**:
1. **Go to SSL/TLS** → **Manage SSL Sites**
2. If Let's Encrypt available, select domain
3. Click **Install SSL Certificate**

**Force HTTPS** (add to `.htaccess` in public folder):
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

#### Step 13: Create Admin User

```bash
php artisan make:filament-user
```

Follow prompts:
- Name: Your Name
- Email: admin@yourdomain.com
- Password: (Strong password)

#### Step 14: Test Your Deployment

1. Visit `https://yourdomain.com`
2. Visit `https://yourdomain.com/admin`
3. Login with admin credentials
4. Test creating an article
5. Test frontend display
6. Check all features work

---

### Method 2: Git Deployment (Advanced)

#### Step 1: Setup Git on cPanel

```bash
# SSH into cPanel
ssh username@yourdomain.com

# Configure git
git config --global user.name "Your Name"
git config --global user.email "your@email.com"

# Generate SSH key for GitHub (optional)
ssh-keygen -t ed25519 -C "your@email.com"
cat ~/.ssh/id_ed25519.pub  # Add this to GitHub SSH keys
```

#### Step 2: Clone Repository

```bash
# Navigate to your domain directory
cd public_html  # or domains/yourdomain.com

# Clone repository
git clone https://github.com/YOUR-USERNAME/magang-rbtv.git .

# If using SSH key:
git clone git@github.com:YOUR-USERNAME/magang-rbtv.git .
```

#### Step 3: Complete Setup

Follow steps 3-14 from Method 1 (Create Database onwards)

#### Step 4: Create Update Script

Create `deploy.sh` in your project root:

```bash
#!/bin/bash
# Deployment script for Kabar Jogja

echo "🚀 Starting deployment..."

# Pull latest changes
echo "📥 Pulling latest code..."
git pull origin main

# Install/update dependencies
echo "📦 Installing dependencies..."
composer install --optimize-autoloader --no-dev

# Build assets (if needed)
# npm install
# npm run build

# Run migrations
echo "🗄️ Running migrations..."
php artisan migrate --force

# Clear caches
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
echo "⚡ Optimizing..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer dump-autoload --optimize

echo "✅ Deployment complete!"
```

Make it executable:
```bash
chmod +x deploy.sh
```

Use it:
```bash
./deploy.sh
```

---

## VPS/Cloud Deployment

### Ubuntu/Debian VPS Setup

#### Step 1: Server Preparation

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install essential packages
sudo apt install -y software-properties-common curl wget git unzip
```

#### Step 2: Install PHP 8.4

```bash
# Add PHP repository
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Install PHP and extensions
sudo apt install -y php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring \
  php8.4-xml php8.4-bcmath php8.4-curl php8.4-zip php8.4-gd \
  php8.4-intl php8.4-soap php8.4-imagick
```

#### Step 3: Install MySQL

```bash
# Install MySQL
sudo apt install -y mysql-server

# Secure installation
sudo mysql_secure_installation

# Create database
sudo mysql
```

```sql
CREATE DATABASE kabarjogja;
CREATE USER 'kabarjogja_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 4: Install Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
```

#### Step 5: Install Node.js

```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

#### Step 6: Install Nginx

```bash
sudo apt install -y nginx
```

#### Step 7: Deploy Application

```bash
# Create directory
sudo mkdir -p /var/www/kabarjogja
cd /var/www/kabarjogja

# Clone repository
sudo git clone https://github.com/fairulmuhammad/magang-rbtv.git .

# Set permissions
sudo chown -R www-data:www-data /var/www/kabarjogja
sudo chmod -R 755 /var/www/kabarjogja/storage
sudo chmod -R 755 /var/www/kabarjogja/bootstrap/cache

# Setup environment
sudo cp .env.example .env
sudo nano .env  # Update with your settings

# Install dependencies
sudo -u www-data composer install --optimize-autoloader --no-dev
sudo -u www-data npm install
sudo -u www-data npm run build

# Generate key
sudo -u www-data php artisan key:generate

# Run migrations
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --force

# Optimize
sudo -u www-data php artisan optimize

# Create admin
sudo -u www-data php artisan make:filament-user
```

#### Step 8: Configure Nginx

```bash
sudo nano /etc/nginx/sites-available/kabarjogja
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
    gzip_types text/plain text/css text/xml text/javascript application/json application/javascript application/xml+rss;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_index index.php;
        include fastcgi_params;
        
        # Security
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

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/kabarjogja /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

#### Step 9: Install SSL Certificate

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Generate certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal
sudo certbot renew --dry-run
```

#### Step 10: Setup Supervisor (for Queue Workers)

```bash
sudo apt install -y supervisor

sudo nano /etc/supervisor/conf.d/kabarjogja-worker.conf
```

Add:
```ini
[program:kabarjogja-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/kabarjogja/artisan queue:work --sleep=3 --tries=3 --max-time=3600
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

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start kabarjogja-worker:*
```

#### Step 11: Setup Cron

```bash
sudo crontab -e -u www-data
```

Add:
```bash
* * * * * cd /var/www/kabarjogja && php artisan schedule:run >> /dev/null 2>&1
```

---

## Docker Production

### Step 1: Install Docker

```bash
# Install Docker
curl -fsSL https://get.docker.com | sh
sudo usermod -aG docker $USER

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
```

### Step 2: Clone and Configure

```bash
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv

cp .env.example .env
nano .env  # Update settings
```

### Step 3: Build and Deploy

```bash
docker-compose up -d
docker exec -it magang-app composer install --optimize-autoloader --no-dev
docker exec -it magang-app npm install && npm run build
docker exec -it magang-app php artisan key:generate
docker exec -it magang-app php artisan migrate --force
docker exec -it magang-app php artisan optimize
```

---

## Troubleshooting

### Permission Errors

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Issues

```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check credentials in .env
# Verify MySQL is running
sudo systemctl status mysql
```

### 500 Internal Server Error

```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Assets Not Loading

```bash
# Rebuild assets
npm run build

# Check symbolic link
php artisan storage:link
```

---

## Maintenance

### Regular Updates

```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Optimize
php artisan optimize
```

### Backup Database

```bash
# Daily backup
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql

# Automated backup script
0 2 * * * mysqldump -u username -p'password' kabarjogja > /backups/kabarjogja_$(date +\%Y\%m\%d).sql
```

### Monitor Logs

```bash
# Watch Laravel logs
tail -f storage/logs/laravel.log

# Watch Nginx errors
sudo tail -f /var/log/nginx/error.log

# Watch PHP-FPM errors
sudo tail -f /var/log/php8.4-fpm.log
```

---

**Last Updated**: October 27, 2025
