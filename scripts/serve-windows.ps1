param([switch]$CheckOnly)

$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$phpCommand = Get-Command php -ErrorAction SilentlyContinue
$pathPhp = if ($phpCommand) { $phpCommand.Source } else { $null }
$candidates = @(
    (Join-Path $env:USERPROFILE 'OneDrive\Desktop\php84\php.exe'),
    (Join-Path $env:LOCALAPPDATA 'Programs\collegian-php84\php.exe'),
    $pathPhp
) | Where-Object { $_ -and (Test-Path -LiteralPath $_) } | Select-Object -Unique

$phpExe = $null
foreach ($candidate in $candidates) {
    & $candidate -r "exit(extension_loaded('gd') && defined('IMG_JPEG') && (imagetypes() & IMG_JPEG) ? 0 : 1);" 2>$null
    if ($LASTEXITCODE -eq 0) {
        $phpExe = $candidate
        break
    }
}

if (-not $phpExe) {
    throw 'No PHP runtime with GD JPEG support was found. Use PHP 8.4 with GD compiled with JPEG support; the current runtime cannot process .jpg uploads.'
}

Write-Host "Using JPEG-capable PHP: $phpExe"
if ($CheckOnly) {
    exit 0
}

Set-Location -LiteralPath $projectRoot
Write-Host 'Starting CLSU Collegian at http://127.0.0.1:8010'
& $phpExe artisan serve --host=127.0.0.1 --port=8010
exit $LASTEXITCODE
