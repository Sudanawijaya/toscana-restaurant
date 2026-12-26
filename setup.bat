@echo off
rem Jalankan dari terminal Laragon, setelah Start All: ketik  setup
cd /d "%~dp0"
echo.
echo [1/4] Memasang Laravel (butuh internet, beberapa menit)...
call composer install --no-interaction || goto gagal
echo.
echo [2/4] Menyiapkan .env...
if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64" .env >nul || php artisan key:generate --force || goto gagal
echo.
echo [3/4] Membuat database toscana...
php artisan migrate --seed --force || goto gagal
echo.
echo [4/4] Selesai.
echo.
echo Menjalankan website. Biarkan jendela ini terbuka.
echo   Website : http://localhost:8000
echo   Admin   : http://localhost:8000/masuk   (admin / toscana-admin)
echo.
php artisan serve --port=8000
goto :eof
:gagal
echo.
echo Pemasangan berhenti karena pesan di atas. Pastikan Laragon sudah Start All, lalu ketik setup lagi.
exit /b 1
