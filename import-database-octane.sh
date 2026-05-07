#!/bin/bash

# =============================================================================
# import-database-octane.sh
# Octane stack equivalent of import-database.sh
#
# Imports a SQL dump into the magang-octane-db container.
# Expects the dump at: database/import/server_latest_export.sql
#
# Usage:
#   bash import-database-octane.sh           # safe mode (aborts if data exists)
#   bash import-database-octane.sh --force   # overwrite existing data
# =============================================================================

FORCE_IMPORT=false
if [ "${1:-}" = "--force" ]; then
    FORCE_IMPORT=true
fi

DB_CONTAINER="magang-octane-db"
DB_NAME="magang_news_new"
DB_USER="root"
DB_PASS="secret"
SQL_FILE="database/import/server_latest_export.sql"

echo "🔄 Starting database import process (Octane stack)..."

# Check if the Octane DB container is running
if ! docker ps | grep -q "$DB_CONTAINER"; then
    echo "❌ Error: MySQL container ($DB_CONTAINER) is not running!"
    echo "   Please start it first with:"
    echo "   docker compose -f docker-compose.octane.yml up -d db"
    exit 1
fi

echo "✅ MySQL container ($DB_CONTAINER) is running"

# Check the SQL file exists
if [ ! -f "$SQL_FILE" ]; then
    echo "❌ Error: SQL dump not found at: $SQL_FILE"
    echo "   Place your exported dump there and try again."
    exit 1
fi

# Prevent accidental overwrite when tables already contain data
if [ "$FORCE_IMPORT" = false ]; then
    EXISTING_ARTICLES=$(docker exec "$DB_CONTAINER" mysql -h 127.0.0.1 -u"$DB_USER" -p"$DB_PASS" -N \
        -e "SELECT COUNT(*) FROM ${DB_NAME}.articles" 2>/dev/null || echo "0")

    if [ "${EXISTING_ARTICLES:-0}" -gt 0 ]; then
        echo "⚠️  Import aborted: database already contains ${EXISTING_ARTICLES} articles."
        echo "   This import can overwrite existing data if dump contains DROP/TRUNCATE statements."
        echo "   Re-run with --force only if you really want to import:"
        echo "   bash import-database-octane.sh --force"
        exit 0
    fi
fi

# Wait until MySQL is truly accepting TCP connections (not just the container running)
echo "⏳ Waiting for MySQL to be ready inside the container..."
until docker exec "$DB_CONTAINER" mysql -h 127.0.0.1 -u"$DB_USER" -p"$DB_PASS" \
    -e "SELECT 1" &>/dev/null; do
    echo "   still waiting..."; sleep 2
done
echo "✅ MySQL is accepting connections."

# Create a safety backup before overwriting
BACKUP_FILE="database/import/octane_safety_backup_$(date +%Y%m%d_%H%M%S).sql"
echo "🛡️  Creating safety backup to: $BACKUP_FILE..."
docker exec "$DB_CONTAINER" mysqldump -h 127.0.0.1 -u"$DB_USER" -p"$DB_PASS" "$DB_NAME" \
    > "$BACKUP_FILE" 2>/dev/null \
    || echo "⚠️  Warning: Failed to create safety backup (empty DB is fine), but proceeding..."

# Import database (strip mysqldump warning header if present)
echo "📥 Importing database from $SQL_FILE (this may take a few minutes)..."
sed '1{/^mysqldump: \[Warning\]/d;}' "$SQL_FILE" \
    | docker exec -i "$DB_CONTAINER" mysql -h 127.0.0.1 -u"$DB_USER" -p"$DB_PASS" "$DB_NAME"

if [ $? -eq 0 ]; then
    echo "✅ Database imported successfully!"

    # Verify import — show row counts
    echo ""
    echo "📊 Database statistics:"
    docker exec "$DB_CONTAINER" mysql -h 127.0.0.1 -u"$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "
    SELECT 'Articles'   as Table_Name, COUNT(*) as Count FROM articles
    UNION ALL
    SELECT 'Categories', COUNT(*) FROM categories
    UNION ALL
    SELECT 'Tags',       COUNT(*) FROM tags
    UNION ALL
    SELECT 'Users',      COUNT(*) FROM users
    UNION ALL
    SELECT 'Ads',        COUNT(*) FROM ads;
    "
else
    echo "❌ Database import failed!"
    exit 1
fi
