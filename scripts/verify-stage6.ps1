$ErrorActionPreference = 'Stop'
$base = 'http://127.0.0.1:8123'
$s = New-Object Microsoft.PowerShell.Commands.WebRequestSession

function Get-Page([string]$Uri) {
    try {
        $r = Invoke-WebRequest -Uri $Uri -UseBasicParsing -WebSession $s -TimeoutSec 30
        return @{ status = [int]$r.StatusCode; body = $r.Content; uri = $r.BaseResponse.ResponseUri.AbsolutePath }
    } catch {
        return @{ status = [int]$_.Exception.Response.StatusCode; body = $_.Exception.Message; uri = '' }
    }
}

function Get-Token([string]$Uri) {
    $p = Get-Page $Uri
    return ([regex]::Match($p.body, 'name="_token" value="([^"]+)"')).Groups[1].Value
}

function Post-Form([string]$Uri, [hashtable]$Fields) {
    $body = ($Fields.GetEnumerator() | ForEach-Object {
        [System.Uri]::EscapeDataString($_.Key) + '=' + [System.Uri]::EscapeDataString([string]$_.Value)
    }) -join '&'
    try {
        $r = Invoke-WebRequest -Uri $Uri -Method POST -Body $body -ContentType 'application/x-www-form-urlencoded' `
            -UseBasicParsing -WebSession $s -TimeoutSec 30
        return @{ status = [int]$r.StatusCode; uri = $r.BaseResponse.ResponseUri.AbsolutePath }
    } catch {
        return @{ status = [int]$_.Exception.Response.StatusCode; uri = '' }
    }
}

$token = Get-Token "$base/login"
$r = Post-Form "$base/login" @{ _token = $token; email = 'admin@spbu.local'; password = 'SpbuNunukan2026!' }
Write-Host ("LOGIN -> {0} {1}" -f $r.status, $r.uri)

# Konten yang berkasnya baru dipindahkan dari Drive -------------------------
$migrated = @(
    @{ slug = 'struktur-organisasi-bps-nunukan'; label = 'Publik, PDF dari Drive' },
    @{ slug = 'peraturan-bps-nomor-4-tahun-2022'; label = 'PDF besar (6.7 MB)' },
    @{ slug = 'pmk-nomor-62-tahun-2023'; label = 'PDF terbesar (22.4 MB)' }
)

foreach ($m in $migrated) {
    $page = Get-Page "$base/konten/$($m.slug)"
    $ok = $page.status -eq 200
    $hasDownload = $page.body -match 'Unduh berkas'
    $hasDrive = $page.body -match 'Buka di Google Drive'
    $hasLocalBadge = $page.body -match 'Tersedia di portal'
    $fileLink = ([regex]::Match($page.body, 'href="([^"]*/berkas)"')).Groups[1].Value

    $download = 'n/a'
    if ($fileLink) {
        try {
            $d = Invoke-WebRequest -Uri $fileLink -UseBasicParsing -WebSession $s -TimeoutSec 60
            $download = "{0} {1}" -f [int]$d.StatusCode, $d.Headers['Content-Disposition']
        } catch {
            $download = 'GAGAL: ' + $_.Exception.Message
        }
    }

    Write-Host ("{0,-42} -> {1} | unduh={2} | drive={3} | badge={4}" -f `
        $m.slug, $page.status, $hasDownload, $hasDrive, $hasLocalBadge)
    Write-Host ("    {0} : {1}" -f $m.label, $download)
}

# Konten yang MASIH hanya tautan Drive (spreadsheet) ----------------------
$sheet = Get-Page "$base/konten/daftar-pegawai-bps-kabupaten-nunukan"
Write-Host ("sheet (internal, tamu)                     -> {0} {1}" -f $sheet.status, $sheet.uri)

# Filter admin berdasarkan ketersediaan berkas ----------------------------
$lokal = Get-Page "$base/admin/konten?berkas=lokal"
$drive = Get-Page "$base/admin/konten?berkas=drive"
$lokalCount = ([regex]::Match($lokal.body, '(\d+) data')).Groups[1].Value
$driveCount = ([regex]::Match($drive.body, '(\d+) data')).Groups[1].Value
Write-Host ("ADMIN /admin/konten?berkas=lokal -> {0} | {1} data" -f $lokal.status, $lokalCount)
Write-Host ("ADMIN /admin/konten?berkas=drive -> {0} | {1} data" -f $drive.status, $driveCount)

# Halaman portal utama ----------------------------------------------------
foreach ($p in @('/', '/kategori', '/pengumuman', '/tentang', '/pencarian?q=peraturan')) {
    $g = Get-Page "$base$p"
    $flag = ''
    if ($g.body -match 'Whoops|SQLSTATE|ErrorException') { $flag = '  << ADA ERROR' }
    Write-Host ("PORTAL {0,-24} -> {1}{2}" -f $p, $g.status, $flag)
}
