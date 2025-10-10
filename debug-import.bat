@echo off
echo Monitoring Laravel Log untuk Import Debug...
echo ===============================================
echo.
powershell -Command "Get-Content -Path 'storage\logs\laravel.log' -Wait -Tail 50 | Where-Object { $_ -match 'Import|LayananULT|ZIP|Excel' }"
