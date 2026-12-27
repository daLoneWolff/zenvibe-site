@echo off
cd /d "%~dp0"
where php >nul 2>&1
if errorlevel 1 (
 echo PHP 8.4.1 or newer is needed in PATH. Open the folder from your PHP terminal.
 pause
 exit /b 1
)
php -r "exit(PHP_VERSION_ID>=80401 && extension_loaded('pdo_mysql') && extension_loaded('mbstring') && class_exists('Dom\HTMLDocument') ? 0 : 1);"
if errorlevel 1 (
 echo Check PHP 8.4.1+, pdo_mysql, DOM and mbstring.
 pause
 exit /b 1
)
if not exist .env (
 copy .env.local.example .env
 php artisan key:generate --force
 echo Import database\vibezen.sql into a new empty vibezen_local database. Check .env credentials.
 echo Run php artisan vibezen:admin your-email@example.com once in a terminal to create an administrator.
 pause
)
php artisan serve --host=127.0.0.1 --port=8000
pause
