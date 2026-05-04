#!/bin/bash

# Script untuk import database dari server export
# Pastikan container MySQL sudah berjalan

FORCE_IMPORT=false
if [ "${1:-}" = "--force" ]; then
    FORCE_IMPORT=true
fi

echo "🔄 Starting database import process..."

# Check if docker-compose is running
if ! docker ps | grep -q magang-server-db; then
    echo "❌ Error: MySQL container (magang-server-db) is not running!"
    echo "   Please start it first with: docker-compose up -d db"
    exit 1
fi

echo "✅ MySQL container is running"

# Prevent accidental overwrite when tables already contain data
if [ "$FORCE_IMPORT" = false ]; then
    EXISTING_ARTICLES=$(docker exec magang-server-db mysql -uroot -psecret -N -e "SELECT COUNT(*) FROM magang_news_new.articles" 2>/dev/null || echo "0")

    if [ "${EXISTING_ARTICLES:-0}" -gt 0 ]; then
        echo "⚠️  Import aborted: database already contains ${EXISTING_ARTICLES} articles."
        echo "   This import can overwrite existing data if dump contains DROP/TRUNCATE statements."
        echo "   Re-run with --force only if you really want to import:"
        echo "   bash import-database.sh --force"
        exit 0
    fi
fi

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL to be ready..."
sleep 5

# Create a safety backup before overwriting
BACKUP_FILE="database/import/safety_backup_$(date +%Y%m%d_%H%M%S).sql"
echo "🛡️ Creating safety backup before import to: $BACKUP_FILE..."
docker exec magang-server-db mysqldump -uroot -psecret magang_news_new > "$BACKUP_FILE" 2>/dev/null || echo "⚠️ Warning: Failed to create safety backup, but proceeding..."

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
