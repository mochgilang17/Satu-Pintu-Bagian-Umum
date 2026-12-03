<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q', '')->trim()->toString();
        $results = null;
        $total = 0;

        if ($q !== '') {
            $term = '%'.addcslashes($q, '%_\\').'%';

            $results = Content::query()
                ->with(['category', 'subcategory'])
                ->published()
                ->visibleTo($request->user())
                ->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('body', 'like', $term);
                })
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();

            $total = $results->total();
        }

        return view('portal.search', compact('q', 'results', 'total'));
    }

    /**
     * Saran pencarian instan (dipakai oleh kotak cari di beranda).
     * Menghormati hak akses: konten internal milik tamu ditandai terkunci.
     */
    public function suggest(Request $request): JsonResponse
    {
        $q = $request->string('q', '')->trim()->toString();

        if (mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $term = '%'.addcslashes($q, '%_\\').'%';

        $items = Content::query()
            ->with('category')
            ->published()
            ->visibleTo($request->user())
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        return response()->json([
            'data' => $items->map(fn (Content $content) => [
                'title' => $content->title,
                'url' => route('contents.show', $content),
                'category' => $content->category?->name,
                'type' => $content->content_type,
                'locked' => ! $content->isPublic() && ! $request->user(),
            ])->values(),
        ]);
    }
}
