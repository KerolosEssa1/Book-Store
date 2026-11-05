
param(
    [string]$Message = ""
)

$ErrorActionPreference = "Stop"

# Make sure this is a Git repository
git rev-parse --is-inside-work-tree 2>$null | Out-Null

if ($LASTEXITCODE -ne 0) {
    Write-Host "Not a Git repository!" -ForegroundColor Red
    exit 1
}

# Check for changes
git add -A

if ($LASTEXITCODE -ne 0) { exit 1 }

git diff --cached --quiet

if ($LASTEXITCODE -eq 0) {
    Write-Host "No changes to upload." -ForegroundColor Yellow
    exit 0
}

# Ask for commit message if not provided
if ([string]::IsNullOrWhiteSpace($Message)) {
    $Message = Read-Host "Enter commit message"
}

if ([string]::IsNullOrWhiteSpace($Message)) {
    Write-Host "Commit message is required!" -ForegroundColor Red
    exit 1
}

# Commit
git commit -m $Message

if ($LASTEXITCODE -ne 0) { exit 1 }

# Push
git push origin main

if ($LASTEXITCODE -ne 0) {
    Write-Host "Push failed!" -ForegroundColor Red
    exit 1
}

Write-Host "Successfully uploaded to GitHub!" -ForegroundColor Green
