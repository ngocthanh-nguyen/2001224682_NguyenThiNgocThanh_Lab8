#!/bin/bash
# Setup script for Lab8_Full (Linux/macOS)
set -e
echo 'Running composer install... (this requires internet)'
composer install
php artisan key:generate
echo 'Running migrations and seeders...'
php artisan migrate:fresh --seed
echo 'Starting built-in server on http://127.0.0.1:8000'
php artisan serve --host=127.0.0.1 --port=8000
