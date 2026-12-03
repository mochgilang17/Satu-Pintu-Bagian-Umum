<div class="panel">
    <div class="panel-body p-4">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if (strtoupper($method) === 'PUT')
                @method('PUT')
            @endif

            <x-admin.errors />

            <div class="row g-3">
                <div class="col-lg-6">
                    <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" maxlength="120" required
                           placeholder="Nama lengkap">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" maxlength="255" required
                           placeholder="nama@instansi.go.id">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label" for="password">
                        Kata sandi
                        @if (empty($user->id))
                            <span class="text-danger">*</span>
                        @else
                            <span class="text-muted">(kosongkan bila tidak diubah)</span>
                        @endif
                    </label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           minlength="8" maxlength="200"
                           @if (empty($user->id)) required @endif
                           autocomplete="new-password" placeholder="Minimal 8 karakter">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" minlength="8" maxlength="200"
                           @if (empty($user->id)) required @endif
                           autocomplete="new-password" placeholder="Ketik ulang kata sandi">
                </div>

                <div class="col-lg-6">
                    <label class="form-label" for="role">Peran <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>Pengguna</option>
                        <option value="admin" @selected(old('role', $user->role ?? 'user') === 'admin')>Administrator</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Administrator dapat mengelola seluruh isi portal.</div>
                </div>

                <div class="col-lg-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                               @checked(old('is_active', $user->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Akun aktif (dapat masuk)</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <x-icon name="save" :size="16" /> Simpan pengguna
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
