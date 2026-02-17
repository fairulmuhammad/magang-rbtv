#!/bin/bash

# Script untuk import database dari server export
# Pastikan container MySQL sudah berjalan

echo "🔄 Starting database import process..."

# Check if docker-compose is running
if ! docker ps | grep -q magang-server-db; then
    echo "❌ Error: MySQL container (magang-server-db) is not running!"
    echo "   Please start it first with: docker-compose up -d db"
    exit 1
fi

echo "✅ MySQL container is running"

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL to be ready..."
sleep 5

# Import database
echo "📥 Importing database (this may take a few minutes - 40MB file)..."
SQL_FILE="database/import/server_latest_export.sql"

# Remove mysqldump warning line if present to avoid syntax errors
sed '1{/^mysqldump: \[Warning\]/d;}' "$SQL_FILE" | docker exec -i magang-server-db mysql -uroot -psecret magang_news_new

if [ $? -eq 0 ]; then
    echo "✅ Database imported successfully!"
    
    # Verify import
    echo ""
    echo "📊 Database statistics:"
    docker exec magang-server-db mysql -uroot -psecret magang_news_new -e "
    SELECT 'Articles' as Table_Name, COUNT(*) as Count FROM articles
    UNION ALL
    SELECT 'Categories', COUNT(*) FROM categories
    UNION ALL
    SELECT 'Tags', COUNT(*) FROM tags
    UNION ALL
    SELECT 'Users', COUNT(*) FROM users
    UNION ALL
    SELECT 'Ads', COUNT(*) FROM ads;
    "
else
    echo "❌ Database import failed!"
    exit 1
fi
