<x-layouts.admin title="Tambah Kategori"
                  subtitle="Kategori baru akan langsung tampil pada portal bila berstatus aktif."
                  :breadcrumbs="[
                      ['label' => 'Kategori', 'url' => route('admin.categories.index')],
                      ['label' => 'Tambah'],
                  ]">
    @include('admin.categories.form', [
        'action' => route('admin.categories.store'),
        'method' => 'POST',
        'category' => new \App\Models\Category(['sort_order' => 0]),
    ])
</x-layouts.admin>
