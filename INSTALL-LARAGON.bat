@echo off
cd /d %~dp0
where composer >nul 2>nul
if errorlevel 1 (
  echo Composer belum ditemukan. Install Composer 2 lalu buka ulang Terminal Laragon.
  pause
  exit /b 1
)
if not exist .env copy .env.example .env
composer install
if errorlevel 1 goto failed
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
echo.
echo Selesai. Buat database wismapku terlebih dahulu di MySQL Laragon.
echo Buka http://wismapku.test setelah virtual host Laragon aktif.
pause
exit /b 0
:failed
echo Instalasi gagal. Periksa pesan Composer di atas.
pause
exit /b 1
