@echo off
title Checksheet QR - JANGAN DITUTUP selama dipakai
cd /d "%~dp0"
set PHPEXE=php
if exist "C:\xampp\php\php.exe" set PHPEXE=C:\xampp\php\php.exe
if exist "C:\laragon\bin\php" for /d %%D in (C:\laragon\bin\php\php-*) do set PHPEXE=%%D\php.exe
echo.
echo  Checksheet QR berjalan di port 8080.
echo  Buka di browser komputer ini : http://localhost:8080
echo  Untuk HP, buka alamat sesuai app.baseURL di file .env
echo  Tutup jendela ini untuk menghentikan aplikasi.
echo.
"%PHPEXE%" spark serve --host 0.0.0.0 --port 8080
pause
