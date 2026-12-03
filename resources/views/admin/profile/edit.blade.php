<x-layouts.admin title="Profil Saya" subtitle="Perbarui identitas akun dan kata sandi Anda."
                  :breadcrumbs="[['label' => 'Profil Saya']]">
    @php
        $actionLabels = [
            'login' => 'Masuk',
            'logout' => 'Keluar',
            'create' => 'Tambah',
            'update' => 'Ubah',
            'delete' => 'Hapus',
            'upload' => 'Unggah',
        ];
        $moduleLabels = [
            'auth' => 'Autentikasi',
            'pengguna' => 'Pengguna',
            'kategori' => 'Kategori',
            'subkategori' => 'Subkategori',
            'konten' => 'Konten',
            'pengumuman' => 'Pengumuman',
            'pengaturan' => 'Pengaturan',
        ];
    @endphp

    <div class="admin-grid">
        <div>
            <div class="panel mb-4">
                <div class="panel-head"><h2>Identitas akun</h2></div>
                <div class="panel-body p-4">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <x-admin.errors />

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" maxlength="120" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" maxlength="255" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Dipakai untuk masuk ke portal.</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <button class="btn btn-primary" type="submit">
                            <x-icon name="save" :size="16" /> Simpan identitas
                        </button>
                    </form>
                </div>
            </div>

            <div class="panel mb-4">
                <div class="panel-head"><h2>Ubah kata sandi</h2></div>
                <div class="panel-body p-4">
                    <form method="POST" action="{{ route('admin.profile.password') }}">
                        @csrf
                        @method('PUT')

                        @if ($errors->has('current_password') || $errors->has('password'))
                            <div class="flash flash-error" role="alert">
                                <x-icon name="alert-circle" :size="17" />
                                <span>Kata sandi gagal diubah — periksa isian di bawah.</span>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="current_password">Kata sandi saat ini <span class="text-danger">*</span></label>
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       autocomplete="current-password" required>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="password">Kata sandi baru <span class="text-danger">*</span></label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       minlength="8" autocomplete="new-password" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="password_confirmation">Ulangi kata sandi baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" minlength="8" autocomplete="new-password" required>
                            </div>
                        </div>

                        <div class="form-text mt-2">Minimal 8 karakter dan berbeda dari kata sandi saat ini.</div>

                        <hr class="my-4">

                        <button class="btn btn-primary" type="submit">
                            <x-icon name="key-round" :size="16" /> Ubah kata sandi
                        </button>
                    </form>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Aktivitas saya</h2></div>

                @if ($recentActivity->isEmpty())
                    <div class="empty-state py-4">
                        <x-icon name="history" :size="34" />
                        <h3>Belum ada aktivitas</h3>
                        <p>Tindakan yang Anda lakukan pada portal akan tercatat di sini.</p>
                    </div>
                @else
                    <ul class="activity">
                        @foreach ($recentActivity as $log)
                            <li>
                                <span class="dot"><x-icon name="activity" :size="14" /></span>
                                <div>
                                    <div class="txt">
                                        {{ $actionLabels[$log->action] ?? ucfirst($log->action) }}
                                        · {{ $moduleLabels[$log->module] ?? ucfirst($log->module) }}
                                        @if ($log->description)
                                            — {{ $log->description }}
                                        @endif
                                    </div>
                                    <div class="time">
                                        {{ $log->created_at?->diffForHumans() }}
                                        @if ($log->ip_address) · {{ $log->ip_address }} @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <aside>
            <div class="panel mb-4">
                <div class="panel-head"><h2>Ringkasan</h2></div>
                <table class="table table-borderless mb-0" style="font-size:13px">
                    <tbody>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Peran</th>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'badge-info' : 'badge-neutral' }}">
                                    {{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Status</th>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Terakhir masuk</th>
                            <td>{{ $user->last_login_at?->translatedFormat('d M Y H:i') ?? 'Belum pernah' }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">IP terakhir</th>
                            <td>{{ $user->last_login_ip ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Akun dibuat</th>
                            <td>{{ $user->created_at?->translatedFormat('d M Y') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Kontribusi saya</h2></div>
                <table class="table table-borderless mb-0" style="font-size:13px">
                    <tbody>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Konten dibuat</th>
                            <td class="text-end"><strong>{{ number_format($stats['owned_contents'], 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Pengumuman dibuat</th>
                            <td class="text-end"><strong>{{ number_format($stats['owned_announcements'], 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-muted fw-normal">Tindakan tercatat</th>
                            <td class="text-end"><strong>{{ number_format($stats['actions'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </aside>
    </div>
</x-layouts.admin>
