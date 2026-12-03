<div class="panel">
    <div class="panel-body p-4">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if (strtoupper($method) === 'PUT')
                @method('PUT')
            @endif

            <x-admin.errors />

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="title">Judul <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $announcement->title) }}" maxlength="200" required
                           placeholder="Judul pengumuman">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-7">
                    <label class="form-label" for="slug">Slug <span class="text-muted">(opsional)</span></label>
                    <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $announcement->slug) }}" maxlength="220"
                           pattern="[a-z0-9\-]*" placeholder="otomatis bila kosong">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-5">
                    <label class="form-label" for="published_at">Tanggal terbit</label>
                    <input type="datetime-local" id="published_at" name="published_at"
                           class="form-control @error('published_at') is-invalid @enderror"
                           value="{{ old('published_at', isset($announcement->published_at) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="excerpt">Ringkasan <span class="text-muted">(opsional)</span></label>
                    <textarea id="excerpt" name="excerpt" rows="2"
                              class="form-control @error('excerpt') is-invalid @enderror"
                              maxlength="500"
                              placeholder="Satu dua kalimat yang tampil pada daftar">{{ old('excerpt', $announcement->excerpt) }}</textarea>
                    @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="body">Isi pengumuman <span class="text-danger">*</span></label>
                    <textarea id="body" name="body" rows="12"
                              class="form-control @error('body') is-invalid @enderror"
                              placeholder="Tulis isi pengumuman di sini">{{ old('body', $announcement->body) }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label d-block">Status <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status-published" value="published"
                                   @checked(old('status', $announcement->status ?? 'draft') === 'published')>
                            <label class="form-check-label" for="status-published">Terbit</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status-draft" value="draft"
                                   @checked(old('status', $announcement->status ?? 'draft') === 'draft')>
                            <label class="form-check-label" for="status-draft">Draf</label>
                        </div>
                    </div>
                    @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <x-icon name="save" :size="16" /> Simpan pengumuman
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.announcements.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
