<div class="panel">
    <div class="panel-body p-4">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if (strtoupper($method) === 'PUT')
                @method('PUT')
            @endif

            <x-admin.errors />

            <div class="row g-3">
                <div class="col-lg-7">
                    <label class="form-label" for="category_id">Kategori induk <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">— pilih kategori —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((int) old('category_id', $subcategory->category_id) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-5">
                    <label class="form-label" for="name">Nama subkategori <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $subcategory->name) }}" maxlength="120" required
                           placeholder="Misal: Layanan Kepegawaian">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-7">
                    <label class="form-label" for="slug">Slug <span class="text-muted">(opsional)</span></label>
                    <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $subcategory->slug) }}" maxlength="140"
                           pattern="[a-z0-9\-]*" placeholder="otomatis bila kosong">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-2">
                    <label class="form-label" for="sort_order">Urutan</label>
                    <input type="number" id="sort_order" name="sort_order"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $subcategory->sort_order ?? 0) }}" min="0" max="9999">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-3 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                               @checked(old('is_active', $subcategory->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Subkategori aktif</label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="description">Deskripsi <span class="text-muted">(opsional)</span></label>
                    <textarea id="description" name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3" maxlength="1000"
                              placeholder="Ringkasan singkat isi subkategori">{{ old('description', $subcategory->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <x-icon name="save" :size="16" /> Simpan subkategori
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.subcategories.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
