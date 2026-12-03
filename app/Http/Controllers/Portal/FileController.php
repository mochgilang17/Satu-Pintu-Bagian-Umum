<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Support\FileStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Menyajikan berkas konten secara terproteksi dari disk privat.
     */
    public function show(Request $request, Content $content): StreamedResponse|RedirectResponse
    {
        return $this->serve($request, $content, false);
    }

    /**
     * Menyajikan berkas secara inline agar dapat dibaca langsung di tab baru.
     */
    public function view(Request $request, Content $content): StreamedResponse|RedirectResponse
    {
        return $this->serve($request, $content, true);
    }

    private function serve(Request $request, Content $content, bool $inline): StreamedResponse|RedirectResponse
    {
        if (! $content->isPublished()) {
            abort(404);
        }

        if (! $content->isPublic() && ! $request->user()) {
            return redirect()->guest(route('login'));
        }

        if (! $content->hasStoredFile()) {
            abort(404);
        }

        $content->increment('views_count');

        $filename = $content->file_name ?: basename((string) $content->file_path);

        $headers = [
            'Content-Type' => $content->mime_type ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ];

        $disk = Storage::disk(FileStorage::DISK);

        if ($inline) {
            $headers['Content-Disposition'] = 'inline; filename="'.addslashes($filename).'"';

            return $disk->response($content->file_path, $filename, $headers);
        }

        return $disk->download($content->file_path, $filename, $headers);
    }
}
