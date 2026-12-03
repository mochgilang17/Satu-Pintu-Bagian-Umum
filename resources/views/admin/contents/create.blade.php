<x-layouts.admin title="Tambah Konten"
                  subtitle="Pilih jenis konten: tautan, dokumen terunggah, atau informasi teks."
                  :breadcrumbs="[
                      ['label' => 'Konten', 'url' => route('admin.contents.index')],
                      ['label' => 'Tambah'],
                  ]">
    @include('admin.contents.form', [
        'action' => route('admin.contents.store'),
        'method' => 'POST',
        'content' => $content,
        'categories' => $categories,
        'subcategories' => $subcategories,
    ])
</x-layouts.admin>
