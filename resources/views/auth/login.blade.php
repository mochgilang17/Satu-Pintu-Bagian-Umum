<x-layouts.auth title="Masuk">
    <h1>Masuk ke portal</h1>
    <p class="sub">Gunakan akun yang diberikan administrator Bagian Umum.</p>

    @if (session('status'))
        <div class="alert alert-info mb-4" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Alamat email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@bps.go.id"
                   autocomplete="username"
                   required
                   autofocus
                   @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
            @error('email')
                <div class="invalid-feedback" id="email-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Kata sandi</label>
            <div class="password-wrap">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Kata sandi"
                       autocomplete="current-password"
                       required
                       @error('password') aria-describedby="password-error" aria-invalid="true" @enderror>
                <button type="button"
                        class="toggle"
                        data-toggle-password="#password"
                        aria-label="Tampilkan kata sandi">
                    <x-icon name="eye" :size="17" />
                </button>
                @error('password')
                    <div class="invalid-feedback d-block" id="password-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                   @checked(old('remember'))>
            <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
        </div>

        <button class="btn btn-primary" type="submit">
            <x-icon name="log-in" :size="16" /> Masuk
        </button>
    </form>

    <p class="auth-meta">
        Belum memiliki akses? Hubungi Bagian Umum BPS Kabupaten Nunukan.
    </p>
</x-layouts.auth>
