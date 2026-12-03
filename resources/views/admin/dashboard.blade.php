@php
    $actionIcons = [
        'login' => 'log-in',
        'logout' => 'log-out',
        'create' => 'plus',
        'update' => 'pencil',
        'delete' => 'trash-2',
        'upload' => 'upload',
    ];

    $fileTotal = $stats['files_local'] + $stats['drive_only'];
    $filePercent = $fileTotal > 0 ? (int) round($stats['files_local'] / $fileTotal * 100) : 0;
@endphp

<x-layouts.admin title="Dashboard" subtitle="Ringkasan pengelolaan portal SPBU (Satu Pintu Bagian Umum) BPS Kabupaten Nunukan.">
    <div class="stat-grid">
        <div class="stat-card">
            <div>
                <div class="label">Total Kategori</div>
                <div class="value">{{ number_format($stats['categories'], 0, ',', '.') }}</div>
                <div class="delta">{{ number_format($stats['categories_active'], 0, ',', '.') }} aktif</div>
            </div>
            <div class="ico"><x-icon name="folder-tree" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Total Subkategori</div>
                <div class="value">{{ number_format($stats['subcategories'], 0, ',', '.') }}</div>
                <div class="delta">Tersebar pada {{ number_format($stats['subcategories_categories'], 0, ',', '.') }} kategori</div>
            </div>
            <div class="ico"><x-icon name="git-branch" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Total Konten</div>
                <div class="value">{{ number_format($stats['contents'], 0, ',', '.') }}</div>
                <div class="delta up">{{ $contentStatus['published'] }} terbit · {{ $contentStatus['draft'] }} draf</div>
            </div>
            <div class="ico"><x-icon name="file-text" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Berkas Lokal</div>
                <div class="value">{{ number_format($stats['files_local'], 0, ',', '.') }}</div>
                <div class="delta">{{ number_format($stats['drive_only'], 0, ',', '.') }} tautan Drive belum dimigrasi</div>
            </div>
            <div class="ico"><x-icon name="paperclip" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Total Pengguna</div>
                <div class="value">{{ number_format($stats['users'], 0, ',', '.') }}</div>
                <div class="delta">{{ number_format($stats['users_admin'], 0, ',', '.') }} administrator</div>
            </div>
            <div class="ico"><x-icon name="users" :size="19" /></div>
        </div>

        <div class="stat-card">
            <div>
                <div class="label">Total Pengumuman</div>
                <div class="value">{{ number_format($stats['announcements'], 0, ',', '.') }}</div>
                <div class="delta">{{ $stats['announcements_published'] }} terbit · {{ $stats['announcements'] - $stats['announcements_published'] }} draf</div>
            </div>
            <div class="ico"><x-icon name="megaphone" :size="19" /></div>
        </div>
    </div>

    <div class="admin-grid mb-4">
        {{-- Kolom kiri: daftar konten + aktivitas --}}
        <div>
            <div class="panel">
                <div class="panel-head">
                    <h2>Konten Terakhir Diubah</h2>
                </div>

                @if ($recentContents->isEmpty())
                    <div class="empty-state py-4">
                        <x-icon name="file-text" :size="36" />
                        <h3>Belum ada konten</h3>
                        <p>Konten yang baru ditambahkan atau diubah akan tampil di sini.</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Akses</th>
                                    <th scope="col">Diperbarui</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentContents as $content)
                                    <tr>
                                        <td>
                                            <div class="title">{{ $content->title }}</div>
                                            <div class="sub">/{{ $content->slug }}</div>
                                        </td>
                                        <td>{{ $content->category?->name }}</td>
                                        <td>
                                            <span class="badge {{ $content->isPublic() ? 'badge-success' : 'badge-info' }}">
                                                {{ $content->isPublic() ? 'Publik' : 'Internal' }}
                                            </span>
                                        </td>
                                        <td>{{ $content->updated_at?->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="panel mt-4">
                <div class="panel-head">
                    <h2>Aktivitas Terakhir</h2>
                </div>

                @if ($recentActivity->isEmpty())
                    <div class="empty-state py-4">
                        <x-icon name="history" :size="36" />
                        <h3>Belum ada aktivitas</h3>
                        <p>Masuk dan keluar dari sistem akan dicatat di sini.</p>
                    </div>
                @else
                    <ul class="activity">
                        @foreach ($recentActivity as $log)
                            <li>
                                <span class="dot">
                                    <x-icon :name="$actionIcons[$log->action] ?? 'activity'" :size="14" />
                                </span>
                                <div>
                                    <div class="txt">
                                        @if ($log->user_name)
                                            <b>{{ $log->user_name }}</b>
                                            {{ \Illuminate\Support\Str::lower($log->description) }}
                                        @else
                                            {{ $log->description }}
                                        @endif
                                    </div>
                                    <div class="time">
                                        {{ $log->created_at?->diffForHumans() }}
                                        @if ($log->ip_address)
                                            · {{ $log->ip_address }}
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Kolom kanan: ringkasan status + aksi cepat --}}
        <div>
            <div class="panel mb-4">
                <div class="panel-head"><h2>Status Konten</h2></div>
                <table class="table table-borderless mb-0" style="font-size:13px">
                    <tbody>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Terbit</th>
                            <td class="text-end"><strong>{{ number_format($contentStatus['published'], 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Draf</th>
                            <td class="text-end"><strong>{{ number_format($contentStatus['draft'], 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Akses internal</th>
                            <td class="text-end"><strong>{{ number_format($contentStatus['internal'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="panel mb-4">
                <div class="panel-head"><h2>Status Berkas</h2></div>
                <div class="panel-body p-4">
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <span style="font-size:12.5px; color:var(--ink-500)">Tersimpan di server</span>
                        <strong style="font-size:14px">{{ number_format($stats['files_local'], 0, ',', '.') }} berkas</strong>
                    </div>

                    <div class="progress" style="height:8px; border-radius:999px; background:var(--line-100)">
                        <div class="progress-bar"
                             style="width:{{ $filePercent }}%; background:linear-gradient(90deg, var(--brand-600), var(--brand-500))"></div>
                    </div>

                    <p style="font-size:12px; color:var(--ink-500); margin:10px 0 0">
                        {{ $filePercent }}% dari {{ number_format($fileTotal, 0, ',', '.') }} berkas Drive sudah dipindahkan
                        ke server · {{ number_format($stats['drive_only'], 0, ',', '.') }} masih tautan eksternal.
                    </p>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Aksi Cepat</h2></div>
                <div class="quick-actions">
                    <a href="{{ route('admin.contents.create') }}">
                        <x-icon name="file-plus" :size="16" /> Tambah konten baru
                    </a>
                    <a href="{{ route('admin.categories.create') }}">
                        <x-icon name="folder-plus" :size="16" /> Tambah kategori
                    </a>
                    <a href="{{ route('admin.announcements.create') }}">
                        <x-icon name="megaphone" :size="16" /> Tulis pengumuman
                    </a>
                    <a href="{{ route('admin.users.create') }}">
                        <x-icon name="user-plus" :size="16" /> Tambah pengguna
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
