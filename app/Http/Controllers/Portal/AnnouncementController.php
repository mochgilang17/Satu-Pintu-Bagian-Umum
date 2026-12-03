<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('portal.announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === \App\Models\Content::STATUS_PUBLISHED, 404);

        $related = Announcement::query()
            ->published()
            ->whereKeyNot($announcement->getKey())
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('portal.announcements.show', compact('announcement', 'related'));
    }
}
