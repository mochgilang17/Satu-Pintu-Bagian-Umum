<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Content;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => Category::count(),
            'categories_active' => Category::active()->count(),
            'subcategories' => Subcategory::count(),
            'subcategories_categories' => Category::has('subcategories')->count(),
            'contents' => Content::count(),
            'files_local' => Content::whereNotNull('file_path')->count(),
            'drive_only' => Content::whereNotNull('drive_id')->whereNull('file_path')->count(),
            'users' => User::count(),
            'users_admin' => User::where('role', User::ROLE_ADMIN)->count(),
            'announcements' => Announcement::count(),
            'announcements_published' => Announcement::where('status', Content::STATUS_PUBLISHED)->count(),
        ];

        $contentStatus = [
            'published' => Content::where('status', Content::STATUS_PUBLISHED)->count(),
            'draft' => Content::where('status', Content::STATUS_DRAFT)->count(),
            'internal' => Content::where('access_level', Content::ACCESS_INTERNAL)->count(),
        ];

        $recentActivity = ActivityLog::query()
            ->latest('id')
            ->limit(6)
            ->get();

        $recentContents = Content::query()
            ->with(['category', 'subcategory'])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'contentStatus', 'recentActivity', 'recentContents'));
    }
}
