@echo off
REM ============================================
REM Pilihan Mode Menjalankan Server
REM ============================================

:menu
cls
echo.
echo ============================================
echo   SPLT - Laravel Development Server
echo ============================================
echo.
echo Pilih mode untuk menjalankan server:
echo.
echo [1] Mode Cepat (Quick Start)
echo     - Tanpa update dari GitHub
echo     - Tanpa install dependencies
echo     - Optimize clear
echo     - Langsung jalankan server
echo.
echo [2] Mode Lengkap (Full Update)
echo     - Update dari GitHub
echo     - Install Composer ^& NPM
echo     - Migrate database
echo     - Optimize aplikasi
echo     - Jalankan server
echo.
echo [0] Keluar
echo.
echo ============================================
echo.

choice /C 120 /N /M "Pilih opsi [1/2/0]: "

if errorlevel 3 goto :exit
if errorlevel 2 goto :full_mode
if errorlevel 1 goto :quick_mode

:quick_mode
cls
echo.
echo ============================================
echo   Mode Cepat - Quick Start
echo ============================================
echo.
echo [1] Clear cache...
php artisan optimize:clear

echo.
echo [2] Starting Laravel Development Server...
echo Server starting on http://127.0.0.1:8000
echo Opening browser to http://127.0.0.1:8000/antrian/print
echo.

REM Start server in background and open browser
start /B php artisan serve
timeout /t 3 /nobreak >nul
start http://127.0.0.1:8000/antrian/print

echo.
echo ============================================
echo   Server is running. Press Ctrl+C to stop.
echo ============================================
echo.

REM Wait indefinitely to keep showing logs
pause >nul
goto :exit

:full_mode
cls
echo.
echo ============================================
echo   Mode Lengkap - Full Update
echo ============================================
echo.

REM Cek apakah git terinstall
where git >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Git tidak ditemukan!
    echo Silakan install Git terlebih dahulu.
    pause
    exit /b 1
)

REM Simpan branch saat ini
for /f "tokens=*" %%i in ('git rev-parse --abbrev-ref HEAD') do set CURRENT_BRANCH=%%i
echo Branch saat ini: %CURRENT_BRANCH%
echo.

REM Cek status working directory
echo [1] Memeriksa perubahan lokal...
git status --porcelain > nul 2>&1
if %ERRORLEVEL% EQU 0 (
    for /f %%i in ('git status --porcelain ^| find /c /v ""') do set CHANGES=%%i
    if !CHANGES! GTR 0 (
        echo.
        echo [WARNING] Ada perubahan lokal yang belum di-commit:
        git status --short
        echo.
        choice /C YN /M "Stash perubahan lokal dan lanjutkan update"
        if errorlevel 2 (
            echo Update dibatalkan.
            pause
            exit /b 0
        )
        echo.
        echo Menyimpan perubahan lokal ke stash...
        git stash save "Auto-stash sebelum update %date% %time%"
    )
)

echo.
echo [2] Mengambil update terbaru dari GitHub...
git fetch origin

if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal fetch dari GitHub!
    echo Periksa koneksi internet dan akses repository.
    pause
    exit /b 1
)

echo.
echo [3] Menarik perubahan dari branch %CURRENT_BRANCH%...
git pull origin %CURRENT_BRANCH%

if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal pull dari GitHub!
    echo Mungkin ada conflict. Silakan resolve manual.
    pause
    exit /b 1
)

echo.
echo [4] Update dependencies...
echo.

REM Update Composer dependencies
echo [4a] Update Composer packages...
if exist composer.json (
    call composer install --no-interaction --prefer-dist --quiet
    if %ERRORLEVEL% NEQ 0 (
        echo [WARNING] Composer install gagal, lanjutkan...
    ) else (
        echo Composer packages updated successfully.
    )
) else (
    echo composer.json tidak ditemukan, skip...
)

echo.
echo [4b] Update NPM packages...
if exist package.json (
    call npm install --silent
    if %ERRORLEVEL% NEQ 0 (
        echo [WARNING] NPM install gagal, lanjutkan...
    ) else (
        echo NPM packages updated successfully.
    )
) else (
    echo package.json tidak ditemukan, skip...
)

echo.
echo [5] Menjalankan migrasi database...
php artisan migrate --force

if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] Migrasi gagal atau tidak ada migrasi baru
)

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
echo   Update Selesai!
echo ============================================
echo.
echo Versi terakhir:
git log -1 --oneline
echo.
echo Aplikasi sudah diupdate ke versi terbaru.

echo.
echo ============================================
echo   Starting Laravel Development Server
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
echo   Server is running. Press Ctrl+C to stop.
echo ============================================
echo.

REM Wait indefinitely to keep showing logs
pause >nul
goto :exit

:exit
exit /b 0
