# MailHog Setup Script for Windows
# Run this script to download and start MailHog

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   MailHog Setup for Ticketing System  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Create directory
$mailhogDir = "C:\mailhog"
if (!(Test-Path $mailhogDir)) {
    Write-Host "[1/3] Creating MailHog directory..." -ForegroundColor Yellow
    New-Item -ItemType Directory -Path $mailhogDir | Out-Null
    Write-Host "✓ Directory created: $mailhogDir" -ForegroundColor Green
} else {
    Write-Host "[1/3] MailHog directory already exists" -ForegroundColor Green
}

# Download MailHog
$mailhogExe = "$mailhogDir\mailhog.exe"
if (!(Test-Path $mailhogExe)) {
    Write-Host "[2/3] Downloading MailHog..." -ForegroundColor Yellow
    $url = "https://github.com/mailhog/MailHog/releases/download/v1.0.1/MailHog_windows_amd64.exe"
    try {
        Invoke-WebRequest -Uri $url -OutFile $mailhogExe
        Write-Host "✓ MailHog downloaded successfully" -ForegroundColor Green
    } catch {
        Write-Host "✗ Failed to download MailHog" -ForegroundColor Red
        Write-Host "Please download manually from: $url" -ForegroundColor Yellow
        exit 1
    }
} else {
    Write-Host "[2/3] MailHog already downloaded" -ForegroundColor Green
}

# Start MailHog
Write-Host "[3/3] Starting MailHog..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "MailHog is now running!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "📧 SMTP Server: localhost:1025" -ForegroundColor White
Write-Host "🌐 Web Interface: http://localhost:8025" -ForegroundColor White
Write-Host "🧪 Test Page: http://localhost/ticketing-system/public/test-email.php" -ForegroundColor White
Write-Host ""
Write-Host "Press Ctrl+C to stop MailHog" -ForegroundColor Yellow
Write-Host ""

# Run MailHog
& $mailhogExe
