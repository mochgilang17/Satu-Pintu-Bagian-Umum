<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Content;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Peta situs untuk mesin pencari. Hanya memuat halaman dan konten publik.
     */
    public function index(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('categories.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('announcements.index'), 'priority' => '0.7', 'changefreq' => 'daily'],
            ['loc' => route('about'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ]);

        Category::query()->orderBy('name')->get()->each(function (Category $category) use ($urls) {
            $urls->push([
                'loc' => route('categories.show', $category),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $category->updated_at,
            ]);
        });

        Content::query()
            ->published()
            ->where('access_level', Content::ACCESS_PUBLIC)
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Content $content) use ($urls) {
                $urls->push([
                    'loc' => route('contents.show', $content),
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                    'lastmod' => $content->updated_at,
                ]);
            });

        Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->get()
            ->each(function (Announcement $announcement) use ($urls) {
                $urls->push([
                    'loc' => route('announcements.show', $announcement),
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                    'lastmod' => $announcement->updated_at,
                ]);
            });

        return response()->view('sitemap', ['urls' => $urls], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
