#!/bin/bash
# Docker Entrypoint Extension for Custom Homepage
# Add this to your docker-entrypoint.sh or create a custom initialization script
#
# This script should run AFTER BookStack has completed its initial setup
# and the database migrations have been run.

set -e

echo "Initializing Custom Homepage..."

# Wait for database to be ready
until mysql -h"$DB_HOST" -u"$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" -e "SELECT 1" >/dev/null 2>&1; do
    echo "Waiting for database to be ready..."
    sleep 2
done

# Check if custom homepage is already configured
HOMEPAGE_TYPE=$(mysql -h"$DB_HOST" -u"$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" -N -e \
    "SELECT value FROM settings WHERE setting_key='app-homepage-type';" 2>/dev/null || echo "")

if [ "$HOMEPAGE_TYPE" = "custom-navigation" ]; then
    echo "Custom homepage already configured. Skipping initialization."
    exit 0
fi

echo "Setting up custom homepage for the first time..."

# Run the setup script
if [ -f "/app/www/setup-custom-homepage.sh" ]; then
    bash /app/www/setup-custom-homepage.sh
else
    echo "Warning: setup-custom-homepage.sh not found. Skipping custom homepage setup."
fi

echo "Custom homepage initialization complete."
