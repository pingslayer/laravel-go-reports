Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "🛑 Terminating Go Report Engine (Windows PS)" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan

$processName = "report-service-windows"
$process = Get-Process -Name $processName -ErrorAction SilentlyContinue

if ($process) {
    Stop-Process -Name $processName -Force
    Write-Host "✅ Engine stopped successfully." -ForegroundColor Green
} else {
    Write-Host "ℹ️ No running engine found." -ForegroundColor Gray
}

Write-Host "==========================================" -ForegroundColor Cyan
Pause
