@echo off
cd /d "%~dp0"

:: Cek apakah build production sudah ada
if exist "public\build\manifest.json" (
    echo Mode: PRODUCTION ^(pakai public/build^)
    echo Menjalankan Laravel Server saja...
    start "Laravel Server" cmd /k "php artisan serve"
) else (
    echo Mode: DEVELOPMENT ^(pakai Vite dev server^)
    start "Laravel Vite" cmd /k "npm run dev"
    start "Laravel Server" cmd /k "php artisan serve"
)

echo Server berhasil dijalankan.
timeout /t 3 /nobreak >nul

:: Firefox
if exist "%ProgramFiles%\Mozilla Firefox\firefox.exe" (
    start "" "%ProgramFiles%\Mozilla Firefox\firefox.exe" "http://localhost:8000/"
    goto :browser_done
)

if exist "%ProgramFiles(x86)%\Mozilla Firefox\firefox.exe" (
    start "" "%ProgramFiles(x86)%\Mozilla Firefox\firefox.exe" "http://localhost:8000/"
    goto :browser_done
)

:: Brave
if exist "%ProgramFiles%\BraveSoftware\Brave-Browser\Application\brave.exe" (
    start "" "%ProgramFiles%\BraveSoftware\Brave-Browser\Application\brave.exe" "http://localhost:8000/"
    goto :browser_done
)

if exist "%ProgramFiles(x86)%\BraveSoftware\Brave-Browser\Application\brave.exe" (
    start "" "%ProgramFiles(x86)%\BraveSoftware\Brave-Browser\Application\brave.exe" "http://localhost:8000/"
    goto :browser_done
)

:: Google Chrome
if exist "%ProgramFiles%\Google\Chrome\Application\chrome.exe" (
    start "" "%ProgramFiles%\Google\Chrome\Application\chrome.exe" "http://localhost:8000/"
    goto :browser_done
)

if exist "%ProgramFiles(x86)%\Google\Chrome\Application\chrome.exe" (
    start "" "%ProgramFiles(x86)%\Google\Chrome\Application\chrome.exe" "http://localhost:8000/"
    goto :browser_done
)

:: Microsoft Edge
if exist "%ProgramFiles(x86)%\Microsoft\Edge\Application\msedge.exe" (
    start "" "%ProgramFiles(x86)%\Microsoft\Edge\Application\msedge.exe" "http://localhost:8000/"
    goto :browser_done
)

if exist "%ProgramFiles%\Microsoft\Edge\Application\msedge.exe" (
    start "" "%ProgramFiles%\Microsoft\Edge\Application\msedge.exe" "http://localhost:8000/"
    goto :browser_done
)

echo.
echo Tidak menemukan Firefox, Brave, Chrome, atau Edge.

:browser_done
