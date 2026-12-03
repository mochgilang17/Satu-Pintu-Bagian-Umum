<x-layouts.admin title="Pengguna" subtitle="Kelola akun administrator dan pengguna portal."
                  :breadcrumbs="[['label' => 'Pengguna']]">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">
            <x-icon name="user-plus" :size="16" /> Tambah pengguna
        </a>
    </x-slot:actions>

    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.users.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email…"
                       aria-label="Cari pengguna" maxlength="255">
            </div>

            <select name="role" aria-label="Filter peran" onchange="this.form.submit()">
                <option value="">Semua peran</option>
                <option value="admin" @selected($role === 'admin')>Administrator</option>
                <option value="user" @selected($role === 'user')>Pengguna</option>
            </select>

            <button class="btn btn-outline-secondary btn-sm" type="submit">Terapkan</button>

            @if ($q !== '' || $role !== '')
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.users.index') }}">Reset</a>
            @endif

            <span class="ms-auto small text-muted">{{ $users->total() }} data</span>
        </form>
    </div>

    @if ($users->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="users" title="Tidak ada pengguna"
                                  message="Tidak ada pengguna yang cocok dengan filter.">
                <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Tambah pengguna</a>
            </x-portal.empty-state>
        </div>
    @else
        <div class="panel">
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th scope="col" style="width:56px">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Peran</th>
                            <th scope="col">Status</th>
                            <th scope="col">Terakhir masuk</th>
                            <th scope="col" style="width:130px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td><div class="title">{{ $user->name }}</div></td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge {{ $user->isAdmin() ? 'badge-info' : 'badge-neutral' }}">
                                        {{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>{{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah' }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="icon-action" href="{{ route('admin.users.edit', $user) }}"
                                           aria-label="Ubah {{ $user->name }}">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Hapus pengguna “{{ $user->email }}”?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="icon-action danger" type="submit"
                                                        aria-label="Hapus {{ $user->name }}">
                                                    <x-icon name="trash-2" :size="15" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    @endif
</x-layouts.admin>
