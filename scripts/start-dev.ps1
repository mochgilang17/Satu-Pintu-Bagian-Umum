# Menjalankan lingkungan pengembangan Portal SPBU
# Pemakaian:  powershell -ExecutionPolicy Bypass -File scripts\start-dev.ps1

$ErrorActionPreference = 'Stop'

$mysqlBin = 'D:\laragon\bin\mysql\mysql-5.7.39-winx64\bin'
$mysqlIni = 'D:\laragon\bin\mysql\mysql-5.7.39-winx64\my.ini'
$php = 'D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe'
$project = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)

# 1. MySQL
$portOpen = Test-NetConnection -ComputerName 127.0.0.1 -Port 3307 -WarningAction SilentlyContinue -InformationLevel Quiet
if (-not $portOpen) {
    Write-Host 'Memulai MySQL 5.7 (port 3307)…'
    Start-Process -FilePath "$mysqlBin\mysqld.exe" -ArgumentList "--defaults-file=$mysqlIni" -WindowStyle Hidden
    do { Start-Sleep -Seconds 2 }
    until ((Test-NetConnection -ComputerName 127.0.0.1 -Port 3307 -WarningAction SilentlyContinue -InformationLevel Quiet))
}
Write-Host 'MySQL siap (port 3307).'

# 2. Aplikasi
Set-Location $project
$env:PATH = (Split-Path -Parent $php) + ';' + $env:PATH

Write-Host "Portal:  http://127.0.0.1:8000  (atau http://spbu.test bila Laragon aktif)"
Write-Host "Admin:   http://127.0.0.1:8000/admin"
Write-Host ''
& $php artisan serve --host=127.0.0.1 --port=8000
