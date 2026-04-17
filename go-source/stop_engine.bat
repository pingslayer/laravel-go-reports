@echo off
echo ==========================================
echo 🛑 Terminating Go Report Engine (Windows)
echo ==========================================

taskkill /F /IM report-service-windows.exe /T 2>nul

if %errorlevel% equ 0 (
    echo ✅ Engine stopped successfully.
) else (
    echo ℹ️ No running engine found or already stopped.
)

echo ==========================================
pause
