$ErrorActionPreference = 'Stop'
$base = 'http://127.0.0.1:8123'
$s = New-Object Microsoft.PowerShell.Commands.WebRequestSession

function Get-Page([string]$Uri) {
    try {
        $r = Invoke-WebRequest -Uri $Uri -UseBasicParsing -WebSession $s -TimeoutSec 20
        return @{ status = $r.StatusCode; body = $r.Content; uri = $r.BaseResponse.ResponseUri.AbsolutePath }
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
        $r = Invoke-WebRequest -Uri $Uri -Method POST -Body $body `
            -ContentType 'application/x-www-form-urlencoded' `
            -UseBasicParsing -WebSession $s -TimeoutSec 30
        return @{ status = [int]$r.StatusCode; uri = $r.BaseResponse.ResponseUri.AbsolutePath; body = $r.Content }
    } catch {
        return @{ status = [int]$_.Exception.Response.StatusCode; uri = ''; body = $_.Exception.Message }
    }
}

# 1. Login ------------------------------------------------------------------
$token = Get-Token "$base/login"
if (-not $token) { Write-Host 'GAGAL: token login tidak ditemukan'; exit 1 }

$r = Post-Form "$base/login" @{ _token = $token; email = 'admin@spbu.local'; password = 'SpbuNunukan2026!' }
Write-Host ("LOGIN                  -> {0} {1}" -f $r.status, $r.uri)

# 2. Halaman admin ----------------------------------------------------------
$pages = @('/admin', '/admin/kategori', '/admin/kategori/tambah', '/admin/subkategori',
           '/admin/subkategori/tambah', '/admin/konten', '/admin/konten/tambah',
           '/admin/pengumuman', '/admin/pengumuman/tambah', '/admin/pengguna',
           '/admin/pengguna/tambah', '/admin/pengaturan', '/admin/log')
foreach ($p in $pages) {
    $g = Get-Page "$base$p"
    $flag = ''
    if ($g.body -match 'Whoops|SQLSTATE|Undefined variable|ErrorException|Target class') { $flag = '  << ADA ERROR' }
    Write-Host ("HALAMAN {0,-24} -> {1}{2}" -f $p, $g.status, $flag)
}

# 3. Buat kategori baru -----------------------------------------------------
$token = Get-Token "$base/admin/kategori/tambah"
$r = Post-Form "$base/admin/kategori" @{
    _token = $token; name = 'Uji Kategori Tahap 5'; description = 'Dibuat lewat verifikasi manual.'
}
Write-Host ("POST /admin/kategori   -> {0} {1}" -f $r.status, $r.uri)

# 4. Unggah dokumen (multipart manual, PowerShell 5.1) ----------------------
$token = Get-Token "$base/admin/konten/tambah"
$page = Get-Page "$base/admin/konten/tambah"
$categoryId = ([regex]::Match($page.body, '<option value="(\d+)"')).Groups[1].Value

$boundary = [System.Guid]::NewGuid().ToString()
$CRLF = "`r`n"
$pdfText = "%PDF-1.4% berkas uji tahap 5"
$parts = New-Object System.Collections.Generic.List[string]
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="_token"')
$parts.Add('')
$parts.Add($token)
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="category_id"')
$parts.Add('')
$parts.Add($categoryId)
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="title"')
$parts.Add('')
$parts.Add('Dokumen Uji Tahap 5')
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="content_type"')
$parts.Add('')
$parts.Add('document')
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="access_level"')
$parts.Add('')
$parts.Add('public')
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="status"')
$parts.Add('')
$parts.Add('published')
$parts.Add("--$boundary")
$parts.Add('Content-Disposition: form-data; name="file"; filename="laporan-uji.pdf"')
$parts.Add('Content-Type: application/pdf')
$parts.Add('')
$head = ($parts -join $CRLF) + $CRLF
$tail = $CRLF + "--$boundary--" + $CRLF
$multipartBody = $head + $pdfText + $tail

try {
    $r = Invoke-WebRequest -Uri "$base/admin/konten" -Method POST -Body $multipartBody `
        -ContentType "multipart/form-data; boundary=$boundary" `
        -UseBasicParsing -WebSession $s -TimeoutSec 30
    Write-Host ("POST /admin/konten     -> {0} {1}" -f [int]$r.StatusCode, $r.BaseResponse.ResponseUri.AbsolutePath)
    $editPath = $r.BaseResponse.ResponseUri.AbsolutePath
} catch {
    Write-Host ("POST /admin/konten     -> GAGAL: " + $_.Exception.Message)
    $editPath = ''
}

# 5. Unduh berkas yang baru diunggah ---------------------------------------
if ($editPath -match '/admin/konten/(.+)/ubah') {
    $slug = $Matches[1]
    try {
        $d = Invoke-WebRequest -Uri "$base/konten/$slug/berkas" -UseBasicParsing -WebSession $s -TimeoutSec 20
        $cd = $d.Headers['Content-Disposition']
        Write-Host ("UNDUH /konten/$slug/berkas -> {0} | {1}" -f [int]$d.StatusCode, $cd)
    } catch {
        Write-Host ("UNDUH /konten/$slug/berkas -> GAGAL: " + $_.Exception.Message)
    }

    # Halaman publik konten
    $p = Get-Page "$base/konten/$slug"
    Write-Host ("HALAMAN /konten/$slug  -> {0}" -f $p.status)
}

# 6. Halaman portal utama ---------------------------------------------------
foreach ($p in @('/', '/kategori', '/pengumuman', '/tentang', '/pencarian?q=dokumen')) {
    $g = Get-Page "$base$p"
    $flag = ''
    if ($g.body -match 'Whoops|SQLSTATE|ErrorException') { $flag = '  << ADA ERROR' }
    Write-Host ("PORTAL {0,-24} -> {1}{2}" -f $p, $g.status, $flag)
}

# 7. Bersihkan data uji -----------------------------------------------------
function Remove-Admin([string]$EditUri, [string]$DeleteUri) {
    $t = Get-Token $EditUri
    if (-not $t) { return 'token tidak ada (mungkin sudah terhapus)' }
    $r = Post-Form $DeleteUri @{ _token = $t; _method = 'DELETE' }
    return "{0} {1}" -f $r.status, $r.uri
}

if ($editPath -match '/admin/konten/(.+)/ubah') {
    $slug = $Matches[1]
    Write-Host ("HAPUS /admin/konten/{0}    -> {1}" -f $slug, (Remove-Admin "$base$editPath" "$base/admin/konten/$slug"))
}
Write-Host ("HAPUS /admin/kategori/uji-kategori-tahap-5 -> {0}" -f (Remove-Admin "$base/admin/kategori/uji-kategori-tahap-5/ubah" "$base/admin/kategori/uji-kategori-tahap-5"))

