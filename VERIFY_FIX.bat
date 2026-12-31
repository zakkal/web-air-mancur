@echo off
echo ============================================
echo VERIFY FIX - Laravel Routes Check
echo ============================================
echo.

cd /d "c:\projectwater\backup projectwater mqtt"

echo [1/4] Checking if PHP is running...
tasklist | find /i "php.exe" >nul
if %errorlevel%==0 (
    echo [OK] PHP server is running
) else (
    echo [ERROR] PHP server NOT running!
    echo Please run: RESTART_LARAVEL.bat
    pause
    exit /b 1
)

echo.
echo [2/4] Clearing route cache...
php artisan route:clear
php artisan cache:clear

echo.
echo [3/4] Listing ESP32 proxy routes...
echo Expected: start1, start2, start3, start4, start5, start6, stop, status
echo.
php artisan route:list --path=api/esp32

echo.
echo [4/4] Testing proxy status endpoint...
curl -s http://127.0.0.1:8000/api/esp32/status
echo.

echo.
echo ============================================
echo VERIFICATION COMPLETE
echo ============================================
echo.
echo Next step: Open browser in INCOGNITO mode
echo URL: http://127.0.0.1:8000/monas-control
echo.
pause
