#!/usr/bin/env bash
set -eu
cd "$(dirname "$0")/.."
docker compose up -d wordpress
echo "Complete the WordPress installer at http://localhost:${WP_PORT:-8787}/ (or the mapped port shown below)."
docker compose port wordpress 80
echo "Activate WanderTrip OTA Core and the WanderTrip child theme. See INSTALL.md for the dashboard setup."
