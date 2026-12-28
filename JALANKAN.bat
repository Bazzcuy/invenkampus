@echo off
setlocal
cd /d "%~dp0"

set HERD_PHP=%USERPROFILE%\.config\herd\bin\php.bat

echo ================================================
echo   INVENKAMPUS - Menjalankan server lokal
echo ================================================
echo.

if not exist "%HERD_PHP%" (
    echo [GAGAL] PHP dari Herd tidak ditemukan di:
    echo   %HERD_PHP%
    echo.
    echo Pastikan aplikasi Herd sudah ter-install dan pernah dibuka
    echo minimal sekali setelah install, supaya PHP-nya ke-setup.
    echo Download Herd di: https://herd.laravel.com
    echo.
    pause
    exit /b 1
)

if not exist "storage\app\tmp_uploads" mkdir "storage\app\tmp_uploads"

if not exist "database\database.sqlite" type nul > "database\database.sqlite"

for %%A in ("database\database.sqlite") do if %%~zA==0 (
    echo Database masih kosong, menyiapkan data awal ^(migrate + seed^)...
    "%HERD_PHP%" artisan migrate:fresh --seed --force
    echo.
)

echo Server akan jalan di: http://127.0.0.1:8277
echo Tunggu sampai muncul tulisan "Development Server ... started" di bawah,
echo browser akan kebuka otomatis setelah itu.
echo.
echo JANGAN TUTUP jendela hitam ini selama masih mau pakai websitenya.
echo Buat berhenti, tutup jendela ini atau tekan CTRL+C.
echo ================================================
echo.

start "" cmd /c "timeout /t 3 /nobreak >nul && start http://127.0.0.1:8277"

cd public
"%HERD_PHP%" -d upload_tmp_dir=../storage/app/tmp_uploads -d max_execution_time=120 -S 127.0.0.1:8277 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php

echo.
echo Server berhenti.
pause
