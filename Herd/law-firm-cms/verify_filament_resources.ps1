$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

$allowedResources = @(
    'Achievements',
    'CaseStudies',
    'ContactMessages',
    'PostCategories',
    'Posts',
    'ServiceCategories',
    'Services',
    'SiteSettings',
    'TeamMembers',
    'Testimonials',
    'WebsitePopups'
)

$allowedWidgets = @(
    'ContentReadiness.php',
    'DashboardQuickActions.php',
    'DashboardStats.php',
    'RecentLeads.php'
)

Write-Host "Checking Filament resources..." -ForegroundColor Cyan
$unexpectedResources = Get-ChildItem 'app\Filament\Resources' -Directory | Where-Object { $_.Name -notin $allowedResources }
$unexpectedWidgets = Get-ChildItem 'app\Filament\Widgets' -File -ErrorAction SilentlyContinue | Where-Object { $_.Name -notin $allowedWidgets }

if ($unexpectedResources) {
    Write-Host "Unexpected resource folders found:" -ForegroundColor Red
    $unexpectedResources | ForEach-Object { Write-Host " - $($_.FullName)" }
} else {
    Write-Host "No unexpected Filament resource folders found." -ForegroundColor Green
}

if ($unexpectedWidgets) {
    Write-Host "Unexpected widget files found:" -ForegroundColor Red
    $unexpectedWidgets | ForEach-Object { Write-Host " - $($_.FullName)" }
} else {
    Write-Host "No unexpected Filament widget files found." -ForegroundColor Green
}

Write-Host "\nThis verifier does not delete files." -ForegroundColor Yellow
