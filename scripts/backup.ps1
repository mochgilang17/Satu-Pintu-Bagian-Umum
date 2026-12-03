# Cadangkan database portal + berkas konten internal ke satu berkas ZIP.
# Pemakaian:  powershell -ExecutionPolicy Bypass -File scripts\backup.ps1
# Hasil:      backups\spbu-backup-YYYYMMDD-HHmmss.zip

$ErrorActionPreference = 'Stop'

$mysqlBin = 'D:\laragon\bin\mysql\mysql-5.7.39-winx64\bin'
$project  = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)

$dbHost = '127.0.0.1'
$dbPort = '3307'
$dbUser = 'root'
$dbPass = ''
$dbName = 'spbu_portal'

$stamp    = Get-Date -Format 'yyyyMMdd-HHmmss'
$backupDir = Join-Path $project 'backups'
$contents  = Join-Path $project 'storage\app\private\contents'

New-Item -ItemType Directory -Force -Path $backupDir | Out-Null

# 1. Dump database ke SQL sementara.
$sqlFile = Join-Path $backupDir "spbu_portal-$stamp.sql"
Write-Host "Mendump database $dbName ..."

$args = @(
    "-u", $dbUser,
    "-h", $dbHost,
    "-P", $dbPort,
    "--single-transaction",
    "--routines",
    "--default-character-set=utf8mb4",
    "--result-file=$sqlFile",
    $dbName
)

if ($dbPass -ne '') {
    $env:MYSQL_PWD = $dbPass
}

& "$mysqlBin\mysqldump.exe" @args
if ($LASTEXITCODE -ne 0) { throw "mysqldump gagal (kode $LASTEXITCODE)." }

# 2. Gabungkan dump + berkas konten ke dalam ZIP.
$zipFile = Join-Path $backupDir "spbu-backup-$stamp.zip"
Write-Host 'Mengarsipkan database dan berkas konten ...'

$items = @($sqlFile)
if (Test-Path $contents) { $items += $contents }

Compress-Archive -Path $items -DestinationPath $zipFile -CompressionLevel Optimal
Remove-Item $sqlFile -Force

# 3. Hapus cadangan lebih tua dari 14 hari.
$batas = (Get-Date).AddDays(-14)
Get-ChildItem $backupDir -Filter 'spbu-backup-*.zip' |
    Where-Object { $_.LastWriteTime -lt $batas } |
    ForEach-Object {
        Write-Host "Menghapus cadangan lama: $($_.Name)"
        Remove-Item $_.FullName -Force
    }

$size = [math]::Round((Get-Item $zipFile).Length / 1MB, 2)
Write-Host ''
Write-Host "Selesai: $zipFile ($size MB)"
