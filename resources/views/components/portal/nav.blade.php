@php
    $items = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Kategori', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*')],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Masterlink', 'route' => 'categories.show', 'params' => ['category' => 'masterlink'], 'active' => request()->routeIs('categories.show') && request()->route('category') === 'masterlink'],
        ['label' => 'Tentang', 'route' => 'about', 'active' => request()->routeIs('about')],
    ];

    $items = array_values(array_filter($items, fn ($item) => \Illuminate\Support\Facades\Route::has($item['route'])));
@endphp

@if (count($items) > 1)
    <nav class="mainnav" aria-label="Navigasi utama">
        <div class="container-x">
            @foreach ($items as $item)
                <a href="{{ route($item['route'], $item['params'] ?? []) }}"
                   @class(['active' => $item['active']])
                   @if ($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
@endif
