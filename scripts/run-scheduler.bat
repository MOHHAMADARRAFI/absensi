@echo off
rem ====================================================================
rem Script Pemanggil Laravel Scheduler SIAP PKL Kecamatan Cikampek
rem ====================================================================

set PHP_BIN=C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64\php.exe
set PROJECT_DIR=C:\Users\User\absensi

cd /d "%PROJECT_DIR%"
"%PHP_BIN%" artisan schedule:run >> "%PROJECT_DIR%\storage\logs\scheduler.log" 2>&1

