@echo off
echo ============================================
echo TEST LARAVEL PROXY - STEP BY STEP
echo ============================================
echo.

echo [STEP 1] Pastikan ESP32 menyala dan laptop connect ke WiFi:
echo   WiFi Name: ESP32-AirMancur
echo   Password: monas2024
echo.
pause

echo.
echo [STEP 2] Buka browser INCOGNITO mode (Ctrl + Shift + N)
echo.
echo [STEP 3] Buka URL ini di browser:
echo.
echo   http://127.0.0.1:8000/monas-control
echo.
echo [STEP 4] Tekan F12 untuk buka Console
echo.
echo [STEP 5] Lihat console output:
echo   - Harus ada: "Emergency stopped show1Audio" sampai show6
echo   - Tidak boleh ada: "MULTIPLE AUDIO DETECTED"
echo.
echo [STEP 6] Klik tombol "Show 1"
echo   - Harus muncul: "Show 1 started successfully"
echo   - Audio Show 1 harus main
echo   - ESP32 harus jalan choreography
echo.
echo ============================================
echo.
echo Kalau masih error, copy semua console output dan kasih tau saya!
echo.
pause
