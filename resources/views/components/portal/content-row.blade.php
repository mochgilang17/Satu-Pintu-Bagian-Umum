@props(['content', 'showCategory' => true])

@php
    $typeLabel = match ($content->content_type) {
        \App\Models\Content::TYPE_DOCUMENT => 'Dokumen',
        \App\Models\Content::TYPE_INFORMATION => 'Informasi',
        default => 'Tautan',
    };
    $typeIcon = match ($content->content_type) {
        \App\Models\Content::TYPE_DOCUMENT => 'file-text',
        \App\Models\Content::TYPE_INFORMATION => 'info',
        default => 'external-link',
    };
@endphp

<div class="content-row">
    <span class="type-icon">
        <x-icon :name="$typeIcon" :size="18" />
    </span>

    <div class="body">
        <h3>
            <a href="{{ route('contents.show', $content) }}">{{ $content->title }}</a>
        </h3>

        @if ($content->description)
            <p>{{ \Illuminate\Support\Str::limit($content->description, 180) }}</p>
        @endif

        <div class="meta">
            <span class="badge badge-neutral">{{ $typeLabel }}</span>
            @if ($showCategory && $content->category)
                <span>{{ $content->category->name }}</span>
            @endif
            @if ($content->subcategory)
                <span>{{ $content->subcategory->name }}</span>
            @endif
            @if ($content->published_at)
                <span>{{ $content->published_at->translatedFormat('d M Y') }}</span>
            @endif
            @if (! $content->isPublic())
                <span class="badge badge-info">Internal</span>
            @endif
        </div>
    </div>

    <span class="cta">
        @if (! $content->isPublic() && auth()->guest())
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('contents.show', $content) }}" title="Perlu masuk untuk membuka">
                <x-icon name="lock" :size="14" /> Terkunci
            </a>
        @else
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('contents.show', $content) }}">
                Buka <x-icon name="arrow-right" :size="14" />
            </a>
        @endif
    </span>
</div>
