#!/bin/bash
# Backend starten (Symfony + MySQL via Docker)

set -e

echo "=== Nexora Backend starten ==="

# Docker Compose starten
docker compose up -d

echo ""
echo "Warte auf MySQL..."
sleep 10

# Datenbank migrieren
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

echo ""
echo "Backend läuft auf: http://localhost:8085"
