#!/bin/bash

set -euo pipefail

echo "Starting Kabar Jogja News Portal..."
echo

echo "Building and starting containers..."
docker compose up -d --build

echo
echo "Done. The stack is running."
echo "Frontend: http://localhost:8087"
echo "Admin: http://localhost:8087/admin"
echo
echo "Safe follow-up commands:"
echo "  docker compose exec app php artisan migrate --force"
echo "  bash import-database.sh --force"
echo "  docker compose logs -f"
