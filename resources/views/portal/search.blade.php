<x-layouts.portal title="Pencarian">
    <section class="page-banner">
        <div class="container-x">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon name="search" :size="22" /></span>
                <div class="w-100">
                    <h1>Pencarian</h1>
                    <p>Cari judul, ringkasan, atau isi konten di seluruh portal SPBU.</p>

                    <form class="searchbar d-block mt-4" method="GET" action="{{ route('search') }}" role="search">
                        <x-icon name="search" :size="19" />
                        <input type="search"
                               name="q"
                               value="{{ $q }}"
                               placeholder="Kata kunci, misal: kenaikan pangkat"
                               aria-label="Kata kunci pencarian"
                               minlength="2"
                               maxlength="100"
                               autofocus>
                        <button class="go" type="submit">Cari</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            @if ($q === '')
                <div class="panel">
                    <x-portal.empty-state
                        icon="search"
                        title="Masukkan kata kunci"
                        message="Ketik minimal 2 karakter. Hasil akan menampilkan konten yang sesuai dengan hak akses Anda." />
                </div>
            @elseif ($results->isEmpty())
                <div class="panel">
                    <x-portal.empty-state
                        icon="file-x"
                        title="Tidak ada hasil"
                        message="Tidak ada konten yang cocok dengan kata kunci “{{ $q }}”.">
                        <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">Telusuri kategori</a>
                    </x-portal.empty-state>
                </div>
            @else
                <div class="panel mb-4">
                    <div class="toolbar" style="border-bottom:0">
                        <span class="small text-muted">
                            Ditemukan <strong>{{ number_format($total, 0, ',', '.') }}</strong> konten untuk
                            “<strong>{{ $q }}</strong>”
                        </span>
                    </div>
                </div>

                <div>
                    @foreach ($results as $content)
                        <x-portal.content-row :content="$content" />
                    @endforeach
                </div>

                <div class="mt-3">
                    {{ $results->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.portal>
