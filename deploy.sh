#!/bin/bash

PROJECT_DIR="/www/wwwroot/ult.lldikti4.id"

cd $PROJECT_DIR

echo "Start maintenance server..."
php artisan down

echo "Git pull..."
git pull origin main

echo "Installing dependencies..."
composer install --no-dev --optimize-autoloader
npm install

echo "Building Package.json..."
npm run build

echo "Running migrations..."
php artisan migrate --force

echo "Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo "Caching..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Setting permissions..."
chown -R www:www $PROJECT_DIR
chmod -R 775 storage bootstrap/cache
echo "Setting permissions done."

echo "Linked Storage"
php artisan storage:link

echo "Maintenance server done..."
php artisan up

echo "Deployment completed!"