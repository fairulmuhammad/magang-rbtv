#!/bin/bash
set -euo pipefail

# =============================================================================
# start-octane.sh
# Full setup script for the FrankenPHP + Laravel Octane stack.
# Octane equivalent of start.sh (which targets the dev stack).
#
# Usage:
#   bash start-octane.sh
#
# What this does (in order):
#   1. Build & start all Octane containers
#   2. Wait for MySQL to be ready
#   3. Import the exported SQL dump (via import-database-octane.sh)
#   4. Fix schema (patches missing columns, marks migrations as done)
#   5. Seed roles & permissions
#   6. Clear all caches
# =============================================================================

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${BLUE}================================================${NC}"
echo -e "${BLUE}  Kabar Jogja — Octane Stack Full Setup         ${NC}"
echo -e "${BLUE}  FrankenPHP + Laravel Octane (Worker Mode)     ${NC}"
echo -e "${BLUE}================================================${NC}"

# -----------------------------------------------------------------------------
# Step 1: Build & start Octane containers
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[1/6] Building and Starting Octane Containers...${NC}"
echo -e "      Using: docker-compose.octane.yml"
docker compose -f docker-compose.octane.yml up -d --build
echo -e "${GREEN}Containers started!${NC}"

# -----------------------------------------------------------------------------
# Step 2: Wait for MySQL to be ready
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[2/6] Waiting for Octane Database to be Ready...${NC}"
max_attempts=30
attempt=1
while ! docker exec magang-octane-db mysql -h 127.0.0.1 -uroot -psecret -e "SELECT 1" &> /dev/null; do
    if [ $attempt -ge $max_attempts ]; then
        echo -e "${RED}Error: Database (magang-octane-db) failed to start within the expected time.${NC}"
        exit 1
    fi
    echo "Waiting for database connection (attempt $attempt/$max_attempts)..."
    sleep 3
    attempt=$((attempt + 1))
done
echo -e "${GREEN}Database is ready!${NC}"

# -----------------------------------------------------------------------------
# Step 3: Import SQL dump (if available)
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[3/6] Importing Database Dump...${NC}"
if [ -f "database/import/server_latest_export.sql" ]; then
    bash import-database-octane.sh --force
else
    echo -e "${YELLOW}Warning: database/import/server_latest_export.sql not found.${NC}"
    echo -e "${YELLOW}         Skipping import. Running fresh migrations instead...${NC}"
    docker exec magang-octane-app php artisan migrate --force
fi

# -----------------------------------------------------------------------------
# Step 4: Fix schema
#
# Why two steps?
# The SQL dump may be missing newer tables (roles, permissions, audit_logs, etc.)
# that were created AFTER the dump was exported from the server.
#
# Step 4a — artisan migrate:
#   Creates any missing tables from migrations not included in the dump.
#   Uses "|| true" because some migrations may fail on columns that already
#   exist in the dump (e.g. workflow_status on articles). That's intentional —
#   fix-schema.php handles those safely in step 4b.
#   Migration order guarantees all CREATE TABLE migrations (roles, permissions,
#   role_permission, user_role) run BEFORE any failing ALTER TABLE migrations.
#
# Step 4b — fix-schema.php:
#   Patches any remaining missing columns (e.g. workflow_status, revision_notes)
#   and marks ALL migrations as "done" so artisan migrate never conflicts again.
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[4/6] Fixing Database Schema (Resolving Migration Conflicts)...${NC}"

echo -e "  ${BLUE}[4a] Running pending migrations to create any missing tables...${NC}"
docker exec magang-octane-app php artisan migrate --force || true

echo -e "  ${BLUE}[4b] Patching missing columns and finalizing migration state...${NC}"
docker exec magang-octane-app php fix-schema.php

# -----------------------------------------------------------------------------
# Step 5: Seed roles & permissions
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[5/6] Seeding Roles & Permissions...${NC}"
docker exec magang-octane-app php artisan db:seed --class=RolePermissionSeeder --force

# -----------------------------------------------------------------------------
# Step 6: Clear all caches
# -----------------------------------------------------------------------------
echo -e "\n${YELLOW}[6/6] Clearing Caches...${NC}"
docker exec magang-octane-app php artisan optimize:clear

# -----------------------------------------------------------------------------
# Done
# -----------------------------------------------------------------------------
echo -e "\n${GREEN}================================================${NC}"
echo -e "${GREEN}  Octane Stack Setup Complete!                  ${NC}"
echo -e "${GREEN}================================================${NC}"
echo -e ""
echo -e "  App (Octane):  ${BLUE}http://localhost:8090${NC}"
echo -e "  Admin Panel:   ${BLUE}http://localhost:8090/admin${NC}"
echo -e "  phpMyAdmin:    ${BLUE}http://localhost:8091${NC}"
echo -e ""
echo -e "  Containers running:"
docker compose -f docker-compose.octane.yml ps --format "table {{.Name}}\t{{.Status}}\t{{.Ports}}"
echo -e ""
echo -e "${YELLOW}Tip: To watch live logs run:${NC}"
echo -e "  docker compose -f docker-compose.octane.yml logs -f app"
echo -e "  docker compose -f docker-compose.octane.yml logs -f worker"
