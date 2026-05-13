param(
    [switch]$SkipFrontend
)

$ErrorActionPreference = "Stop"

$root = Resolve-Path (Join-Path $PSScriptRoot "..")
Set-Location $root

function Require-Command {
    param(
        [Parameter(Mandatory = $true)]
        [string]$Name
    )

    if (-not (Get-Command $Name -ErrorAction SilentlyContinue)) {
        throw "Missing required command: $Name"
    }
}

function Run-Step {
    param(
        [Parameter(Mandatory = $true)]
        [string]$Label,
        [Parameter(Mandatory = $true)]
        [scriptblock]$Script
    )

    Write-Host "-> $Label"
    & $Script

    if ($LASTEXITCODE -ne 0) {
        throw "Failed step: $Label (exit code $LASTEXITCODE)"
    }
}

Require-Command php
Require-Command composer

if (-not $SkipFrontend) {
    Require-Command node
    Require-Command npm
}

if (-not (Test-Path ".env")) {
    Run-Step "Copy .env" { Copy-Item ".env.example" ".env" }
}

if (-not (Test-Path "database/database.sqlite")) {
    Run-Step "Create SQLite database file" { New-Item -ItemType File -Path "database/database.sqlite" | Out-Null }
}

try {
    Run-Step "Composer install" {
        composer install --no-interaction --prefer-dist --optimize-autoloader
    }
} catch {
    Write-Host "Composer install failed. Retrying with extension ignores for native Windows."
    Run-Step "Composer install (fallback)" {
        composer install --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix --ignore-platform-req=ext-intl
    }
}

if (-not $SkipFrontend) {
    if (Test-Path "package-lock.json") {
        Run-Step "npm ci" { npm ci --no-audit --silent }
    } else {
        Run-Step "npm install" { npm install --no-audit --silent }
    }
}

Run-Step "Generate app key" { php artisan key:generate --force }
Run-Step "Install demo app data" { php artisan saas:install }
Run-Step "Link storage" { php artisan storage:link --force }

Write-Host ""
Write-Host "Quick install complete."
Write-Host ""
Write-Host "Run the app:"
Write-Host "1) php artisan serve"
Write-Host "2) npm run dev"
Write-Host ""
Write-Host "Demo login:"
Write-Host "- Email: admin@example.com"
Write-Host "- Password: admin1234"
Write-Host "- Tenant URL: http://acme.localhost"
