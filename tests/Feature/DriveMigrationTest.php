<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Content;
use App\Models\User;
use App\Support\Drive\DownloadedFile;
use App\Support\Drive\DriveFetcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DriveMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function category(): Category
    {
        return Category::create([
            'name' => 'Hukum dan Organisasi',
            'slug' => 'hukum-dan-organisasi',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function content(Category $category, array $attributes = []): Content
    {
        return Content::create(array_merge([
            'category_id' => $category->id,
            'title' => 'Peraturan Contoh',
            'slug' => Str::slug('Peraturan Contoh'),
            'content_type' => Content::TYPE_LINK,
            'external_url' => 'https://drive.google.com/file/d/1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t/view',
            'drive_id' => '1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t',
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ], $attributes));
    }

    /** Pengganti DriveFetcher yang tidak menyentuh jaringan. */
    private function fakeFetcher(?string $error = null, int $size = 1024): void
    {
        $this->app->bind(DriveFetcher::class, function () use ($error, $size) {
            return new class($error, $size) extends DriveFetcher
            {
                public function __construct(private ?string $error, private int $size)
                {
                }

                public function download(string $driveId): ?DownloadedFile
                {
                    if ($this->error !== null) {
                        $this->lastError = $this->error;

                        return null;
                    }

                    $path = (string) tempnam(sys_get_temp_dir(), 'spbu-test');
                    file_put_contents($path, "%PDF-1.4\nisi berkas uji");

                    return new DownloadedFile($path, 'Peraturan Contoh.pdf', 'pdf', $this->size, 'application/pdf');
                }
            };
        });
    }

    /** @return array{0: string, 1: string} endpoint & id agar terbaca dari luar */
    public function test_drive_endpoint_is_built_from_id(): void
    {
        $fetcher = new DriveFetcher();

        $this->assertSame(
            'https://drive.usercontent.google.com/download?id=1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t&export=download&confirm=t',
            $fetcher->endpoint('1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t')
        );
    }

    public function test_invalid_drive_id_is_rejected_without_network(): void
    {
        $fetcher = new DriveFetcher();

        $this->assertNull($fetcher->download('../../etc/passwd'));
        $this->assertSame('ID Drive tidak valid.', $fetcher->lastError);
    }

    public function test_command_stores_file_and_updates_content(): void
    {
        Storage::fake('local');
        $this->fakeFetcher();

        $category = $this->category();
        $content = $this->content($category);

        $this->artisan('files:fetch')
            ->expectsOutputToContain('Memproses 1 konten')
            ->assertSuccessful();

        $content->refresh();

        $this->assertNotNull($content->file_path);
        $this->assertSame('Peraturan Contoh.pdf', $content->file_name);
        $this->assertSame('application/pdf', $content->mime_type);
        $this->assertSame(1024, $content->file_size);
        $this->assertSame('drive', $content->file_source);
        $this->assertNotNull($content->file_fetched_at);

        Storage::disk('local')->assertExists($content->file_path);
    }

    public function test_dry_run_does_not_write_anything(): void
    {
        Storage::fake('local');
        $this->fakeFetcher();

        $content = $this->content($this->category());

        $this->artisan('files:fetch', ['--dry-run' => true])->assertSuccessful();

        $content->refresh();

        $this->assertNull($content->file_path);
        $this->assertSame([], Storage::disk('local')->allFiles('contents'));
    }

    public function test_download_failure_leaves_content_untouched(): void
    {
        Storage::fake('local');
        $this->fakeFetcher('Google Drive menjawab HTTP 404.');

        $content = $this->content($this->category());

        $this->artisan('files:fetch')->assertSuccessful();

        $content->refresh();

        $this->assertNull($content->file_path);
        $this->assertSame([], Storage::disk('local')->allFiles('contents'));
    }

    public function test_file_larger_than_limit_is_rejected(): void
    {
        Storage::fake('local');
        $this->fakeFetcher(null, 5 * 1024 * 1024);

        $content = $this->content($this->category());

        $this->artisan('files:fetch', ['--max-mb' => 1])->assertSuccessful();

        $content->refresh();

        $this->assertNull($content->file_path);
        $this->assertSame([], Storage::disk('local')->allFiles('contents'));
    }

    public function test_existing_local_file_is_skipped_unless_forced(): void
    {
        Storage::fake('local');
        $this->fakeFetcher();

        $content = $this->content($this->category());
        Storage::disk('local')->put('contents/lama.pdf', 'berkas lama');

        $content->update([
            'file_path' => 'contents/lama.pdf',
            'file_name' => 'lama.pdf',
            'file_size' => 11,
            'mime_type' => 'application/pdf',
        ]);

        $this->artisan('files:fetch')->assertSuccessful();

        $content->refresh();
        $this->assertSame('contents/lama.pdf', $content->file_path);
        $this->assertSame('lama.pdf', $content->file_name);

        $this->artisan('files:fetch', ['--force' => true])->assertSuccessful();

        $content->refresh();
        $this->assertNotSame('contents/lama.pdf', $content->file_path);
        $this->assertSame('Peraturan Contoh.pdf', $content->file_name);
    }

    public function test_only_file_links_are_processed_by_default(): void
    {
        Storage::fake('local');
        $this->fakeFetcher();

        $category = $this->category();

        $file = $this->content($category);

        $sheet = $this->content($category, [
            'title' => 'Database Pegawai',
            'slug' => 'database-pegawai',
            'external_url' => 'https://docs.google.com/spreadsheets/d/1iIuKSCZWhRLWQGRRYhMazbXlwnIMY_yC/edit',
            'drive_id' => '1iIuKSCZWhRLWQGRRYhMazbXlwnIMY_yC',
        ]);

        $this->artisan('files:fetch')->assertSuccessful();

        $this->assertNotNull($file->refresh()->file_path);
        $this->assertNull($sheet->refresh()->file_path);
    }

    public function test_single_id_option_targets_one_content(): void
    {
        Storage::fake('local');
        $this->fakeFetcher();

        $category = $this->category();
        $first = $this->content($category);
        $second = $this->content($category, [
            'title' => 'Peraturan Kedua',
            'slug' => 'peraturan-kedua',
            'drive_id' => '1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT',
            'external_url' => 'https://drive.google.com/file/d/1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT/view',
        ]);

        $this->artisan('files:fetch', ['--id' => '1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT'])->assertSuccessful();

        $this->assertNull($first->refresh()->file_path);
        $this->assertNotNull($second->refresh()->file_path);
    }

    public function test_content_page_prefers_local_file_and_keeps_drive_trace_link(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('contents/tersimpan.pdf', '%PDF-1.4 isi');

        $content = $this->content($this->category(), [
            'content_type' => Content::TYPE_DOCUMENT,
            'file_path' => 'contents/tersimpan.pdf',
            'file_name' => 'Peraturan Contoh.pdf',
            'file_size' => 2048,
            'mime_type' => 'application/pdf',
            'file_source' => 'drive',
            'file_fetched_at' => now(),
        ]);

        $this->assertSame(route('files.show', $content), $content->targetUrl());
        $this->assertTrue($content->hasStoredFile());
        $this->assertTrue($content->hasDriveTrace());

        $this->get('/konten/'.$content->slug)
            ->assertOk()
            ->assertSee('Unduh berkas')
            ->assertSee(route('files.show', $content), false)
            ->assertSee('Buka di Google Drive')
            ->assertDontSee('ID Drive');
    }

    public function test_content_page_without_local_file_uses_external_link(): void
    {
        $content = $this->content($this->category());

        $this->assertSame($content->external_url, $content->targetUrl());
        $this->assertFalse($content->hasStoredFile());

        $this->get('/konten/'.$content->slug)
            ->assertOk()
            ->assertSee('Buka tautan')
            ->assertDontSee('Unduh berkas');
    }

    public function test_document_content_without_any_source_warns_visitor(): void
    {
        $content = $this->content($this->category(), [
            'content_type' => Content::TYPE_DOCUMENT,
            'external_url' => null,
            'drive_id' => null,
        ]);

        $this->get('/konten/'.$content->slug)
            ->assertOk()
            ->assertSee('Berkas untuk konten ini belum diunggah');
    }

    public function test_stored_file_is_downloadable_even_when_type_is_link(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('contents/tautan.pdf', '%PDF-1.4 isi');

        $content = $this->content($this->category(), [
            'content_type' => Content::TYPE_LINK,
            'file_path' => 'contents/tautan.pdf',
            'file_name' => 'Tautan Contoh.pdf',
            'mime_type' => 'application/pdf',
        ]);

        $this->get('/konten/'.$content->slug.'/berkas')
            ->assertOk()
            ->assertDownload('Tautan Contoh.pdf');
    }

    public function test_download_requires_existing_file_on_disk(): void
    {
        Storage::fake('local');

        $content = $this->content($this->category(), [
            'content_type' => Content::TYPE_DOCUMENT,
            'file_path' => 'contents/hilang.pdf',
            'file_name' => 'hilang.pdf',
            'mime_type' => 'application/pdf',
        ]);

        $this->get('/konten/'.$content->slug.'/berkas')->assertNotFound();
    }

    public function test_stored_pdf_is_downloadable_while_drive_link_stays_secondary(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('contents/unduh.pdf', '%PDF-1.4 isi');

        $content = $this->content($this->category(), [
            'content_type' => Content::TYPE_DOCUMENT,
            'file_path' => 'contents/unduh.pdf',
            'file_name' => 'Peraturan Contoh.pdf',
            'mime_type' => 'application/pdf',
        ]);

        $this->get('/konten/'.$content->slug.'/berkas')
            ->assertOk()
            ->assertDownload('Peraturan Contoh.pdf');
    }
}
