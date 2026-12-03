<x-layouts.admin title="Tambah Pengumuman"
                  subtitle="Pengumuman berstatus terbit langsung tampil pada portal."
                  :breadcrumbs="[
                      ['label' => 'Pengumuman', 'url' => route('admin.announcements.index')],
                      ['label' => 'Tambah'],
                  ]">
    @include('admin.announcements.form', [
        'action' => route('admin.announcements.store'),
        'method' => 'POST',
        'announcement' => $announcement,
    ])
</x-layouts.admin>
