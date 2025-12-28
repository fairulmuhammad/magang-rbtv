# Quick Start - Laptop Setup (Server Branch)

Setup singkat untuk menjalankan aplikasi dari branch server di laptop lokal dengan **container baru** yang terpisah.

## 🎯 Tujuan
Melakukan performance testing dengan membandingkan kecepatan antara environment server dan laptop lokal.

## 🔑 Konsep: Dual Container Setup
- **Container LAMA** (`magang-app`, `magang-db`) → Tetap ada sebagai **backup/referensi progress**
- **Container BARU** (`magang-server-*`) → Dari branch server untuk **testing dan comparison**

## ✅ Persiapan yang Sudah Dilakukan

1. ✅ **Code sudah di-pull** dari branch `server`
2. ✅ **Database export** tersedia di `database/import/server_latest_export.sql` (40MB)
3. ✅ **Docker Compose** sudah dikonfigurasi untuk laptop lokal
4. ✅ **Environment** sudah disesuaikan untuk Docker

## 🔧 Perubahan yang Telah Dibuat

### 1. docker-compose.yml
- ✅ Menambahkan MySQL service (`magang-server-db`)
- ✅ Database akan otomatis import saat pertama kali setup
- ✅ Mengubah network dari external ke internal bridge
- ✅ **Container names & ports BERBEDA** dari yang lama
- ✅ Port mapping: 
  - App: **8087** → 8080 (lama: 8086)
  - MySQL: **3308** → 3306 (lama: 3307)
  - Redis: **6380** → 6379 (lama: 6379)

### 2. .env
- ✅ APP_NAME: "Kabar Jogja"
- ✅ APP_URL: http://localhost:**8087** (port baru)
- ✅ DB_HOST: **magang-server-db** (nama container baru)
- ✅ REDIS_HOST: **magang-server-redis** (nama container baru)
- ✅ CACHE_STORE: redis (untuk performa optimal)

### 3. Scripts
- ✅ `setup-laptop.sh` - Script lengkap untuk setup otomatis (**TIDAK menghapus container lama**)
- ✅ `import-database.sh` - Script untuk import database saja

## 🚀 Cara Menjalankan

### Option 1: Setup Otomatis (RECOMMENDED)
```bash
# Jalankan script setup lengkap
./setup-laptop.sh
```

Script ini akan:
1. ✅ **Check container lama** (TIDAK dihapus, tetap ada)
2. Build & start container BARU (magang-server-*)
3. Wait sampai services ready
4. Import database dari server export
5. Install dependencies (composer & npm)
6. Clear caches
7. Build frontend assets
8. Show status & info untuk KEDUA environment

### Option 2: Manual Step-by-Step
```bash
# 1. Start services
docker-compose up -d

# 2. Wait for MySQL to be ready (tunggu ~10 detik)
sleep 10

# 3. Import database
./import-database.sh

# 4. Setup application
docker exec magang-server-app composer install
docker exec magang-server-app npm install
docker exec magang-server-app php artisan config:clear
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan storage:link
docker exec magang-server-app npm run build
```

## 🌐 Akses Aplikasi

### 🆕 Server Branch (Container Baru)
- **Website**: http://localhost:**8087**
- **Telescope**: http://localhost:**8087**/telescope (untuk monitoring performa)
- **Filament Admin**: http://localhost:**8087**/admin

### 📦 Old Version (Container Lama - jika masih running)
- **Website**: http://localhost:8086
- **Admin**: http://localhost:8086/admin

## 📊 Performance Testing

### Halaman yang Harus Ditest:
1. **Homepage**: http://localhost:**8087**/
2. **Category**: http://localhost:**8087**/category/politik
3. **Article**: http://localhost:**8087**/article/[slug-artikel-apapun]

### 🔄 Comparison Testing (Old vs New):
- Test halaman yang sama di kedua environment
- **Old**: http://localhost:8086/...
- **New**: http://localhost:8087/...

### Metrics yang Dicatat:
1. **Page Load Time** (via Browser DevTools - Network tab)
   - First load (cold cache)
   - Second load (warm cache)
   
2. **Database Performance** (via Telescope)
   - Query count
   - Query duration
   - N+1 queries

