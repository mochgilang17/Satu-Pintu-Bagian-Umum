<x-layouts.admin title="Ubah Pengguna"
                  :subtitle="'Perubahan pada akun “'.$user->email.'”.'"
                  :breadcrumbs="[
                      ['label' => 'Pengguna', 'url' => route('admin.users.index')],
                      ['label' => $user->name],
                  ]">
    @include('admin.users.form', [
        'action' => route('admin.users.update', $user),
        'method' => 'PUT',
        'user' => $user,
    ])
</x-layouts.admin>
