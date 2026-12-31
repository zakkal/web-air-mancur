@echo off
echo ========================================
echo RESTART LARAVEL SERVER
echo ========================================
echo.
echo Stopping Laravel server... (if running)
echo Press Ctrl+C in Laravel terminal to stop
echo.
echo Then run this command:
echo cd "c:\projectwater\backup projectwater mqtt"
echo php artisan serve --host=0.0.0.0
echo.
echo After Laravel starts:
echo 1. Close ALL Chrome tabs
echo 2. Open Incognito (Ctrl+Shift+N)
echo 3. Go to: http://localhost:8000/monas-control
echo 4. F12 (Console)
echo 5. Click Show 1
echo.
pause
