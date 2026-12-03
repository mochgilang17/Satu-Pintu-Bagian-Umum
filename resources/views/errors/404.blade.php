<x-layouts.portal title="Halaman tidak ditemukan">
    <section class="section">
        <div class="container-x">
            <div class="panel">
                <div class="empty-state">
                    <x-icon name="file-x" :size="40" />
                    <h3>404 — Halaman tidak ditemukan</h3>
                    <p>Konten yang Anda tuju sudah dipindahkan, dihapus, atau alamatnya salah ketik. Coba cari dengan kata kunci lain.</p>

                    <form class="searchbar d-block mx-auto" method="GET" action="{{ route('search') }}" role="search" style="max-width:440px">
                        <x-icon name="search" :size="18" />
                        <input type="search" name="q" placeholder="Cari dokumen atau layanan…"
                               aria-label="Cari dokumen atau layanan" minlength="2" maxlength="100">
                        <button class="go" type="submit">Cari</button>
                    </form>

                    <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
                        <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
                        <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">Lihat kategori</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
