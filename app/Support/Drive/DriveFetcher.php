<?php

namespace App\Support\Drive;

/**
 * Pengunduh berkas Google Drive tanpa pustaka tambahan (memakai stream PHP).
 *
 * Dipanggil oleh perintah `php artisan files:fetch`. Kelas ini sengaja tidak
 * final agar pengujian dapat menggantinya lewat binding container.
 */
class DriveFetcher
{
    /** Keterangan kegagalan terakhir — dipakai untuk pelaporan perintah. */
    public ?string $lastError = null;

    private const ENDPOINT = 'https://drive.usercontent.google.com/download?id=%s&export=download&confirm=t';

    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

    private const TIMEOUT = 60;

    /** Ekstensi berasal dari nama berkas lebih dipercaya daripada dari MIME. */
    private const MIME_EXTENSIONS = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'text/csv' => 'csv',
        'text/plain' => 'txt',
        'text/rtf' => 'rtf',
        'application/zip' => 'zip',
        'application/vnd.rar' => 'rar',
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/gif' => 'gif',
    ];

    public function endpoint(string $driveId): string
    {
        return sprintf(self::ENDPOINT, rawurlencode($driveId));
    }

    /**
     * Unduh berkas milik satu ID Drive. Mengembalikan null bila gagal,
     * dengan keterangan tersedia pada $lastError.
     */
    public function download(string $driveId): ?DownloadedFile
    {
        $this->lastError = null;

        if (! preg_match('/^[A-Za-z0-9_-]{10,}$/', $driveId)) {
            $this->lastError = 'ID Drive tidak valid.';

            return null;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => self::TIMEOUT,
                'follow_location' => 1,
                'max_redirects' => 5,
                'ignore_errors' => true,
                'header' => 'User-Agent: '.self::USER_AGENT."\r\nAccept: */*\r\nConnection: close\r\n",
            ],
        ]);

        $handle = @fopen($this->endpoint($driveId), 'rb', false, $context);

        if ($handle === false) {
            $this->lastError = 'Tidak dapat terhubung ke Google Drive.';

            return null;
        }

        $headers = $http_response_header ?? [];
        [$status, $contentType, $disposition] = $this->parseHeaders($headers);

        $tempPath = (string) tempnam(sys_get_temp_dir(), 'spbu-drive');
        $output = @fopen($tempPath, 'wb');

        if ($output === false) {
            fclose($handle);
            @unlink($tempPath);
            $this->lastError = 'Gagal menulis berkas sementara.';

            return null;
        }

        $bytes = stream_copy_to_stream($handle, $output);
        fclose($output);
        fclose($handle);

        if ($status !== 200 || $bytes === false || $bytes === 0) {
            @unlink($tempPath);
            $this->lastError = $status === 0
                ? 'Respons tidak terbaca dari Google Drive.'
                : 'Google Drive menjawab HTTP '.$status.'.';

            return null;
        }

        // Halaman persetujuan/izin Google berupa HTML — bukan berkas.
        $head = (string) @file_get_contents($tempPath, false, null, 0, 600);

        if (preg_match('/^\s*<(!doctype|html|head|body)/i', $head)) {
            @unlink($tempPath);
            $this->lastError = 'Respons berupa halaman HTML (berkas tidak dapat diunduh otomatis).';

            return null;
        }

        $mimeType = $this->detectMimeType($tempPath, $contentType);
        $filename = $this->filenameFromDisposition($disposition);

        if ($filename === null || $filename === '') {
            $filename = 'berkas-'.$driveId;
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if ($extension === '' || ! preg_match('/^[a-z0-9]{1,8}$/', $extension)) {
            $extension = self::MIME_EXTENSIONS[$mimeType] ?? 'bin';
            $filename = $filename.'.'.$extension;
        }

        return new DownloadedFile(
            tempPath: $tempPath,
            filename: $filename,
            extension: $extension,
            size: (int) $bytes,
            mimeType: $mimeType,
        );
    }

    /**
     * @param  list<string>  $headers
     * @return array{0: int, 1: string, 2: string}
     */
    private function parseHeaders(array $headers): array
    {
        $status = 0;
        $contentType = '';
        $disposition = '';

        foreach ($headers as $line) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $matches)) {
                $status = (int) $matches[1];
            } elseif (stripos($line, 'Content-Type:') === 0) {
                $contentType = trim(substr($line, 13));
            } elseif (stripos($line, 'Content-Disposition:') === 0) {
                $disposition = trim(substr($line, 20));
            }
        }

        return [$status, $contentType, $disposition];
    }

    private function detectMimeType(string $path, string $contentType): string
    {
        $detected = '';

        if (is_file($path) && class_exists(\finfo::class)) {
            $detected = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        }

        if ($detected !== '' && $detected !== 'application/octet-stream') {
            return $detected;
        }

        $contentType = strtolower(trim(explode(';', $contentType)[0]));

        return $contentType !== '' ? $contentType : 'application/octet-stream';
    }

    private function filenameFromDisposition(string $disposition): ?string
    {
        if (preg_match("/filename\\*\\s*=\\s*UTF-8''([^;]+)/i", $disposition, $matches)) {
            return rawurldecode(trim($matches[1], " \"'"));
        }

        if (preg_match('/filename\s*=\s*"?([^";]+)"?/i', $disposition, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }
}
