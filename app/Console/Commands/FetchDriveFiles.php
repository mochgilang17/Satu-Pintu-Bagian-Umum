<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Support\Drive\DriveFetcher;
use App\Support\FileStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class FetchDriveFiles extends Command
{
    protected $signature = 'files:fetch
        {--id= : Hanya menangani konten dengan drive_id tertentu}
        {--limit=0 : Batas jumlah berkas yang diproses (0 = tanpa batas)}
        {--dry-run : Unduh ke berkas sementara, laporkan hasil, tanpa menyimpan}
        {--force : Unduh ulang walau berkas lokal sudah ada}
        {--max-mb=50 : Ukuran berkas maksimal dalam MB}
        {--all : Sertakan tautan Docs/Spreadsheet/Folder (bawaan: hanya berkas drive.google.com/file/d)}';

    protected $description = 'Unduh berkas Google Drive dan simpan sebagai berkas privat portal.';

    public function handle(DriveFetcher $fetcher): int
    {
        $query = Content::query()->whereNotNull('drive_id');

        $id = (string) $this->option('id');

        if ($id !== '') {
            $query->where('drive_id', $id);
        } elseif (! $this->option('all')) {
            $query->where('external_url', 'like', '%drive.google.com/file/d/%');
        }

        $limit = max(0, (int) $this->option('limit'));

        if ($limit > 0) {
            $query->limit($limit);
        }

        $contents = $query->orderBy('id')->get();

        if ($contents->isEmpty()) {
            $this->error('Tidak ada konten ber-drive_id yang sesuai filter.');

            return self::SUCCESS;
        }

        $maxBytes = max(1, (int) $this->option('max-mb')) * 1024 * 1024;
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        $this->info(sprintf('Memproses %d konten%s…', $contents->count(), $dryRun ? ' (dry-run)' : ''));

        $rows = [];
        $summary = ['ok' => 0, 'skipped' => 0, 'failed' => 0, 'tooLarge' => 0];

        foreach ($contents as $content) {
            $row = [$content->id, Str::limit($content->title, 42), (string) $content->drive_id];

            $already = $content->file_path !== null && FileStorage::exists($content->file_path);

            if ($already && ! $force) {
                $rows[] = [...$row, 'Ada', 'SKIP — berkas lokal sudah ada (pakai --force)'];
                $summary['skipped']++;

                continue;
            }

            $result = $fetcher->download((string) $content->drive_id);

            if ($result === null) {
                $rows[] = [...$row, '-', 'GAGAL — '.($fetcher->lastError ?? 'kesalahan tak diketahui')];
                $summary['failed']++;

                continue;
            }

            $humanSize = number_format($result->size / 1024, 1, ',', '.').' KB';

            if ($result->size > $maxBytes) {
                $rows[] = [...$row, $humanSize, 'GAGAL — melebihi batas '.$this->option('max-mb').' MB'];
                $result->dispose();
                $summary['tooLarge']++;

                continue;
            }

            if ($dryRun) {
                $rows[] = [...$row, $humanSize, 'SIAP — '.$result->filename];
                $result->dispose();
                $summary['ok']++;

                continue;
            }

            $stored = FileStorage::putFromFile($result->tempPath, $result->filename);

            if ($stored === null) {
                $result->dispose();
                $rows[] = [...$row, $humanSize, 'GAGAL — tidak dapat menyimpan ke penyimpanan privat'];
                $summary['failed']++;

                continue;
            }

            $content->update([
                'file_path' => $stored,
                'file_name' => $result->filename,
                'file_size' => $result->size,
                'mime_type' => $result->mimeType,
                'file_source' => 'drive',
                'file_fetched_at' => now(),
            ]);

            $rows[] = [...$row, $humanSize, 'OK — '.$result->filename];
            $summary['ok']++;
        }

        $this->table(['ID', 'Judul', 'Drive ID', 'Ukuran', 'Hasil'], $rows);

        $this->newLine();
        $this->line(sprintf(
            'Ringkasan: %d unduh%s, %d lewat, %d gagal unduh, %d melebihi batas ukuran.',
            $summary['ok'],
            $dryRun ? ' (dry-run, tidak disimpan)' : '',
            $summary['skipped'],
            $summary['failed'],
            $summary['tooLarge']
        ));

        return self::SUCCESS;
    }
}