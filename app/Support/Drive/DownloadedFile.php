<?php

namespace App\Support\Drive;

/**
 * Hasil pengunduhan satu berkas dari Google Drive.
 * Berkasnya masih berada di direktori sementara — pemanggil wajib
 * memindahkannya ke penyimpanan permanen lalu menghapus $tempPath.
 */
final class DownloadedFile
{
    public function __construct(
        public readonly string $tempPath,
        public readonly string $filename,
        public readonly string $extension,
        public readonly int $size,
        public readonly string $mimeType,
    ) {
    }

    /**
     * Hapus berkas sementara bila belum dipindahkan ke penyimpanan permanen.
     */
    public function dispose(): void
    {
        @unlink($this->tempPath);
    }
}
