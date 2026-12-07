@echo off
title Pasang database - PinjamAset
cd /d "%~dp0"
echo ===============================================================
echo   Pasang database MySQL (Laragon) - PinjamAset
echo ===============================================================
echo.
echo Pastikan Laragon sudah dibuka dan tombol "Start All" sudah diklik
echo (MySQL harus berjalan).
echo.

rem --- Cari mysql.exe: PATH dulu, lalu folder Laragon ---
set "MYSQL="
where mysql >nul 2>nul && set "MYSQL=mysql"
if not defined MYSQL for /d %%D in ("C:\laragon\bin\mysql\*") do if exist "%%D\bin\mysql.exe" set "MYSQL=%%D\bin\mysql.exe"
if not defined MYSQL for /d %%D in ("%~d0\laragon\bin\mysql\*") do if exist "%%D\bin\mysql.exe" set "MYSQL=%%D\bin\mysql.exe"
if not defined MYSQL (
  echo [GAGAL] mysql.exe tidak ditemukan di C:\laragon\bin\mysql
  echo Import file .sql di folder database-mysql secara manual lewat
  echo Laragon ^> Database ^(HeidiSQL^) ^> File ^> Run SQL file.
  pause & exit /b 1
)
echo MySQL: %MYSQL%

set "SQLDIR=..\database-mysql"
if not exist "%SQLDIR%\peminjaman_aset.sql" set "SQLDIR=database-mysql"
if not exist "%SQLDIR%\peminjaman_aset.sql" (
  echo [GAGAL] Folder database-mysql tidak ditemukan.
  pause & exit /b 1
)

echo.
echo Pilih isi database:
echo   1 = Data awal saja (2 akun + 30 aset perusahaan)
echo   2 = Data awal + contoh peminjaman (untuk presentasi/demo)
choice /c 12 /n /m "Ketik 1 atau 2: "
if errorlevel 2 (set "SQL=%SQLDIR%\peminjaman_aset_contoh.sql") else (set "SQL=%SQLDIR%\peminjaman_aset.sql")

echo.
echo PERHATIAN: isi database peminjaman_aset yang lama akan DIGANTI.
choice /c YN /n /m "Lanjutkan? (Y/N): "
if errorlevel 2 exit /b 0

"%MYSQL%" -u root --default-character-set=utf8mb4 < "%SQL%"
if errorlevel 1 (
  echo.
  echo [GAGAL] Import gagal. Cek MySQL di Laragon sudah berjalan.
  echo Bila root memakai password, isi DB_PASSWORD di file .env lalu
  echo import manual lewat HeidiSQL.
  pause & exit /b 1
)

call :cariphp
"%PHP%" artisan config:clear >nul 2>nul

echo.
echo [BERHASIL] Database "peminjaman_aset" siap.
echo Akun: Admin1 / Admin   dan   Victor / Karyawan1
echo Selanjutnya jalankan 2-JALANKAN-WEB.bat
pause
exit /b 0

:cariphp
set "PHP="
where php >nul 2>nul && set "PHP=php"
if not defined PHP for /d %%D in ("C:\laragon\bin\php\*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"
if not defined PHP set "PHP=php"
exit /b 0
