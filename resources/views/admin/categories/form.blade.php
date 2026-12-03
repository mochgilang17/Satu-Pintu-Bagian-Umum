@php
    $iconOptions = [
        'users' => 'Pegawai (users)',
        'wallet' => 'Keuangan (wallet)',
        'archive' => 'Arsip (archive)',
        'megaphone' => 'Kehumasan (megaphone)',
        'scale' => 'Hukum (scale)',
        'package' => 'Persediaan (package)',
        'building-2' => 'Rumah tangga (building-2)',
        'link-2' => 'Tautan (link-2)',
        'folder-tree' => 'Folder (folder-tree)',
        'file-text' => 'Dokumen (file-text)',
        'landmark' => 'Instansi (landmark)',
        'database' => 'Data (database)',
        'clipboard-list' => 'Daftar (clipboard-list)',
        'book-open' => 'Pedoman (book-open)',
        'newspaper' => 'Kabar (newspaper)',
        'calendar-days' => 'Agenda (calendar-days)',
    ];
@endphp

<div class="panel">
    <div class="panel-body p-4">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if (strtoupper($method) === 'PUT')
                @method('PUT')
            @endif

            <x-admin.errors />

            <div class="row g-3">
                <div class="col-lg-8">
                    <label class="form-label" for="name">Nama kategori <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}" maxlength="120" required
                           placeholder="Misal: Kepegawaian">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-4">
                    <label class="form-label" for="slug">Slug <span class="text-muted">(opsional)</span></label>
                    <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $category->slug) }}" maxlength="140"
                           pattern="[a-z0-9\-]*" placeholder="otomatis bila kosong">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="description">Deskripsi <span class="text-muted">(opsional)</span></label>
                    <textarea id="description" name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3" maxlength="1000"
                              placeholder="Ringkasan singkat isi kategori">{{ old('description', $category->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label" for="icon">Ikon</label>
                    <select id="icon" name="icon" class="form-select @error('icon') is-invalid @enderror">
                        <option value="">— tanpa ikon —</option>
                        @foreach ($iconOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('icon', $category->icon) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-3">
                    <label class="form-label" for="sort_order">Urutan tampil</label>
                    <input type="number" id="sort_order" name="sort_order"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" max="9999">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-3 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                               @checked(old('is_active', $category->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Kategori aktif</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <x-icon name="save" :size="16" /> Simpan kategori
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
