@echo off
echo ========================================
echo   RESTART LARAVEL - BACKUP FOLDER
echo ========================================
echo.
echo [1/3] Stopping Laravel (if running)...
taskkill /F /IM php.exe >nul 2>&1
timeout /t 2 /nobreak >nul
echo     Done!
echo.
echo [2/3] Clearing Laravel caches...
cd /d "c:\projectwater\backup projectwater mqtt"
php artisan route:clear
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo     Done!
echo.
echo [3/3] Starting Laravel server...
echo.
echo ========================================
echo   Laravel is starting...
echo   Open: http://127.0.0.1:8000/monas-control
echo ========================================
echo.
php artisan serve
