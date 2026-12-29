# MMT-Style WordPress OTA Platform — Bootstrap Script (Windows PowerShell)
# Usage: .\scripts\bootstrap.ps1

$ErrorActionPreference = "Stop"

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "MMT-Style WordPress OTA Platform — Bootstrap" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

# Check for .env file
if (-Not (Test-Path .env)) {
    Write-Host "⚠️  .env file not found. Copying .env.example to .env..." -ForegroundColor Yellow
    Copy-Item .env.example .env
    Write-Host "✅ Please edit .env with your configuration before proceeding." -ForegroundColor Green
    Write-Host ""
}

# Load environment variables
Get-Content .env | ForEach-Object {
    if ($_ -match '^([^=]+)=(.*)$') {
        $name = $matches[1].Trim()
        $value = $matches[2].Trim()
        Set-Item -Path "env:$name" -Value $value
    }
}

Write-Host "🐳 Starting Docker containers..." -ForegroundColor Cyan
docker-compose up -d

Write-Host "⏳ Waiting for MariaDB to be ready..." -ForegroundColor Yellow
Start-Sleep -Seconds 15

$siteUrl = if ($env:SITE_URL) { $env:SITE_URL } else { "http://localhost:8080" }
$adminUser = if ($env:ADMIN_USER) { $env:ADMIN_USER } else { "admin" }
$adminPass = if ($env:ADMIN_PASSWORD) { $env:ADMIN_PASSWORD } else { "admin_secure_pass" }
$adminEmail = if ($env:ADMIN_EMAIL) { $env:ADMIN_EMAIL } else { "admin@example.com" }

Write-Host "🔧 Installing WordPress core..." -ForegroundColor Cyan
docker-compose run --rm wordpress-cli core install `
    --url="$siteUrl" `
    --title="WanderTrip | Your Travel Companion" `
    --admin_user="$adminUser" `
    --admin_password="$adminPass" `
    --admin_email="$adminEmail" `
    --skip-email

Write-Host "🎨 Checking for Travelfic theme..." -ForegroundColor Cyan
$travelficInstalled = docker-compose run --rm wordpress-cli theme is-installed travelfic
if ($LASTEXITCODE -eq 0) {
    Write-Host "✅ Travelfic theme already extracted at wp-content/themes/travelfic/" -ForegroundColor Green
} else {
    Write-Host "📥 Installing Travelfic 1.3.3 (Free) from WordPress.org..." -ForegroundColor Yellow
    docker-compose run --rm wordpress-cli theme install travelfic --version=1.3.3
}

Write-Host "🔌 Activating ota-travelfic-child theme..." -ForegroundColor Cyan
$childInstalled = docker-compose run --rm wordpress-cli theme is-installed ota-travelfic-child
if ($LASTEXITCODE -eq 0) {
    docker-compose run --rm wordpress-cli theme activate ota-travelfic-child
} else {
    Write-Host "⚠️  ota-travelfic-child not found. Will activate after M1 scaffold completes." -ForegroundColor Yellow
}

Write-Host "🔌 Activating ota-core plugin..." -ForegroundColor Cyan
$coreInstalled = docker-compose run --rm wordpress-cli plugin is-installed ota-core
if ($LASTEXITCODE -eq 0) {
    docker-compose run --rm wordpress-cli plugin activate ota-core
} else {
    Write-Host "⚠️  ota-core plugin not found. Will activate after M2 scaffold completes." -ForegroundColor Yellow
}

Write-Host "🔗 Setting pretty permalinks..." -ForegroundColor Cyan
docker-compose run --rm wordpress-cli rewrite structure '/%postname%/'
docker-compose run --rm wordpress-cli rewrite flush

Write-Host "📦 Installing Redis object cache (if available)..." -ForegroundColor Cyan
$redisCacheInstalled = docker-compose run --rm wordpress-cli plugin is-installed redis-cache 2>$null
if ($LASTEXITCODE -eq 0) {
    docker-compose run --rm wordpress-cli plugin activate redis-cache
    docker-compose run --rm wordpress-cli redis enable
} else {
    Write-Host "ℹ️  redis-cache plugin not installed. Skipping." -ForegroundColor Gray
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Green
Write-Host "✅ Bootstrap Complete!" -ForegroundColor Green
Write-Host "============================================================" -ForegroundColor Green
Write-Host ""
Write-Host "🌐 WordPress Site:    $siteUrl" -ForegroundColor White
Write-Host "🔐 WP-Admin:          $siteUrl/wp-admin" -ForegroundColor White
Write-Host "📧 Mailpit (Email):   http://localhost:8025" -ForegroundColor White
Write-Host "🏥 Health Check:      $siteUrl/wp-json/ota/v1/health" -ForegroundColor White
Write-Host ""
Write-Host "👤 Admin Login:" -ForegroundColor Cyan
Write-Host "   Username: $adminUser" -ForegroundColor White
Write-Host "   Password: $adminPass" -ForegroundColor White
Write-Host ""
Write-Host "⚠️  Next Steps:" -ForegroundColor Yellow
Write-Host "   1. Complete M1: Scaffold ota-travelfic-child theme"
Write-Host "   2. Complete M2: Build ota-core plugin"
Write-Host "   3. Run seeder: docker-compose run --rm wordpress-cli eval-file wp-content/plugins/ota-core/scripts/seed.php"
Write-Host ""
