@echo off
setlocal EnableExtensions
title SIMRS RSUD Sehat Sentosa - Kelompok 7
cd /d "%~dp0"

echo ======================================================================
echo   SIMRS RSUD SEHAT SENTOSA - INSTALASI RAWAT JALAN (KELOMPOK 7)
echo   Launcher Otomatis Satu Klik (Database + Setup + Web Server)
echo ======================================================================
echo.

REM Prioritaskan Laravel Herd bila terpasang, serta tambahkan fallback XAMPP/Laragon
if exist "%USERPROFILE%\.config\herd\bin\php.exe" set "PATH=%USERPROFILE%\.config\herd\bin;%PATH%"
if exist "C:\xampp\php\php.exe" set "PATH=%PATH%;C:\xampp\php"
if exist "D:\xampp\php\php.exe" set "PATH=%PATH%;D:\xampp\php"

where php >nul 2>nul
if errorlevel 1 goto NO_PHP

php -r "exit(PHP_VERSION_ID >= 80300 ? 0 : 1);"
if errorlevel 1 goto OLD_PHP

echo [1/5] Memeriksa koneksi Database MySQL (Port 3306)...
php -r "try { new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); exit(0); } catch (Throwable $e) { exit(1); }" >nul 2>nul
if not errorlevel 1 goto MYSQL_READY

echo       MySQL belum menyala. Mencoba menyalakan MySQL XAMPP secara otomatis...
if exist "C:\xampp\mysql\bin\mysqld.exe" (
    start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
    timeout /t 4 /nobreak >nul
) else if exist "D:\xampp\mysql\bin\mysqld.exe" (
    start "" /B "D:\xampp\mysql\bin\mysqld.exe" --defaults-file="D:\xampp\mysql\bin\my.ini"
    timeout /t 4 /nobreak >nul
)

php -r "try { new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); exit(0); } catch (Throwable $e) { exit(1); }" >nul 2>nul
if errorlevel 1 goto NO_MYSQL

:MYSQL_READY
php -r "$pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); $pdo->exec('CREATE DATABASE IF NOT EXISTS simrs_irj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;');"
if errorlevel 1 goto NO_MYSQL
echo       Database MySQL aktif dan database [simrs_irj] siap.
echo.

cd /d "%~dp0backend"

echo [2/5] Memeriksa paket Backend Laravel...
if exist "vendor\autoload.php" goto VENDOR_READY

where composer >nul 2>nul
if errorlevel 1 goto NO_COMPOSER

echo       Menjalankan composer install pertama kali (mohon tunggu)...
call composer install --no-interaction
if errorlevel 1 goto SETUP_FAILED

:VENDOR_READY
echo       Paket Laravel siap.
echo.

echo [3/5] Memeriksa file konfigurasi .env...
if not exist ".env" (
    copy /Y ".env.example" ".env" >nul
    php artisan key:generate --ansi
)
echo       Konfigurasi .env siap.
echo.

echo [4/5] Menyiapkan tabel database dan data awal rumah sakit...
php artisan migrate --force --ansi
if errorlevel 1 goto SETUP_FAILED

php -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(App\Models\User::count() === 0 ? 1 : 0);" >nul 2>nul
if errorlevel 1 (
    echo       Mengisi data awal akun petugas, poliklinik, dokter, obat, dan ICD-10...
    php artisan db:seed --force --ansi
)

if not exist "public\build\manifest.json" (
    where npm >nul 2>nul
    if not errorlevel 1 (
        echo       Mem-build aset tampilan frontend...
        pushd "%~dp0frontend"
        call npm install --ignore-scripts
        call npm run build
        popd
    )
)
echo       Seluruh tabel dan data SIMRS siap digunakan.
echo.

echo [5/5] Menyalakan Web Server SIMRS di http://127.0.0.1:8000 ...
php -r "$fp = @fsockopen('127.0.0.1', 8000, $e, $s, 0.5); if ($fp) { fclose($fp); exit(0); } exit(1);" >nul 2>nul
if not errorlevel 1 goto ALREADY_RUNNING

echo.
echo ======================================================================
echo   SIMRS AKTIF DI: http://127.0.0.1:8000
echo   Akun Demo     : admin / loket / perawat / dokter / farmasi / kasir
echo   Kata Sandi    : password
echo   (Biarkan jendela ini tetap terbuka selama memakai aplikasi)
echo ======================================================================
echo.

start "" /B cmd /c "timeout /t 2 /nobreak >nul & start http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
goto END

:ALREADY_RUNNING
echo       Server sudah berjalan di port 8000. Membuka browser...
start "" "http://127.0.0.1:8000"
timeout /t 3 /nobreak >nul
goto END

:NO_PHP
echo [ERROR] PHP belum terdeteksi di laptop ini.
echo Silakan install Laravel Herd gratis di: https://herd.laravel.com/windows
echo (Otomatis memasang PHP 8.4, Composer, dan Node.js sekaligus).
echo.
pause
exit /b 1

:OLD_PHP
echo [ERROR] Versi PHP di laptop ini masih di bawah PHP 8.3:
php -v
echo.
echo Proyek Laravel 13 membutuhkan minimal PHP 8.3 atau 8.4.
echo Solusi paling mudah: install Laravel Herd gratis di https://herd.laravel.com/windows
echo.
pause
exit /b 1

:NO_COMPOSER
echo [ERROR] Composer belum terpasang di laptop ini.
echo Silakan install Composer (https://getcomposer.org) atau Laravel Herd (https://herd.laravel.com/windows).
echo.
pause
exit /b 1

:NO_MYSQL
echo [ERROR] Tidak dapat terhubung ke MySQL di 127.0.0.1:3306.
echo Silakan buka XAMPP Control Panel (atau DBngin) lalu klik START pada MySQL,
echo kemudian klik dua kali kembali file NYALAKAN-SIMRS.bat ini.
echo.
pause
exit /b 1

:SETUP_FAILED
echo.
echo [ERROR] Terjadi kendala saat menyiapkan aplikasi. Periksa pesan di atas.
pause
exit /b 1

:END
endlocal
