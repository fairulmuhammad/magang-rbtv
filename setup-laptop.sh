#!/bin/bash

# Setup script untuk menjalankan aplikasi di laptop lokal (Server Branch)
# Sesuai dengan LAPTOP_SETUP_GUIDE.md
# Container lama (magang-app, magang-db) akan tetap ada sebagai referensi

set -e  # Exit on error

echo "🚀 Starting Magang RBTV Server Branch Setup..."
echo "================================================"
echo "📝 Note: Container lama tidak akan dihapus"
echo "         Container baru: magang-server-* (port 8087, 3308, 6380)"
echo "         Container lama: magang-* (tetap ada sebagai backup)"
echo ""

# Step 1: Check for existing server containers
echo "🔍 Step 1: Checking for existing server containers..."
if docker ps -a | grep -q magang-server-app; then
    echo "⚠️  Server containers already exist. Stopping them..."
    docker stop magang-server-app magang-server-db magang-server-redis 2>/dev/null || true
fi
echo "✅ Ready to create new containers"
echo ""

# Step 2: Build and start containers
echo "🐳 Step 2: Building and starting Docker containers..."
echo "   This may take a few minutes on first run..."
docker-compose up -d
echo "✅ Containers started"
echo ""

# Step 3: Wait for services to be ready
echo "⏳ Step 3: Waiting for services to be ready..."
echo "   - Waiting for MySQL..."
sleep 10

# Check if MySQL is ready
until docker exec magang-server-db mysql -uroot -psecret -e "SELECT 1" >/dev/null 2>&1; do
    echo "   - MySQL not ready yet, waiting..."
    sleep 5
done
echo "   ✅ MySQL is ready"

echo "   - Waiting for Redis..."
until docker exec magang-server-redis redis-cli ping >/dev/null 2>&1; do
    echo "   - Redis not ready yet, waiting..."
    sleep 2
done
echo "   ✅ Redis is ready"
echo ""

# Step 4: Import database
echo "📥 Step 4: Importing database from server export..."
echo "   (This will take a few minutes - 40MB file)"
bash import-database.sh
echo ""

# Step 5: Setup application
echo "⚙️  Step 5: Setting up application..."

echo "   - Installing Composer dependencies..."
docker exec magang-server-app composer install --no-interaction --prefer-dist --optimize-autoloader

echo "   - Installing NPM dependencies..."
docker exec magang-server-app npm install

echo "   - Clearing caches..."
docker exec magang-server-app php artisan config:clear
docker exec magang-server-app php artisan cache:clear
docker exec magang-server-app php artisan view:clear
docker exec magang-server-app php artisan route:clear

echo "   - Creating storage link..."
docker exec magang-server-app php artisan storage:link

echo "   - Building frontend assets..."
docker exec magang-server-app npm run build

echo "✅ Application setup completed"
echo ""

# Step 6: Show status
echo "📊 Step 6: Container Status:"
docker-compose ps
echo ""

# Step 7: Show access information
echo "================================================"
echo "✨ Setup Complete!"
echo "================================================"
echo ""
echo "🎯 SERVER BRANCH (New - From Server):"
echo "   🌐 Application URL: http://localhost:8087"
echo "   🗄️  MySQL Port: 3308 (external)"
echo "   🔴 Redis Port: 6380"
echo "   📦 Containers: magang-server-app, magang-server-db, magang-server-redis"
echo ""
echo "📦 OLD CONTAINERS (Still Available):"
echo "   🌐 Application URL: http://localhost:8086 (if running)"
echo "   📦 Containers: magang-app, magang-db"
echo ""
echo "📚 Useful Commands:"
echo "   - View logs: docker-compose logs -f"
echo "   - Stop app: docker-compose down"
echo "   - Restart: docker-compose restart"
echo "   - Enter app: docker exec -it magang-server-app bash"
echo "   - Enter MySQL: docker exec -it magang-server-db mysql -uroot -psecret magang_news_new"
echo ""
echo "🧪 Performance Testing:"
echo "   - Open http://localhost:8087 in your browser"
echo "   - Check Laravel Telescope: http://localhost:8087/telescope"
echo "   - Use F12 DevTools → Network tab to measure load times"
echo ""
echo "📊 Compare with old version:"
echo "   - Start old container: docker start magang-app magang-db"
echo "   - Old URL: http://localhost:8086"
echo "   - New URL: http://localhost:8087"
echo ""
echo "Happy testing! 🎉"
