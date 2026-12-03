@php
    $activeSubcategory = $subcategories->firstWhere('slug', $subcategorySlug);
@endphp

<x-layouts.portal :title="$category->name">
    <section class="page-banner">
        <div class="container-x">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Kategori</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>

            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon :name="$category->icon ?: 'folder'" :size="22" /></span>
                <div>
                    <h1>{{ $category->name }}</h1>
                    @if ($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                    <div class="meta">
                        <span>{{ $totalContents }} konten</span>
                        <span>{{ $subcategories->count() }} subkategori</span>
                        @if ($category->updated_at)
                            <span>Diperbarui {{ $category->updated_at->translatedFormat('d M Y') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            @if ($subcategories->isNotEmpty())
                <div class="panel mb-4">
                    <div class="panel-body d-flex flex-wrap gap-2 p-3">
                        <a href="{{ route('categories.show', $category) }}"
                           class="btn btn-sm {{ $subcategorySlug === '' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Semua
                        </a>
                        @foreach ($subcategories as $subcategory)
                            <a href="{{ route('categories.show', [$category, 'subkategori' => $subcategory->slug]) }}"
                               class="btn btn-sm {{ $subcategorySlug === $subcategory->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                                {{ $subcategory->name }}
                                <span class="opacity-75">({{ $subcategory->contents_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="panel mb-4">
                <form class="toolbar" method="GET" action="{{ route('categories.show', $category) }}">
                    @if ($subcategorySlug !== '')
                        <input type="hidden" name="subkategori" value="{{ $subcategorySlug }}">
                    @endif

                    <div class="search">
                        <x-icon name="search" :size="15" />
                        <input type="search" name="q" value="{{ $q }}"
                               placeholder="Cari judul konten di kategori ini…"
                               aria-label="Cari judul konten pada kategori ini"
                               minlength="2" maxlength="100">
                    </div>

                    <select name="jenis" aria-label="Filter jenis konten" onchange="this.form.submit()">
                        <option value="">Semua jenis</option>
                        <option value="link" @selected($type === 'link')>Tautan</option>
                        <option value="document" @selected($type === 'document')>Dokumen</option>
                        <option value="information" @selected($type === 'information')>Informasi</option>
                    </select>

                    <button class="btn btn-outline-secondary btn-sm" type="submit">
                        <x-icon name="search" :size="14" /> Terapkan
                    </button>

                    <span class="ms-auto small text-muted">
                        {{ $contents->total() }} konten
                    </span>
                </form>
            </div>

            <div class="access-legend mb-3">
                <span><span class="badge badge-neutral">Publik</span> dapat dibuka semua pengunjung</span>
                <span><span class="badge badge-info"><x-icon name="lock" :size="11" /> Internal</span> perlu masuk dengan akun pegawai</span>
            </div>

            @if ($contents->isEmpty())
                <div class="panel">
                    <x-portal.empty-state
                        icon="search"
                        title="Tidak ada konten"
                        message="Tidak ada konten yang sesuai dengan filter atau kategori ini masih kosong.">
                        <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">Lihat kategori lain</a>
                    </x-portal.empty-state>
                </div>
            @else
                <div>
                    @foreach ($contents as $content)
                        <x-portal.content-row :content="$content" :show-category="false" />
                    @endforeach
                </div>

                <div class="mt-3">
                    {{ $contents->links() }}
                </div>
            @endif

            <p class="small text-muted mt-4">
                @if ($activeSubcategory)
                    Subkategori <strong>{{ $activeSubcategory->name }}</strong> pada kategori <strong>{{ $category->name }}</strong>.
                @else
                    Kategori <strong>{{ $category->name }}</strong>.
                @endif
                Konten bertanda <span class="badge badge-info"><x-icon name="lock" :size="11" /> Internal</span> hanya dapat diakses oleh pengguna yang sudah masuk.
            </p>
        </div>
    </section>
</x-layouts.portal>
