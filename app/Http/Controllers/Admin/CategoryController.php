<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $categories = Category::query()
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
            ->ordered()
            ->withCount([
                'subcategories',
                'contents',
            ])
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'q'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Subkategori milik satu kategori, untuk pengisian form secara dinamis.
     */
    public function subcategoriesJson(Category $category): \Illuminate\Http\JsonResponse
    {
        $items = $category->subcategories()
            ->where('is_active', true)
            ->get(['id', 'name', 'slug', 'sort_order']);

        return response()->json(['data' => $items]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $data['slug'] ?? Slug::make($data['name'], 'categories');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $category = Category::create($data);

        ActivityLog::record('create', 'kategori', 'menambah kategori "'.$category->name.'"', $category);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori "'.$category->name.'" berhasil disimpan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = (string) ($data['slug'] ?? '') !== ''
            ? $data['slug']
            : Slug::make($data['name'], 'categories', $category->id);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        ActivityLog::record('update', 'kategori', 'mengubah kategori "'.$category->name.'"', $category);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Perubahan pada kategori "'.$category->name.'" disimpan.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->contents()->exists() || $category->subcategories()->exists()) {
            return back()->with('error', 'Kategori "'.$category->name.'" tidak dapat dihapus karena masih memiliki konten atau subkategori.');
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record('delete', 'kategori', 'menghapus kategori "'.$name.'"');

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori "'.$name.'" dihapus.');
    }
}
