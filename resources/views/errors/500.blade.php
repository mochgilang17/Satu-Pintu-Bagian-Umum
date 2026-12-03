<x-layouts.portal title="Gangguan sistem">
    <section class="section">
        <div class="container-x">
            <div class="panel">
                <div class="empty-state">
                    <x-icon name="server-crash" :size="40" />
                    <h3>500 — Terjadi gangguan pada sistem</h3>
                    <p>Permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi atau hubungi pengelola portal.</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
