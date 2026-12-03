<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubcategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Subcategory;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $categoryId = $request->integer('category_id') ?: null;

        $categories = Category::ordered()->get();

        $subcategories = Subcategory::query()
            ->with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->withCount('contents')
            ->paginate(20)
            ->withQueryString();

        return view('admin.subcategories.index', compact('subcategories', 'categories', 'q', 'categoryId'));
    }

    public function create(Request $request): View
    {
        $categories = Category::ordered()->get();
        $subcategory = new Subcategory([
            'category_id' => $request->integer('category_id') ?: null,
        ]);

        return view('admin.subcategories.create', compact('categories', 'subcategory'));
    }

    public function store(SubcategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $data['slug'] ?? Slug::make($data['name'], 'subcategories');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $subcategory = Subcategory::create($data);

        ActivityLog::record('create', 'subkategori', 'menambah subkategori "'.$subcategory->name.'"', $subcategory);

        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'Subkategori "'.$subcategory->name.'" berhasil disimpan.');
    }

    public function edit(Subcategory $subcategory): View
    {
        $categories = Category::ordered()->get();

        return view('admin.subcategories.edit', compact('categories', 'subcategory'));
    }

    public function update(SubcategoryRequest $request, Subcategory $subcategory): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = (string) ($data['slug'] ?? '') !== ''
            ? $data['slug']
            : Slug::make($data['name'], 'subcategories', $subcategory->id);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $subcategory->update($data);

        ActivityLog::record('update', 'subkategori', 'mengubah subkategori "'.$subcategory->name.'"', $subcategory);

        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'Perubahan pada subkategori "'.$subcategory->name.'" disimpan.');
    }

    public function destroy(Subcategory $subcategory): RedirectResponse
    {
        if ($subcategory->contents()->exists()) {
            return back()->with('error', 'Subkategori "'.$subcategory->name.'" tidak dapat dihapus karena masih memiliki konten.');
        }

        $name = $subcategory->name;
        $subcategory->delete();

        ActivityLog::record('delete', 'subkategori', 'menghapus subkategori "'.$name.'"');

        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'Subkategori "'.$name.'" dihapus.');
    }
}
