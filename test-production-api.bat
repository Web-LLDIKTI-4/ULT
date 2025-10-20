@echo off
echo ============================================
echo   Testing Production API Connection
echo ============================================
echo.

REM Set your production API URL and TOKEN here
set API_URL=https://ult.lldikti4.id/api/mysql-proxy.php
set API_TOKEN=sdflksdjfhsdfhsfhiewhwiuf37289728hfbn

echo [1] Testing API Connection...
echo URL: %API_URL%
echo.

curl -X POST %API_URL% ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %API_TOKEN%" ^
  -d "{\"action\":\"test\"}"

echo.
echo.
echo ============================================
echo [2] Testing Get Counters...
echo.

curl -X POST %API_URL% ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %API_TOKEN%" ^
  -d "{\"action\":\"counters\"}"

echo.
echo.
echo ============================================
echo [3] Testing Get Today's Queues...
echo.

curl -X POST %API_URL% ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %API_TOKEN%" ^
  -d "{\"action\":\"queues\"}"

echo.
echo.
echo ============================================
echo [4] Testing Get Statistics...
echo.

curl -X POST %API_URL% ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %API_TOKEN%" ^
  -d "{\"action\":\"stats\"}"

echo.
echo.
echo ============================================
echo   Test Complete!
echo ============================================
echo.
echo If you see JSON responses above, the API is working correctly.
echo.
echo Next steps:
echo 1. Update .env file with correct API_URL and API_TOKEN
echo 2. Run: php artisan config:clear
echo 3. Test in Laravel app
echo.

pause
