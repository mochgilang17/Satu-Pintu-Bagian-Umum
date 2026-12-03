<x-layouts.admin title="Ubah Kategori"
                  :subtitle="'Perubahan pada “'.$category->name.'” langsung diterapkan ke portal.'"
                  :breadcrumbs="[
                      ['label' => 'Kategori', 'url' => route('admin.categories.index')],
                      ['label' => $category->name],
                  ]">
    @include('admin.categories.form', [
        'action' => route('admin.categories.update', $category),
        'method' => 'PUT',
        'category' => $category,
    ])
</x-layouts.admin>
