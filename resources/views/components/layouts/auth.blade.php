@props(['title' => 'Masuk'])

@php
    $siteName = $site['site_name'] ?? config('app.name');
    $officeName = $site['office_name'] ?? 'Badan Pusat Statistik Kabupaten Nunukan';
    $tagline = $site['site_tagline'] ?? 'Pusat Informasi dan Layanan Penunjang Bagian Umum';
    $pageTitle = $title.' — '.$siteName;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#1E6C93">

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <div class="auth-wrap">
        <aside class="auth-side">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-bps-mark.png') }}" alt="BPS" style="height: 38px; width: auto;" />
                <div>
                    <div class="text-white fw-bold" style="font-size:15px">SPBU</div>
                    <div style="font-size:11.5px;color:#93B4C6">Satu Pintu Bagian Umum</div>
                    <div style="font-size:10.5px;color:#7FA0B2">{{ $officeName }}</div>
                </div>
            </div>

            <div>
                <h2>{{ $tagline }}</h2>
                <p>
                    Satu tempat untuk dokumen kepegawaian, keuangan, kearsipan, hukum, persediaan,
                    perlengkapan, dan tautan kedinasan BPS Kabupaten Nunukan.
                </p>

                <ul class="auth-features">
                    <li><x-icon name="file-text" :size="16" /> Dokumen kedinasan terpusat</li>
                    <li><x-icon name="shield-check" :size="16" /> Akses internal terlindungi</li>
                    <li><x-icon name="search" :size="16" /> Pencarian cepat lintas kategori</li>
                </ul>
            </div>

            <div class="auth-foot">
                {{ $site['copyright'] ?? ('©'.date('Y').' '.$officeName) }}
            </div>
        </aside>

        <main class="auth-main">
            <div class="auth-card">
                <a class="auth-back mb-4" href="{{ route('home') }}">
                    <x-icon name="arrow-left" :size="15" /> Kembali ke portal
                </a>

                <div class="mb-4">
                    <img src="{{ asset('images/logo-bps-nunukan.png') }}" alt="Logo BPS Kabupaten Nunukan" style="height: 64px; width: auto; max-width: 280px;" />
                </div>

                {{ $slot }}
            </div>
        </main>
    </div>

    <script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/lucide.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
