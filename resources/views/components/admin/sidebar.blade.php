@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    if ($isAdmin) {
        $counts = [
            'categories' => \App\Models\Category::count(),
            'subcategories' => \App\Models\Subcategory::count(),
            'contents' => \App\Models\Content::count(),
            'announcements' => \App\Models\Announcement::count(),
            'users' => \App\Models\User::count(),
        ];

        $groups = [
            'Utama' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
            ],
            'Konten' => [
                ['label' => 'Kategori', 'route' => 'admin.categories.index', 'icon' => 'folder-tree', 'count' => $counts['categories']],
                ['label' => 'Subkategori', 'route' => 'admin.subcategories.index', 'icon' => 'git-branch', 'count' => $counts['subcategories']],
                ['label' => 'Konten', 'route' => 'admin.contents.index', 'icon' => 'file-text', 'count' => $counts['contents']],
                ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'megaphone', 'count' => $counts['announcements']],
            ],
            'Sistem' => [
                ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'users', 'count' => $counts['users']],
                ['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'icon' => 'settings'],
                ['label' => 'Log Aktivitas', 'route' => 'admin.logs.index', 'icon' => 'history'],
            ],
            'Akun' => [
                ['label' => 'Profil Saya', 'route' => 'admin.profile.edit', 'icon' => 'user-round'],
            ],
        ];
    } else {
        $groups = [
            'Utama' => [
                ['label' => 'Ringkasan Portal', 'route' => 'admin.overview', 'icon' => 'layout-dashboard'],
            ],
            'Akun' => [
                ['label' => 'Profil Saya', 'route' => 'admin.profile.edit', 'icon' => 'user-round'],
            ],
        ];
    }
@endphp

<aside class="sidebar" aria-label="Navigasi admin">
    <div class="sidebar-brand">
        <span class="brand-logo">
            <img src="{{ asset('images/logo-bps-mark.png') }}" alt="BPS" />
        </span>
        <div>
            <div class="name">SPBU</div>
            <div class="sub">Satu Pintu Bagian Umum</div>
            <div class="sub" style="font-size:9.5px; opacity:.72">{{ $isAdmin ? 'Admin Panel' : 'Portal Pengguna' }}</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        @foreach ($groups as $group => $items)
            <div class="nav-group">
                <div class="nav-label">{{ $group }}</div>

                @foreach ($items as $item)
                    @if (\Illuminate\Support\Facades\Route::has($item['route']))
                        <a class="nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                           href="{{ route($item['route']) }}"
                           @if (request()->routeIs($item['route'])) aria-current="page" @endif>
                            <x-icon :name="$item['icon']" :size="17" />
                            {{ $item['label'] }}
                            @isset($item['count'])
                                <span class="count">{{ number_format($item['count'], 0, ',', '.') }}</span>
                            @endisset
                        </a>
                    @else
                        <span class="nav-item is-disabled" title="Belum tersedia">
                            <x-icon :name="$item['icon']" :size="17" />
                            {{ $item['label'] }}
                            @isset($item['count'])
                                <span class="count">{{ number_format($item['count'], 0, ',', '.') }}</span>
                            @endisset
                        </span>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="sidebar-foot">
        <a class="nav-item" href="{{ route('home') }}">
            <x-icon name="external-link" :size="17" /> Lihat portal
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-item w-100 border-0 bg-transparent text-start" type="submit">
                <x-icon name="log-out" :size="17" /> Keluar
            </button>
        </form>
    </div>
</aside>
