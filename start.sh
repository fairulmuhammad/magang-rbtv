#!/bin/bash

echo "🚀 Starting Kabar Jogja News Portal..."
echo ""

# Stop and remove old containers
echo "📦 Cleaning up old containers..."
docker compose down

# Build and start containers
echo "🔨 Building and starting containers..."
docker compose up -d --build

# Wait for database
echo "⏳ Waiting for database to be ready..."
sleep 10

# Check if we need to run migrations
echo "🔍 Checking database..."
docker exec magang-app php artisan migrate:status 2>/dev/null

if [ $? -ne 0 ]; then
    echo "📊 Running migrations..."
    docker exec magang-app php artisan migrate --force
    
    echo "🌱 Seeding database..."
    docker exec magang-app php artisan db:seed --force
fi

# Clear and cache
echo "🧹 Clearing cache..."
docker exec magang-app php artisan config:clear
docker exec magang-app php artisan cache:clear
docker exec magang-app php artisan view:clear
docker exec magang-app php artisan route:clear

echo "✨ Optimizing..."
docker exec magang-app php artisan config:cache
docker exec magang-app php artisan route:cache

echo ""
echo "✅ Done! Your application is running at:"
echo "   🌐 Frontend: http://localhost:8081"
echo "   🔐 Admin Panel: http://localhost:8081/admin"
echo ""
echo "📊 Container status:"
docker ps | grep magang
echo ""
echo "📝 To view logs: docker compose logs -f"
echo "🛑 To stop: docker compose down"
