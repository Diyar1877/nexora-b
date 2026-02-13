#!/bin/bash

# Nexora Docker Starter
echo ""
echo "🚀 Starting Nexora Docker Environment..."
echo ""

docker compose up -d

echo ""
echo "=========================================="
echo "  ✅ Nexora is running!"
echo "=========================================="
echo ""
echo "  🌐 Backend (API):     http://localhost:8085"
echo "  🗄️  phpMyAdmin:        http://localhost:8090"
echo "  📧 Mailer (Mailpit):  http://localhost:8025"
echo "  🎨 Frontend:          http://localhost:4200"
echo ""
echo "=========================================="
echo ""
