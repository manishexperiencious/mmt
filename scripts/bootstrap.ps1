$ErrorActionPreference = "Stop"
Set-Location (Join-Path $PSScriptRoot "..")
docker compose up -d wordpress
if ($LASTEXITCODE -ne 0) { throw "Docker Compose could not start WordPress." }
$address = docker compose port wordpress 80
Write-Host "Complete the WordPress installer at http://$address/"
Write-Host "Activate WanderTrip OTA Core and the WanderTrip child theme. See INSTALL.md for the dashboard setup."
