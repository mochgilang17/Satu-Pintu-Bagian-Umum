<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class FileStorage
{
    /** Disk privat — tidak dapat diakses langsung dari browser. */
    public const DISK = 'local';

    public static function put(UploadedFile $file, string $folder = 'contents'): string
    {
        return $file->store($folder, self::DISK);
    }

    /**
     * Salin berkas dari direktori sementara ke penyimpanan privat.
     * Mengembalikan path relatif, atau null bila gagal.
     */
    public static function putFromFile(string $sourcePath, ?string $originalName = null, string $folder = 'contents'): ?string
    {
        if (! is_file($sourcePath)) {
            return null;
        }

        $extension = strtolower(pathinfo($originalName ?? $sourcePath, PATHINFO_EXTENSION));
        $extension = preg_match('/^[a-z0-9]{1,8}$/', $extension) ? $extension : 'bin';

        $name = Str::random(40).'.'.$extension;
        $target = trim($folder, '/').'/'.$name;
        $stream = @fopen($sourcePath, 'rb');

        if ($stream === false) {
            return null;
        }

        try {
            $stored = Storage::disk(self::DISK)->put($target, $stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        return $stored ? $target : null;
    }

    /**
     * Path absolut berkas pada disk privat (untuk menyajikan unduhan).
     */
    public static function path(string $path): string
    {
        return Storage::disk(self::DISK)->path($path);
    }

    public static function remove(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function exists(?string $path): bool
    {
        return $path !== null && $path !== '' && Storage::disk(self::DISK)->exists($path);
    }
}
