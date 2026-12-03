<x-layouts.admin title="Ubah Pengumuman"
                  :subtitle="'Perubahan pada “'.$announcement->title.'”.'"
                  :breadcrumbs="[
                      ['label' => 'Pengumuman', 'url' => route('admin.announcements.index')],
                      ['label' => $announcement->title],
                  ]">
    @include('admin.announcements.form', [
        'action' => route('admin.announcements.update', $announcement),
        'method' => 'PUT',
        'announcement' => $announcement,
    ])
</x-layouts.admin>
