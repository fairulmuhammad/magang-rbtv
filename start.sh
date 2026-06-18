#!/bin/bash
set -euo pipefail

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}=======================================${NC}"
echo -e "${BLUE}  Kabar Jogja - Full Environment Setup ${NC}"
echo -e "${BLUE}=======================================${NC}"

echo -e "\n${YELLOW}[1/7] Building and Starting Docker Containers...${NC}"
docker compose up -d --build

echo -e "\n${YELLOW}[2/7] Waiting for Database to be Ready...${NC}"
# Wait until mysql is ready
max_attempts=30
attempt=1
while ! docker exec magang-server-db mysql -uroot -psecret -e "SELECT 1" &> /dev/null; do
    if [ $attempt -ge $max_attempts ]; then
        echo -e "${RED}Error: Database failed to start within the expected time.${NC}"
        exit 1
    fi
    echo "Waiting for database connection (attempt $attempt/$max_attempts)..."
    sleep 3
    attempt=$((attempt + 1))
done
echo -e "${GREEN}Database is ready!${NC}"

echo -e "\n${YELLOW}[3/7] Importing Database Dump...${NC}"
# Import the data from   the backup if it exists
if [ -f "server_latest_export.sql" ]; then
    bash import-database.sh --force
else
    echo -e "${YELLOW}Warning: server_latest_export.sql not found. Skipping import.${NC}"
fi

echo -e "\n${YELLOW}[4/7] Fixing Database Schema (Resolving Migration Errors)...${NC}"
# Run the fix-schema script to inject columns safely and mark migrations
docker exec magang-server-app php fix-schema.php

echo -e "\n${YELLOW}[5/7] Seeding Roles & Permissions...${NC}"
# Ensure roles are seeded properly for the new features
docker exec magang-server-app php artisan db:seed --class=RolePermissionSeeder --force

echo -e "\n${YELLOW}[6/7] Publishing Frontend Assets (Fixing RichEditor / UI Issues)...${NC}"
# This guarantees that the Filament RichEditor and dashboard UI work flawlessly
docker exec magang-server-app php artisan filament:assets

echo -e "\n${YELLOW}[7/7] Clearing Caches...${NC}"
docker exec magang-server-app php artisan optimize:clear

echo -e "\n${GREEN}=======================================${NC}"
echo -e "${GREEN}  Setup Complete! Environment is Ready!${NC}"
echo -e "${GREEN}=======================================${NC}"
echo -e "You can now access the application at: ${BLUE}http://localhost:8087${NC}"
echo -e "Admin Panel: ${BLUE}http://localhost:8087/admin${NC}"
echo -e "phpMyAdmin:  ${BLUE}http://localhost:8088${NC}"
