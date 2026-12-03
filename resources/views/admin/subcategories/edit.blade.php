<x-layouts.admin title="Ubah Subkategori"
                  :subtitle="'Perubahan pada “'.$subcategory->name.'”.'"
                  :breadcrumbs="[
                      ['label' => 'Subkategori', 'url' => route('admin.subcategories.index')],
                      ['label' => $subcategory->name],
                  ]">
    @include('admin.subcategories.form', [
        'action' => route('admin.subcategories.update', $subcategory),
        'method' => 'PUT',
        'subcategory' => $subcategory,
    ])
</x-layouts.admin>
