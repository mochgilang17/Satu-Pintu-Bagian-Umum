@props(['category', 'index' => 0])

@php
    $count = $category->contents_count ?? 0;
    $allCount = $category->contents_all_count ?? $count;
    $subCount = $category->subcategories_count ?? 0;
@endphp

<a class="cat-card" href="{{ route('categories.show', $category) }}">
    <span class="num">{{ str_pad($index, 2, '0', STR_PAD_LEFT) }}</span>
    <span class="ico">
        <x-icon :name="$category->icon ?: 'folder'" :size="21" />
    </span>
    <h3>{{ $category->name }}</h3>
    @if ($category->description)
        <p>{{ $category->description }}</p>
    @endif
    <div class="meta">
        @if ($count > 0)
            {{ number_format($count, 0, ',', '.') }} konten
        @elseif ($allCount > 0)
            Konten internal
        @else
            Belum ada konten
        @endif
        @if ($subCount > 0)
            · {{ $subCount }} subkategori
        @endif
    </div>
    <span class="arrow" aria-hidden="true">
        <x-icon name="arrow-up-right" :size="14" />
    </span>
</a>
