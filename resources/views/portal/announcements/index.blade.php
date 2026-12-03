<x-layouts.portal title="Pengumuman">
    <section class="page-banner">
        <div class="container-x">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon name="megaphone" :size="22" /></span>
                <div>
                    <h1>Pengumuman</h1>
                    <p>Informasi resmi dari pengelola portal SPBU BPS Kabupaten Nunukan.</p>
                    <div class="meta">
                        <span>{{ $announcements->total() }} pengumuman terbit</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            @if ($announcements->isEmpty())
                <div class="panel">
                    <x-portal.empty-state
                        icon="megaphone"
                        title="Belum ada pengumuman"
                        message="Belum ada pengumuman yang diterbitkan. Silakan periksa kembali nanti." />
                </div>
            @else
                <div class="panel mb-4">
                    <div class="panel-body">
                        @foreach ($announcements as $announcement)
                            <article class="announce-item">
                                <time datetime="{{ $announcement->published_at?->toDateString() }}">
                                    <b>{{ $announcement->published_at?->format('d') }}</b>
                                    <span>{{ $announcement->published_at?->format('M') }}</span>
                                </time>
                                <div>
                                    <h3>
                                        <a href="{{ route('announcements.show', $announcement) }}">
                                            {{ $announcement->title }}
                                        </a>
                                    </h3>
                                    @if ($announcement->excerpt)
                                        <p>{{ \Illuminate\Support\Str::limit($announcement->excerpt, 200) }}</p>
                                    @endif
                                    <div class="tagline">Diterbitkan {{ $announcement->published_at?->translatedFormat('d M Y H:i') }}</div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{ $announcements->links() }}
            @endif
        </div>
    </section>
</x-layouts.portal>
