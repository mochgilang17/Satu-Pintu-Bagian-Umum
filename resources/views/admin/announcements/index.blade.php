<x-layouts.admin title="Pengumuman" subtitle="Kelola pengumuman yang tampil pada halaman pengumuman portal."
                  :breadcrumbs="[['label' => 'Pengumuman']]">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.announcements.create') }}">
            <x-icon name="plus" :size="16" /> Tambah pengumuman
        </a>
    </x-slot:actions>

    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.announcements.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul pengumuman…"
                       aria-label="Cari judul pengumuman" maxlength="200">
            </div>

            <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draf</option>
            </select>

            <button class="btn btn-outline-secondary btn-sm" type="submit">Terapkan</button>

            @if ($q !== '' || $status !== '')
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.announcements.index') }}">Reset</a>
            @endif

            <span class="ms-auto small text-muted">{{ $announcements->total() }} data</span>
        </form>
    </div>

    @if ($announcements->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="megaphone" title="Belum ada pengumuman"
                                  message="Pengumuman yang dibuat akan tampil di halaman pengumuman portal.">
                <a class="btn btn-primary" href="{{ route('admin.announcements.create') }}">Tambah pengumuman</a>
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
                            <th scope="col">Status</th>
                            <th scope="col">Terbit</th>
                            <th scope="col">Penulis</th>
                            <th scope="col" style="width:130px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($announcements as $index => $announcement)
                            <tr>
                                <td>{{ $announcements->firstItem() + $index }}</td>
                                <td>
                                    <div class="title">{{ $announcement->title }}</div>
                                    <div class="sub">/{{ $announcement->slug }}</div>
                                    @if ($announcement->excerpt)
                                        <div class="sub">{{ \Illuminate\Support\Str::limit($announcement->excerpt, 110) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $announcement->status === 'published' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $announcement->status === 'published' ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td>{{ $announcement->published_at?->format('d M Y H:i') ?? '—' }}</td>
                                <td>{{ $announcement->creator?->name ?? '—' }}</td>
                                <td>
                                    <div class="row-actions">
                                        @if ($announcement->status === 'published')
                                            <a class="icon-action" href="{{ route('announcements.show', $announcement) }}"
                                               target="_blank" rel="noopener" aria-label="Lihat {{ $announcement->title }}">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        @endif
                                        <a class="icon-action" href="{{ route('admin.announcements.edit', $announcement) }}"
                                           aria-label="Ubah {{ $announcement->title }}">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                              onsubmit="return confirm('Hapus pengumuman “{{ $announcement->title }}”?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-action danger" type="submit"
                                                    aria-label="Hapus {{ $announcement->title }}">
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

            {{ $announcements->links() }}
        </div>
    @endif
</x-layouts.admin>
