<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Content;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount([
                'contents as contents_count' => fn ($query) => $query
                    ->published()
                    ->visibleTo($user),
                'contents as contents_all_count' => fn ($query) => $query->published(),
                'subcategories as subcategories_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->get();

        $latestContents = Content::query()
            ->with(['category'])
            ->published()
            ->visibleTo($user)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $stats = [
            'categories' => $categories->count(),
            'contents' => Content::query()
                ->published()
                ->visibleTo($user)
                ->count(),
            'announcements' => Announcement::query()->published()->count(),
        ];

        return view('portal.home', compact('categories', 'latestContents', 'announcements', 'stats'));
    }
}
