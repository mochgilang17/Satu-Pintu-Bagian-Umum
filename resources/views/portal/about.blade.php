@php
    $officeName = $site['office_name'] ?? 'Badan Pusat Statistik Kabupaten Nunukan';
    $vision = $site['vision'] ?? null;
    $missions = $site['missions'] ?? null;
    $missions = $missions ? (is_array($missions) ? $missions : json_decode($missions, true)) : [];
    $address = $site['address'] ?? null;
    $phone = $site['phone'] ?? null;
    $fax = $site['fax'] ?? null;
    $email = $site['email'] ?? null;
@endphp

<x-layouts.portal title="Tentang">
    <section class="page-banner">
        <div class="container-x">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-box"><x-icon name="landmark" :size="22" /></span>
                <div>
                    <h1>Tentang</h1>
                    <p>Profil dan visi misi {{ $officeName }}.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <div class="split" style="grid-template-columns: minmax(0, 2fr) minmax(0, 1fr)">
                <div>
                    <div class="panel mb-4">
                        <div class="panel-head"><h2>Visi</h2></div>
                        <div class="panel-body p-4">
                            <p class="mb-0" style="font-size:15px;line-height:1.75">
                                {{ $vision ?? 'Belum tersedia.' }}
                            </p>
                        </div>
                    </div>

                    <div class="panel mb-4">
                        <div class="panel-head"><h2>Misi</h2></div>
                        <div class="panel-body p-4">
                            @if (empty($missions))
                                <p class="mb-0 text-muted">Belum tersedia.</p>
                            @else
                                <ol class="mb-0" style="font-size:14.5px;line-height:1.75;padding-left:20px">
                                    @foreach ($missions as $mission)
                                        <li class="mb-2">{{ $mission }}</li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-head"><h2>Profil singkat</h2></div>
                        <div class="panel-body p-4">
                            <p class="mb-0" style="font-size:14.5px;line-height:1.75">
                                {{ $site['site_tagline'] ?? '' }}
                                Portal ini dikelola oleh Bagian Umum dan menyediakan dokumen internal, pedoman,
                                serta tautan kedinasan BPS Kabupaten Nunukan.
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="about-image">
                        <img src="{{ asset('images/kantor-bps-nunukan.jpg') }}" alt="Kantor BPS Kabupaten Nunukan" />
                    </div>

                    <aside class="panel">
                        <div class="panel-head"><h2>Kontak</h2></div>
                    <table class="table table-borderless mb-0" style="font-size:13px">
                        <tbody>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Instansi</th>
                                <td>{{ $officeName }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Alamat</th>
                                <td>{{ $address ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Telepon</th>
                                <td>{{ $phone ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Faks</th>
                                <td>{{ $fax ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted fw-normal">Email</th>
                                <td>
                                    @if ($email)
                                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</x-layouts.portal>
