@echo off
title Web PinjamAset (jangan ditutup selama dipakai)
cd /d "%~dp0"

rem --- Cari php.exe: PATH dulu, lalu folder Laragon ---
set "PHP="
where php >nul 2>nul && set "PHP=php"
if not defined PHP for /d %%D in ("C:\laragon\bin\php\*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"
if not defined PHP for /d %%D in ("%~d0\laragon\bin\php\*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"
if not defined PHP (
  echo [GAGAL] php.exe tidak ditemukan. Buka Laragon, klik kanan ^> Tools ^> Path ^> Add Laragon to Path.
  pause & exit /b 1
)
if not exist "vendor\autoload.php" (
  echo [GAGAL] Folder vendor tidak ada. Jalankan "composer install" dari Terminal Laragon.
  pause & exit /b 1
)
"%PHP%" artisan config:clear >nul 2>nul
"%PHP%" artisan view:clear >nul 2>nul
echo ===============================================================
echo   Web berjalan. Buka di laptop:  http://localhost:8000
echo   Dari HP (Wi-Fi yang sama): http://ALAMAT-IPv4-LAPTOP:8000
echo ===============================================================
echo Alamat IPv4 laptop ini:
ipconfig | findstr /c:"IPv4"
echo.
echo Tutup jendela ini (atau tekan Ctrl+C) untuk menghentikan web.
echo.
start "" http://localhost:8000
"%PHP%" artisan serve --host=0.0.0.0 --port=8000
pause
