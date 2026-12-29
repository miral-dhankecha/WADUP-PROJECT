@echo off
cd /d "%~dp0"
echo === Celestial Dynasty ===
echo Creating database (MySQL must be running in Laragon)...
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS celestial_hotel CHARACTER SET utf8mb4"
php artisan config:clear
php artisan migrate --seed --force
echo.
echo Website : http://127.0.0.1:8000
echo Staff   : http://127.0.0.1:8000/login
start "" http://127.0.0.1:8000
php artisan serve
