<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();

        $announcements = Announcement::query()
            ->with('creator')
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements', 'q', 'status'));
    }

    public function create(): View
    {
        $announcement = new Announcement([
            'status' => 'draft',
            'published_at' => now(),
        ]);

        return view('admin.announcements.create', compact('announcement'));
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $data['slug'] ?? Slug::make($data['title'], 'announcements');
        $data['published_at'] = $this->resolvePublishedAt($data);
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;

        $announcement = Announcement::create($data);

        ActivityLog::record('create', 'pengumuman', 'menambah pengumuman "'.$announcement->title.'"', $announcement);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil disimpan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = (string) ($data['slug'] ?? '') !== ''
            ? $data['slug']
            : Slug::make($data['title'], 'announcements', $announcement->id);
        $data['published_at'] = $this->resolvePublishedAt($data, $announcement);
        $data['updated_by'] = $request->user()->id;

        $announcement->update($data);

        ActivityLog::record('update', 'pengumuman', 'mengubah pengumuman "'.$announcement->title.'"', $announcement);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" disimpan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;
        $announcement->delete();

        ActivityLog::record('delete', 'pengumuman', 'menghapus pengumuman "'.$title.'"');

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$title.'" dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolvePublishedAt(array $data, ?Announcement $announcement = null): ?string
    {
        if (($data['status'] ?? 'draft') !== 'published') {
            return $data['published_at'] ?? null;
        }

        if (! empty($data['published_at'])) {
            return $data['published_at'];
        }

        return $announcement?->published_at?->toDateTimeString() ?? now()->toDateTimeString();
    }
}
