@echo off
rem Pakai ini setiap kali mau menyalakan website. Database ikut diperbarui bila perlu.
cd /d "%~dp0"
php artisan migrate --force || goto gagal
php artisan view:clear
echo.
echo Website : http://localhost:8000     Tekan Ctrl+C untuk berhenti.
echo.
php artisan serve --port=8000
goto :eof
:gagal
echo.
echo Database belum bisa dibuka. Pastikan Laragon sudah Start All, lalu ketik mulai lagi.
exit /b 1
