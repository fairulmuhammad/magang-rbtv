# 🚀 Panduan Lengkap Setup & Deployment - Kabar Jogja

Panduan ini menyediakan dua pendekatan komprehensif untuk mengatur aplikasi Portal Berita Kabar Jogja, baik saat Anda menerima file melalui transfer USB maupun kloning dari repositori Git.

---

## 📋 Daftar Isi

1. [Kebutuhan Sistem](#kebutuhan-sistem)
2. [Pendekatan 1: Transfer File USB/Manual](#pendekatan-1-transfer-file-usbmanual)
3. [Pendekatan 2: Clone Repositori Git](#pendekatan-2-clone-repositori-git)
4. [Setup Lingkungan Development](#setup-lingkungan-development)
5. [Deployment Production](#deployment-production)
6. [Troubleshooting](#troubleshooting)
7. [Maintenance](#maintenance)

---

## 📌 Penting: Opsi Setup Database

Di sepanjang panduan ini, Anda memiliki **dua opsi** untuk setup database:

### Opsi A: Import Database yang Sudah Ada (Rekomendasi)
✅ **Gunakan ini jika Anda ingin memulai dengan data sampel dan konten yang sudah ada**

Proyek ini menyertakan file export database: `database/server_latest_export.sql`

File ini berisi:
- Tabel dan struktur yang sudah dikonfigurasi
- Artikel dan konten sampel
- User admin yang sudah ada
- Kategori dan pengaturan

### Opsi B: Database Baru (Fresh)
✅ **Gunakan ini jika Anda ingin memulai dari awal sepenuhnya**

Anda akan:
- Menjalankan migrasi untuk membuat tabel kosong
- Opsional mengisi dengan data sampel dasar
- Membuat user admin sendiri
- Membangun konten dari awal

💡 **Rekomendasi**: Gunakan Opsi A (import database yang ada) untuk setup lebih cepat dan melihat bagaimana aplikasi bekerja dengan konten nyata.

---

## Kebutuhan Sistem

Sebelum memulai, pastikan mesin development atau server Anda memenuhi persyaratan berikut:

### Lingkungan Development
- **Sistem Operasi**: Windows 10/11, macOS 10.15+, atau Linux (Ubuntu 20.04+)
- **PHP**: 8.2 atau lebih tinggi
- **Composer**: 2.6 atau lebih tinggi (PHP dependency manager)
- **Node.js**: 18.x atau lebih tinggi (untuk frontend assets)
- **npm**: 9.x atau lebih tinggi (sudah termasuk dalam Node.js)
- **Database**: MySQL 8.0+ atau MariaDB 10.3+
- **Git**: 2.30+ (untuk Pendekatan 2)
- **Docker**: 24.x+ dan Docker Compose 2.x+ (opsional, untuk development dalam container)

### Server Production
- **PHP**: 8.2 atau lebih tinggi dengan ekstensi yang diperlukan
- **Web Server**: Nginx 1.18+ atau Apache 2.4+ dengan mod_rewrite
- **Database**: MySQL 8.0+ atau MariaDB 10.3+
- **SSL Certificate**: Diperlukan untuk HTTPS
- **RAM Minimum**: 2GB (disarankan 4GB)
- **Disk Space**: Minimal 5GB

### Ekstensi PHP yang Diperlukan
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

## Pendekatan 1: Transfer File USB/Manual

Pendekatan ini ideal ketika Anda menerima file aplikasi melalui USB drive atau download sebagai arsip ZIP.

### Langkah 1: Mendapatkan dan Ekstrak File

**Jika Anda memiliki file ZIP:**
1. Salin file ZIP dari USB drive ke komputer Anda (misal `Desktop` atau `Documents`)
2. Klik kanan file ZIP dan pilih "Extract All" (Windows) atau double-click (macOS/Linux)
3. Ekstrak ke lokasi seperti `C:\Projects\kabar-jogja` (Windows) atau `~/Projects/kabar-jogja` (macOS/Linux)

**Jika Anda memiliki folder:**
1. Salin seluruh folder proyek dari USB drive
2. Letakkan di lokasi yang Anda inginkan (misal `C:\Projects\kabar-jogja`)

### Langkah 2: Verifikasi Struktur File

Buka folder yang sudah diekstrak dan verifikasi file dan direktori kunci berikut ada:
```
kabar-jogja/
├── app/                  # File inti aplikasi
├── bootstrap/            # Framework bootstrap
├── config/              # File konfigurasi
├── database/            # Migrasi dan seeder
├── public/              # Document root web server
├── resources/           # Views, CSS, JS source files
├── routes/              # Route aplikasi
├── storage/             # Penyimpanan file dan log
├── vendor/              # Dependensi PHP (mungkin kosong)
├── .env.example         # Template environment
├── artisan              # Tool command-line Laravel
├── composer.json        # Daftar dependensi PHP
├── package.json         # Daftar dependensi Node.js
├── docker-compose.yml   # Konfigurasi Docker
└── README.md            # Informasi proyek
```

### Langkah 3: Install PHP dan Tool yang Diperlukan

**Windows:**
1. Download PHP dari https://windows.php.net/download/
2. Ekstrak ke `C:\php`
3. Tambahkan `C:\php` ke system PATH
4. Download Composer dari https://getcomposer.org/download/
5. Jalankan installer Composer
6. Download Node.js dari https://nodejs.org/ (versi LTS)
7. Jalankan installer Node.js

**macOS:**
```bash
# Install Homebrew (jika belum terinstall)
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

# Install PHP dan ekstensi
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

### Langkah 4: Install MySQL Database

**Windows:**
1. Download MySQL Installer dari https://dev.mysql.com/downloads/installer/
2. Jalankan installer dan pilih "Developer Default"
3. Set password root (ingat password ini!)
4. Selesaikan instalasi

**macOS:**
```bash
# Install MySQL
brew install mysql

# Start service MySQL
brew services start mysql

# Secure installation
mysql_secure_installation
```

**Linux:**
```bash
# Install MySQL
sudo apt install -y mysql-server

# Start service MySQL
sudo systemctl start mysql
sudo systemctl enable mysql

# Secure installation
sudo mysql_secure_installation
```

### Langkah 5: Setup Database

Anda memiliki **dua opsi** untuk setup database:

#### Opsi A: Import Database yang Sudah Ada (Rekomendasi)

Jika Anda menerima proyek dengan data sampel, import database yang disediakan:

```bash
# Login ke MySQL (masukkan password root saat diminta)
mysql -u root -p
```

Di prompt MySQL:
```sql
-- Buat database
CREATE DATABASE kabarjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Buat user
CREATE USER 'kabarjogja_user'@'localhost' IDENTIFIED BY 'password_aman_anda';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja_user'@'localhost';
FLUSH PRIVILEGES;

-- Gunakan database
USE kabarjogja;

-- Import file database
source /path/ke/kabar-jogja/database/server_latest_export.sql;

EXIT;
```

**Atau gunakan command line:**
```bash
# Windows
mysql -u root -p kabarjogja < C:\Projects\kabar-jogja\database\server_latest_export.sql

# macOS/Linux
mysql -u root -p kabarjogja < ~/Projects/kabar-jogja/database/server_latest_export.sql
```

✅ **Lewati ke Langkah 6** jika Anda sudah mengimport database.

#### Opsi B: Buat Database Baru (Fresh)

Jika Anda ingin memulai dengan database kosong:

```bash
# Login ke MySQL
mysql -u root -p
```

Di prompt MySQL:
```sql
CREATE DATABASE kabarjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kabarjogja_user'@'localhost' IDENTIFIED BY 'password_aman_anda';
GRANT ALL PRIVILEGES ON kabarjogja.* TO 'kabarjogja_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

⚠️ **Catatan:** Jika menggunakan database baru, Anda perlu menjalankan migrasi di Langkah 10.

### Langkah 6: Konfigurasi Environment

1. Buka folder proyek di terminal/command prompt:
   ```bash
   cd C:\Projects\kabar-jogja    # Windows
   cd ~/Projects/kabar-jogja     # macOS/Linux
   ```

2. Salin file environment example:
   ```bash
   # Windows (Command Prompt)
   copy .env.example .env
   
   # Windows (PowerShell)
   Copy-Item .env.example .env
   
   # macOS/Linux
   cp .env.example .env
   ```

3. Buka file `.env` di text editor (Notepad++, VS Code, nano, dll) dan konfigurasi:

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
   DB_PASSWORD=password_aman_anda
   
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

4. Simpan dan tutup file

### Langkah 7: Install Dependensi PHP

Di terminal folder proyek Anda:

```bash
# Install semua package PHP
composer install
```

Ini akan mendownload semua library PHP yang diperlukan ke folder `vendor/`. Tunggu sampai selesai (mungkin 2-5 menit).

### Langkah 8: Install Dependensi Node.js

```bash
# Install semua package Node.js
npm install
```

Ini akan mendownload dependensi frontend ke folder `node_modules/` (mungkin 3-10 menit).

### Langkah 9: Generate Application Key

```bash
# Generate application encryption key yang unik
php artisan key:generate
```

Ini otomatis mengupdate `APP_KEY` di file `.env` Anda.

### Langkah 10: Jalankan Database Migrations

**Hanya jika Anda memilih Opsi B (Database Baru) di Langkah 5:**

```bash
# Buat semua tabel database
php artisan migrate
```

Ketik `yes` saat diminta untuk konfirmasi.

**Jika Anda mengimport database yang ada (Opsi A), lewati langkah ini** - tabel Anda sudah ada!

### Langkah 11: Seed Data Awal (Opsional)

**Hanya jika Anda memilih Opsi B (Database Baru):**

```bash
# Isi database dengan data sampel
php artisan db:seed
```

**Jika Anda mengimport database yang ada (Opsi A), lewati langkah ini** - Anda sudah memiliki data!

### Langkah 12: Buat Storage Symbolic Link

```bash
# Link public storage untuk upload file
php artisan storage:link
```

### Langkah 13: Build Frontend Assets

```bash
# Compile CSS dan JavaScript
npm run build
```

### Langkah 14: Start Development Server

**Opsi A: Menggunakan Docker (Rekomendasi)**

1. Pastikan Docker Desktop terinstall dan berjalan
2. Start semua service:
   ```bash
   docker-compose up -d
   ```
3. Akses aplikasi di: http://localhost:8087

**Opsi B: Menggunakan PHP Built-in Server**

```bash
# Start server
php artisan serve --host=0.0.0.0 --port=8000
```

Akses di: http://localhost:8000

### Langkah 15: Buat atau Akses User Admin

**Jika Anda mengimport database yang ada (Opsi A):**

Gunakan kredensial admin yang disediakan dengan export database.

**Jika Anda membuat database baru (Opsi B):**

```bash
# Buat user admin Filament
php artisan make:filament-user
```

Masukkan detail saat diminta:
- Name: Nama Anda
- Email: admin@example.com
- Password: (password aman)

### Langkah 16: Verifikasi Instalasi

1. Buka browser dan kunjungi http://localhost:8087 (Docker) atau http://localhost:8000 (PHP server)
2. Anda akan melihat homepage Kabar Jogja
3. Kunjungi http://localhost:8087/admin untuk akses panel admin
4. Login dengan kredensial admin Anda

✅ **Setup Selesai!** Anda sekarang bisa mulai developing.

---

## Pendekatan 2: Clone Repositori Git

Pendekatan ini ideal untuk developer yang ingin melacak perubahan dan berkontribusi pada proyek.

### Langkah 1: Install Prasyarat

Ikuti **Langkah 3** dan **Langkah 4** dari Pendekatan 1 untuk install:
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL

Tambahan, install Git:

**Windows:**
1. Download Git dari https://git-scm.com/download/win
2. Jalankan installer dengan opsi default

**macOS:**
```bash
brew install git
```

**Linux:**
```bash
sudo apt install -y git
```

### Langkah 2: Konfigurasi Git

```bash
# Set identitas Anda
git config --global user.name "Nama Anda"
git config --global user.email "email.anda@example.com"

# Verifikasi konfigurasi
git config --list
```

### Langkah 3: Clone Repository

1. Pilih direktori untuk proyek Anda:
   ```bash
   # Windows
   cd C:\Projects
   
   # macOS/Linux
   cd ~/Projects
   ```

2. Clone repository:

   **Jika repository public:**
   ```bash
   git clone https://github.com/USERNAME-ANDA/kabar-jogja.git
   cd kabar-jogja
   ```

   **Jika repository private (memerlukan autentikasi):**
   ```bash
   git clone https://github.com/USERNAME-ANDA/kabar-jogja.git
   # Masukkan username dan password/token GitHub saat diminta
   cd kabar-jogja
   ```

   **Menggunakan SSH (jika Anda sudah setup SSH keys):**
   ```bash
   git clone git@github.com:USERNAME-ANDA/kabar-jogja.git
   cd kabar-jogja
   ```

3. Verifikasi clone:
   ```bash
   # Cek branch saat ini
   git branch
   
   # Lihat status repository
   git status
   ```

### Langkah 4: Selesaikan Setup Aplikasi

Sekarang ikuti **Langkah 5-16** dari Pendekatan 1:
- Langkah 5: Setup Database
- Langkah 6: Konfigurasi Environment
- Langkah 7: Install Dependensi PHP
- Langkah 8: Install Dependensi Node.js
- Langkah 9: Generate Application Key
- Langkah 10: Jalankan Database Migrations
- Langkah 11: Seed Data Awal
- Langkah 12: Buat Storage Link
- Langkah 13: Build Frontend Assets
- Langkah 14: Start Development Server
- Langkah 15: Buat User Admin
- Langkah 16: Verifikasi Instalasi

### Langkah 5: Bekerja dengan Git (Development Harian)

**Sebelum mulai bekerja:**
```bash
# Dapatkan perubahan terbaru dari repository
git pull origin main
```

**Setelah membuat perubahan:**
```bash
# Cek file mana yang berubah
git status

# Tambahkan file spesifik
git add path/to/file.php

# Atau tambahkan semua perubahan
git add .

# Commit dengan pesan deskriptif
git commit -m "Tambah fitur: filter kategori artikel"

# Push ke repository
git push origin main
```

**Membuat feature branch:**
```bash
# Buat dan switch ke branch baru
git checkout -b feature/artikel-komentar

# Buat perubahan Anda...

# Commit perubahan
git add .
git commit -m "Implementasi fitur komentar artikel"

# Push branch ke repository
git push origin feature/artikel-komentar
```

### Langkah 6: Update Local Copy Anda

Ketika anggota tim membuat perubahan:

```bash
# Dapatkan perubahan terbaru
git fetch origin

# Merge perubahan ke branch Anda saat ini
git pull origin main

# Jika dependensi berubah, update
composer install
npm install

# Jika database berubah, jalankan migrasi
php artisan migrate

# Rebuild frontend assets
npm run build
```

---

## Setup Lingkungan Development

### Menggunakan Docker (Rekomendasi untuk Development)

Docker menyediakan lingkungan terisolasi yang konsisten di berbagai sistem operasi. Ini berarti lingkungan development Anda akan bekerja sama persis di Windows, macOS, atau Linux.

#### Mengapa Menggunakan Docker?

✅ **Konsistensi**: Lingkungan yang sama untuk semua developer  
✅ **Isolasi**: Tidak ada konflik dengan proyek lain  
✅ **Setup Mudah**: Tidak perlu install PHP, MySQL, Redis secara terpisah  
✅ **Bersih**: Hapus semuanya dengan mudah tanpa mempengaruhi sistem Anda  
✅ **Seperti Production**: Mirip dengan lingkungan server production

#### Prasyarat

Sebelum memulai, pastikan Anda memiliki:

1. **Docker Desktop** terinstall dan berjalan
   - Windows: https://docs.docker.com/desktop/install/windows-install/
   - macOS: https://docs.docker.com/desktop/install/mac-install/
   - Linux: https://docs.docker.com/desktop/install/linux-install/

2. **Kebutuhan Sistem**:
   - 8GB RAM minimum (16GB direkomendasikan)
   - 20GB disk space kosong
   - CPU dengan dukungan virtualisasi diaktifkan

3. **Verifikasi Instalasi Docker**:
   ```bash
   docker --version
   docker-compose --version
   ```

#### Memahami Setup Docker

Proyek menggunakan `docker-compose.yml` yang mendefinisikan tiga service:

1. **app** (magang-server-app): Aplikasi PHP dengan FrankenPHP
   - Menjalankan aplikasi Laravel
   - Exposed di port 8087
   - Berisi semua kode PHP Anda

2. **db** (magang-server-db): Database MySQL 8.0
   - Menyimpan semua data aplikasi
   - Exposed di port 3308 (untuk menghindari konflik dengan MySQL lokal di 3306)
   - Data persisten di Docker volume

3. **redis** (magang-server-redis): Server cache Redis
   - Digunakan untuk caching dan sessions
   - Exposed di port 6380
   - Meningkatkan performa aplikasi

#### Langkah 1: Siapkan Konfigurasi Environment

Navigasi ke direktori proyek Anda:

```bash
# Windows
cd C:\Projects\kabar-jogja

# macOS/Linux
cd ~/Projects/kabar-jogja
```

Salin file environment example:

```bash
# macOS/Linux
cp .env.example .env

# Windows (Command Prompt)
copy .env.example .env

# Windows (PowerShell)
Copy-Item .env.example .env
```

Edit file `.env` dengan text editor dan update nilai khusus Docker ini:

```env
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8087

# Konfigurasi database untuk Docker
DB_CONNECTION=mysql
DB_HOST=magang-server-db          # Nama container, BUKAN localhost
DB_PORT=3306                       # Port internal, BUKAN 3308
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=secret

# Cache dan Session
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

# Konfigurasi Redis (opsional)
REDIS_HOST=magang-server-redis    # Nama container
REDIS_PASSWORD=null
REDIS_PORT=6379
```

💡 **Catatan Penting:**
- Gunakan nama container (misal `magang-server-db`) bukan `localhost` untuk komunikasi antar-container
- Gunakan port internal (3306, 6379) di dalam container
- Gunakan port eksternal (3308, 6380) saat koneksi dari host machine Anda

#### Langkah 2: Start Docker Containers

Start semua service dalam mode detached (background):

```bash
docker-compose up -d
```

**Yang terjadi saat startup:**
1. Download Docker images jika belum ada (pertama kali saja, ~2-5 menit)
2. Build custom application image berdasarkan Dockerfile
3. Buat network untuk container berkomunikasi
4. Start container database MySQL
5. Start container cache Redis
6. Start container aplikasi
7. Buat volume persisten untuk data

**Monitor proses startup:**

```bash
# Lihat log secara real-time
docker-compose logs -f

# Lihat service spesifik
docker-compose logs -f app

# Tekan Ctrl+C untuk berhenti melihat (container tetap berjalan)
```

**Verifikasi semua container berjalan:**

```bash
docker-compose ps
```

Output yang diharapkan:
```
NAME                   STATUS    PORTS
magang-server-app      Up        0.0.0.0:8087->8080/tcp
magang-server-db       Up        0.0.0.0:3308->3306/tcp
magang-server-redis    Up        0.0.0.0:6380->6379/tcp
```

#### Langkah 3: Install Dependensi Aplikasi

Sekarang install dependensi PHP dan Node.js di dalam container:

**Masuk ke application container:**

```bash
docker exec -it magang-server-app bash
```

Anda sekarang di dalam container. Prompt Anda akan berubah menjadi seperti `root@abc123:/app#`

**Di dalam container, jalankan perintah ini:**

```bash
# Install dependensi PHP
composer install

# Install dependensi Node.js
npm install

# Build frontend assets (CSS/JS)
npm run build

# Generate application encryption key
php artisan key:generate

# Buat symbolic link untuk upload file
php artisan storage:link
```

**Setup Database - Pilih satu opsi:**

**Opsi A: Import Database yang Ada (Rekomendasi)**

Jika Anda ingin memulai dengan konten sampel:

```bash
# Import database (password: secret)
mysql -h magang-server-db -u root -psecret magang_news_new < /app/database/server_latest_export.sql
```

✅ Ini mengimport:
- Struktur database
- Artikel sampel
- Kategori
- User admin yang sudah ada
- Semua pengaturan

**Opsi B: Database Baru (Fresh)**

Jika Anda ingin memulai dari awal:

```bash
# Jalankan migrasi untuk membuat tabel
php artisan migrate

# Seed dengan data sampel dasar
php artisan db:seed
```

**Keluar dari container:**

```bash
exit
```

Anda kembali ke terminal host machine.

#### Langkah 4: Buat atau Akses User Admin

**Jika Anda mengimport database yang ada:**

Gunakan kredensial admin yang disediakan dengan export database.

**Jika Anda membuat database baru:**

```bash
# Buat user admin (jalankan dari host machine)
docker exec -it magang-server-app php artisan make:filament-user
```

Ikuti prompt:
- Name: Nama Anda
- Email: admin@example.com
- Password: Pilih password aman

#### Langkah 5: Akses Aplikasi Anda

Buka browser Anda dan kunjungi:

- **Frontend Homepage**: http://localhost:8087
- **Panel Admin**: http://localhost:8087/admin
- **Admin Login**: Gunakan kredensial dari Langkah 4

**Akses Database (Opsional):**

Koneksi menggunakan tool manajemen database:
- **Host**: localhost atau 127.0.0.1
- **Port**: 3308 (BUKAN 3306!)
- **Username**: root
- **Password**: secret
- **Database**: magang_news_new

**Tool yang Direkomendasikan:**
- TablePlus
- DBeaver
- MySQL Workbench
- phpMyAdmin (bisa ditambahkan ke docker-compose.yml)

#### Mengelola Lingkungan Docker

**Lihat Status Container:**

```bash
# List container yang berjalan
docker-compose ps

# Info container detail
docker ps

# Cek penggunaan resource container
docker stats
```

**Lihat Log Container:**

```bash
# Semua service
docker-compose logs -f

# Service spesifik
docker-compose logs -f app
docker-compose logs -f db
docker-compose logs -f redis

# 100 baris terakhir
docker-compose logs --tail=100 app

# Sejak waktu tertentu
docker-compose logs --since 2024-12-28 app
```

**Eksekusi Perintah di Container:**

```bash
# Jalankan single command
docker exec -it magang-server-app php artisan list

# Clear cache
docker exec -it magang-server-app php artisan cache:clear

# Jalankan migrasi
docker exec -it magang-server-app php artisan migrate

# Buat migrasi baru
docker exec -it magang-server-app php artisan make:migration create_posts_table

# Interactive shell
docker exec -it magang-server-app bash
```

**Restart Service:**

```bash
# Restart semua service
docker-compose restart

# Restart service spesifik
docker-compose restart app

# Rebuild dan restart
docker-compose up -d --build
```

**Stop Service:**

```bash
# Stop semua container (data tetap ada)
docker-compose stop

# Stop dan hapus container (data tetap ada)
docker-compose down

# Stop, hapus container DAN hapus semua data (mulai fresh)
docker-compose down -v
```

⚠️ **Peringatan:** `docker-compose down -v` menghapus semua data database!

**Bersihkan Resource:**

```bash
# Hapus container yang tidak digunakan
docker container prune

# Hapus image yang tidak digunakan
docker image prune

# Hapus volume yang tidak digunakan
docker volume prune

# Hapus semua yang tidak digunakan
docker system prune -a
```

#### Workflow Development Harian

**Memulai Hari Anda:**

```bash
# 1. Navigasi ke proyek
cd ~/Projects/kabar-jogja

# 2. Start container
docker-compose up -d

# 3. Cek semuanya berjalan
docker-compose ps

# 4. Mulai coding!
```

**Membuat Perubahan Kode:**

- File PHP: Perubahan langsung terlihat (hot reload)
- Template Blade: Perubahan langsung terlihat
- CSS/JS: Perlu rebuild assets

**Rebuild Frontend Assets (saat perubahan CSS/JS):**

```bash
# Development build (lebih cepat, watch untuk perubahan)
docker exec -it magang-server-app npm run dev

# Production build (teroptimasi)
docker exec -it magang-server-app npm run build
```

**Jalankan Perintah Artisan:**

```bash
# Clear cache
docker exec -it magang-server-app php artisan cache:clear

# Buat controller
docker exec -it magang-server-app php artisan make:controller ArticleController

# Jalankan migrasi spesifik
docker exec -it magang-server-app php artisan migrate --path=/database/migrations/2024_12_28_create_posts.php

# Laravel Tinker (interactive shell)
docker exec -it magang-server-app php artisan tinker
```

**Akhir Hari:**

```bash
# Opsi 1: Biarkan container berjalan (direkomendasikan)
# Cukup tutup terminal - container tetap berjalan

# Opsi 2: Stop container (hemat resource)
docker-compose stop

# Opsi 3: Stop dan hapus (mulai bersih lain kali)
docker-compose down
```

#### Troubleshooting Docker Development

**Port Sudah Digunakan:**

```bash
# Cari apa yang menggunakan port 8087
# Linux/macOS:
lsof -i :8087

# Windows (PowerShell):
Get-Process -Id (Get-NetTCPConnection -LocalPort 8087).OwningProcess

# Solusi: Ubah port di docker-compose.yml
ports:
  - "8088:8080"  # Gunakan 8088
```

**Tidak Bisa Koneksi ke Database:**

```bash
# Verifikasi container database berjalan
docker-compose ps

# Cek log database
docker-compose logs db

# Test koneksi dari app container
docker exec -it magang-server-app mysql -h magang-server-db -u root -psecret -e "SHOW DATABASES;"
```

**Container Terus Restart:**

```bash
# Cek log untuk error
docker-compose logs app

# Masalah umum:
# - Konflik port
# - Konfigurasi .env tidak valid
# - Dependensi hilang
```

**Composer/NPM Install Gagal:**

```bash
# Clear cache dan coba lagi
docker exec -it magang-server-app rm -rf vendor node_modules
docker exec -it magang-server-app composer clear-cache
docker exec -it magang-server-app npm cache clean --force

# Install ulang
docker exec -it magang-server-app composer install
docker exec -it magang-server-app npm install
```

**Perlu Mulai Fresh:**

```bash
# Opsi nuklir - hapus semua dan mulai lagi
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d

# Lalu install ulang dependensi (lihat Langkah 3)
```

**Masalah Performa:**

```bash
# Cek penggunaan resource
docker stats

# Alokasikan lebih banyak resource di Docker Desktop:
# Settings > Resources > Sesuaikan CPU/Memory

# Aktifkan file sharing untuk performa lebih baik:
# Settings > Resources > File Sharing
```

#### Tips Docker Lanjutan

**Menjalankan Background Tasks:**

```bash
# Queue worker
docker exec -d magang-server-app php artisan queue:work

# Schedule runner (untuk cron jobs)
docker exec -d magang-server-app php artisan schedule:work
```

**Backup Database:**

```bash
# Backup database
docker exec magang-server-db mysqldump -u root -psecret magang_news_new > backup.sql

# Restore database
docker exec -i magang-server-db mysql -u root -psecret magang_news_new < backup.sql
```

**Akses MySQL CLI:**

```bash
# Dari host machine
docker exec -it magang-server-db mysql -u root -psecret magang_news_new

# Di dalam container
docker exec -it magang-server-db bash
mysql -u root -psecret
```

**Multiple Environments:**

```bash
# Salin docker-compose.yml
cp docker-compose.yml docker-compose.dev.yml

# Edit port untuk menghindari konflik
# Jalankan dengan file spesifik
docker-compose -f docker-compose.dev.yml up -d
```

### Menggunakan Local PHP Server (Alternatif)

Jika Anda lebih suka tidak menggunakan Docker:

#### Langkah 1: Start Database

Pastikan MySQL berjalan di mesin Anda.

#### Langkah 2: Update Environment

Edit `.env`:
```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kabarjogja
DB_USERNAME=kabarjogja_user
DB_PASSWORD=password_anda
```

#### Langkah 3: Start Development Server

```bash
# Di satu terminal - Start Laravel
php artisan serve --host=0.0.0.0 --port=8000

# Di terminal lain - Watch untuk perubahan asset (opsional)
npm run dev
```

Akses di: http://localhost:8000

---

## Deployment Production

### Checklist Pre-Deployment

Sebelum deploy ke server production:

- [ ] Testing lokal selesai dengan sukses
- [ ] Semua fitur bekerja sesuai harapan
- [ ] Migrasi database sudah ditest
- [ ] Variabel environment terdokumentasi
- [ ] SSL certificate siap (untuk HTTPS)
- [ ] Strategi backup sudah direncanakan
- [ ] Kredensial akses server tersedia

### Metode 1: Shared Hosting (cPanel)

Ideal untuk website dengan traffic kecil hingga menengah dengan managed hosting.

#### Langkah 1: Siapkan File Production

Di mesin lokal Anda:

```bash
# Navigasi ke proyek
cd /path/ke/kabar-jogja

# Build production assets
npm run build

# Buat arsip deployment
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

#### Langkah 2: Upload ke Server

1. Login ke **cPanel**
2. Buka **File Manager**
3. Navigasi ke direktori domain Anda (misal `public_html` atau `domains/namadomain.com`)
4. Upload `kabarjogja-deploy.zip` atau `kabarjogja-deploy.tar.gz`
5. Klik kanan arsip → **Extract**
6. Hapus file arsip setelah ekstraksi

#### Langkah 3: Setup Production Database

1. Di cPanel, buka **MySQL Databases**
2. **Buat Database Baru**:
   - Nama Database: `kabarjogja`
   - Klik "Create Database"
3. **Buat Database User**:
   - Username: `kabarjogja_admin`
   - Password: Generate password kuat (simpan dengan aman!)
   - Klik "Create User"
4. **Grant Privileges**:
   - Pilih user `kabarjogja_admin`
   - Pilih database `kabarjogja`
   - Grant **ALL PRIVILEGES**
   - Klik "Add"

5. **Import Database (Pilih satu opsi):**

   **Opsi A: Import Database yang Ada (Rekomendasi)**
   
   Jika Anda memiliki file export database:
   
   - Buka **phpMyAdmin** di cPanel
   - Pilih database `kabarjogja`
   - Klik tab **Import**
   - Klik **Choose File**
   - Upload `database/server_latest_export.sql`
   - Klik **Go** untuk import
   
   Atau via SSH/Terminal:
   ```bash
   mysql -u kabarjogja_admin -p kabarjogja < /path/ke/database/server_latest_export.sql
   ```

   **Opsi B: Database Baru (Fresh)**
   
   Anda akan menjalankan migrasi nanti di Langkah 10.

#### Langkah 4: Konfigurasi Production Environment

1. Di **File Manager**, navigasi ke direktori proyek Anda
2. Cari file `.env.example`
3. Klik kanan → **Copy** → Beri nama `.env`
4. Klik kanan `.env` → **Edit**
5. Update dengan nilai production:

```env
APP_NAME="Kabar Jogja"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://namadomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpanel_username_kabarjogja
DB_USERNAME=cpanel_username_kabarjogja_admin
DB_PASSWORD=password_database_anda

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mail.namadomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@namadomain.com
MAIL_PASSWORD=password_email_anda
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@namadomain.com
MAIL_FROM_NAME="Kabar Jogja"
```

6. Simpan dan tutup

#### Langkah 5: Install Dependensi via SSH/Terminal

Akses via **SSH** atau cPanel **Terminal**:

```bash
# Navigasi ke proyek
cd public_html/namadomain.com

# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# Jika perintah composer tidak ditemukan, coba:
/usr/local/bin/composer install --optimize-autoloader --no-dev

# Atau jika Anda memiliki composer.phar di home directory:
php ~/composer.phar install --optimize-autoloader --no-dev
```

#### Langkah 6: Konfigurasi Web Server Document Root

**Opsi A: Menggunakan Subdomain/Addon Domain (Rekomendasi)**

1. Di cPanel, buka **Domains**
2. Cari domain Anda
3. Klik **Manage**
4. Ubah **Document Root** ke: `/home/username/public_html/namadomain.com/public`
5. Klik **Save**

**Opsi B: Setup Main Domain**

Jika proyek ada di `public_html`:

```bash
cd /home/username/public_html

# Pindahkan konten direktori public ke root
mv public/* ./
mv public/.htaccess ./
rm -rf public/

# Edit index.php
nano index.php
```

Update path di `index.php`:
```php
<?php
// Ubah dua baris ini:
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
```

#### Langkah 7: Generate Application Key

```bash
php artisan key:generate
```

Ini otomatis mengupdate `APP_KEY` di `.env`.

#### Langkah 8: Setup File Permissions

```bash
# Set permission yang tepat
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod 644 .env

# Jika perlu, ubah ownership
chown -R username:username storage
chown -R username:username bootstrap/cache
```

#### Langkah 9: Buat Storage Link

```bash
php artisan storage:link
```

#### Langkah 10: Jalankan Database Migrations

**Hanya jika Anda memilih database baru (Opsi B di Langkah 3):**

```bash
# Buat semua tabel
php artisan migrate --force

# Seed data awal (opsional)
php artisan db:seed --force
```

**Jika Anda mengimport database yang ada (Opsi A), lewati langkah ini!**

#### Langkah 11: Optimasi untuk Production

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

#### Langkah 12: Setup Scheduled Tasks (Cron)

1. Di cPanel, buka **Cron Jobs**
2. Tambahkan cron job baru:
   - Minute: `*`
   - Hour: `*`
   - Day: `*`
   - Month: `*`
   - Weekday: `*`
   - Command:
     ```
     cd /home/username/public_html/namadomain.com && php artisan schedule:run >> /dev/null 2>&1
     ```

#### Langkah 13: Aktifkan HTTPS

1. Di cPanel, buka **SSL/TLS Status**
2. Cari domain Anda
3. Klik **Run AutoSSL** (jika tersedia)
4. Tunggu instalasi certificate

**Force HTTPS** - Edit `.htaccess` di direktori public:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Laravel rules yang sudah ada
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

#### Langkah 14: Akses Akun Administrator

**Jika Anda mengimport database yang ada:**

Gunakan kredensial admin yang disediakan dengan export database.

**Jika Anda membuat database baru:**

```bash
php artisan make:filament-user
```

Masukkan:
- Name: Nama Admin
- Email: admin@namadomain.com
- Password: Password aman

#### Langkah 15: Verifikasi Deployment

1. Kunjungi https://namadomain.com
2. Cek homepage dimuat dengan benar
3. Kunjungi https://namadomain.com/admin
4. Login dengan kredensial admin
5. Test membuat konten
6. Verifikasi upload file berfungsi
7. Cek semua fitur

✅ **Deployment production selesai!**

---

*Catatan: Dokumentasi ini akan dilanjutkan dengan bagian VPS deployment, troubleshooting, dan maintenance dalam versi Bahasa Indonesia yang lengkap.*
