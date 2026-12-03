<x-layouts.admin title="Ubah Konten"
                  :subtitle="'Perubahan pada “'.$content->title.'”. Status draf tidak terlihat pengunjung portal.'"
                  :breadcrumbs="[
                      ['label' => 'Konten', 'url' => route('admin.contents.index')],
                      ['label' => $content->title],
                  ]">
    @include('admin.contents.form', [
        'action' => route('admin.contents.update', $content),
        'method' => 'PUT',
        'content' => $content,
        'categories' => $categories,
        'subcategories' => $subcategories,
    ])
</x-layouts.admin>
