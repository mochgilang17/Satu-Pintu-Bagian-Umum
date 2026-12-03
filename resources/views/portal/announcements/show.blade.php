<x-layouts.portal :title="$announcement->title">
    <section class="page-banner">
        <div class="container-x">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('announcements.index') }}">Pengumuman</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($announcement->title, 50) }}</li>
                </ol>
            </nav>

            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon name="megaphone" :size="22" /></span>
                <div>
                    <span class="badge badge-neutral mb-2">Pengumuman</span>
                    <h1>{{ $announcement->title }}</h1>
                    <div class="meta">
                        @if ($announcement->published_at)
                            <span>Diterbitkan {{ $announcement->published_at->translatedFormat('d M Y H:i') }}</span>
                        @endif
                        @if ($announcement->creator)
                            <span>Oleh {{ $announcement->creator->name }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <div class="split" style="grid-template-columns: minmax(0, 2fr) minmax(0, 1fr)">
                <div class="panel">
                    <div class="panel-body p-4">
                        @if ($announcement->excerpt)
                            <p class="mb-3" style="font-size:15px;font-weight:600;color:var(--ink-700)">
                                {{ $announcement->excerpt }}
                            </p>
                        @endif
                        <div class="content-body">{!! nl2br(e($announcement->body)) !!}</div>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <aside class="panel">
                        <div class="panel-head"><h2>Pengumuman lain</h2></div>
                        <ul class="mini-list">
                            @foreach ($related as $item)
                                <li>
                                    <a href="{{ route('announcements.show', $item) }}">
                                        <div class="t">{{ $item->title }}</div>
                                        <div class="m">{{ $item->published_at?->translatedFormat('d M Y') }}</div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </div>
    </section>
</x-layouts.portal>
