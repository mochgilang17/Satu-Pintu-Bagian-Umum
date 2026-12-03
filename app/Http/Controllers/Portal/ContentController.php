<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function show(Request $request, Content $content): View|RedirectResponse
    {
        abort_unless($content->isPublished(), 404);

        if (! $content->isPublic() && ! $request->user()) {
            return redirect()->guest(route('login'));
        }

        $content->increment('views_count');

        $related = Content::query()
            ->with('category')
            ->published()
            ->visibleTo($request->user())
            ->where('category_id', $content->category_id)
            ->whereKeyNot($content->getKey())
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('portal.contents.show', compact('content', 'related'));
    }
}
