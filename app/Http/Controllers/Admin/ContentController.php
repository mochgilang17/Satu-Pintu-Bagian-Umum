<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContentRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Content;
use App\Support\FileStorage;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $categoryId = $request->integer('category_id') ?: null;
        $type = $request->string('jenis')->toString();
        $status = $request->string('status')->toString();
        $access = $request->string('akses')->toString();
        $file = $request->string('berkas')->toString();

        $contents = Content::query()
            ->with(['category', 'subcategory'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when(in_array($type, ['link', 'document', 'information'], true), fn ($query) => $query->where('content_type', $type))
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->when(in_array($access, ['public', 'internal'], true), fn ($query) => $query->where('access_level', $access))
            ->when($file === 'lokal', fn ($query) => $query->whereNotNull('file_path'))
            ->when($file === 'drive', fn ($query) => $query->whereNull('file_path')->whereNotNull('drive_id'))
            ->when($q !== '', fn ($query) => $query->where(fn ($builder) => $builder
                ->where('title', 'like', '%'.$q.'%')
                ->orWhere('slug', 'like', '%'.$q.'%')))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::ordered()->get();

        return view('admin.contents.index', compact(
            'contents',
            'categories',
            'q',
            'categoryId',
            'type',
            'status',
            'access',
            'file'
        ));
    }

    public function create(Request $request): View
    {
        $categories = Category::ordered()->get();
        $subcategories = collect();

        $content = new Content([
            'category_id' => $request->integer('category_id') ?: null,
            'content_type' => Content::TYPE_LINK,
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_DRAFT,
        ]);

        return view('admin.contents.create', compact('categories', 'subcategories', 'content'));
    }

    public function store(ContentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $data['slug'] ?? Slug::make($data['title'], 'contents');

        $file = $request->file('file');

        if ($file) {
            $data['file_path'] = FileStorage::put($file);
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['mime_type'] = $file->getMimeType();
            $data['file_source'] = 'upload';
            $data['file_fetched_at'] = now();
        }

        unset($data['file']);

        $data['published_at'] = $this->resolvePublishedAt($data);
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;

        $content = Content::create($data);

        ActivityLog::record('create', 'konten', 'menambah konten "'.$content->title.'"', $content);

        return redirect()
            ->route('admin.contents.edit', $content)
            ->with('success', 'Konten "'.$content->title.'" berhasil ditambahkan.');
    }

    public function edit(Content $content): View
    {
        $categories = Category::ordered()->get();
        $subcategories = $content->category
            ? $content->category->subcategories()->where('is_active', true)->get()
            : collect();

        return view('admin.contents.edit', compact('categories', 'subcategories', 'content'));
    }

    public function update(ContentRequest $request, Content $content): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = (string) ($data['slug'] ?? '') !== ''
            ? $data['slug']
            : Slug::make($data['title'], 'contents', $content->id);

        $file = $request->file('file');

        if ($file) {
            FileStorage::remove($content->file_path);

            $data['file_path'] = FileStorage::put($file);
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['mime_type'] = $file->getMimeType();
            $data['file_source'] = 'upload';
            $data['file_fetched_at'] = now();
        } elseif ($data['content_type'] !== Content::TYPE_DOCUMENT && $content->file_path) {
            FileStorage::remove($content->file_path);

            $data['file_path'] = null;
            $data['file_name'] = null;
            $data['file_size'] = null;
            $data['mime_type'] = null;
            $data['file_source'] = null;
            $data['file_fetched_at'] = null;
        }

        unset($data['file']);

        $data['published_at'] = $this->resolvePublishedAt($data, $content);
        $data['updated_by'] = $request->user()->id;

        $content->update($data);

        ActivityLog::record('update', 'konten', 'mengubah konten "'.$content->title.'"', $content);

        return redirect()
            ->route('admin.contents.edit', $content)
            ->with('success', 'Perubahan pada konten "'.$content->title.'" disimpan.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        FileStorage::remove($content->file_path);

        $title = $content->title;
        $content->delete();

        ActivityLog::record('delete', 'konten', 'menghapus konten "'.$title.'"');

        return redirect()
            ->route('admin.contents.index')
            ->with('success', 'Konten "'.$title.'" dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolvePublishedAt(array $data, ?Content $content = null): ?string
    {
        if ($data['status'] !== Content::STATUS_PUBLISHED) {
            return $data['published_at'] ?? null;
        }

        if (! empty($data['published_at'])) {
            return $data['published_at'];
        }

        return $content?->published_at?->toDateTimeString() ?? now()->toDateTimeString();
    }
}
