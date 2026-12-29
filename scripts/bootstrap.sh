#!/bin/bash
# MMT-Style WordPress OTA Platform — Bootstrap Script (Linux/macOS)
# Usage: bash scripts/bootstrap.sh

set -e

echo "============================================================"
echo "MMT-Style WordPress OTA Platform — Bootstrap"
echo "============================================================"
echo ""

# Check for .env file
if [ ! -f .env ]; then
    echo "⚠️  .env file not found. Copying .env.example to .env..."
    cp .env.example .env
    echo "✅ Please edit .env with your configuration before proceeding."
    echo ""
fi

# Source environment variables
set -a
source .env
set +a

echo "🐳 Starting Docker containers..."
docker-compose up -d

echo "⏳ Waiting for MariaDB to be ready..."
sleep 15

echo "🔧 Installing WordPress core..."
docker-compose run --rm wordpress-cli core install \
    --url="${SITE_URL:-http://localhost:8080}" \
    --title="WanderTrip | Your Travel Companion" \
    --admin_user="${ADMIN_USER:-admin}" \
    --admin_password="${ADMIN_PASSWORD:-admin_secure_pass}" \
    --admin_email="${ADMIN_EMAIL:-admin@example.com}" \
    --skip-email

echo "🎨 Checking for Travelfic theme..."
if docker-compose run --rm wordpress-cli theme is-installed travelfic; then
    echo "✅ Travelfic theme already extracted at wp-content/themes/travelfic/"
else
    echo "📥 Installing Travelfic 1.3.3 (Free) from WordPress.org..."
    docker-compose run --rm wordpress-cli theme install travelfic --version=1.3.3
fi

echo "🔌 Activating ota-travelfic-child theme..."
if docker-compose run --rm wordpress-cli theme is-installed ota-travelfic-child; then
    docker-compose run --rm wordpress-cli theme activate ota-travelfic-child
else
    echo "⚠️  ota-travelfic-child not found. Will activate after M1 scaffold completes."
fi

echo "🔌 Activating ota-core plugin..."
if docker-compose run --rm wordpress-cli plugin is-installed ota-core; then
    docker-compose run --rm wordpress-cli plugin activate ota-core
else
    echo "⚠️  ota-core plugin not found. Will activate after M2 scaffold completes."
fi

echo "🔗 Setting pretty permalinks..."
docker-compose run --rm wordpress-cli rewrite structure '/%postname%/'
docker-compose run --rm wordpress-cli rewrite flush

echo "📦 Installing Redis object cache (if available)..."
if docker-compose run --rm wordpress-cli plugin is-installed redis-cache 2>/dev/null; then
    docker-compose run --rm wordpress-cli plugin activate redis-cache
    docker-compose run --rm wordpress-cli redis enable
else
    echo "ℹ️  redis-cache plugin not installed. Skipping."
fi

echo ""
echo "============================================================"
echo "✅ Bootstrap Complete!"
echo "============================================================"
echo ""
echo "🌐 WordPress Site:    ${SITE_URL:-http://localhost:8080}"
echo "🔐 WP-Admin:          ${SITE_URL:-http://localhost:8080}/wp-admin"
echo "📧 Mailpit (Email):   http://localhost:8025"
echo "🏥 Health Check:      ${SITE_URL:-http://localhost:8080}/wp-json/ota/v1/health"
echo ""
echo "👤 Admin Login:"
echo "   Username: ${ADMIN_USER:-admin}"
echo "   Password: ${ADMIN_PASSWORD:-admin_secure_pass}"
echo ""
echo "⚠️  Next Steps:"
echo "   1. Complete M1: Scaffold ota-travelfic-child theme"
echo "   2. Complete M2: Build ota-core plugin"
echo "   3. Run seeder: docker-compose run --rm wordpress-cli eval-file wp-content/plugins/ota-core/scripts/seed.php"
echo ""
