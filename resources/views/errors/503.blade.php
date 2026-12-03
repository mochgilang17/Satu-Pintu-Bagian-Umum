<x-layouts.portal title="Pemeliharaan">
    <section class="section">
        <div class="container-x">
            <div class="panel">
                <div class="empty-state">
                    <x-icon name="wrench" :size="40" />
                    <h3>503 — Portal sedang dalam pemeliharaan</h3>
                    <p>Kami sedang melakukan perawatan rutin. Silakan kembali beberapa saat lagi.</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a class="btn btn-primary" href="{{ route('home') }}">Coba lagi</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
