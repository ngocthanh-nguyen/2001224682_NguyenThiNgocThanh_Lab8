@echo off
REM Setup script for Lab8_Full (Windows)
echo Running composer install...
composer install
php artisan key:generate
echo Running migrations and seeders...
php artisan migrate:fresh --seed
echo Starting built-in server on http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000
pause
