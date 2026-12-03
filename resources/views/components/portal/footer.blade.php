@php
    $siteName = $site['site_name'] ?? config('app.name');
    $officeName = $site['office_name'] ?? 'Badan Pusat Statistik Kabupaten Nunukan';
    $address = $site['address'] ?? null;
    $phone = $site['phone'] ?? null;
    $fax = $site['fax'] ?? null;
    $email = $site['email'] ?? null;
    $copyright = $site['copyright'] ?? ('©'.date('Y').' '.$officeName);
@endphp

<footer class="site-footer">
    <div class="container-x">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <img src="{{ asset('images/logo-bps-mark.png') }}" alt="BPS" style="height: 36px; width: auto; display: block;" />
                    <span class="name">{{ $siteName }}</span>
                </div>
                <div style="font-size:11.5px; color:#93B4C6; margin:-8px 0 14px 48px; letter-spacing:.02em">
                    Satu Pintu Bagian Umum
                </div>
                <div class="mb-3">
                    <img src="{{ asset('images/logo-bps-nunukan.png') }}" alt="Badan Pusat Statistik Kabupaten Nunukan" style="height: 34px; width: auto; filter: brightness(0) invert(1); opacity: .92;" />
                </div>
                @if ($address)
                    <p>{{ $address }}</p>
                @endif
            </div>

            <div>
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    @if (\Illuminate\Support\Facades\Route::has('categories.index'))
                        <li><a href="{{ route('categories.index') }}">Kategori</a></li>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('announcements.index'))
                        <li><a href="{{ route('announcements.index') }}">Pengumuman</a></li>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('search'))
                        <li><a href="{{ route('search') }}">Pencarian</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h4>Kontak</h4>
                <ul>
                    @if ($phone)<li>Telp. {{ $phone }}</li>@endif
                    @if ($fax)<li>Fax. {{ $fax }}</li>@endif
                    @if ($email)<li><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>{{ $copyright }}</span>
            <span>Portal SPBU (Satu Pintu Bagian Umum)</span>
        </div>
    </div>
</footer>
