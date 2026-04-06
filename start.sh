#!/bin/bash

echo "🚀 Starting Kabar Jogja News Portal..."
echo ""

# Build and start containers (without tearing down volumes)
echo "🔨 Building and starting containers..."
docker compose up -d --build

# Wait for database
echo "⏳ Waiting for database to be ready..."
sleep 10

# Check if we need to run migrations
echo "🔍 Checking database..."
docker compose exec -T app php artisan migrate:status 2>/dev/null

if [ $? -ne 0 ]; then
    echo "📊 Running migrations..."
    docker compose exec -T app php artisan migrate --force
    
    echo "🌱 Seeding database..."
    docker compose exec -T app php artisan db:seed --force
fi

# Clear and cache
echo "🧹 Clearing cache..."
docker compose exec -T app php artisan config:clear
docker compose exec -T app php artisan cache:clear
docker compose exec -T app php artisan view:clear
docker compose exec -T app php artisan route:clear

echo "✨ Optimizing..."
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache

echo ""
echo "✅ Done! Your application is running at:"
echo "   🌐 Frontend: http://localhost:8087"
echo "   🔐 Admin Panel: http://localhost:8087/admin"
echo ""
echo "📊 Container status:"
docker compose ps
echo ""
echo "📝 To view logs: docker compose logs -f"
echo "🛑 To stop: docker compose down"
