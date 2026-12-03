<x-layouts.portal title="Sesi berakhir">
    <section class="section">
        <div class="container-x">
            <div class="panel">
                <div class="empty-state">
                    <x-icon name="timer-off" :size="40" />
                    <h3>419 — Sesi Anda telah berakhir</h3>
                    <p>Halaman ini kedaluwarsa karena terlalu lama dibiarkan terbuka atau sesi Anda berakhir. Silakan kembali dan ulangi.</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a class="btn btn-primary" href="{{ url()->previous() }}">Kembali</a>
                        <a class="btn btn-outline-secondary" href="{{ route('home') }}">Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
