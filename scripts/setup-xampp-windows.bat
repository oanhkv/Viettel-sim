@echo off
setlocal EnableExtensions

cd /d "%~dp0\.."

set "PHP_BIN="
where php >nul 2>&1
if not errorlevel 1 set "PHP_BIN=php"
if not defined PHP_BIN if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"

if not defined PHP_BIN (
    echo Khong tim thay PHP. Hay cai XAMPP co PHP 8.3 tro len hoac them PHP vao PATH.
    exit /b 1
)

"%PHP_BIN%" -v >nul 2>&1
if errorlevel 1 (
    echo Khong tim thay PHP. Hay cai XAMPP co PHP 8.3 tro len hoac them PHP vao PATH.
    exit /b 1
)

"%PHP_BIN%" -r "exit(version_compare(PHP_VERSION, '8.3.0', '>=') ? 0 : 1);"
if errorlevel 1 (
    echo Du an yeu cau PHP 8.3 tro len. Hay nang cap XAMPP/PHP.
    exit /b 1
)

where composer >nul 2>&1
if errorlevel 1 (
    echo Khong tim thay Composer. Hay cai Composer 2 va mo lai Terminal.
    exit /b 1
)

where node >nul 2>&1
if errorlevel 1 (
    echo Khong tim thay Node.js. Hay cai Node.js 20 tro len.
    exit /b 1
)

where npm >nul 2>&1
if errorlevel 1 (
    echo Khong tim thay npm.
    exit /b 1
)

if not exist ".env" (
    copy /Y ".env.example" ".env" >nul
    echo Da tao .env tu .env.example.
)

echo Cai thu vien PHP...
call composer install --no-interaction --prefer-dist
if errorlevel 1 exit /b 1

echo Cai thu vien giao dien...
call npm ci
if errorlevel 1 exit /b 1

findstr /B /C:"APP_KEY=base64:" ".env" >nul 2>&1
if errorlevel 1 (
    "%PHP_BIN%" artisan key:generate --force
    if errorlevel 1 exit /b 1
)

"%PHP_BIN%" artisan config:clear
if errorlevel 1 exit /b 1

if not exist "public\storage" (
    "%PHP_BIN%" artisan storage:link
)

if /I "%~1"=="--skip-db" goto build_assets

echo Khoi tao cau truc va du lieu mau...
"%PHP_BIN%" artisan migrate --seed --force
if errorlevel 1 (
    echo.
    echo Khong the ket noi CSDL. Hay bat MySQL trong XAMPP, tao database sim_viettel,
    echo sau do kiem tra DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD trong .env.
    exit /b 1
)

:build_assets
echo Bien dich giao dien...
call npm run build
if errorlevel 1 exit /b 1

echo.
echo Cai dat hoan tat.
echo Chay website bang:
echo "%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8001
echo Mo http://127.0.0.1:8001

endlocal
