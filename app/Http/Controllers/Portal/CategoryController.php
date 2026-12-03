<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount([
                'contents as contents_count' => fn ($query) => $query
                    ->published()
                    ->visibleTo($request->user()),
                'contents as contents_all_count' => fn ($query) => $query->published(),
                'subcategories as subcategories_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->get();

        return view('portal.categories.index', compact('categories'));
    }

    public function show(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        $user = $request->user();

        $subcategories = $category->subcategories()
            ->where('is_active', true)
            ->withCount([
                'contents as contents_count' => fn ($query) => $query
                    ->published()
                    ->visibleTo($user),
            ])
            ->get();

        $query = $category->contents()
            ->with(['subcategory'])
            ->published()
            ->visibleTo($user);

        $subcategorySlug = $request->string('subkategori')->toString();

        if ($subcategorySlug !== '') {
            $query->whereHas('subcategory', fn ($q) => $q->where('slug', $subcategorySlug));
        }

        $type = $request->string('jenis')->toString();

        if (in_array($type, [\App\Models\Content::TYPE_LINK, \App\Models\Content::TYPE_DOCUMENT, \App\Models\Content::TYPE_INFORMATION], true)) {
            $query->where('content_type', $type);
        }

        $q = $request->string('q')->trim()->toString();

        if ($q !== '') {
            $term = '%'.addcslashes($q, '%_\\').'%';
            $query->where(function ($builder) use ($term) {
                $builder->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        $contents = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalContents = $category->contents()->published()->visibleTo($user)->count();

        return view('portal.categories.show', compact(
            'category',
            'subcategories',
            'contents',
            'totalContents',
            'subcategorySlug',
            'type',
            'q'
        ));
    }
}
