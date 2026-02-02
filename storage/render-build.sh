#!/usr/bin/env bash
set -o errexit

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node dependencies
npm ci

# Build Vite assets
npm run build

# Laravel optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache