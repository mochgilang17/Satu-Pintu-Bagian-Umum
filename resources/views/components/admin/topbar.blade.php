@props(['breadcrumbs' => []])

@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $homeRoute = $isAdmin ? route('admin.dashboard') : route('admin.overview');
@endphp

<header class="topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="icon-btn d-lg-none" type="button" data-sidebar-toggle aria-label="Buka menu">
            <x-icon name="menu" :size="18" />
        </button>

        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ $homeRoute }}">Admin</a>
                </li>
                @foreach ($breadcrumbs as $crumb)
                    <li class="breadcrumb-item {{ empty($crumb['url']) ? 'active' : '' }}"
                        @if (empty($crumb['url'])) aria-current="page" @endif>
                        @if (! empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                        @else
                            {{ $crumb['label'] }}
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>

    <div class="topbar-right">
        @if ($isAdmin)
            @php
                $draftContents = \App\Models\Content::where('status', 'draft')->count();
                $draftAnnouncements = \App\Models\Announcement::where('status', 'draft')->count();
                $pending = $draftContents + $draftAnnouncements;
            @endphp

            <div class="dropdown">
                <button class="icon-btn position-relative" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Pemberitahuan">
                    <x-icon name="bell" :size="17" />
                    @if ($pending > 0)
                        <span class="notif-dot" aria-hidden="true"></span>
                    @endif
                </button>

            <div class="dropdown-menu dropdown-menu-end notif-menu">
                <div class="quickcard-head border-0">Pemberitahuan</div>

                @if ($pending === 0)
                    <div class="px-3 pb-2 pt-1 small text-muted">
                        Tidak ada konten yang menunggu penerbitan.
                    </div>
                @else
                    <ul class="list-unstyled m-0 p-0">
                        @if ($draftContents > 0)
                            <li class="notif-item">
                                <span class="notif-ico bg-warning-subtle text-warning">
                                    <x-icon name="file-text" :size="15" />
                                </span>
                                <span>
                                    <strong>{{ $draftContents }}</strong> konten masih berstatus
                                    <span class="badge badge-warning">Draf</span>
                                </span>
                            </li>
                        @endif
                        @if ($draftAnnouncements > 0)
                            <li class="notif-item">
                                <span class="notif-ico bg-warning-subtle text-warning">
                                    <x-icon name="megaphone" :size="15" />
                                </span>
                                <span>
                                    <strong>{{ $draftAnnouncements }}</strong> pengumuman masih berstatus
                                    <span class="badge badge-warning">Draf</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                @endif
            </div>
        </div>
        @endif

        <div class="dropdown">
            <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</span>
                <span class="name">{{ $user->name }}</span>
                <x-icon name="chevron-down" :size="14" />
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text small text-muted">
                        {{ $user->email }}
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                        <x-icon name="user-round" :size="15" /> Profil Saya
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('home') }}">
                        <x-icon name="external-link" :size="15" /> Lihat portal
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item w-100 text-start" type="submit">
                            <x-icon name="log-out" :size="15" /> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
