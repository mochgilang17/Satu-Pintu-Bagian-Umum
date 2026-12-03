@php
    use App\Models\Content;

    $typeLabel = match ($content->content_type) {
        Content::TYPE_DOCUMENT => 'Dokumen',
        Content::TYPE_INFORMATION => 'Informasi',
        default => 'Tautan',
    };
    $typeIcon = match ($content->content_type) {
        Content::TYPE_DOCUMENT => 'file-text',
        Content::TYPE_INFORMATION => 'info',
        default => 'external-link',
    };

    $hasFile = $content->file_path !== null;
    $hasExternal = filled($content->external_url);
    $isSheet = $hasExternal && preg_match('#docs\.google\.com/spreadsheets#', (string) $content->external_url) === 1;
    $isFolder = $hasExternal && preg_match('#drive\.google\.com/drive/(folders|u/\d+/folders)|folderview#', (string) $content->external_url) === 1;

    $externalLabel = match (true) {
        $isSheet => 'Buka spreadsheet',
        $isFolder => 'Buka folder Drive',
        $content->content_type === Content::TYPE_DOCUMENT => 'Buka di Google Drive',
        default => 'Buka tautan',
    };

    $fileSize = $content->file_size
        ? ($content->file_size >= 1048576
            ? number_format($content->file_size / 1048576, 2, ',', '.').' MB'
            : number_format($content->file_size / 1024, 1, ',', '.').' KB')
        : null;
@endphp

<x-layouts.portal :title="$content->title" :description="$content->description">
    <section class="page-banner">
        <div class="container-x">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories.index') }}">Kategori</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories.show', $content->category) }}">{{ $content->category->name }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($content->title, 50) }}</li>
                </ol>
            </nav>

            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon :name="$typeIcon" :size="22" /></span>
                <div>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge badge-neutral">{{ $typeLabel }}</span>
                        @if (! $content->isPublic())
                            <span class="badge badge-info">Internal</span>
                        @endif
                        @if ($hasFile)
                            <span class="badge badge-success">Tersedia di portal</span>
                        @endif
                        @if ($content->subcategory)
                            <span class="badge badge-neutral">{{ $content->subcategory->name }}</span>
                        @endif
                    </div>
                    <h1>{{ $content->title }}</h1>
                    @if ($content->description)
                        <p>{{ $content->description }}</p>
                    @endif
                    <div class="meta">
                        @if ($content->published_at)
                            <span>Diterbitkan {{ $content->published_at->translatedFormat('d M Y') }}</span>
                        @endif
                        <span>{{ number_format($content->views_count, 0, ',', '.') }}x dilihat</span>
                        <button type="button" class="copy-link" data-copy-link title="Salin tautan konten ini">
                            <x-icon name="link-2" :size="13" />
                            <span data-copy-label>Salin tautan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <div class="split" style="grid-template-columns: minmax(0, 2fr) minmax(0, 1fr)">
                <div>
                    <div class="panel mb-4">
                        <div class="panel-head"><h2>Isi konten</h2></div>

                        <div class="p-4">
                            @if ($content->content_type === Content::TYPE_INFORMATION && $content->body)
                                <div class="content-body">
                                    {!! nl2br(e($content->body)) !!}
                                </div>
                            @endif

                            @if ($content->description && $content->content_type !== Content::TYPE_INFORMATION)
                                <p class="mb-4" style="font-size:15px;line-height:1.75">
                                    {{ $content->description }}
                                </p>
                            @endif

                            @if ($hasFile)
                                @php
                                    $ext = strtolower(pathinfo($content->file_name ?? $content->file_path, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
                                    $isPdf = $ext === 'pdf';
                                @endphp

                                @if ($isImage && $content->isPublished())
                                    <div class="mb-4">
                                        <img src="{{ route('files.show', $content) }}" alt="{{ $content->title }}" class="img-fluid rounded border" style="max-height: 520px; object-fit: contain; width: 100%; background: var(--bg);">
                                    </div>
                                @endif

                                {{-- Berkas tersimpan pada portal: pratinjau + unduhan. --}}
                                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                                    @if ($content->isPublished())
                                        @if ($isPdf)
                                            <a class="btn btn-primary" href="{{ route('files.view', $content) }}"
                                               target="_blank" rel="noopener">
                                                <x-icon name="eye" :size="16" /> Lihat berkas
                                            </a>
                                            <a class="btn btn-outline-secondary" href="{{ route('files.show', $content) }}">
                                                <x-icon name="download" :size="16" /> Unduh berkas
                                            </a>
                                        @else
                                            <a class="btn btn-primary" href="{{ route('files.show', $content) }}">
                                                <x-icon name="download" :size="16" /> Unduh berkas
                                            </a>
                                        @endif
                                    @endif
                                    <span class="small text-muted">
                                        {{ $content->file_name }}
                                        @if ($fileSize) · {{ $fileSize }} @endif
                                    </span>
                                </div>

                                @if ($isPdf && $content->isPublished())
                                    <div class="pdf-preview mb-3">
                                        <iframe src="{{ route('files.view', $content) }}#toolbar=0"
                                                title="Pratinjau {{ $content->title }}"
                                                loading="lazy"></iframe>
                                    </div>
                                @endif
                            @endif

                            @if ($hasExternal)
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <a class="{{ $hasFile ? 'btn btn-outline-secondary' : 'btn btn-primary' }}"
                                       href="{{ $content->external_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <x-icon name="{{ $isFolder ? 'folder-open' : 'external-link' }}" :size="16" />
                                        {{ $externalLabel }}
                                    </a>
                                    <span class="small text-muted">
                                        Tautan {{ $isFolder ? 'folder' : 'asli' }} dibuka di tab baru.
                                    </span>
                                </div>
                            @endif

                            @if (! $hasFile && ! $hasExternal && $content->content_type === Content::TYPE_DOCUMENT)
                                <div class="alert alert-warning mb-0" role="status">
                                    Berkas untuk konten ini belum diunggah. Silakan hubungi pengelola portal.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="panel">
                            <div class="panel-head"><h2>Konten terkait</h2></div>
                            <div class="panel-body p-3">
                                @foreach ($related as $item)
                                    <x-portal.content-row :content="$item" :show-category="false" />
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <aside class="panel h-100">
                    <div class="panel-head"><h2>Informasi</h2></div>
                    <table class="table table-borderless mb-0" style="font-size:13px">
                        <tbody>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Kategori</th>
                                <td>
                                    <a href="{{ route('categories.show', $content->category) }}">
                                        {{ $content->category->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Subkategori</th>
                                <td>{{ $content->subcategory?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Jenis</th>
                                <td>{{ $typeLabel }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Tingkat akses</th>
                                <td>
                                    <span class="badge {{ $content->isPublic() ? 'badge-success' : 'badge-info' }}">
                                        {{ $content->isPublic() ? 'Publik' : 'Internal' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Berkas</th>
                                <td>
                                    @if ($hasFile)
                                        <span class="badge badge-success">Tersimpan di portal</span>
                                    @elseif ($hasExternal)
                                        <span class="badge badge-warning">Tautan eksternal</span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                            @if ($hasFile && $content->file_fetched_at)
                                <tr>
                                    <th scope="row" class="text-muted fw-normal">Diunggah</th>
                                    <td>{{ $content->file_fetched_at->translatedFormat('d M Y') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Diperbarui</th>
                                <td>{{ $content->updated_at?->translatedFormat('d M Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.portal>
