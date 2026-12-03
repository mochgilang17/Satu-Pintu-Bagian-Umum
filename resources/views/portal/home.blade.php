@php
    $tagline = $site['site_tagline'] ?? 'Pusat Informasi dan Layanan Penunjang Bagian Umum BPS Kabupaten Nunukan';
    $topCategories = $categories->sortByDesc('contents_count')->take(4)->values();
@endphp

<x-layouts.portal title="Beranda">
    {{-- Hero --}}
    <section class="hero">
        <div class="hero-bg-photo" aria-hidden="true"></div>
        <div class="container-x">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow">Portal Internal Bagian Umum</span>
                    <h1>Selamat Datang di Portal SPBU</h1>
                    <p class="lede">{{ $tagline }}. Temukan dokumen, pedoman, dan tautan kedinasan dalam satu tempat.</p>

                    <form class="searchbar" method="GET" action="{{ route('search') }}" role="search">
                        <x-icon name="search" :size="19" />
                        <input type="search"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari dokumen, layanan, atau kategori…"
                               aria-label="Cari dokumen, layanan, atau kategori"
                               minlength="2"
                               maxlength="100">
                        <button class="go" type="submit">Cari</button>
                    </form>

                    <div class="quick-terms">
                        <strong>Populer:</strong>
                        <a href="{{ route('search', ['q' => 'kepegawaian']) }}">Kepegawaian</a>
                        <a href="{{ route('search', ['q' => 'keuangan']) }}">Keuangan</a>
                        <a href="{{ route('search', ['q' => 'surat']) }}">Surat</a>
                        <a href="{{ route('search', ['q' => 'persediaan']) }}">Persediaan</a>
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat">
                            <b>{{ number_format($stats['categories'], 0, ',', '.') }}</b>
                            <span>Kategori layanan</span>
                        </div>
                        <div class="hero-stat">
                            <b>{{ number_format($stats['contents'], 0, ',', '.') }}</b>
                            <span>Konten terbit</span>
                        </div>
                        <div class="hero-stat">
                            <b>{{ number_format($stats['announcements'], 0, ',', '.') }}</b>
                            <span>Pengumuman</span>
                        </div>
                    </div>
                </div>

                <aside class="quickcard" aria-label="Akses cepat">
                    <div class="quickcard-head">Akses Cepat</div>
                    <ul>
                        <li>
                            <a href="{{ route('categories.index') }}">
                                <x-icon name="folder-tree" :size="16" /> Semua kategori layanan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('search', ['q' => 'dokumen']) }}">
                                <x-icon name="file-text" :size="16" /> Telusuri dokumen
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('announcements.index') }}">
                                <x-icon name="megaphone" :size="16" /> Pengumuman terbaru
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}">
                                <x-icon name="landmark" :size="16" /> Profil dan visi misi
                            </a>
                        </li>
                        @guest
                            <li>
                                <a href="{{ route('login') }}">
                                    <x-icon name="log-in" :size="16" /> Masuk ke portal
                                </a>
                            </li>
                        @endguest
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- Panduan singkat --}}
    <section class="section onboarding-section">
        <div class="container-x">
            <div class="onboarding">
                <div class="onboarding-intro">
                    <span class="kicker">Baru di sini?</span>
                    <h2>Mulai dalam tiga langkah</h2>
                    <p>Portal ini menyatukan dokumen dan tautan kedinasan Bagian Umum BPS Kabupaten Nunukan.</p>
                </div>

                <ol class="onboarding-steps">
                    <li>
                        <span class="step-num">1</span>
                        <h3>Cari atau pilih kategori</h3>
                        <p>Gunakan kotak cari, atau telusuri delapan kategori layanan yang tersedia.</p>
                    </li>
                    <li>
                        <span class="step-num">2</span>
                        <h3>Buka dokumen publik</h3>
                        <p>Konten bertanda <span class="badge badge-neutral">Publik</span> dapat langsung dibaca atau diunduh tanpa masuk.</p>
                    </li>
                    <li>
                        <span class="step-num">3</span>
                        <h3>Masuk untuk berkas internal</h3>
                        <p>Konten bertanda <span class="badge badge-info"><x-icon name="lock" :size="11" /> Internal</span> terbuka setelah Anda masuk dengan akun pegawai.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="section">
        <div class="container-x">
            <div class="section-head">
                <div>
                    <span class="kicker">Delapan Kategori Utama</span>
                    <h2>Kategori Layanan</h2>
                </div>
                <a class="more" href="{{ route('categories.index') }}">Lihat semua kategori →</a>
            </div>

            <div class="cat-grid">
                @foreach ($categories as $index => $category)
                    <x-portal.category-card :category="$category" :index="$loop->iteration" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengumuman + konten terbaru --}}
    <section class="section" style="padding-top:0">
        <div class="container-x">
            <div class="split">
                <div>
                    <div class="panel mb-4">
                        <div class="panel-head">
                            <h2>Pengumuman Terbaru</h2>
                            <a class="more" href="{{ route('announcements.index') }}">Semua pengumuman →</a>
                        </div>

                        @if ($announcements->isEmpty())
                            <x-portal.empty-state
                                icon="megaphone"
                                title="Belum ada pengumuman"
                                message="Pengumuman dari pengelola portal akan tampil di sini." />
                        @else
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
                                                <p>{{ \Illuminate\Support\Str::limit($announcement->excerpt, 160) }}</p>
                                            @endif
                                            <div class="tagline">Bagian Umum · {{ $announcement->published_at?->translatedFormat('d M Y') }}</div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="panel">
                        <div class="panel-head">
                            <h2>Kategori Terlengkap</h2>
                            <a class="more" href="{{ route('categories.index') }}">Semua kategori →</a>
                        </div>

                        @if ($topCategories->isEmpty())
                            <x-portal.empty-state
                                icon="folder-tree"
                                title="Belum ada kategori"
                                message="Daftar kategori akan tampil di sini." />
                        @else
                            <ul class="mini-list">
                                @foreach ($topCategories as $category)
                                    <li>
                                        <a href="{{ route('categories.show', $category) }}">
                                            <div class="t">{{ $category->name }}</div>
                                            <div class="m">
                                                {{ number_format($category->contents_count ?? 0, 0, ',', '.') }} konten terbit
                                                @if (($category->subcategories_count ?? 0) > 0)
                                                    · {{ $category->subcategories_count }} subkategori
                                                @endif
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h2>Konten Terbaru</h2>
                    </div>

                    @if ($latestContents->isEmpty())
                        <x-portal.empty-state
                            icon="file-text"
                            title="Belum ada konten"
                            message="Konten yang sudah diterbitkan akan tampil di sini." />
                    @else
                        <ul class="mini-list">
                            @foreach ($latestContents as $content)
                                <li>
                                    <a href="{{ route('contents.show', $content) }}">
                                        <div class="t">{{ $content->title }}</div>
                                        <div class="m">
                                            {{ $content->category?->name }}
                                            · {{ $content->published_at?->diffForHumans() }}
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
