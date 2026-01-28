@echo off
setlocal enabledelayedexpansion
REM ============================================
REM RUNNING APLIKASI
REM ============================================

cls
echo.
echo ============================================
echo   Menjalankan Antrian
echo ============================================
echo.
echo [6] Clear cache...
php artisan optimize:clear

echo.
echo [7] Optimize aplikasi...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo ============================================
echo   Memulai Server Aplikasi
echo ============================================
echo.

REM Start server in background and open browser
echo Server starting on http://127.0.0.1:8000
echo Opening browser to http://127.0.0.1:8000/antrian/print
echo.

REM Wait 3 seconds for server to start then open browser
start /B php artisan serve
timeout /t 3 /nobreak >nul
start http://127.0.0.1:8000/antrian/print

REM Keep the window open to show server logs
echo.
echo ============================================
echo   Server sedang berjalan. Tekan Ctrl+C untuk berhenti.
echo ============================================
echo.

REM Wait indefinitely to keep showing logs
pause >nul
exit /b 0
