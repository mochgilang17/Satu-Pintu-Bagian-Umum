<x-layouts.admin title="Kategori" subtitle="Kelola 8 kategori layanan portal SPBU."
                  :breadcrumbs="[['label' => 'Kategori']]">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">
            <x-icon name="plus" :size="16" /> Tambah kategori
        </a>
    </x-slot:actions>

    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.categories.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama kategori…"
                       aria-label="Cari nama kategori" maxlength="120">
            </div>
            <button class="btn btn-outline-secondary btn-sm" type="submit">Cari</button>
            @if ($q !== '')
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.categories.index') }}">Reset</a>
            @endif
            <span class="ms-auto small text-muted">{{ $categories->total() }} data</span>
        </form>
    </div>

    @if ($categories->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="folder-tree" title="Tidak ada kategori"
                                  message="Tidak ada kategori yang cocok dengan pencarian.">
                <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Tambah kategori</a>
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
                            <th scope="col">Subkategori</th>
                            <th scope="col">Konten</th>
                            <th scope="col">Status</th>
                            <th scope="col" style="width:120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $index => $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $index }}</td>
                                <td>
                                    <div class="title">{{ $category->name }}</div>
                                    <div class="sub">/{{ $category->slug }}</div>
                                    @if ($category->description)
                                        <div class="sub">{{ \Illuminate\Support\Str::limit($category->description, 90) }}</div>
                                    @endif
                                </td>
                                <td>{{ number_format($category->subcategories_count, 0, ',', '.') }}</td>
                                <td>{{ number_format($category->contents_count, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="icon-action" href="{{ route('admin.categories.edit', $category) }}"
                                           aria-label="Ubah {{ $category->name }}">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                              onsubmit="return confirm('Hapus kategori “{{ $category->name }}”?\n\nKategori hanya dapat dihapus bila belum memiliki subkategori atau konten.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-action danger" type="submit"
                                                    aria-label="Hapus {{ $category->name }}">
                                                <x-icon name="trash-2" :size="15" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        </div>
    @endif
</x-layouts.admin>
