@php
    $officeName = $site['office_name'] ?? 'Badan Pusat Statistik Kabupaten Nunukan';
    $email = $site['email'] ?? null;
    $user = auth()->user();
@endphp

<div class="topstrip">
    <div class="container-x">
        <span>
            {{ $officeName }}
            <span class="sep">·</span>
            <span class="hide-sm">Kalimantan Utara</span>
        </span>
        <span class="hide-sm">
            <a href="https://bps.go.id" target="_blank" rel="noopener">Beranda BPS</a>
            @if ($email)
                <span class="sep">|</span>
                <a href="mailto:{{ $email }}">{{ $email }}</a>
            @endif
        </span>
    </div>
</div>

<header class="site-header">
    <div class="container-x">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logo-bps-mark.png') }}" alt="BPS" style="height: 38px; width: auto; display: block;" />
            <span class="brand-text">
                <span class="name d-block">SPBU</span>
                <span class="sub d-block">Satu Pintu Bagian Umum · BPS Kabupaten Nunukan</span>
            </span>
        </a>

        <div class="header-actions">
            @if (\Illuminate\Support\Facades\Route::has('search'))
                <a class="icon-btn" href="{{ route('search') }}" aria-label="Cari konten">
                    <x-icon name="search" :size="18" />
                </a>
            @endif

            @guest
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}">
                    <x-icon name="log-in" :size="15" />
                    Masuk
                </a>
            @endguest

            @auth
                <div class="dropdown">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</span>
                        <span>{{ $user->name }}</span>
                        <x-icon name="chevron-down" :size="14" />
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if ($user->isAdmin())
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <x-icon name="layout-dashboard" :size="15" /> Dashboard admin
                                </a>
                            </li>
                        @else
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.overview') }}">
                                    <x-icon name="layout-dashboard" :size="15" /> Ringkasan portal
                                </a>
                            </li>
                        @endif
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                                <x-icon name="user-round" :size="15" /> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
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
            @endauth
        </div>
    </div>
</header>
