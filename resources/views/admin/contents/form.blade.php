@php
    $isDocument = old('content_type', $content->content_type ?? 'link') === 'document';
    $isLink = old('content_type', $content->content_type ?? 'link') === 'link';
    $isInfo = old('content_type', $content->content_type ?? 'link') === 'information';
@endphp

<div class="panel">
    <div class="panel-body p-4">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
              data-subcategories-url="{{ route('admin.categories.subcategories', ['category' => '__ID__']) }}">
            @csrf
            @if (strtoupper($method) === 'PUT')
                @method('PUT')
            @endif

            <x-admin.errors />

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="title">Judul <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $content->title) }}" maxlength="200" required
                           placeholder="Judul yang jelas dan deskriptif">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-7">
                    <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">— pilih kategori —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((int) old('category_id', $content->category_id) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-5">
                    <label class="form-label" for="subcategory_id">Subkategori</label>
                    <select id="subcategory_id" name="subcategory_id"
                            class="form-select @error('subcategory_id') is-invalid @enderror"
                            data-current="{{ old('subcategory_id', $content->subcategory_id) }}">
                        <option value="">— tanpa subkategori —</option>
                        @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}"
                                @selected((int) old('subcategory_id', $content->subcategory_id) === $subcategory->id)>
                                {{ $subcategory->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subcategory_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="slug">Slug <span class="text-muted">(opsional)</span></label>
                    <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $content->slug) }}" maxlength="220"
                           pattern="[a-z0-9\-]*" placeholder="otomatis bila kosong">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="description">Deskripsi ringkas <span class="text-muted">(opsional)</span></label>
                    <textarea id="description" name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="2" maxlength="1000"
                              placeholder="Ringkasan isi yang tampil pada daftar">{{ old('description', $content->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Jenis konten --}}
                <div class="col-12">
                    <label class="form-label d-block">Jenis konten <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="content_type" id="type-link" value="link"
                                   @checked(old('content_type', $content->content_type ?? 'link') === 'link')
                                   onchange="toggleContentType()">
                            <label class="form-check-label" for="type-link">Tautan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="content_type" id="type-document" value="document"
                                   @checked(old('content_type', $content->content_type ?? 'link') === 'document')
                                   onchange="toggleContentType()">
                            <label class="form-check-label" for="type-document">Dokumen (berkas)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="content_type" id="type-information" value="information"
                                   @checked(old('content_type', $content->content_type ?? 'link') === 'information')
                                   onchange="toggleContentType()">
                            <label class="form-check-label" for="type-information">Informasi (teks)</label>
                        </div>
                    </div>
                    @error('content_type')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">
                        <strong>Tautan</strong> untuk URL eksternal (mis. Google Drive), <strong>Dokumen</strong> untuk berkas
                        yang diunggah ke portal, <strong>Informasi</strong> untuk teks yang ditulis langsung di sini.
                    </div>
                </div>

                {{-- Tautan --}}
                <div class="col-12" id="section-link" @style(['display' => $isLink ? '' : 'none'])>
                    <label class="form-label" for="external_url">URL tautan <span class="text-danger">*</span></label>
                    <input type="url" id="external_url" name="external_url"
                           class="form-control @error('external_url') is-invalid @enderror"
                           value="{{ old('external_url', $content->external_url) }}" maxlength="500"
                           placeholder="https://drive.google.com/…">
                    @error('external_url')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    <label class="form-label mt-3" for="drive_id">ID Drive <span class="text-muted">(opsional, jejak audit)</span></label>
                    <input type="text" id="drive_id" name="drive_id"
                           class="form-control @error('drive_id') is-invalid @enderror"
                           value="{{ old('drive_id', $content->drive_id) }}" maxlength="120"
                           pattern="[A-Za-z0-9_\-]*" placeholder="misal: 1iIuKSCZWhRLWQGRRYhMazbXlwnIMY_yC">
                    @error('drive_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Dokumen --}}
                <div class="col-12" id="section-document" @style(['display' => $isDocument ? '' : 'none'])>
                    <label class="form-label" for="file">Berkas <span class="text-danger">*</span></label>

                    @if ($content->file_path)
                        <div class="alert alert-info d-flex align-items-start gap-2 mb-2">
                            <x-icon name="file-text" :size="16" />
                            <span>
                                Berkas tersimpan: <strong>{{ $content->file_name }}</strong>
                                @if ($content->file_size)
                                    · {{ number_format($content->file_size / 1024, 1, ',', '.') }} KB
                                @endif
                                <br>
                                <span class="small">
                                    Sumber: {{ $content->file_source === 'drive' ? 'Google Drive' : 'unggahan manual' }}
                                    @if ($content->file_fetched_at)
                                        · {{ $content->file_fetched_at->format('d M Y H:i') }}
                                    @endif
                                </span>
                                <br><span class="small">Berkas baru yang diunggah akan menggantikan yang lama.</span>
                            </span>
                        </div>
                    @endif

                    <input type="file" id="file" name="file"
                           class="form-control @error('file') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.jpg,.jpeg,.png,.webp">
                    <div class="form-text">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, CSV, TXT, JPG, JPEG, PNG, WEBP — maksimal 10 MB.</div>
                    @error('file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                {{-- Informasi --}}
                <div class="col-12" id="section-information" @style(['display' => $isInfo ? '' : 'none'])>
                    <label class="form-label" for="body">Isi informasi <span class="text-danger">*</span></label>
                    <textarea id="body" name="body" rows="10"
                              class="form-control @error('body') is-invalid @enderror"
                              placeholder="Tulis isi informasi di sini">{{ old('body', $content->body) }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label d-block">Tingkat akses <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="access_level" id="access-public" value="public"
                                   @checked(old('access_level', $content->access_level ?? 'public') === 'public')>
                            <label class="form-check-label" for="access-public">Publik — semua pengunjung</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="access_level" id="access-internal" value="internal"
                                   @checked(old('access_level', $content->access_level ?? 'public') === 'internal')>
                            <label class="form-check-label" for="access-internal">Internal — perlu masuk</label>
                        </div>
                    </div>
                    @error('access_level')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">
                        <strong>Publik</strong> terbuka untuk semua pengunjung. <strong>Internal</strong> tetap tampil di daftar
                        dengan ikon kunci, tetapi isinya hanya dapat dibuka setelah pengguna masuk.
                    </div>
                </div>

                <div class="col-lg-6">
                    <label class="form-label d-block">Status <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status-published" value="published"
                                   @checked(old('status', $content->status ?? 'draft') === 'published')>
                            <label class="form-check-label" for="status-published">Terbit</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status-draft" value="draft"
                                   @checked(old('status', $content->status ?? 'draft') === 'draft')>
                            <label class="form-check-label" for="status-draft">Draf</label>
                        </div>
                    </div>
                    @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">
                        <strong>Draf</strong> tidak tampil di portal dan hanya dapat dibuka melalui panel admin.
                    </div>
                </div>

                <div class="col-lg-4">
                    <label class="form-label" for="published_at">Tanggal terbit</label>
                    <input type="datetime-local" id="published_at" name="published_at"
                           class="form-control @error('published_at') is-invalid @enderror"
                           value="{{ old('published_at', isset($content->published_at) && $content->published_at ? $content->published_at->format('Y-m-d\TH:i') : '') }}">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Dikosongkan otomatis bila status terbit.</div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <x-icon name="save" :size="16" /> Simpan konten
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.contents.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    function currentType() {
        var checked = document.querySelector('input[name="content_type"]:checked');
        return checked ? checked.value : 'link';
    }

    window.toggleContentType = function () {
        var type = currentType();
        ['link', 'document', 'information'].forEach(function (name) {
            var section = document.getElementById('section-' + name);
            if (section) section.style.display = (name === type) ? '' : 'none';
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        toggleContentType();

        var form = document.querySelector('form[data-subcategories-url]');
        if (!form) return;

        var categorySelect = form.querySelector('#category_id');
        var subcategorySelect = form.querySelector('#subcategory_id');
        var template = form.getAttribute('data-subcategories-url');
        var initial = subcategorySelect.getAttribute('data-current') || '';

        function render(items, selected) {
            var html = '<option value="">— tanpa subkategori —</option>';
            items.forEach(function (item) {
                var isSelected = String(item.id) === String(selected) ? ' selected' : '';
                html += '<option value="' + item.id + '"' + isSelected + '>' + item.name.replace(/</g, '&lt;') + '</option>';
            });
            subcategorySelect.innerHTML = html;
        }

        function loadSubcategories(selected) {
            if (!categorySelect.value) {
                render([], '');
                return;
            }
            fetch(template.replace('__ID__', categorySelect.value), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
                .then(function (response) { return response.json(); })
                .then(function (payload) { render(payload.data || [], selected); })
                .catch(function () { render([], ''); });
        }

        categorySelect.addEventListener('change', function () {
            var current = subcategorySelect.value || initial;
            loadSubcategories(current);
            initial = '';
        });
    });
})();
</script>
@endpush
