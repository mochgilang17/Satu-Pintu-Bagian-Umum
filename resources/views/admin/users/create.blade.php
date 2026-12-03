<x-layouts.admin title="Tambah Pengguna"
                  subtitle="Akun baru langsung dapat masuk bila berstatus aktif."
                  :breadcrumbs="[
                      ['label' => 'Pengguna', 'url' => route('admin.users.index')],
                      ['label' => 'Tambah'],
                  ]">
    @include('admin.users.form', [
        'action' => route('admin.users.store'),
        'method' => 'POST',
        'user' => $user,
    ])
</x-layouts.admin>
