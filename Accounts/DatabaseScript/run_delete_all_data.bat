@echo off
setlocal
set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
set "SCRIPT=%~dp001_delete_all_data.sql"

if not exist "%MYSQL%" (
  echo mysql.exe not found at "%MYSQL%"
  exit /b 1
)

if not exist "%SCRIPT%" (
  echo Script not found at "%SCRIPT%"
  exit /b 1
)

echo Running wipe script against techtalkonlineenrollment ...
"%MYSQL%" -u root techtalkonlineenrollment --show-warnings < "%SCRIPT%"
set "EXITCODE=%ERRORLEVEL%"

if not "%EXITCODE%"=="0" (
  echo Wipe failed with exit code %EXITCODE%.
  exit /b %EXITCODE%
)

echo.
echo Wipe finished. Remaining users:
"%MYSQL%" -u root techtalkonlineenrollment -e "SELECT id, email, role, status FROM users ORDER BY id;"
echo.
echo Next: php artisan db:seed
exit /b 0
