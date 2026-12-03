<x-layouts.admin title="Konten" subtitle="Kelola seluruh dokumen, tautan, dan informasi portal."
                  :breadcrumbs="[['label' => 'Konten']]">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.contents.create') }}">
            <x-icon name="plus" :size="16" /> Tambah konten
        </a>
    </x-slot:actions>

    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.contents.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau slug…"
                       aria-label="Cari judul konten" maxlength="200">
            </div>

            <select name="category_id" aria-label="Filter kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="jenis" aria-label="Filter jenis" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                <option value="link" @selected($type === 'link')>Tautan</option>
                <option value="document" @selected($type === 'document')>Dokumen</option>
                <option value="information" @selected($type === 'information')>Informasi</option>
            </select>

            <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draf</option>
            </select>

            <select name="akses" aria-label="Filter akses" onchange="this.form.submit()">
                <option value="">Semua akses</option>
                <option value="public" @selected($access === 'public')>Publik</option>
                <option value="internal" @selected($access === 'internal')>Internal</option>
            </select>

            <select name="berkas" aria-label="Filter berkas" onchange="this.form.submit()">
                <option value="">Semua berkas</option>
                <option value="lokal" @selected($file === 'lokal')>Tersimpan di portal</option>
                <option value="drive" @selected($file === 'drive')>Tautan Drive saja</option>
            </select>

            <button class="btn btn-outline-secondary btn-sm" type="submit">Terapkan</button>

            @if ($q !== '' || $categoryId || $type || $status || $access || $file)
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.contents.index') }}">Reset</a>
            @endif

            <span class="ms-auto small text-muted">{{ $contents->total() }} data</span>
        </form>
    </div>

    @if ($contents->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="file-text" title="Tidak ada konten"
                                  message="Tidak ada konten yang cocok dengan filter yang dipilih.">
                <a class="btn btn-primary" href="{{ route('admin.contents.create') }}">Tambah konten</a>
            </x-portal.empty-state>
        </div>
    @else
        <div class="panel">
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th scope="col" style="width:56px">No</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Akses</th>
                            <th scope="col">Status</th>
                            <th scope="col">Berkas</th>
                            <th scope="col">Diperbarui</th>
                            <th scope="col" style="width:130px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contents as $index => $content)
                            @php
                                $typeLabel = match ($content->content_type) {
                                    'document' => 'Dokumen',
                                    'information' => 'Informasi',
                                    default => 'Tautan',
                                };
                            @endphp
                            <tr>
                                <td>{{ $contents->firstItem() + $index }}</td>
                                <td>
                                    <div class="title">{{ $content->title }}</div>
                                    <div class="sub">/{{ $content->slug }}</div>
                                </td>
                                <td>
                                    <div>{{ $content->category?->name }}</div>
                                    @if ($content->subcategory)
                                        <div class="sub">{{ $content->subcategory->name }}</div>
                                    @endif
                                </td>
                                <td><span class="badge badge-neutral">{{ $typeLabel }}</span></td>
                                <td>
                                    <span class="badge {{ $content->isPublic() ? 'badge-success' : 'badge-info' }}">
                                        {{ $content->isPublic() ? 'Publik' : 'Internal' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $content->status === 'published' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $content->status === 'published' ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($content->file_path)
                                        <span class="badge badge-success" title="{{ $content->file_name }}">Lokal</span>
                                    @elseif ($content->drive_id || $content->external_url)
                                        <span class="badge badge-warning">Drive</span>
                                    @else
                                        <span class="badge badge-neutral">—</span>
                                    @endif
                                </td>
                                <td>{{ $content->updated_at?->diffForHumans() }}</td>
                                <td>
                                    <div class="row-actions">
                                        @if ($content->isPublished())
                                            <a class="icon-action" href="{{ route('contents.show', $content) }}"
                                               target="_blank" rel="noopener" aria-label="Lihat {{ $content->title }}">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        @endif
                                        <a class="icon-action" href="{{ route('admin.contents.edit', $content) }}"
                                           aria-label="Ubah {{ $content->title }}">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.contents.destroy', $content) }}"
                                              onsubmit="return confirm('Hapus konten “{{ $content->title }}”?\n\nBerkas yang terunggah ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-action danger" type="submit"
                                                    aria-label="Hapus {{ $content->title }}">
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

            {{ $contents->links() }}
        </div>
    @endif
</x-layouts.admin>
