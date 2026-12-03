<x-layouts.admin title="Ringkasan Portal" subtitle="Gambaran isi portal yang dapat Anda akses."
                  :breadcrumbs="[['label' => 'Ringkasan Portal']]">
    <div class="stat-grid">
        <div class="stat-card">
            <div>
                <div class="label">Kategori</div>
                <div class="value">{{ number_format($stats['categories'], 0, ',', '.') }}</div>
                <div class="delta">{{ number_format($stats['subcategories'], 0, ',', '.') }} subkategori</div>
            </div>
            <div class="ico"><x-icon name="folder-tree" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Konten terbit</div>
                <div class="value">{{ number_format($stats['contents_published'], 0, ',', '.') }}</div>
                <div class="delta">{{ number_format($stats['contents_internal'], 0, ',', '.') }} khusus internal</div>
            </div>
            <div class="ico"><x-icon name="file-text" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Berkas tersimpan</div>
                <div class="value">{{ number_format($stats['files'], 0, ',', '.') }}</div>
                <div class="delta">Dapat diunduh dari portal</div>
            </div>
            <div class="ico"><x-icon name="download" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Pengumuman</div>
                <div class="value">{{ number_format($stats['announcements'], 0, ',', '.') }}</div>
                <div class="delta">Sudah diterbitkan</div>
            </div>
            <div class="ico"><x-icon name="megaphone" :size="19" /></div>
        </div>
    </div>

    <div class="admin-grid mb-4">
        <div class="panel">
            <div class="panel-head"><h2>Kategori & jumlah konten</h2></div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th scope="col">Kategori</th>
                            <th scope="col">Publik</th>
                            <th scope="col">Internal</th>
                            <th scope="col" style="width:90px">Buka</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div class="title">{{ $category->name }}</div>
                                    <div class="sub">/{{ $category->slug }}</div>
                                </td>
                                <td>{{ number_format($category->public_contents_count, 0, ',', '.') }}</td>
                                <td>{{ number_format($category->internal_contents_count, 0, ',', '.') }}</td>
                                <td>
                                    <a class="icon-action" href="{{ route('categories.show', $category) }}"
                                       aria-label="Buka {{ $category->name }}">
                                        <x-icon name="arrow-up-right" :size="15" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="panel mb-4">
                <div class="panel-head"><h2>Pengumuman terbaru</h2></div>
                @if ($announcements->isEmpty())
                    <div class="empty-state py-4">
                        <x-icon name="megaphone" :size="34" />
                        <h3>Belum ada pengumuman</h3>
                        <p>Pengumuman yang diterbitkan pengelola akan tampil di sini.</p>
                    </div>
                @else
                    <ul class="activity">
                        @foreach ($announcements as $announcement)
                            <li>
                                <span class="dot"><x-icon name="megaphone" :size="14" /></span>
                                <div>
                                    <div class="txt">
                                        <a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a>
                                    </div>
                                    <div class="time">{{ $announcement->published_at?->translatedFormat('d M Y') }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Konten terbaru</h2></div>
                <div class="panel-body p-3">
                    @foreach ($recentContents as $content)
                        <x-portal.content-row :content="$content" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
