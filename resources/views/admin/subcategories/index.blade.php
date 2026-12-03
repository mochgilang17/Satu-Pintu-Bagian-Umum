<x-layouts.admin title="Subkategori" subtitle="Kelola subkategori di dalam tiap kategori layanan."
                  :breadcrumbs="[['label' => 'Subkategori']]">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.subcategories.create') }}">
            <x-icon name="plus" :size="16" /> Tambah subkategori
        </a>
    </x-slot:actions>

    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.subcategories.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama subkategori…"
                       aria-label="Cari nama subkategori" maxlength="120">
            </div>

            <select name="category_id" aria-label="Filter kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-outline-secondary btn-sm" type="submit">Terapkan</button>

            @if ($q !== '' || $categoryId)
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.subcategories.index') }}">Reset</a>
            @endif

            <span class="ms-auto small text-muted">{{ $subcategories->total() }} data</span>
        </form>
    </div>

    @if ($subcategories->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="git-branch" title="Tidak ada subkategori"
                                  message="Belum ada subkategori, atau tidak ada yang cocok dengan filter.">
                <a class="btn btn-primary" href="{{ route('admin.subcategories.create') }}">Tambah subkategori</a>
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
                            <th scope="col">Kategori</th>
                            <th scope="col">Urutan</th>
                            <th scope="col">Konten</th>
                            <th scope="col">Status</th>
                            <th scope="col" style="width:120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subcategories as $index => $subcategory)
                            <tr>
                                <td>{{ $subcategories->firstItem() + $index }}</td>
                                <td>
                                    <div class="title">{{ $subcategory->name }}</div>
                                    <div class="sub">/{{ $subcategory->slug }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.categories.edit', $subcategory->category) }}">
                                        {{ $subcategory->category->name }}
                                    </a>
                                </td>
                                <td>{{ $subcategory->sort_order }}</td>
                                <td>{{ number_format($subcategory->contents_count, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $subcategory->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $subcategory->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="icon-action" href="{{ route('admin.subcategories.edit', $subcategory) }}"
                                           aria-label="Ubah {{ $subcategory->name }}">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.subcategories.destroy', $subcategory) }}"
                                              onsubmit="return confirm('Hapus subkategori “{{ $subcategory->name }}”?\n\nSubkategori hanya dapat dihapus bila belum memiliki konten.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-action danger" type="submit"
                                                    aria-label="Hapus {{ $subcategory->name }}">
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

            {{ $subcategories->links() }}
        </div>
    @endif
</x-layouts.admin>