3. **Memory Usage** (via DevTools - Performance tab)

4. **Cache Hit Rate** (via Telescope)

### Browser Testing:
1. Buka DevTools (F12)
2. Tab Network
3. Hard refresh (Ctrl+Shift+R)
4. Lihat "Load" time di bawah
5. Screenshot untuk dokumentasi

## 🔍 Monitoring & Debugging

### View Logs
```bash
# All logs
docker-compose logs -f

# App only
docker-compose logs -f app

# Database only
docker-compose logs -f db
```

### Enter Container
```bash
# Server Branch (New)
docker exec -it magang-server-app bash
docker exec -it magang-server-db mysql -uroot -psecret magang_news_new
docker exec -it magang-server-redis redis-cli

# Old Container (for comparison)
docker exec -it magang-app bash
docker exec -it magang-db mysql -uroot -psecret magang_news_new
```

### Check Database Stats
```bash
# Server Branch (New)
docker exec magang-server-db mysql -uroot -psecret magang_news_new -e "
SELECT 'Articles' as Table_Name, COUNT(*) as Count FROM articles
UNION ALL
SELECT 'Categories', COUNT(*) FROM categories
UNION ALL
SELECT 'Tags', COUNT(*) FROM tags;
"

# Old container (for comparison)
docker exec magang-db mysql -uroot -psecret magang_news_new -e "SELECT COUNT(*) FROM articles;"
```

## 🛑 Stop & Cleanup

```bash
# Stop server branch containers only
docker-compose down

# Stop and remove volumes (WARNING: akan hapus data database server branch!)
docker-compose down -v

# Start/Stop old containers manually
docker start magang-app magang-db    # Start old
docker stop magang-app magang-db     # Stop old

# List all containers
docker ps -a | grep magang
```

## ⚠️ Troubleshooting

### Port sudah digunakan
Jika port 8087, 3308, atau 6380 sudah digunakan:
1. Stop aplikasi yang menggunakan port tersebut
2. Atau edit `docker-compose.yml` untuk menggunakan port lain

**Note**: Port 8086, 3307 digunakan oleh container lama (itu OK!)

### Database import gagal
```bash
# Manual import
docker exec -i magang-server-db mysql -uroot -psecret magang_news_new < database/import/server_latest_export.sql
```

### Permission errors
```bash
# Fix storage permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:$USER storage bootstrap/cache
```

### Container tidak mau start
```bash
# Check logs
docker-compose logs

# Rebuild
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

## 📝 Catatan Penting

1. **Dual Container Setup**: Container lama TIDAK dihapus, tetap ada sebagai backup/reference
2. **Database Export**: File `server_latest_export.sql` (40MB) berisi data terbaru dari server per 15 Desember 2025
3. **Redis**: Digunakan untuk cache dan session untuk performa optimal
4. **Build Time**: First build bisa memakan waktu 5-10 menit
5. **Import Time**: Database import butuh ~2-3 menit

## 🔄 Container Comparison Table

| Aspek | Old Container | Server Branch (New) |
|-------|---------------|---------------------|
| **Purpose** | Backup/Reference | Testing dari Server |
| **Container Names** | magang-app, magang-db | magang-server-app, magang-server-db, magang-server-redis |
| **App Port** | 8086 | **8087** |
| **MySQL Port** | 3307 | **3308** |
| **Redis Port** | - | **6380** |
| **Network** | magang_default | magang-server-network |
| **Database** | Old data | **Server export (Dec 15, 2025)** |
| **Cache** | Database | **Redis** |
| **Status** | Preserved | Active for testing |

## 📚 Dokumentasi Lengkap

Lihat `LAPTOP_SETUP_GUIDE.md` untuk dokumentasi lengkap tentang:
- Performance testing methodology
- System specs comparison
- Detailed troubleshooting
- Curl-based performance testing

## ✨ Next Steps

Setelah aplikasi berjalan:
1. ✅ Test semua halaman utama
2. ✅ Record metrics (load time, queries, memory)
3. ✅ Compare dengan metrics dari server
4. ✅ Dokumentasikan findings

---

**Happy Testing!** 🚀
