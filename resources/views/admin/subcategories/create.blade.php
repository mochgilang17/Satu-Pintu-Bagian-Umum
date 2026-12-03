<x-layouts.admin title="Tambah Subkategori"
                  subtitle="Subkategori menyusun isi kategori agar mudah ditelusuri."
                  :breadcrumbs="[
                      ['label' => 'Subkategori', 'url' => route('admin.subcategories.index')],
                      ['label' => 'Tambah'],
                  ]">
    @include('admin.subcategories.form', [
        'action' => route('admin.subcategories.store'),
        'method' => 'POST',
        'subcategory' => $subcategory,
    ])
</x-layouts.admin>
