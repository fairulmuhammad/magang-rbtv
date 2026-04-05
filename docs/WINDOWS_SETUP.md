# 🪟 Windows Setup Guide (XAMPP/WAMP)

Quick setup guide for running Kabar Jogja on Windows using XAMPP or WAMP.

---

## 📋 Prerequisites

Before starting, make sure you have:

- ✅ **XAMPP** or **WAMP** installed
- ✅ **PHP 8.4+** (check in XAMPP/WAMP control panel)
- ✅ **Composer** installed ([Download here](https://getcomposer.org/download/))
- ✅ **Node.js 18+** installed ([Download here](https://nodejs.org/))
- ✅ Project files in `C:\xampp\htdocs\magang-rbtv` (or your htdocs folder)
- ✅ `.env` file (sent by your friend)
- ✅ SQL dump file (sent by your friend)

---

## 🚀 Setup Steps

### Step 1: Extract Project Files

1. **Extract** the downloaded project to:
   ```
   C:\xampp\htdocs\magang-rbtv
   ```
   
2. **Copy** the `.env` file you received into the project root:
   ```
   C:\xampp\htdocs\magang-rbtv\.env
   ```

### Step 2: Start XAMPP/WAMP

1. **Open XAMPP Control Panel** (or WAMP)
2. **Start** these services:
   - ✅ Apache
   - ✅ MySQL

### Step 3: Import Database

**Option A: Using phpMyAdmin** (Recommended)

1. **Open browser** and go to: `http://localhost/phpmyadmin`
2. **Create new database**:
   - Click **"New"** in left sidebar
   - Database name: `magang_news_new`
   - Collation: `utf8mb4_unicode_ci`
   - Click **"Create"**
3. **Import SQL file**:
   - Click on **`magang_news_new`** database
   - Click **"Import"** tab at top
   - Click **"Choose File"** button
   - Select the `.sql` file your friend sent
   - Scroll down and click **"Import"** button
   - Wait for success message ✅

**Option B: Using Command Line**

1. **Open Command Prompt** as Administrator
2. **Navigate to MySQL bin folder**:
   ```cmd
   cd C:\xampp\mysql\bin
   ```
3. **Import database**:
   ```cmd
   mysql -u root -p magang_news_new < "C:\path\to\your\database.sql"
   ```
   - Press Enter (password is empty by default)
   - Wait for completion

### Step 4: Verify .env Configuration

1. **Open** `.env` file with Notepad or VS Code
2. **Check these settings** match your XAMPP/WAMP:

```env
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_KEY=base64:... (should be already set)
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=           # Leave empty if no password (default XAMPP)
```

**Important**: If XAMPP MySQL has a password, add it:
```env
DB_PASSWORD=your_mysql_password
```

### Step 5: Install Dependencies

1. **Open Command Prompt** (or PowerShell)
2. **Navigate to project**:
   ```cmd
   cd C:\xampp\htdocs\magang-rbtv
   ```

3. **Install PHP dependencies**:
   ```cmd
   composer install
   ```
   - This will take 2-5 minutes
   - You'll see downloading messages

4. **Install Node.js dependencies**:
   ```cmd
   npm install
   ```
   - This will take 3-5 minutes
   - Creates `node_modules` folder

5. **Build frontend assets**:
   ```cmd
   npm run build
   ```
   - This compiles CSS and JavaScript
   - Creates `public/build` folder

### Step 6: Generate Application Key (if needed)

If `.env` doesn't have `APP_KEY` set, run:

```cmd
php artisan key:generate
```

This will automatically update your `.env` file.

### Step 7: Create Storage Link

```cmd
php artisan storage:link
```

This creates a symbolic link for uploaded images.

### Step 8: Clear All Caches

```cmd
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Step 9: Set File Permissions

**Skip this on Windows** - Windows handles permissions differently.

Just make sure you can write to these folders:
- `storage/`
- `bootstrap/cache/`

If you get permission errors, run Command Prompt as **Administrator**.

### Step 10: Start Development Server

```cmd
php artisan serve --host=0.0.0.0 --port=8080
```

**You'll see**:
```
INFO  Server running on [http://127.0.0.1:8080].

Press Ctrl+C to stop the server
```

### Step 11: Access the Application

1. **Open browser** and go to:
   ```
   http://localhost:8080
   ```

2. **Access admin panel**:
   ```
   http://localhost:8080/admin
   ```
   
3. **Login with credentials** your friend provided

---

## ✅ Testing Checklist

After setup, verify:

- [ ] Homepage loads (`http://localhost:8080`)
- [ ] Articles display correctly
- [ ] Categories work
- [ ] Images load properly
- [ ] Admin panel accessible (`http://localhost:8080/admin`)
- [ ] Can login to admin
- [ ] Can create/edit articles in admin

---

## 🐛 Troubleshooting

### Problem: "composer: command not found"

**Solution**: Install Composer for Windows
1. Download: https://getcomposer.org/Composer-Setup.exe
2. Run installer (it will find PHP automatically)
3. Restart Command Prompt
4. Try again

### Problem: "npm: command not found"

**Solution**: Install Node.js
1. Download: https://nodejs.org/
2. Run installer (choose LTS version)
3. Restart Command Prompt
4. Verify: `node --version` and `npm --version`
5. Try again

### Problem: "Could not find driver" (Database error)

**Solution**: Enable MySQL extension in PHP
1. Open `C:\xampp\php\php.ini`
2. Find line: `;extension=pdo_mysql`
3. Remove semicolon: `extension=pdo_mysql`
4. Find line: `;extension=mysqli`
5. Remove semicolon: `extension=mysqli`
6. Save file
7. Restart Apache in XAMPP

### Problem: "Access denied for user 'root'@'localhost'"

**Solution**: Check MySQL password
1. Open XAMPP Control Panel
2. Click **Config** next to MySQL
3. Select **my.ini**
4. Look for `[mysqld]` section
5. Check if password is set
6. Update `.env` file with correct password:
   ```env
   DB_PASSWORD=your_actual_password
   ```

### Problem: "Port 8080 already in use"

**Solution**: Use different port
```cmd
php artisan serve --port=8081
```
Then access: `http://localhost:8081`

### Problem: Images not displaying

**Solution 1**: Run storage link again
```cmd
php artisan storage:link
```

**Solution 2**: Check storage folder exists
- Verify `storage/app/public` folder exists
- Verify `public/storage` symbolic link exists

### Problem: "Class not found" errors

**Solution**: Regenerate autoloader
```cmd
composer dump-autoload
php artisan clear-compiled
php artisan cache:clear
```

### Problem: White screen or 500 error

**Solution 1**: Check Laravel logs
1. Open `storage/logs/laravel.log`
2. Look at the last error message
3. Google the error or ask your friend

**Solution 2**: Enable error display
In `.env`, change:
```env
APP_DEBUG=true
```
Refresh page to see actual error.

### Problem: CSS/JS not loading properly

**Solution**: Rebuild assets
```cmd
npm run build
```

If still not working, clear browser cache:
- Press `Ctrl + F5` in browser

---

## 📝 Daily Development Workflow

### Starting Work

1. **Start XAMPP/WAMP services** (Apache + MySQL)
2. **Open Command Prompt** in project folder
3. **Start Laravel server**:
   ```cmd
   php artisan serve --port=8080
   ```
4. **Open browser**: `http://localhost:8080`
5. **Start coding!**

### After Making Changes

**If you modify `.env`**:
```cmd
php artisan config:clear
```

**If you modify routes**:
```cmd
php artisan route:clear
```

**If you modify views**:
```cmd
php artisan view:clear
```

**If you modify CSS/JS in `resources/`**:
```cmd
npm run build
```

Or run in watch mode (auto-rebuilds):
```cmd
npm run dev
```

### Ending Work

1. **Stop Laravel server**: Press `Ctrl + C` in Command Prompt
2. **Stop XAMPP services** (optional, can keep running)

---

## 🔑 Default Credentials

Ask your friend for:
- **Admin Email**: _______________
- **Admin Password**: _______________

If no admin user exists, create one:
```cmd
php artisan make:filament-user
```

Follow the prompts to create admin account.

---

## 📂 Project Structure

```
magang-rbtv/
├── app/                    # Application code
│   ├── Http/Controllers/   # Page controllers
│   ├── Models/            # Database models
│   └── Filament/          # Admin panel
├── config/                # Configuration files
├── database/
│   └── migrations/        # Database schema
├── public/                # Web root (DocumentRoot)
│   ├── css/              # Compiled CSS
│   ├── js/               # Compiled JS
│   └── images/           # Public images
├── resources/
│   ├── views/            # Blade templates
│   ├── css/              # Source CSS
│   └── js/               # Source JavaScript
├── routes/
│   └── web.php           # Web routes
├── storage/              # File uploads, logs
└── .env                  # Environment config
```

---

## 🆘 Getting Help

If you encounter issues:

1. **Check the error message** in browser or `storage/logs/laravel.log`
2. **Search Google** with the exact error message
3. **Ask your friend** who set up the project
4. **Check Laravel documentation**: https://laravel.com/docs/11.x
5. **Check GitHub issues**: https://github.com/fairulmuhammad/magang-rbtv/issues

---

## 📚 Useful Commands Reference

### Laravel Commands
```cmd
# Clear all caches
php artisan optimize:clear

# Check routes
php artisan route:list

# Create admin user
php artisan make:filament-user

# Run migrations (if database structure changes)
php artisan migrate

# Seed sample data
php artisan db:seed
```

### Composer Commands
```cmd
# Install dependencies
composer install

# Update dependencies
composer update

# Regenerate autoloader
composer dump-autoload
```

### NPM Commands
```cmd
# Install dependencies
npm install

# Build for production
npm run build

# Build and watch for changes (development)
npm run dev
```

---

## ✨ Tips

1. **Keep XAMPP running** while developing
2. **Use VS Code** for better development experience
3. **Install PHP Intelephense** extension in VS Code
4. **Use Laravel extension pack** in VS Code
5. **Check logs** when something breaks: `storage/logs/laravel.log`
6. **Don't edit files in `public/build/`** - they're auto-generated
7. **Always run `npm run build`** after changing CSS/JS in `resources/`

---

## 🎯 Next Steps

After successful setup:

1. **Explore the admin panel**: `http://localhost:8080/admin`
2. **Create test articles** to see how it works
3. **Check all features**:
   - Homepage
   - Article pages
   - Category pages
   - Search functionality
4. **Start developing your features!**

---

**Need help?** Contact your friend who sent you this project!

**Last Updated**: October 29, 2025
