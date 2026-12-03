<x-layouts.portal title="Kategori">
    <section class="page-banner">
        <div class="container-x">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon name="folder-tree" :size="22" /></span>
                <div>
                    <h1>Kategori Layanan</h1>
                    <p>Delapan kategori utama yang menyimpan seluruh dokumen, pedoman, dan tautan kedinasan BPS Kabupaten Nunukan.</p>
                    <div class="meta">
                        <span>{{ $categories->count() }} kategori aktif</span>
                        <span>{{ $categories->sum('contents_count') }} konten terbit</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            @if ($categories->isEmpty())
                <div class="panel">
                    <x-portal.empty-state
                        icon="folder-tree"
                        title="Belum ada kategori"
                        message="Kategori layanan belum ditambahkan administrator." />
                </div>
            @else
                <div class="cat-grid">
                    @foreach ($categories as $category)
                        <x-portal.category-card :category="$category" :index="$loop->iteration" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.portal>
